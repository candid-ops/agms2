<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['service.vehicle.customer'])
            ->latest();

        // Filter by payment method
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by receipt, phone, or transaction code
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('mpesa_receipt_number', 'like', '%' . $request->search . '%')
                    ->orWhere('mpesa_phone', 'like', '%' . $request->search . '%')
                    ->orWhere('mpesa_transaction_code', 'like', '%' . $request->search . '%');
            });
        }

        $payments = $query->paginate(20)->withQueryString();

        $totals = [
            'total'   => Payment::sum('amount'),
            'paid'    => Payment::where('status', 'Paid')->sum('amount'),
            'pending' => Payment::where('status', 'Pending')->sum('amount'),
            'cash'    => Payment::where('payment_method', 'Cash')->where('status', 'Paid')->sum('amount'),
            'mpesa'   => Payment::where('payment_method', 'M-Pesa')->where('status', 'Paid')->sum('amount'),
        ];

        return view('payments.index', compact('payments', 'totals'));
    }

    public function create(Service $service): View
    {
        $service->load(['payments', 'parts', 'repairs']);
        return view('payments.create', compact('service'));
    }

    public function store(Request $request, Service $service): RedirectResponse
    {
        $rules = [
            'amount'         => 'required|numeric|min:1',
            'payment_method' => 'required|in:Cash,M-Pesa',
            'payment_date'   => 'required|date',
            'status'         => 'required|in:Unpaid,Pending,Partial,Paid,Failed,Cancelled',
            'notes'          => 'nullable|string',
        ];

        if ($request->payment_method === 'M-Pesa') {
            $rules['mpesa_transaction_code'] = 'nullable|string|max:20';
            $rules['mpesa_phone']            = 'required|string|max:15';
        }

        $validated = $request->validate($rules);
        $service->payments()->create($validated);

        return redirect()->route('services.show', $service)
            ->with('success', 'Payment recorded successfully.');
    }

    public function edit(Service $service, Payment $payment): View
    {
        return view('payments.edit', compact('service', 'payment'));
    }

    public function update(Request $request, Service $service, Payment $payment): RedirectResponse
    {
        $rules = [
            'amount'         => 'required|numeric|min:1',
            'payment_method' => 'required|in:Cash,M-Pesa',
            'payment_date'   => 'required|date',
            'status'         => 'required|in:Unpaid,Pending,Partial,Paid,Failed,Cancelled',
            'notes'          => 'nullable|string',
        ];

        if ($request->payment_method === 'M-Pesa') {
            $rules['mpesa_transaction_code'] = 'nullable|string|max:20';
            $rules['mpesa_phone']            = 'required|string|max:15';
        }

        $validated = $request->validate($rules);
        $payment->update($validated);

        return redirect()->route('services.show', $service)
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Service $service, Payment $payment): RedirectResponse
    {
        $payment->delete();
        return redirect()->route('services.show', $service)
            ->with('success', 'Payment removed successfully.');
    }


    public function receipt(Payment $payment): View
    {
        $payment->load([
            'service.vehicle.customer',
            'service.parts',
            'service.repairs',
            'service.payments',
        ]);

        return view('payments.receipt', compact('payment'));
    }
}
