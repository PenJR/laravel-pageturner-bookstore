<?php

namespace App\Http\Controllers;

use App\Exports\UserPersonalDataExport;
use App\Exports\UsersExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class UserExportController extends Controller
{
    public function adminExport(Request $request)
    {
        $request->validate([
            'format' => 'required|in:xlsx,csv,pdf',
            'columns' => 'required|array|min:1',
            'columns.*' => 'string',
            'role' => 'nullable|in:customer,admin',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
            'redact_pii' => 'nullable|boolean',
        ]);

        $filters = $request->only(['role', 'date_from', 'date_to']);
        $columns = $request->input('columns');
        $redactPII = $request->boolean('redact_pii', false);
        $format = $request->input('format');

        $fileName = 'users_export_' . now()->format('Y_m_d_H_i_s') . '.' . $format;

        return Excel::download(new UsersExport($filters, $columns, $redactPII), $fileName, $this->getWriterType($format));
    }

    public function personalDataExport(Request $request)
    {
        $userId = auth()->id();

        $fileName = 'my_personal_data_' . now()->format('Y_m_d_H_i_s') . '.xlsx';

        return Excel::download(new UserPersonalDataExport($userId), $fileName);
    }

    private function getWriterType($format)
    {
        switch ($format) {
            case 'xlsx':
                return \Maatwebsite\Excel\Excel::XLSX;
            case 'csv':
                return \Maatwebsite\Excel\Excel::CSV;
            case 'pdf':
                return \Maatwebsite\Excel\Excel::DOMPDF;
            default:
                return \Maatwebsite\Excel\Excel::XLSX;
        }
    }
}
