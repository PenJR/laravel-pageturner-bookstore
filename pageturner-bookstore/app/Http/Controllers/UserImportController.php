<?php

namespace App\Http\Controllers;

use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class UserImportController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();

        // Count total rows (approximate, excluding header)
        $rows = Excel::toCollection(null, $file)->first();
        $totalRows = $rows ? $rows->count() - 1 : 0;

        // Create import log
        $logId = DB::table('import_logs')->insertGetId([
            'user_id' => Auth::id(),
            'file_name' => $fileName,
            'total_rows' => $totalRows,
            'status' => 'processing',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Queue the import
        Excel::queueImport(new UsersImport($logId), $file);

        return response()->json([
            'message' => 'User import queued successfully',
            'log_id' => $logId
        ]);
    }
}
