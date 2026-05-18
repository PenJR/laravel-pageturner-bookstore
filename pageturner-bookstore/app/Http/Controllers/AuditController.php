<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OwenIt\Auditing\Models\Audit;
use Maatwebsite\Excel\Facades\Excel;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = Audit::with('user');

        // Filters
        if ($request->filled('auditable_type')) {
            $query->where('auditable_type', $request->auditable_type);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }

        $audits = $query->orderBy('created_at', 'desc')->paginate(50);

        return view('admin.audits.index', compact('audits'));
    }

    public function show($id)
    {
        $audit = Audit::with('user')->findOrFail($id);

        $oldValues = $audit->old_values ?? [];
        $newValues = $audit->new_values ?? [];

        $changes = [];
        foreach ($newValues as $key => $newValue) {
            $oldValue = $oldValues[$key] ?? null;
            if ($oldValue !== $newValue) {
                $changes[$key] = [
                    'old' => $oldValue,
                    'new' => $newValue,
                ];
            }
        }

        return view('admin.audits.show', compact('audit', 'changes'));
    }

    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:csv,xlsx,pdf',
        ]);

        $query = Audit::with('user');

        // Apply same filters as index
        if ($request->filled('auditable_type')) {
            $query->where('auditable_type', $request->auditable_type);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }

        $audits = $query->orderBy('created_at', 'desc')->get();

        $fileName = 'audit_logs_' . now()->format('Y_m_d_H_i_s') . '.' . $request->format;

        return Excel::download(new class($audits) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings {
            private $audits;
            public function __construct($audits) { $this->audits = $audits; }
            public function collection() {
                return $this->audits->map(function ($audit) {
                    return [
                        'ID' => $audit->id,
                        'Model' => $audit->auditable_type,
                        'Model ID' => $audit->auditable_id,
                        'Event' => $audit->event,
                        'User' => $audit->user->name ?? 'System',
                        'IP Address' => $audit->ip_address,
                        'User Agent' => $audit->user_agent,
                        'Old Values' => json_encode($audit->old_values),
                        'New Values' => json_encode($audit->new_values),
                        'Created At' => $audit->created_at->format('Y-m-d H:i:s'),
                    ];
                });
            }
            public function headings(): array {
                return ['ID', 'Model', 'Model ID', 'Event', 'User', 'IP Address', 'User Agent', 'Old Values', 'New Values', 'Created At'];
            }
        }, $fileName, $this->getWriterType($request->format));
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
