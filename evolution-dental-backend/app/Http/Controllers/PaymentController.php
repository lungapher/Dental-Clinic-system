<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'method' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'reference' => 'nullable|string',
        ]);

        return DB::transaction(function() use ($invoice, $validated) {
            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'method' => $validated['method'],
                'amount' => $validated['amount'],
                'reference' => $validated['reference'] ?? null,
            ]);
            $invoice->amount_paid += $payment->amount;
            $invoice->balance = max(0, $invoice->total - $invoice->amount_paid);
            $invoice->status = $invoice->amount_paid <= 0 ? 'pending' : ($invoice->balance > 0 ? 'partial' : 'paid');
            $invoice->save();

            return response()->json([
                'invoice' => $invoice->load('payments'),
                'payment' => $payment
            ], 201);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        //
    }
}
