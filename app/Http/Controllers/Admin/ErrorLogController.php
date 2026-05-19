<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ErrorLogController extends Controller
{
    protected string $logPath;

    public function __construct()
    {
        $this->logPath = storage_path('logs/laravel.log');
    }

    /**
     * Show the error log page.
     */
    public function index(Request $request)
    {
        $logContent = null;
        $logSize    = null;
        $logLines   = 0;
        $exists     = file_exists($this->logPath);

        if ($exists) {
            $logSize  = $this->formatBytes(filesize($this->logPath));
            $raw      = file_get_contents($this->logPath);

            // Show last 500 lines to avoid memory issues on huge files
            $lines     = explode("\n", $raw);
            $logLines  = count($lines);
            $preview   = array_slice($lines, -500);
            $logContent = implode("\n", $preview);
        }

        return view('admin.error-log.index', compact('logContent', 'logSize', 'logLines', 'exists'));
    }

    /**
     * Clear (truncate) the error log.
     */
    public function clear(Request $request)
    {
        if (file_exists($this->logPath)) {
            file_put_contents($this->logPath, '');
        }

        return redirect()->route('admin.error-log.index')
            ->with('success', 'Error log has been cleared successfully.');
    }

    /**
     * Download the raw error log file.
     */
    public function download()
    {
        if (!file_exists($this->logPath)) {
            return redirect()->route('admin.error-log.index')
                ->with('error', 'Log file does not exist.');
        }

        return response()->download($this->logPath, 'laravel-' . now()->format('Y-m-d') . '.log');
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }
}
