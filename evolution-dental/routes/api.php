<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Patient;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;

Route::middleware(['auth:sanctum','scope.branch'])->group(function () {
	Route::get('/branches', function(Request $request) {
		return Branch::query()->orderBy('name')->get();
	});

	Route::post('/patients', function(Request $request) {
		$branchId = $request->attributes->get('current_branch_id') ?? $request->user()->default_branch_id;
		$data = $request->validate([
			'first_name' => 'required',
			'last_name' => 'required',
			'phone' => 'nullable',
			'email' => 'nullable|email',
			'gender' => 'nullable',
			'date_of_birth' => 'nullable|date',
			'address' => 'nullable',
			'insurance_id' => 'nullable|exists:insurances,id',
			'insurance_member_no' => 'nullable',
			'insurance_scheme' => 'nullable',
		]);
		$data['branch_id'] = $branchId;
		return Patient::create($data);
	});

	Route::post('/invoices', function(Request $request) {
		$branchId = $request->attributes->get('current_branch_id') ?? $request->user()->default_branch_id;
		$payload = $request->validate([
			'patient_id' => 'required|exists:patients,id',
			'items' => 'required|array|min:1',
			'items.*.description' => 'required|string',
			'items.*.quantity' => 'required|integer|min:1',
			'items.*.unit_price' => 'required|numeric|min:0',
			'items.*.discount' => 'nullable|numeric|min:0',
		]);
		$number = 'INV-'.now()->format('YmdHis');
		$subtotal = 0; $discount = 0; $total = 0;
		foreach ($payload['items'] as $it) {
			$lineSubtotal = (int)$it['quantity'] * (float)$it['unit_price'];
			$lineDiscount = (float)($it['discount'] ?? 0);
			$lineTotal = $lineSubtotal - $lineDiscount;
			$subtotal += $lineSubtotal; $discount += $lineDiscount; $total += $lineTotal;
		}
		$invoice = Invoice::create([
			'number' => $number,
			'branch_id' => $branchId,
			'patient_id' => $payload['patient_id'],
			'subtotal' => $subtotal,
			'discount' => $discount,
			'total' => $total,
			'amount_paid' => 0,
			'balance' => $total,
			'status' => 'unpaid',
			'currency' => 'KES',
		]);
		foreach ($payload['items'] as $it) {
			InvoiceItem::create([
				'invoice_id' => $invoice->id,
				'description' => $it['description'],
				'quantity' => (int)$it['quantity'],
				'unit_price' => (float)$it['unit_price'],
				'discount' => (float)($it['discount'] ?? 0),
				'total' => (int)$it['quantity'] * (float)$it['unit_price'] - (float)($it['discount'] ?? 0),
			]);
		}
		return $invoice->load('items');
	});

	Route::post('/invoices/{invoice}/payments', function(Request $request, Invoice $invoice) {
		$data = $request->validate([
			'amount' => 'required|numeric|min:0.01',
			'method' => 'required|in:cash,mpesa,insurance',
			'reference' => 'nullable|string',
			'meta' => 'nullable|array',
		]);
		$payment = Payment::create([
			'invoice_id' => $invoice->id,
			'amount' => (float)$data['amount'],
			'method' => $data['method'],
			'reference' => $data['reference'] ?? null,
			'currency' => 'KES',
			'meta' => $data['meta'] ?? null,
		]);
		$invoice->amount_paid += (float)$data['amount'];
		$invoice->balance = max(0, $invoice->total - $invoice->amount_paid);
		$invoice->status = $invoice->balance <= 0 ? 'paid' : 'partial';
		$invoice->save();
		return $payment;
	});
});

