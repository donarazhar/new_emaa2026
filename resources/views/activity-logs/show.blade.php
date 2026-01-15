@extends('layouts.app')

@section('title', 'Detail Activity Log - E-MAA V.3.0')

@section('page-title', 'Detail Activity Log')

@section('content')
<style>
    .detail-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .detail-header h5 {
        margin: 0;
        color: #333;
        font-size: 1.2rem;
        font-weight: 600;
    }

    .event-badge-lg {
        padding: 8px 20px;
        border-radius: 8px;
        font-size: 0.9rem;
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

    .info-row {
        display: flex;
        padding: 15px 0;
        border-bottom: 1px solid #f5f5f5;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        width: 200px;
        font-weight: 600;
        color: #666;
        flex-shrink: 0;
    }

    .info-value {
        flex: 1;
        color: #333;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0053C5, #0066FF);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .user-details {
        flex: 1;
    }

    .user-name {
        font-weight: 600;
        color: #333;
        display: block;
    }

    .user-role {
        font-size: 0.85rem;
        color: #999;
    }

    .properties-card {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-top: 10px;
    }

    .properties-title {
        font-weight: 600;
        color: #333;
        margin-bottom: 12px;
        font-size: 0.95rem;
    }

    .property-item {
        background: white;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 10px;
        border-left: 3px solid #0053C5;
    }

    .property-item:last-child {
        margin-bottom: 0;
    }

    .property-label {
        font-weight: 600;
        color: #666;
        font-size: 0.85rem;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .property-value {
        color: #333;
        font-family: monospace;
        font-size: 0.9rem;
        word-break: break-word;
    }

    .property-diff {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-top: 10px;
    }

    .diff-old,
    .diff-new {
        padding: 10px;
        border-radius: 6px;
    }

    .diff-old {
        background: #fff5f5;
        border-left: 3px solid #dc3545;
    }

    .diff-new {
        background: #f0f9ff;
        border-left: 3px solid #00b060;
    }

    .diff-label {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .diff-old .diff-label {
        color: #dc3545;
    }

    .diff-new .diff-label {
        color: #00b060;
    }

    .diff-content {
        font-family: monospace;
        font-size: 0.85rem;
        color: #333;
        word-break: break-word;
    }

    .empty-state {
        text-align: center;
        padding: 30px;
        color: #999;
    }

    .btn-group-custom {
        display: flex;
        gap: 10px;
    }

    .btn-back {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-back:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545, #c82333);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }

    .json-viewer {
        background: #1e1e1e;
        color: #d4d4d4;
        padding: 15px;
        border-radius: 8px;
        font-family: 'Courier New', monospace;
        font-size: 0.85rem;
        overflow-x: auto;
        max-height: 400px;
        overflow-y: auto;
    }

    .json-key {
        color: #9cdcfe;
    }

    .json-string {
        color: #ce9178;
    }

    .json-number {
        color: #b5cea8;
    }

    .json-boolean {
        color: #569cd6;
    }

    .json-null {
        color: #569cd6;
    }
</style>

<!-- Breadcrumb -->
<div class="row mb-3">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: white; padding: 12px 20px; border-radius: 8px; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('pengaturan.activity-logs.index') }}">Activity Logs</a></li>
                <li class="breadcrumb-item active">Detail #{{ $activity->id }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Main Info Card -->
<div class="detail-card">
    <div class="detail-header">
        <h5>
            <i class="fas fa-info-circle me-2"></i>
            Log Information
        </h5>
        <span class="event-badge-lg event-{{ $activity->event }}">
            {{ $activity->event }}
        </span>
    </div>

    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-hashtag me-2"></i>
            Log ID
        </div>
        <div class="info-value">
            <strong>#{{ $activity->id }}</strong>
        </div>
    </div>

    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-calendar me-2"></i>
            Date & Time
        </div>
        <div class="info-value">
            <strong>{{ $activity->created_at->format('d F Y, H:i:s') }}</strong>
            <span class="text-muted ms-2">({{ $activity->created_at->diffForHumans() }})</span>
        </div>
    </div>

    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-user me-2"></i>
            User
        </div>
        <div class="info-value">
            @if($activity->causer)
            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr($activity->causer->name, 0, 1)) }}
                </div>
                <div class="user-details">
                    <span class="user-name">{{ $activity->causer->name }}</span>
                    <span class="user-role">{{ $activity->causer->email }}</span>
                </div>
            </div>
            @else
            <span class="text-muted">System</span>
            @endif
        </div>
    </div>

    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-cube me-2"></i>
            Subject Type
        </div>
        <div class="info-value">
            @if($activity->subject_type)
            <span class="badge bg-primary">{{ class_basename($activity->subject_type) }}</span>
            @if($activity->subject_id)
            <span class="text-muted ms-2">ID: {{ $activity->subject_id }}</span>
            @endif
            @else
            <span class="text-muted">N/A</span>
            @endif
        </div>
    </div>

    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-file-alt me-2"></i>
            Description
        </div>
        <div class="info-value">
            {{ $activity->description ?? 'No description' }}
        </div>
    </div>

    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-tag me-2"></i>
            Log Name
        </div>
        <div class="info-value">
            <span class="badge bg-secondary">{{ $activity->log_name }}</span>
        </div>
    </div>
