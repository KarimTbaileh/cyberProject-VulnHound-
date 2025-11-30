@extends('layouts.app')

@section('title', 'Scan Results')

@section('content')
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="/" class="btn btn-secondary mb-3">← Back to Dashboard</a>

            @if($scan)
                <h1 class="text-white">📋 Scan Results</h1>
                <p class="text-white">Target: <strong>{{ $scan->target_url }}</strong></p>
                <small class="text-white">Scan ID: {{ $scan->scan_id }}</small>
            @else
                <h1 class="text-white text-danger">❌ Scan Not Found</h1>
                <p class="text-white">The scan you're looking for doesn't exist.</p>
                <a href="/" class="btn btn-primary">Go Back to Dashboard</a>
            @endif
        </div>
    </div>

    @if($scan)
        @if($scan->status === 'running')
            <div class="alert alert-info">
                <strong>⏳ Scan in Progress...</strong> This page will update automatically every 3 seconds.
            </div>
        @elseif($scan->status === 'failed')
            <div class="alert alert-danger">
                <strong>❌ Scan Failed!</strong> {{ $scan->error_message ?? 'An error occurred during the scan.' }}
            </div>
        @elseif($scan->status === 'completed')
            <div class="alert alert-success">
                <strong>✓ Scan Completed!</strong> Results are shown below.
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-2">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Total</h5>
                        <h2 class="text-primary">{{ $scan->total_vulnerabilities ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Critical</h5>
                        <h2 class="text-danger">{{ $scan->critical_count ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>High</h5>
                        <h2 class="text-warning">{{ $scan->high_count ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Medium</h5>
                        <h2 class="text-info">{{ $scan->medium_count ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Low</h5>
                        <h2 class="text-success">{{ $scan->low_count ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vulnerabilities List -->
        <div class="row">
            <div class="col-md-12">
                @if($vulnerabilities && $vulnerabilities->count() > 0)
                    <h3 class="text-white mb-3">Vulnerabilities Found ({{ $vulnerabilities->count() }})</h3>
                    @foreach($vulnerabilities as $vuln)
                        <div class="card mb-3">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="mb-1">{{ $vuln->title }}</h5>
                                        <small class="text-muted">{{ $vuln->vulnerability_type }}</small>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        @if($vuln->severity === 'critical')
                                            <span class="badge bg-danger">CRITICAL</span>
                                        @elseif($vuln->severity === 'high')
                                            <span class="badge bg-warning text-dark">HIGH</span>
                                        @elseif($vuln->severity === 'medium')
                                            <span class="badge bg-info">MEDIUM</span>
                                        @else
                                            <span class="badge bg-success">LOW</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                @if($vuln->description)
                                    <p class="mb-3">
                                        <strong>Description:</strong><br>
                                        {{ $vuln->description }}
                                    </p>
                                @endif

                                @if($vuln->location)
                                    <p class="mb-3">
                                        <strong>Location:</strong><br>
                                        <code class="bg-light p-2 d-block">{{ $vuln->location }}</code>
                                    </p>
                                @endif

                                @if($vuln->payload)
                                    <p class="mb-3">
                                        <strong>Payload:</strong><br>
                                        <code class="bg-light p-2 d-block">{{ $vuln->payload }}</code>
                                    </p>
                                @endif

                                @if($vuln->remediation)
                                    <div class="alert alert-success mb-0">
                                        <strong>How to Fix:</strong><br>
                                        {{ $vuln->remediation }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="card">
                        <div class="card-body text-center">
                            <h5>✓ No Vulnerabilities Found</h5>
                            <p class="mb-0">Great! The website appears to be secure.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Auto-refresh for running scans -->
        @if($scan->status === 'running')
            <script>
                // Refresh page every 3 seconds while scan is running
                setInterval(function() {
                    location.reload();
                }, 3000);
            </script>
        @endif
    @endif

@endsection
