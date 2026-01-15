@extends('layouts.app')

@section('title', 'Activity Logs - E-MAA V.3.0')

@section('page-title', 'Activity Logs')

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

    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }

    .log-table {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .log-table table {
        margin: 0;
    }

    .log-table th {
        background: #f8f9fa;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        color: #666;
        padding: 15px 12px;
        border: none;
    }

    .log-table td {
        padding: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    .log-table tr:hover {
        background: #f8f9fa;
    }

    .event-badge {
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .event-created {
        background: #d1f4e0;
        color: #00b060;
    }

    .event-updated {
        background: #fff3cd;
        color: #856404;
    }

    .event-deleted {
        background: #f8d7da;
        color: #721c24;
    }

    .user-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 12px;
        background: #e7f3ff;
        border-radius: 6px;
        color: #0053C5;
        font-size: 0.85rem;
    }

    .btn-action-sm {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-view {
        background: #0dcaf0;
        color: white;
    }

    .btn-view:hover {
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
</style>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #0053C5 0%, #0066FF 100%);">
                <i class="fas fa-list"></i>
            </div>
            <div class="stats-content">
                <h3 id="totalLogs">{{ number_format($activities->total()) }}</h3>
                <p>Total Logs</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #00b060 0%, #00c96f 100%);">
                <i class="fas fa-plus-circle"></i>
            </div>
            <div class="stats-content">
                <h3 id="createdLogs">-</h3>
                <p>Created</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #FECE00 0%, #ffd633 100%);">
                <i class="fas fa-edit"></i>
            </div>
            <div class="stats-content">
                <h3 id="updatedLogs">-</h3>
                <p>Updated</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);">
                <i class="fas fa-trash"></i>
            </div>
            <div class="stats-content">
                <h3 id="deletedLogs">-</h3>
                <p>Deleted</p>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
    <form method="GET" action="{{ route('pengaturan.activity-logs.index') }}">
        <div class="row g-3">
            <div class="col-md-2">
                <label class="form-label fw-bold">Date From</label>
                <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Date To</label>
                <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">User</label>
                <select class="form-select" name="user">
                    <option value="">All Users</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Event</label>
                <select class="form-select" name="event">
                    <option value="">All Events</option>
                    @foreach($events as $event)
                    <option value="{{ $event }}" {{ request('event') == $event ? 'selected' : '' }}>
                        {{ ucfirst($event) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Search</label>
                <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search...">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">&nbsp;</label>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('pengaturan.activity-logs.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </div>
        </div>
    </form>

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('pengaturan.activity-logs.export') }}?{{ http_build_query(request()->all()) }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-csv"></i> Export CSV
        </a>
        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#cleanLogsModal">
            <i class="fas fa-broom"></i> Clean Old Logs
        </button>
    </div>
</div>

<!-- Activity Logs Table -->
<div class="log-table">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th style="width: 50px;">#</th>
                <th style="width: 150px;">Date/Time</th>
                <th style="width: 150px;">User</th>
                <th style="width: 100px;">Event</th>
                <th style="width: 150px;">Subject</th>
                <th>Description</th>
                <th style="width: 100px; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $activity)
            <tr>
                <td>{{ $activities->firstItem() + $loop->index }}</td>
                <td style="font-size: 0.85rem;">
                    <div>{{ $activity->created_at->format('d M Y') }}</div>
                    <div class="text-muted">{{ $activity->created_at->format('H:i:s') }}</div>
                </td>
                <td>
                    <span class="user-badge">
                        <i class="fas fa-user"></i>
                        {{ $activity->causer ? $activity->causer->name : 'System' }}
                    </span>
                </td>
                <td>
                    <span class="event-badge event-{{ $activity->event }}">
                        {{ $activity->event }}
                    </span>
                </td>
                <td style="font-size: 0.85rem;">
                    @if($activity->subject_type)
                    {{ class_basename($activity->subject_type) }}
                    @if($activity->subject_id)
                    <span class="text-muted">#{{ $activity->subject_id }}</span>
                    @endif
                    @else
                    <span class="text-muted">-</span>
                    @endif
                </td>
                <td>{{ $activity->description ?? '-' }}</td>
                <td style="text-align: center;">
                    <div class="d-flex gap-1 justify-content-center">
                        <a href="{{ route('pengaturan.activity-logs.show', $activity->id) }}" class="btn-action-sm btn-view" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="{{ route('pengaturan.activity-logs.destroy', $activity->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this log?')">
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
                <td colspan="7" class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No activity logs found</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($activities->hasPages())
    <div class="p-3">
        {{ $activities->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<!-- Clean Logs Modal -->
<div class="modal fade" id="cleanLogsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Clean Old Logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pengaturan.activity-logs.clean') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Delete logs older than:</p>
                    <div class="mb-3">
                        <select name="days" class="form-select">
                            <option value="7">7 days</option>
                            <option value="30" selected>30 days</option>
                            <option value="60">60 days</option>
                            <option value="90">90 days</option>
                            <option value="180">180 days</option>
                            <option value="365">1 year</option>
                        </select>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        This action cannot be undone!
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Clean Logs</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Load statistics
    fetch('{{ route("pengaturan.activity-logs.statistics") }}')
        .then(response => response.json())
        .then(data => {
            const eventCounts = data.by_event || {};
            document.getElementById('createdLogs').textContent = eventCounts.created || 0;
            document.getElementById('updatedLogs').textContent = eventCounts.updated || 0;
            document.getElementById('deletedLogs').textContent = eventCounts.deleted || 0;
        });
</script>
@endsection