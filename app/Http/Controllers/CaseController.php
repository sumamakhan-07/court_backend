<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CaseController extends Controller
{
    // Fetch all cases from the database
    public function index()
    {
        $cases = DB::table('cases')->get();
        return response()->json($cases, 200);
    }

    // Insert a new case into the database
    public function store(Request $request)
    {
        $request->validate([
            'case_number' => 'required|unique:cases,case_number',
        ]);

        $caseId = DB::table('cases')->insertGetId([
            'case_number' => $request->case_number,
            'court_name' => $request->court_name,
            'judge_name' => $request->judge_name,
            'status' => strtoupper($request->status ?? 'PENDING'),
            'case_type' => $request->case_type ?? 'Civil',
            'filing_date' => $request->filing_date ?? now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Case created successfully!',
            'case_id' => $caseId,
        ], 201);
    }

    // Update an existing case
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:cases,id',
            'case_number' => 'sometimes|unique:cases,case_number,' . $request->input('id') . ',id',
            'court_name' => 'nullable|string',
            'judge_name' => 'nullable|string',
            'status' => 'nullable|string',
            'case_type' => 'nullable|string',
            'filing_date' => 'nullable|date',
        ]);

        $id = (int) $request->input('id');

        $updateData = [
            'court_name' => $request->input('court_name'),
            'judge_name' => $request->input('judge_name'),
            'status' => $request->filled('status') ? strtoupper($request->input('status')) : null,
            'case_type' => $request->input('case_type'),
            'filing_date' => $request->input('filing_date'),
            'updated_at' => now(),
        ];

        // Remove nulls for fields not provided
        $updateData = array_filter($updateData, static function ($v) {
            return !is_null($v);
        });

        if ($request->filled('case_number')) {
            $updateData['case_number'] = $request->input('case_number');
        }

        DB::table('cases')->where('id', $id)->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Case updated successfully.',
        ]);
    }

    // Delete an existing case
    public function destroy(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:cases,id',
        ]);

        DB::table('cases')->where('id', $request->input('id'))->delete();

        return response()->json([
            'success' => true,
            'message' => 'Case deleted successfully.',
        ]);
    }
}

