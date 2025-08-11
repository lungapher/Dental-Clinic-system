<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function daily(Request $request)
    {
        $date = $request->query('date', now()->toDateString());
        $branchId = $request->user()->hasAnyRole(['super-admin','admin']) ? $request->query('branch_id') : $request->user()->branch_id;

        $query = Invoice::query()->whereDate('created_at', $date);
        if ($branchId) { $query->where('branch_id', $branchId); }

        $summary = [
            'invoices' => (clone $query)->count(),
            'subtotal' => (clone $query)->sum('subtotal'),
            'discount' => (clone $query)->sum('discount'),
            'total' => (clone $query)->sum('total'),
            'amount_paid' => (clone $query)->sum('amount_paid'),
            'balance' => (clone $query)->sum('balance'),
        ];

        return response()->json($summary);
    }
}