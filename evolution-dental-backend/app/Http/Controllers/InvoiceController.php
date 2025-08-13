<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\Procedure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::query()->with('items');
        if ($request->user()->cannot('view reports')) {
            $branchId = $request->attributes->get('branch_id', $request->user()->branch_id);
            $query->where('branch_id', $branchId);
        }
        return response()->json($query->latest()->paginate(20));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'patient_id' => 'required|exists:patients,id',
            'items' => 'required|array|min:1',
            'items.*.procedure_id' => 'nullable|exists:procedures,id',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0'
        ]);

        return DB::transaction(function() use ($validated) {
            $invoice = new Invoice();
            $invoice->invoice_no = 'INV-'.date('Ymd').'-'.Str::upper(Str::random(5));
            $invoice->branch_id = $validated['branch_id'];
            $invoice->patient_id = $validated['patient_id'];
            $invoice->currency = 'KES';
            $invoice->subtotal = collect($validated['items'])->sum(fn($i)=> $i['quantity']*$i['unit_price']);
            $invoice->discount = $validated['discount'] ?? 0;
            $invoice->total = max(0, $invoice->subtotal - $invoice->discount);
            $invoice->amount_paid = 0;
            $invoice->balance = $invoice->total;
            $invoice->status = 'pending';
            $invoice->save();

            foreach ($validated['items'] as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'procedure_id' => $item['procedure_id'] ?? null,
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            return response()->json($invoice->load('items'), 201);
        });
    }

    public function show(Invoice $invoice)
    {
        return response()->json($invoice->load('items','payments'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'discount' => 'nullable|numeric|min:0',
        ]);
        $invoice->discount = $validated['discount'] ?? $invoice->discount;
        $invoice->subtotal = $invoice->items()->sum('line_total');
        $invoice->total = max(0, $invoice->subtotal - $invoice->discount);
        $invoice->balance = max(0, $invoice->total - $invoice->amount_paid);
        $invoice->status = $invoice->amount_paid <= 0 ? 'pending' : ($invoice->balance > 0 ? 'partial' : 'paid');
        $invoice->save();
        return response()->json($invoice->refresh()->load('items','payments'));
    }
}
