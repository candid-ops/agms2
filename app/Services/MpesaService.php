<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class MpesaService
{
    protected string $env;
    protected string $consumerKey;
    protected string $consumerSecret;
    protected string $shortcode;
    protected string $passkey;
    protected string $callbackUrl;
    protected string $baseUrl;

    public function __construct()
    {
        $this->env            = config('mpesa.env', 'sandbox');
        $this->consumerKey    = config('mpesa.consumer_key');
        $this->consumerSecret = config('mpesa.consumer_secret');
        $this->shortcode      = config('mpesa.shortcode');
        $this->passkey        = config('mpesa.passkey');
        $this->callbackUrl    = config('mpesa.callback_url');

        $this->baseUrl = $this->env === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    /* ── Debug Auth ── */
    public function debugAuth(): array
    {
        $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)
            ->get("{$this->baseUrl}/oauth/v1/generate?grant_type=client_credentials");

        return [
            'status'          => $response->status(),
            'body'            => $response->body(),
            'consumer_key'    => substr($this->consumerKey, 0, 10) . '...',
            'consumer_secret' => substr($this->consumerSecret, 0, 10) . '...',
            'base_url'        => $this->baseUrl,
            'env'             => $this->env,
        ];
    }

    /* ── Get OAuth Token ── */
    public function getAccessToken(): ?string
    {
        $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)
            ->get("{$this->baseUrl}/oauth/v1/generate?grant_type=client_credentials");

        if ($response->successful()) {
            return $response->json('access_token');
        }

        Log::error('M-Pesa: Failed to get access token', ['response' => $response->body()]);
        return null;
    }

    /* ── STK Push (Lipa Na M-Pesa) ── */
    public function stkPush(string $phone, float $amount, string $accountRef, string $description = 'Payment'): array
    {
        $token = $this->getAccessToken();

        if (!$token) {
            return ['success' => false, 'message' => 'Could not authenticate with M-Pesa'];
        }

        $timestamp = Carbon::now()->format('YmdHis');
        $password  = base64_encode($this->shortcode . $this->passkey . $timestamp);

        $phone = $this->normalizePhone($phone);

        $payload = [
            'BusinessShortCode' => $this->shortcode,
            'Password'          => $password,
            'Timestamp'         => $timestamp,
            'TransactionType'   => 'CustomerPayBillOnline',
            'Amount'            => (int) ceil($amount),
            'PartyA'            => $phone,
            'PartyB'            => $this->shortcode,
            'PhoneNumber'       => $phone,
            'CallBackURL'       => $this->callbackUrl,
            'AccountReference'  => $accountRef,
            'TransactionDesc'   => $description,
        ];

        $response = Http::withToken($token)
            ->post("{$this->baseUrl}/mpesa/stkpush/v1/processrequest", $payload);

        $data = $response->json();

        if ($response->successful() && isset($data['ResponseCode']) && $data['ResponseCode'] === '0') {
            return [
                'success'     => true,
                'checkout_id' => $data['CheckoutRequestID'],
                'merchant_id' => $data['MerchantRequestID'],
                'message'     => 'STK push sent. Please check your phone.',
            ];
        }

        Log::error('M-Pesa STK Push failed', ['payload' => $payload, 'response' => $data]);

        return [
            'success' => false,
            'message' => $data['errorMessage'] ?? $data['CustomerMessage'] ?? 'STK Push failed',
        ];
    }

    /* ── Query STK Push status ── */
    public function stkQuery(string $checkoutRequestId): array
    {
        $token = $this->getAccessToken();
        if (!$token) return ['success' => false, 'message' => 'Auth failed'];

        $timestamp = Carbon::now()->format('YmdHis');
        $password  = base64_encode($this->shortcode . $this->passkey . $timestamp);

        $response = Http::withToken($token)
            ->post("{$this->baseUrl}/mpesa/stkpushquery/v1/query", [
                'BusinessShortCode' => $this->shortcode,
                'Password'          => $password,
                'Timestamp'         => $timestamp,
                'CheckoutRequestID' => $checkoutRequestId,
            ]);

        $data = $response->json();

        return [
            'success'     => isset($data['ResultCode']) && $data['ResultCode'] === '0',
            'result_code' => $data['ResultCode'] ?? null,
            'message'     => $data['ResultDesc'] ?? 'Unknown status',
            'raw'         => $data,
        ];
    }

    /* ── Normalize phone to 254XXXXXXXXX ── */
    public function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        } elseif (str_starts_with($phone, '+')) {
            $phone = ltrim($phone, '+');
        } elseif (!str_starts_with($phone, '254')) {
            $phone = '254' . $phone;
        }

        return $phone;
    }
}