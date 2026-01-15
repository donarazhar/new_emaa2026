@extends('layouts.app')

@section('title', 'Backup Management - E-MAA V.3.0')

@section('page-title', 'Backup Management')

@section('content')
<style>
    .stats-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        gap: 15px;
        transition: transform 0.3s;
    }

    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .stats-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }

    .stats-content h3 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        color: #333;
    }

    .stats-content p {
        margin: 0;
        color: #666;
        font-size: 0.9rem;
    }

    .action-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }

    .action-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .action-header h5 {
        margin: 0;
        color: #333;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .btn-group-custom {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-create {
        background: linear-gradient(135deg, #00b060, #00c96f);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
    }

    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 176, 96, 0.3);
    }

    .btn-create:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .btn-clean {
        background: linear-gradient(135deg, #FECE00, #ffd633);
        color: #333;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
    }

    .btn-clean:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(254, 206, 0, 0.3);
    }

    .btn-monitor {
        background: linear-gradient(135deg, #0dcaf0, #0bb5d6);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
    }

    .btn-monitor:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(13, 202, 240, 0.3);
    }

    .backup-type-selector {
        margin-top: 15px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .radio-group {
        display: flex;
        gap: 15px;
    }

    .radio-option {
        flex: 1;
    }

    .radio-option input[type="radio"] {
        display: none;
    }

    .radio-label {
        display: block;
        padding: 12px;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        cursor: pointer;
        text-align: center;
        transition: all 0.3s;
        background: white;
    }

    .radio-option input[type="radio"]:checked+.radio-label {
        border-color: #0053C5;
        background: #e7f3ff;
        color: #0053C5;
        font-weight: 600;
    }

    .radio-label:hover {
        border-color: #0053C5;
    }

    .backup-table {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .backup-table table {
        margin: 0;
    }

    .backup-table th {
        background: #f8f9fa;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        color: #666;
        padding: 15px 12px;
        border: none;
    }

    .backup-table td {
        padding: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    .backup-table tr:hover {
        background: #f8f9fa;
    }

    .file-name {
        font-family: monospace;
        font-size: 0.9rem;
        color: #333;
        word-break: break-all;
    }

    .file-size {
        font-weight: 600;
        color: #0053C5;
    }

    .file-date {
        color: #666;
        font-size: 0.9rem;
    }

    .btn-action-sm {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-download {
        background: #0dcaf0;
        color: white;
    }

    .btn-download:hover {
        background: #0bb5d6;
        transform: scale(1.05);
    }

    .btn-delete {
        background: #dc3545;
        color: white;
    }

    .btn-delete:hover {
        background: #c82333;
        transform: scale(1.05);
    }

    .empty-state {
        text-align: center;
        padding: 50px 20px;
    }

    .empty-state i {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    .empty-state h4 {
        color: #666;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #999;
    }

    .alert-info-custom {
        background: linear-gradient(135deg, #e7f3ff, #cfe8ff);
        border-left: 4px solid #0053C5;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        display: flex;
        align-items: start;
        gap: 15px;
    }

    .alert-info-custom i {
        font-size: 1.5rem;
        color: #0053C5;
    }

    .alert-content {
        flex: 1;
    }

    .alert-title {
        font-weight: 600;
        color: #0053C5;
        margin-bottom: 5px;
    }

    .alert-text {
        color: #333;
        font-size: 0.9rem;
    }

    .loading-spinner {
        display: none;
        margin-left: 10px;
    }

    .loading-spinner.active {
        display: inline-block;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .spinner {
        animation: spin 1s linear infinite;
    }
</style>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #0053C5 0%, #0066FF 100%);">
                <i class="fas fa-archive"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $stats['count'] }}</h3>
                <p>Total Backups</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #00b060 0%, #00c96f 100%);">
                <i class="fas fa-hdd"></i>
            </div>
            <div class="stats-content">
                <h3>{{ $stats['total_size'] }}</h3>
                <p>Total Size</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #FECE00 0%, #ffd633 100%);">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stats-content">
                <h3 style="font-size: 1.2rem;">{{ $stats['newest'] }}</h3>
                <p>Last Backup</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stats-content">
                <h3 style="font-size: 1.2rem;">{{ $stats['oldest'] }}</h3>
                <p>Oldest Backup</p>
            </div>
        </div>
    </div>
</div>

<!-- Info Alert -->
<div class="alert-info-custom">
    <i class="fas fa-info-circle"></i>
    <div class="alert-content">
        <div class="alert-title">Backup Information</div>
        <div class="alert-text">
            Backups are stored in: <code>{{ $backupPath }}</code><br>
            Regular backups help protect your data. Recommended: Create weekly backups and keep at least 4 recent copies.
        </div>
    </div>
</div>

<!-- Create Backup Card -->
<div class="action-card">
    <div class="action-header">
        <h5>
            <i class="fas fa-plus-circle me-2"></i>
            Create New Backup
        </h5>
    </div>

    <form action="{{ route('pengaturan.backup.run') }}" method="POST" id="backupForm">
        @csrf
        <div class="backup-type-selector">
            <label class="form-label fw-bold">Select Backup Type:</label>
            <div class="radio-group">
                <div class="radio-option">
                    <input type="radio" name="type" value="full" id="type-full" checked>
                    <label for="type-full" class="radio-label">
                        <i class="fas fa-database fa-2x mb-2"></i>
                        <div><strong>Full Backup</strong></div>
                        <small>Database + Files</small>
                    </label>
                </div>
                <div class="radio-option">
                    <input type="radio" name="type" value="only-db" id="type-db">
                    <label for="type-db" class="radio-label">
                        <i class="fas fa-table fa-2x mb-2"></i>
                        <div><strong>Database Only</strong></div>
                        <small>SQL data only</small>
                    </label>
                </div>
                <div class="radio-option">
                    <input type="radio" name="type" value="only-files" id="type-files">
                    <label for="type-files" class="radio-label">
                        <i class="fas fa-folder fa-2x mb-2"></i>
                        <div><strong>Files Only</strong></div>
                        <small>Application files</small>
                    </label>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn-create" id="btnCreate">
                <i class="fas fa-play-circle"></i>
                Run Backup
                <span class="loading-spinner" id="loadingSpinner">
                    <i class="fas fa-spinner spinner"></i>
                </span>
            </button>
        </div>
    </form>
</div>

<!-- Quick Actions -->
<div class="action-card">
    <div class="action-header">
        <h5>
            <i class="fas fa-tools me-2"></i>
            Quick Actions
        </h5>
    </div>

    <div class="btn-group-custom">
        <form action="{{ route('pengaturan.backup.clean') }}" method="POST" style="display: inline;" onsubmit="return confirm('Clean old backups according to retention policy?')">
            @csrf
            <button type="submit" class="btn-clean">
                <i class="fas fa-broom"></i>
                Clean Old Backups
            </button>
        </form>

        <button type="button" class="btn-monitor" onclick="monitorBackup()">
            <i class="fas fa-heartbeat"></i>
            Monitor Health
        </button>
    </div>
</div>

<!-- Backups List -->
<div class="backup-table">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th style="width: 50px;">#</th>
                <th>Backup File</th>
                <th style="width: 120px;">Size</th>
                <th style="width: 180px;">Date</th>
                <th style="width: 150px; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($backups as $index => $backup)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <div class="file-name">
                        <i class="fas fa-file-archive me-2"></i>
                        {{ basename($backup['path']) }}
                    </div>
                </td>
                <td>
                    <span class="file-size">{{ $backup['size'] }}</span>
                </td>
                <td>
                    <div class="file-date">
                        {{ $backup['date']->format('d M Y') }}<br>
                        <small class="text-muted">{{ $backup['date']->format('H:i:s') }}</small>
                    </div>
                </td>
                <td style="text-align: center;">
                    <div class="d-flex gap-1 justify-content-center">
                        <a href="{{ route('pengaturan.backup.download', basename($backup['path'])) }}" class="btn-action-sm btn-download" title="Download">
                            <i class="fas fa-download"></i>
                        </a>
                        <form action="{{ route('pengaturan.backup.destroy', basename($backup['path'])) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this backup?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action-sm btn-delete" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h4>No Backups Found</h4>
                        <p>Create your first backup using the button above</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Monitor Modal -->
<div class="modal fade" id="monitorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-heartbeat me-2"></i>
                    Backup Health Monitor
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="monitorResults">
                    <div class="text-center py-4">
                        <i class="fas fa-spinner fa-spin fa-3x text-primary"></i>
                        <p class="mt-3">Checking backup health...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Handle backup form submission
    document.getElementById('backupForm').addEventListener('submit', function() {
        const btn = document.getElementById('btnCreate');
        const spinner = document.getElementById('loadingSpinner');

        btn.disabled = true;
        spinner.classList.add('active');
        btn.innerHTML = '<i class="fas fa-spinner spinner"></i> Creating Backup...';
    });

    // Monitor backup health
    function monitorBackup() {
        const modal = new bootstrap.Modal(document.getElementById('monitorModal'));
        modal.show();

        fetch('{{ route("pengaturan.backup.monitor") }}')
            .then(response => response.json())
            .then(data => {
                let html = '';

                if (data.success) {
                    html = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Backup system is healthy!</div>';

                    if (data.results && data.results.length > 0) {
                        html += '<table class="table table-sm">';
                        html += '<thead><tr><th>Name</th><th>Disk</th><th>Backups</th><th>Newest</th><th>Storage</th><th>Status</th></tr></thead>';
                        html += '<tbody>';

                        data.results.forEach(result => {
                            const statusClass = result.healthy ? 'success' : 'danger';
                            const statusIcon = result.healthy ? 'check-circle' : 'exclamation-triangle';

                            html += '<tr>';
                            html += '<td>' + result.name + '</td>';
                            html += '<td><code>' + result.disk + '</code></td>';
                            html += '<td>' + result.amount + '</td>';
                            html += '<td>' + result.newest + '</td>';
                            html += '<td>' + result.used_storage + '</td>';
                            html += '<td><span class="badge bg-' + statusClass + '"><i class="fas fa-' + statusIcon + ' me-1"></i>' + (result.healthy ? 'Healthy' : 'Issues') + '</span></td>';
                            html += '</tr>';
                        });

                        html += '</tbody></table>';
                    }
                } else {
                    html = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>' + data.message + '</div>';
                }

                document.getElementById('monitorResults').innerHTML = html;
            })
            .catch(error => {
                document.getElementById('monitorResults').innerHTML =
                    '<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>Error checking backup health: ' + error.message + '</div>';
            });
    }
</script>

@endsection