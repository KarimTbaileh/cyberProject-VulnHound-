<?php

namespace App\Http\Controllers;

use App\Models\Scan;
use App\Models\Vulnerability;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ScanController extends Controller
{
    public function index()
    {
        return view('scan-form');
    }

    public function startScan(Request $request)
    {
        try {
            $request->validate(['target_url' => 'required|url']);

            $targetUrl = $request->input('target_url');
            $scanId = now()->format('YmdHis') . '_' . Str::random(5);

            $scan = Scan::create([
                'scan_id' => $scanId,
                'target_url' => $targetUrl,
                'status' => 'running',
            ]);

            $this->runScannerOnKali($scanId, $targetUrl);

            return response()->json([
                'success' => true,
                'scan_id' => $scan->id,
                'message' => 'Scan started successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function runScannerOnKali($scanId, $targetUrl)
    {
        $kaliHost = env('KALI_HOST', '192.168.100.51');
        $kaliUser = env('KALI_USER', 'root');
        $kaliPort = env('KALI_PORT', 22);
        $kaliKeyPath = env('KALI_KEY_PATH', 'C:\\Users\\Hp\\.ssh\\webguard_id_rsa');
        $kaliScriptsPath = env('KALI_SCRIPTS_PATH', '/root/webguard/scripts');
        $kaliResultsPath = env('KALI_RESULTS_PATH', '/root/results');

        $outputDir = "{$kaliResultsPath}/{$scanId}";
        $sshCmd = "ssh -i \"{$kaliKeyPath}\" -p {$kaliPort} {$kaliUser}@{$kaliHost} \"python3 {$kaliScriptsPath}/scanner.py '{$targetUrl}' '{$outputDir}' > /dev/null 2>&1 &\"";

        exec($sshCmd);
    }

    public function checkAndImportResults(Scan $scan)
    {

        $possiblePaths = [
            storage_path("app/scans/{$scan->scan_id}/results.json"),
            base_path("storage/app/scans/{$scan->scan_id}/results.json"),
            "C:\\vulnhound\\storage\\app\\scans\\{$scan->scan_id}\\results.json",
            env('LOCAL_RESULTS_PATH') . "\\{$scan->scan_id}\\results.json"
        ];

        $localFile = null;
        foreach ($possiblePaths as $path) {
            if (file_exists($path)) {
                $localFile = $path;
                break;
            }
        }


        if ($localFile && file_exists($localFile)) {
            $content = file_get_contents($localFile);

            if (!empty($content)) {
                $this->importResults($scan, $localFile);
                $scan->status = 'completed';
                $scan->save();
            }
        }
    }

    private function importResults(Scan $scan, $resultsFile)
    {
        $results = json_decode(file_get_contents($resultsFile), true);

        if (!$results || !isset($results['vulnerabilities'])) {
            return;
        }

        $critical = $high = $medium = $low = 0;

        foreach ($results['vulnerabilities'] as $v) {
            Vulnerability::create([
                'scan_id' => $scan->id,
                'vulnerability_type' => $v['vulnerability_type'] ?? 'Unknown',
                'severity' => $v['severity'] ?? 'info',
                'title' => $v['title'] ?? 'Unknown',
                'description' => $v['description'] ?? null,
                'location' => $v['location'] ?? null,
                'payload' => $v['payload'] ?? null,
                'remediation' => $v['remediation'] ?? null,
            ]);

            switch ($v['severity'] ?? 'info') {
                case 'critical': $critical++; break;
                case 'high': $high++; break;
                case 'medium': $medium++; break;
                case 'low': $low++; break;
            }
        }

        $scan->update([
            'total_vulnerabilities' => count($results['vulnerabilities']),
            'critical_count' => $critical,
            'high_count' => $high,
            'medium_count' => $medium,
            'low_count' => $low,
        ]);
    }

    public function getStatus($scanId)
    {
        try {
            $scan = Scan::where('scan_id', $scanId)->firstOrFail();

            if ($scan->status === 'running') {
                $this->checkAndImportResults($scan);
            }

            return response()->json([
                'scan_id' => $scanId,
                'status' => $scan->status,
                'total_vulnerabilities' => $scan->total_vulnerabilities,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function showResults($scanId)
    {
        try {
            $scan = Scan::where('scan_id', $scanId)->firstOrFail();
            $vulnerabilities = $scan->vulnerabilities()->get();

            return view('results', compact('scan', 'vulnerabilities'));
        } catch (\Exception $e) {
            return view('results', [
                'scan' => null,
                'vulnerabilities' => [],
                'error' => 'Scan not found',
            ]);
        }
    }

    public function pollStatus($scanId)
    {
        try {
            $scan = Scan::where('scan_id', $scanId)->firstOrFail();


            if ($scan->status === 'running') {
                $this->checkAndImportResults($scan);
                $scan->refresh();
            }

            return response()->json([
                'scan_id' => $scanId,
                'status' => $scan->status,
                'total_vulnerabilities' => $scan->total_vulnerabilities,
                'critical_count' => $scan->critical_count,
                'high_count' => $scan->high_count,
                'medium_count' => $scan->medium_count,
                'low_count' => $scan->low_count,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
