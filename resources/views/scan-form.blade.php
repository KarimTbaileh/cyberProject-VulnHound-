@extends('layouts.app')

@section('title', 'Start Scan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>🔍 Start New Vulnerability Scan</h5>
                </div>
                <div class="card-body">
                    <form id="scanForm">
                        @csrf
                        <div class="mb-3">
                            <label for="target_url" class="form-label">Target URL</label>
                            <input type="url" class="form-control" id="target_url" name="target_url"
                                   placeholder="https://example.com" required>
                            <small class="text-muted">Enter the website URL to scan (e.g., http://testphp.vulnweb.com)</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <span id="btnText">Start Scan</span>
                            <span id="btnSpinner" class="spinner-border spinner-border-sm ms-2" style="display:none;"></span>
                        </button>
                    </form>

                    <div id="successMessage" class="alert alert-success mt-3" style="display:none;">
                        <strong>Success!</strong> Scan started. Redirecting to results...
                    </div>

                    <div id="errorMessage" class="alert alert-danger mt-3" style="display:none;">
                        <strong>Error!</strong> <span id="errorText"></span>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5>What VulnHound Scans For</h5>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>✓ SQL Injection Vulnerabilities</li>
                        <li>✓ Cross-Site Scripting (XSS)</li>
                        <li>✓ Open Directories</li>
                        <li>✓ Security Misconfigurations</li>
                        <li>✓ Missing Security Headers</li>
                    </ul>
                </div>
            </div>

            <div class="alert alert-info mt-4">
                <strong>Note:</strong> Only scan websites you own or have permission to test. Unauthorized scanning may be illegal.
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.getElementById('scanForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const targetUrl = document.getElementById('target_url').value;
            const submitBtn = document.querySelector('button[type="submit"]');
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');

            try {
                // Show loading state
                submitBtn.disabled = true;
                btnText.textContent = 'Starting Scan...';
                btnSpinner.style.display = 'inline-block';

                // Start scan
                const response = await fetch('/scans/start', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ target_url: targetUrl })
                });

                const data = await response.json();

                if (data.success) {
                    const scanId = data.scan_id;

                    // Show success message
                    document.getElementById('successMessage').style.display = 'block';

                    // Redirect to results after 2 seconds
                    setTimeout(() => {
                        window.location.href = `/scans/${scanId}/results`;
                    }, 2000);

                    // Start polling
                    pollScanStatus(scanId);
                } else {
                    document.getElementById('errorText').textContent = data.message;
                    document.getElementById('errorMessage').style.display = 'block';
                    submitBtn.disabled = false;
                    btnText.textContent = 'Start Scan';
                    btnSpinner.style.display = 'none';
                }
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('errorText').textContent = 'An error occurred. Please try again.';
                document.getElementById('errorMessage').style.display = 'block';
                submitBtn.disabled = false;
                btnText.textContent = 'Start Scan';
                btnSpinner.style.display = 'none';
            }
        });

        function pollScanStatus(scanId) {
            const pollInterval = setInterval(async () => {
                try {
                    const response = await fetch(`/scans/${scanId}/poll`);
                    const data = await response.json();

                    if (data.status === 'completed') {
                        clearInterval(pollInterval);
                        // Reload page to show results
                        location.reload();
                    }
                } catch (error) {
                    console.error('Poll error:', error);
                }
            }, 3000); // Check every 3 seconds
        }
    </script>

@endsection
