<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LabTestController extends Controller
{
    public function index(Request $request)
    {
        $query = LabTest::query();
        $branchId = $request->attributes->get('branch_id', $request->user()->branch_id);
        $query->where('branch_id', $branchId);
        return response()->json($query->latest()->paginate(20));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'patient_id' => 'required|exists:patients,id',
            'visit_id' => 'nullable|exists:visits,id',
            'test_name' => 'required|string',
            'external_lab_email' => 'nullable|email',
            'external_lab_name' => 'nullable|string',
            'external_lab_phone' => 'nullable|string',
            'expected_at' => 'nullable|date',
        ]);
        $labTest = LabTest::create($validated);

        if (!empty($validated['external_lab_email'])) {
            Mail::raw('A new lab test "'.$labTest->test_name.'" has been requested. Expected at: '.($labTest->expected_at?->toDateTimeString() ?? 'N/A'), function($message) use ($labTest) {
                $message->to($labTest->external_lab_email)
                        ->subject('Lab Test Request - Evolution Dental');
            });
        }

        return response()->json($labTest, 201);
    }

    public function update(Request $request, LabTest $lab_test)
    {
        $lab_test->update($request->only(['status','result_summary']));
        return response()->json($lab_test);
    }
}
