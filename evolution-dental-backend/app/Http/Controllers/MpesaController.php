<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MpesaTransaction;
use App\Models\Payment;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class MpesaController extends Controller
{
    public function stkPush(Request $request, MpesaService $mpesa)
    {
        $data = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'phone' => 'required|string',
            'amount' => 'required|numeric|min:1',
        ]);
        $invoice = Invoice::findOrFail($data['invoice_id']);
        $callback = URL::to('/mpesa/callback');
        $res = $mpesa->initiateStkPush($data['phone'], $data['amount'], $invoice->invoice_no, $callback);
        $tx = MpesaTransaction::create([
            'invoice_id' => $invoice->id,
            'phone' => $data['phone'],
            'amount' => $data['amount'],
            'status' => 'pending',
            'checkout_request_id' => $res['CheckoutRequestID'] ?? null,
            'merchant_request_id' => $res['MerchantRequestID'] ?? null,
            'payload' => $res,
        ]);
        return response()->json(['transaction' => $tx]);
    }

    public function callback(Request $request)
    {
        $payload = $request->all();
        $checkoutId = data_get($payload, 'Body.stkCallback.CheckoutRequestID');
        $resultCode = data_get($payload, 'Body.stkCallback.ResultCode');
        $amount = (float)data_get($payload, 'Body.stkCallback.CallbackMetadata.Item.0.Value', 0);
        $receipt = data_get($payload, 'Body.stkCallback.CallbackMetadata.Item.1.Value');

        $tx = MpesaTransaction::where('checkout_request_id', $checkoutId)->first();
        if ($tx) {
            $tx->status = $resultCode === 0 ? 'success' : 'failed';
            $tx->mpesa_receipt = $receipt;
            $tx->payload = $payload;
            $tx->save();

            if ($resultCode === 0 && $tx->invoice_id) {
                // Record payment
                Payment::create([
                    'invoice_id' => $tx->invoice_id,
                    'method' => 'mpesa',
                    'amount' => $amount > 0 ? $amount : $tx->amount,
                    'reference' => $receipt,
                    'meta' => $payload,
                ]);
            }
        }
        return response()->json(['ok' => true]);
    }
}