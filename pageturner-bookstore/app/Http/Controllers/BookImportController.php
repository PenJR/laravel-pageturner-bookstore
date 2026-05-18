<?php

namespace App\Http\Controllers;

use App\Imports\BooksImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class BookImportController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
            'duplicate_mode' => 'nullable|in:update,skip',
        ]);

        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();

        // Create import log
        $logId = DB::table('import_logs')->insertGetId([
            'user_id' => Auth::id(),
            'file_name' => $fileName,
            'total_rows' => 0,
            'status' => 'processing',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $duplicateMode = $request->input('duplicate_mode', 'update');

        // Queue the import
        Excel::queueImport(new BooksImport($logId, $duplicateMode), $file);

        if (!$request->expectsJson()) {
            return redirect()
                ->back()
                ->with('success', 'Book import queued successfully. Log ID: ' . $logId);
        }

        return response()->json([
            'message' => 'Import queued successfully',
            'log_id' => $logId
        ]);
    }

    public function template()
    {
        $headers = ['isbn', 'title', 'author', 'price', 'stock', 'category_id', 'description'];
        $sample = ['9780140449136', 'The Odyssey', 'Homer', '14.99', '25', '1', 'Epic poem; sample description text.'];
        $content = implode(',', $headers) . "\n" . implode(',', $sample) . "\n";

        return response($content, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="books_import_template.csv"',
        ]);
    }
}
