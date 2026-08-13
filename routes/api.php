<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB; // 👈 Added this so your database operations work perfectly!
use App\Http\Controllers\CaseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Authentication Validation Channel
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Case Management Controller Core Handlers
Route::get('/cases', [CaseController::class, 'index']);
Route::post('/cases', [CaseController::class, 'store']);
Route::put('/cases', [CaseController::class, 'update']);
Route::delete('/cases', [CaseController::class, 'destroy']);

// Public Auth Gateways
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Resource Enclaves (Auth Token Required)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    // Document Management Routes
    Route::post('/documents/upload', [DocumentController::class, 'upload']);
    // Accept alternate field names from older frontend versions
    Route::post('/documents/upload-legacy', [DocumentController::class, 'upload']);
});

// Deep Content Extraction/Keyword Query Matcher Engine
Route::get('/cases/search/{keyword}', function($keyword) {
    $results = DB::table('documents')
        ->join('cases', 'documents.case_id', '=', 'cases.id')
        ->where('documents.extracted_text', 'LIKE', '%' . $keyword . '%')
        ->orWhere('cases.id', '=', $keyword)
        ->orWhere('cases.case_number', 'LIKE', '%' . $keyword . '%')
        ->orWhere('cases.court_name', 'LIKE', '%' . $keyword . '%')
        ->orWhere('cases.judge_name', 'LIKE', '%' . $keyword . '%')
        ->orWhere('cases.created_at', 'LIKE', '%' . $keyword . '%')
        ->select('cases.*', 'documents.file_name', 'documents.extracted_text')
        ->get();
        
    return response()->json($results);
});

// Analytics Matrix Processing Hub (ChartJS Pipeline Aggregator)
Route::middleware('auth:sanctum')->get('/dashboard/analytics', function() {
    $totalCases = DB::table('cases')->count();

    $pending = DB::table('cases')->where('status', 'PENDING')->count();
    $approved = DB::table('cases')->where('status', 'APPROVED')->count();
    $rejected = DB::table('cases')->where('status', 'REJECTED')->count();

    $distinctJudges = DB::table('cases')->distinct('judge_name')->count('judge_name');
    $distinctCourts = DB::table('cases')->distinct('court_name')->count('court_name');

    // Build 6-month trend from created_at (front-end expects Jan..Jun)
    $months = [1,2,3,4,5,6];
    $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    $data = [];

    foreach ($months as $m) {
        $count = DB::table('cases')
            ->whereMonth('created_at', $m)
            ->count();
        $data[] = (int)$count;
    }

    return response()->json([
        'total_cases' => $totalCases,
        'pending_cases' => $pending,
        'approved_cases' => $approved,
        'rejected_cases' => $rejected,
        'judges_count' => $distinctJudges,
        'courts_count' => $distinctCourts,
        'trends' => [
            'labels' => $labels,
            'data' => $data,
        ],
    ]);
});

// Broad Structural Map Relational Case Dumper API
Route::get('/cases/all', function() {
    $allCases = DB::table('cases')
        ->leftJoin('documents', 'cases.id', '=', 'documents.case_id')
        ->select('cases.*', 'documents.file_name', 'documents.id as doc_id', 'documents.extracted_text')
        ->get();
    return response()->json($allCases);
});

// Case State Mutator Workflow Pipeline Engine
Route::post('/cases/update-status', function(Request $request) {
    DB::table('cases')
        ->where('id', $request->input('id'))
        ->update(['status' => strtoupper($request->input('status'))]);
        
    return response()->json(['success' => true, 'message' => 'Workflow tracking matrix updated successfully.']);
});

// Filter-Query Specific Field Search Pipeline
Route::get('/cases/search', function(Request $request) {
    $query = DB::table('cases');

    if ($request->filled('case_number')) {
        $query->where('case_number', 'LIKE', '%' . $request->query('case_number') . '%');
    }
    if ($request->filled('judge')) {
        $query->where('judge_name', 'LIKE', '%' . $request->query('judge') . '%');
    }
    if ($request->filled('court')) {
        $query->where('court_name', 'LIKE', '%' . $request->query('court') . '%');
    }
    if ($request->filled('date_from')) {
        $query->where('date', '>=', $request->query('date_from'));
    }
    if ($request->filled('date_to')) {
        $query->where('date', '<=', $request->query('date_to'));
    }

    $results = $query->get();
    return response()->json($results);
});

// Direct Inline Fallback Document Upload API Route Handler
Route::post('/documents/upload-direct', function(Request $request) {
    $request->validate([
        'case_number' => 'required|string',
        'doc_type'    => 'required|string',
        'legal_file'  => 'required|file',
    ]);

    $caseRecord = DB::table('cases')
        ->where('case_number', trim($request->input('case_number')))
        ->first();

    if (!$caseRecord) {
        return response()->json(['success' => false, 'message' => 'Case reference mapping not found.'], 404);
    }

    $uploadedFile = $request->file('legal_file');
    $storedPath = $uploadedFile->store('legal_vault_ingest', 'local');
    $fileName = $uploadedFile->getClientOriginalName();

    $documentId = DB::table('documents')->insertGetId([
        'case_id'        => $caseRecord->id,
        'file_name'      => $fileName,
        'file_path'      => $storedPath, 
        'extracted_text' => "[SYSTEM RECOGNITION QUEUED]: Processing logs for " . $fileName,
        'created_at'     => now(),
        'updated_at'     => now(),
    ]);

    return response()->json([
        'success'     => true,
        'document_id' => "DOC-" . str_pad($documentId, 5, '0', STR_PAD_LEFT),
        'case_number' => $caseRecord->case_number,
        'message'     => 'Binary document stream successfully committed to ingestion matrix registry logs.'
    ]);
});