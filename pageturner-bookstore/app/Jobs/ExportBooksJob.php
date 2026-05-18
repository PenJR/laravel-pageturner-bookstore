<?php

namespace App\Jobs;

use App\Exports\BooksExport;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ExportBooksJob implements ShouldQueue
{
    use Queueable;

    protected $filters;
    protected $columns;
    protected $format;
    protected $logId;
    protected $fileName;

    /**
     * Create a new job instance.
     */
    public function __construct($filters, $columns, $format, $logId, $fileName)
    {
        $this->filters = $filters;
        $this->columns = $columns;
        $this->format = $format;
        $this->logId = $logId;
        $this->fileName = $fileName;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $filePath = 'exports/' . $this->fileName;

            Excel::store(new BooksExport($this->filters, $this->columns), $filePath, 'public', $this->getWriterType());

            DB::table('export_logs')->where('id', $this->logId)->update([
                'status' => 'completed',
                'file_path' => $filePath,
                'updated_at' => now(),
            ]);

        } catch (\Exception $e) {
            DB::table('export_logs')->where('id', $this->logId)->update([
                'status' => 'failed',
                'updated_at' => now(),
            ]);
            throw $e;
        }
    }

    private function getWriterType()
    {
        switch ($this->format) {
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
