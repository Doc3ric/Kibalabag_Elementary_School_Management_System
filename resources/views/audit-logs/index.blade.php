@extends('layouts.app')
@section('title', 'Audit Log')
@section('page-title', 'Audit Log')

@section('content')

<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Action</label>
                <select name="action" class="form-select">
                    <option value="">All Actions</option>
                    @foreach($actions as $a)
                    <option value="{{ $a }}" {{ request('action')==$a?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$a)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Search Description</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Keyword…">
            </div>
            <div class="col-md-2">
                <label class="form-label">From Date</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">To Date</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white py-3">
        <span class="fw-bold"><i class="bi bi-journal-text me-2" style="color: var(--primary);"></i>Activity Log
            <span class="status-badge status-badge-neutral ms-1">{{ $logs->total() }}</span>
        </span>
    </div>
    <div class="card-body p-0">
        @if($logs->isEmpty())
            <div class="empty-state">
                <i class="bi bi-journal-x fs-2"></i>
                <div>No log entries found.</div>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th>Date & Time</th><th>Action</th><th>Description</th><th>User</th>
                </tr></thead>
                <tbody>
                @foreach($logs as $log)
                @php
                    $actionColor = match($log->action) {
                        'created'          => 'success',
                        'updated'          => 'neutral',
                        'deleted'          => 'danger',
                        'restored'         => 'warning',
                        'payment_recorded' => 'success',
                        default            => 'neutral',
                    };
                @endphp
                <tr>
                    <td style="font-size:.78rem;color:#64748b;white-space:nowrap;">
                        {{ $log->created_at->format('M d, Y g:i A') }}
                    </td>
                    <td>
                        <span class="status-badge status-badge-{{ $actionColor }}">
                            {{ ucfirst(str_replace('_',' ',$log->action)) }}
                        </span>
                    </td>
                    <td style="font-size:.82rem;">{{ $log->description }}</td>
                    <td style="font-size:.78rem;color:#64748b;">{{ $log->user?->name ?? 'System' }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
