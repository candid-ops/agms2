<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Service;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class MpesaController extends Controller
{
    public function __construct(protected MpesaService $mpesa) {}

    /* ── Show payment form for a service ── */
    public function showPaymentForm(Service $service)
    {
        return view('mpesa.pay', compact('service'));
    }

    /* ── Initiate STK Push ── */
    public function initiate(Request $request, Service $service)
    {
        $request->validate([
            'phone'  => ['required', 'string', 'regex:/^(\+?254|0)[17]\d{8}$/'],
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $result = $this->mpesa->stkPush(
            phone:       $request->phone,
            amount:      $request->amount,
            accountRef:  'AGMS-' . $service->id,
            description: 'Garage Service Payment'
        );

        if ($result['success']) {
            Payment::create([
                'service_id'                => $service->id,
                'customer_id'               => $service->vehicle->customer_id ?? null,
                'amount'                    => $request->amount,
                'payment_method'            => 'M-Pesa',
                'status'                    => 'Pending',
                'mpesa_checkout_request_id' => $result['checkout_id'],
                'mpesa_merchant_request_id' => $result['merchant_id'],
                'mpesa_phone'               => $request->phone,
                'payment_date'              => now(),
            ]);

            return response()->json([
                'success'     => true,
                'message'     => $result['message'],
                'checkout_id' => $result['checkout_id'],
            ]);
        }

        return response()->json(['success' => false, 'message' => $result['message']], 422);
    }

    /* ── Poll payment status (called by frontend every 10s) ── */
    public function checkStatus(Request $request)
    {
        $request->validate(['checkout_id' => 'required|string']);

        $payment = Payment::where('mpesa_checkout_request_id', $request->checkout_id)->first();

        if (!$payment) {
            return response()->json(['status' => 'not_found']);
        }

        // If already confirmed or failed, return immediately without hitting Safaricom
        if (in_array($payment->status, ['Paid', 'Failed', 'Cancelled'])) {
            return response()->json([
                'status'  => strtolower($payment->status),
                'message' => $payment->status === 'Paid' ? 'Payment confirmed!' : 'Payment failed',
            ]);
        }

        // Only query Safaricom every 15 seconds to avoid rate limiting
        $cacheKey = 'mpesa_query_' . $request->checkout_id;
        if (Cache::has($cacheKey)) {
            return response()->json(['status' => 'pending', 'message' => 'Waiting for payment…']);
        }

        // Set 15 second cooldown before next Safaricom query
        Cache::put($cacheKey, true, 15);

        // Query Safaricom
        $query = $this->mpesa->stkQuery($request->checkout_id);

        if ($query['success']) {
            $payment->update([
                'status'                 => 'Paid',
                'mpesa_result_code'      => 0,
                'mpesa_result_desc'      => 'Success',
                'mpesa_transaction_date' => now(),
            ]);
            $payment->service->update(['status' => 'Completed']);

            return response()->json(['status' => 'completed', 'message' => 'Payment confirmed!']);
        }

        // ResultCode 1032 = cancelled by user
        if (($query['result_code'] ?? '') === '1032') {
            $payment->update([
                'status'            => 'Cancelled',
                'mpesa_result_code' => 1032,
                'mpesa_result_desc' => 'Cancelled by user',
            ]);
            return response()->json(['status' => 'cancelled', 'message' => 'Payment cancelled']);
        }

        // ResultCode 1037 = timed out
        if (($query['result_code'] ?? '') === '1037') {
            $payment->update([
                'status'            => 'Failed',
                'mpesa_result_code' => 1037,
                'mpesa_result_desc' => 'Timed out',
            ]);
            return response()->json(['status' => 'failed', 'message' => 'Payment timed out']);
        }

        return response()->json(['status' => 'pending', 'message' => 'Waiting for payment…']);
    }

    /* ── Safaricom callback (webhook) ── */
    public function callback(Request $request)
    {
        Log::info('M-Pesa Callback', $request->all());

        $body = $request->input('Body.stkCallback');

        if (!$body) {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $checkoutId = $body['CheckoutRequestID'] ?? null;
        $resultCode = $body['ResultCode'] ?? 1;
        $resultDesc = $body['ResultDesc'] ?? null;

        $payment = Payment::where('mpesa_checkout_request_id', $checkoutId)->first();

        if ($payment) {
            if ($resultCode == 0) {
                $items     = collect($body['CallbackMetadata']['Item'] ?? []);
                $receipt   = $items->firstWhere('Name', 'MpesaReceiptNumber')['Value'] ?? null;
                $transDate = $items->firstWhere('Name', 'TransactionDate')['Value'] ?? null;
                $phone     = $items->firstWhere('Name', 'PhoneNumber')['Value'] ?? null;
                $amount    = $items->firstWhere('Name', 'Amount')['Value'] ?? null;

                $payment->update([
                    'status'                 => 'Paid',
                    'mpesa_receipt_number'   => $receipt,
                    'mpesa_result_code'      => $resultCode,
                    'mpesa_result_desc'      => $resultDesc,
                    'mpesa_transaction_date' => $transDate,
                    'mpesa_phone'            => $phone,
                    'amount'                 => $amount ?? $payment->amount,
                ]);

                $payment->service->update(['status' => 'Completed']);

            } else {
                $payment->update([
                    'status'            => 'Failed',
                    'mpesa_result_code' => $resultCode,
                    'mpesa_result_desc' => $resultDesc,
                ]);
            }
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}