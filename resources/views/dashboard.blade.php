@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="text-white mb-4">📊 Dashboard</h1>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Total Scans</h5>
                    <h2 class="text-primary">{{ $totalScans }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Completed</h5>
                    <h2 class="text-success">{{ $completedScans }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Failed</h5>
                    <h2 class="text-danger">{{ $failedScans }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <a href="/scans" class="btn btn-primary w-100">
                        Start New Scan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Scans</h5>
                </div>
                <div class="card-body">
                    @if($scans->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>Target URL</th>
                                    <th>Status</th>
                                    <th>Vulnerabilities</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($scans as $scan)
                                    <tr>
                                        <td>{{ Str::limit($scan->target_url, 50) }}</td>
                                        <td>
                                            @if($scan->status === 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($scan->status === 'running')
                                                <span class="badge bg-info">Running</span>
                                            @elseif($scan->status === 'failed')
                                                <span class="badge bg-danger">Failed</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $scan->total_vulnerabilities ?? 0 }}</span>
                                        </td>
                                        <td>{{ $scan->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <a href="/scans/{{ $scan->scan_id }}/results" class="btn btn-sm btn-primary">
                                                View Results
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>


                        <div class="d-flex justify-content-center mt-4">
                            {{ $scans->links() }}
                        </div>
                    @else
                        <div class="alert alert-info">
                            <p class="mb-0">No scans yet. <a href="/scans" class="alert-link">Start your first scan</a></p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>


@endsection