</div>

<!-- Properties Card -->
@if($activity->properties && $activity->properties->count() > 0)
<div class="detail-card">
    <div class="detail-header">
        <h5>
            <i class="fas fa-code me-2"></i>
            Properties & Changes
        </h5>
    </div>

    @if($activity->event === 'updated' && isset($activity->properties['attributes']) && isset($activity->properties['old']))
    <!-- Show Before/After Comparison -->
    <div class="properties-title">
        <i class="fas fa-exchange-alt me-2"></i>
        Changes Made
    </div>

    @php
    $attributes = $activity->properties['attributes'];
    $old = $activity->properties['old'];
    $changes = [];

    foreach($attributes as $key => $value) {
    if(isset($old[$key]) && $old[$key] != $value) {
    $changes[$key] = [
    'old' => $old[$key],
    'new' => $value
    ];
    }
    }
    @endphp

    @if(count($changes) > 0)
    @foreach($changes as $field => $change)
    <div class="property-item">
        <div class="property-label">{{ ucfirst(str_replace('_', ' ', $field)) }}</div>
        <div class="property-diff">
            <div class="diff-old">
                <div class="diff-label">
                    <i class="fas fa-minus-circle me-1"></i>
                    Before
                </div>
                <div class="diff-content">
                    {{ is_array($change['old']) ? json_encode($change['old'], JSON_PRETTY_PRINT) : ($change['old'] ?? 'null') }}
                </div>
            </div>
            <div class="diff-new">
                <div class="diff-label">
                    <i class="fas fa-plus-circle me-1"></i>
                    After
                </div>
                <div class="diff-content">
                    {{ is_array($change['new']) ? json_encode($change['new'], JSON_PRETTY_PRINT) : ($change['new'] ?? 'null') }}
                </div>
            </div>
        </div>
    </div>
    @endforeach
    @else
    <div class="empty-state">
        <i class="fas fa-info-circle fa-2x mb-2"></i>
        <p>No changes detected</p>
    </div>
    @endif

    @elseif($activity->event === 'created' && isset($activity->properties['attributes']))
    <!-- Show Created Attributes -->
    <div class="properties-title">
        <i class="fas fa-plus-circle me-2"></i>
        Created With
    </div>

    @foreach($activity->properties['attributes'] as $key => $value)
    @if(!in_array($key, ['created_at', 'updated_at', 'password']))
    <div class="property-item">
        <div class="property-label">{{ ucfirst(str_replace('_', ' ', $key)) }}</div>
        <div class="property-value">
            {{ is_array($value) ? json_encode($value, JSON_PRETTY_PRINT) : $value }}
        </div>
    </div>
    @endif
    @endforeach

    @else
    <!-- Show Raw Properties -->
    <div class="properties-title">
        <i class="fas fa-code me-2"></i>
        Raw Properties (JSON)
    </div>
    <div class="json-viewer">
        <pre style="margin: 0;">{{ json_encode($activity->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    </div>
    @endif
</div>
@endif

<!-- Subject Info Card -->
@if($activity->subject)
<div class="detail-card">
    <div class="detail-header">
        <h5>
            <i class="fas fa-database me-2"></i>
            Subject Information
        </h5>
    </div>

    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-cube me-2"></i>
            Model
        </div>
        <div class="info-value">
            {{ class_basename(get_class($activity->subject)) }}
        </div>
    </div>

    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-key me-2"></i>
            ID
        </div>
        <div class="info-value">
            {{ $activity->subject_id }}
        </div>
    </div>

    @if(method_exists($activity->subject, 'toArray'))
    <div class="info-row">
        <div class="info-label">
            <i class="fas fa-info me-2"></i>
            Current State
        </div>
        <div class="info-value">
            <div class="json-viewer">
                <pre style="margin: 0;">{{ json_encode($activity->subject->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        </div>
    </div>
    @endif
</div>
@endif

<!-- Actions -->
<div class="detail-card">
    <div class="btn-group-custom">
        <a href="{{ route('pengaturan.activity-logs.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i>
            Back to List
        </a>

        <form action="{{ route('pengaturan.activity-logs.destroy', $activity->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this log?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete">
                <i class="fas fa-trash me-2"></i>
                Delete Log
            </button>
        </form>
    </div>
</div>

@endsection