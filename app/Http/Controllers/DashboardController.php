<?php

namespace App\Http\Controllers;

use App\Models\Scan;

class DashboardController extends Controller
{
    public function index()
    {
        $scans = Scan::latest()->paginate(10);
        $totalScans = Scan::count();
        $completedScans = Scan::where('status', 'completed')->count();
        $failedScans = Scan::where('status', 'failed')->count();

        return view('dashboard', [
            'scans' => $scans,
            'totalScans' => $totalScans,
            'completedScans' => $completedScans,
            'failedScans' => $failedScans,
        ]);
    }


}
