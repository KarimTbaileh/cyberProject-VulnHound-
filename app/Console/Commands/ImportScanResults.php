<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Scan;
use App\Models\Vulnerability;
use Illuminate\Support\Facades\Storage;

class ImportScanResults extends Command
{
    protected $signature = 'scan:import-results';
    protected $description = 'Import results.json files for running scans from shared folder into DB';

    public function handle()
    {
        $this->info("Starting import scan results...");

        // المسار المحلي حيث تُنسخ نتائج الكالي عبر shared folder
        $baseLocal = 'C:\\vulnhound\\storage\\app\\scans'; // أو "C:\\vulnhound\\storage\\app\\scans"

        // تأكد أن المجلد موجود
        if (!is_dir($baseLocal)) {
            $this->warn("Local scans path not found: {$baseLocal}");
            return 0;
        }

        // جلب كل الفحوصات التي حالتها running
        $runningScans = Scan::where('status', 'running')->get();

        foreach ($runningScans as $scan) {
            $scanId = $scan->scan_id;
            $resultsPath = $baseLocal . DIRECTORY_SEPARATOR . $scanId . DIRECTORY_SEPARATOR . 'results.json';

            if (file_exists($resultsPath)) {
                $this->info("Found results for scan {$scanId} at {$resultsPath}. Importing...");
                $content = file_get_contents($resultsPath);
                $data = json_decode($content, true);

                if (!$data || !isset($data['vulnerabilities'])) {
                    $this->warn("Invalid results.json for {$scanId}");
                    continue;
                }

                // استيراد الثغرات
                $critical = $high = $medium = $low = 0;
                foreach ($data['vulnerabilities'] as $v) {
                    Vulnerability::create([
                        'scan_id' => $scan->id,
                        'vulnerability_type' => $v['vulnerability_type'] ?? ($v['vulnerabilityType'] ?? 'Unknown'),
                        'severity' => $v['severity'] ?? 'info',
                        'title' => $v['title'] ?? 'Unknown',
                        'description' => $v['description'] ?? null,
                        'location' => $v['location'] ?? null,
                        'payload' => $v['payload'] ?? null,
                        'remediation' => $v['remediation'] ?? null,
                    ]);

                    switch (($v['severity'] ?? 'info')) {
                        case 'critical': $critical++; break;
                        case 'high': $high++; break;
                        case 'medium': $medium++; break;
                        case 'low': $low++; break;
                    }
                }

                // تحديث سجل الفحص
                $scan->update([
                    'total_vulnerabilities' => count($data['vulnerabilities']),
                    'critical_count' => $critical,
                    'high_count' => $high,
                    'medium_count' => $medium,
                    'low_count' => $low,
                    'status' => 'completed',
                ]);

                $this->info("Import finished for {$scanId}. Marked completed.");
            } else {
                $this->info("No results file yet for {$scanId}.");
            }
        }

        $this->info("Import command finished.");
        return 0;
    }
}
