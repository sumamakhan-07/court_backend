<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'case_number' => 'required|string',
            'doc_type' => 'nullable|string',
            'legal_file' => 'required|file|mimes:pdf,doc,docx,txt|max:20480',
        ]);

        // Map frontend "case_number" to DB case_id
        $caseRecord = DB::table('cases')
            ->where('case_number', trim($request->input('case_number')))
            ->first();

        if (!$caseRecord) {
            return response()->json(['success' => false, 'message' => 'Case reference mapping not found.'], 404);
        }

        if ($request->hasFile('legal_file')) {
            $file = $request->file('legal_file');
            
            $filePath = $file->store('documents', 'public');
            $fileName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();

            // --- TEXT EXTRACTION ENGINE ---
            $extractedText = null;
            $fullPath = storage_path('app/public/' . $filePath);

            if ($extension === 'txt') {
                // Easy mode: Just read the plain text file
                $extractedText = file_get_contents($fullPath);
            } elseif ($extension === 'docx') {
                // Word docx files are actually zipped XML files. Let's read the text XML!
                $extractedText = $this->readDocx($fullPath);
            } else {
                $extractedText = "[OCR/Parsing pending for non-text format: ." . $extension . "]";
            }
            // ------------------------------

            // Insert file data AND the extracted text into the database
            $documentId = DB::table('documents')->insertGetId([
'case_id' => $caseRecord->id,
                'file_name' => $fileName,
                'file_path' => $filePath,
                'extracted_text' => $extractedText, 
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document uploaded and parsed successfully!',
                'document_id' => $documentId,
                'case_number' => $caseRecord->case_number,
                'file_name' => $fileName,
                'preview_text' => $extractedText ? substr($extractedText, 0, 150) . '...' : null

            ], 201);
        }

        return response()->json(['message' => 'File not found'], 400);
    }

    // Helper function to extract plain text from a .docx file structure
    private function readDocx($filename) {
        $striped_content = '';
        $content = '';

        if(!$filename || !file_exists($filename)) return null;

        $zip = new \ZipArchive();
        if ($zip->open($filename) === true) {
            if (($index = $zip->locateName('word/document.xml')) !== false) {
                $data = $zip->getFromIndex($index);
                $zip->close();
                
                // Strip XML tags to leave only raw text strings
                $striped_content = strip_tags($data);
                $content = $striped_content;
            }
        }
        return $content;
    }
}