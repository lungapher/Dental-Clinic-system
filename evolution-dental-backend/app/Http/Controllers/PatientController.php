<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();
        $branchId = $request->attributes->get('branch_id', $request->user()->branch_id);
        $query->where('branch_id', $branchId);
        return response()->json($query->latest()->paginate(20));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'first_name' => 'required',
            'last_name' => 'required',
            'gender' => 'nullable',
            'date_of_birth' => 'nullable|date',
            'phone' => 'nullable',
            'email' => 'nullable|email',
            'address' => 'nullable',
            'insurance_provider_id' => 'nullable|exists:insurance_providers,id',
            'insurance_member_no' => 'nullable',
        ]);
        $patient = Patient::create($data);
        return response()->json($patient, 201);
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'first_name' => 'sometimes|required',
            'last_name' => 'sometimes|required',
            'gender' => 'nullable',
            'date_of_birth' => 'nullable|date',
            'phone' => 'nullable',
            'email' => 'nullable|email',
            'address' => 'nullable',
            'insurance_provider_id' => 'nullable|exists:insurance_providers,id',
            'insurance_member_no' => 'nullable',
            'is_active' => 'boolean',
        ]);
        $patient->update($data);
        return response()->json($patient);
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return response()->noContent();
    }
}
