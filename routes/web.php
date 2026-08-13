<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

// 1. Serve Login Page
Route::get('/', function () {
    return view('login');
})->name('login');

// 2. Handle Login Submission (legacy)
Route::post('/login', function (Request $request) {
    // Frontend now logs in via /api/login and stores token in localStorage.
    return back()->withErrors(['auth' => 'Use the API login flow (frontend).']);
});

// 3. Serve Dashboard with Live Analytics Counter Matrices
Route::get('/dashboard', function () {
    $totalCases = DB::table('cases')->count();
    $pending = DB::table('cases')->where('status', 'PENDING')->count();
    $approved = DB::table('cases')->where('status', 'APPROVED')->count();
    
    $distinctJudges = DB::table('cases')->distinct('judge_name')->count('judge_name');
    $distinctCourts = DB::table('cases')->distinct('court_name')->count('court_name');

    // Get all files linked with cases to display in the main data table matrix
    $allCases = DB::table('cases')
        ->leftJoin('documents', 'cases.id', '=', 'documents.case_id')
        ->select('cases.*', 'documents.file_name')
        ->get();

    return view('dashboard', compact('totalCases', 'pending', 'approved', 'distinctJudges', 'distinctCourts', 'allCases'));
})->name('dashboard');
// Serve Case Records Registry Page View
Route::get('/case-records', function() {
    return view('case_records');
});

// Serve Multi-Index Search Engine Page View
Route::get('/case-search', function() {
    return view('case_search');
});

// Serve Document Upload Ingestor Page View
Route::get('/document-upload', function() {
    return view('document_upload');
});