<?php

namespace App\Services;

use GuzzleHttp\Client;

class MpesaService
{
    private Client $http;

    public function __construct()
    {
        $this->http = new Client(['base_uri' => config('services.mpesa.base_uri')]);
    }

    public function initiateStkPush(string $phone, float $amount, string $accountReference, string $callbackUrl): array
    {
        // NOTE: This is a placeholder. Fill in with actual OAuth token and payload per Safaricom API.
        $response = $this->http->post('/mpesa/stkpush/v1/processrequest', [
            'json' => [
                'BusinessShortCode' => config('services.mpesa.short_code'),
                'Password' => config('services.mpesa.password'),
                'Timestamp' => now()->format('YmdHis'),
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => (int) round($amount),
                'PartyA' => $phone,
                'PartyB' => config('services.mpesa.short_code'),
                'PhoneNumber' => $phone,
                'CallBackURL' => $callbackUrl,
                'AccountReference' => $accountReference,
                'TransactionDesc' => 'Invoice Payment',
            ]
        ]);
        return json_decode((string)$response->getBody(), true);
    }
}