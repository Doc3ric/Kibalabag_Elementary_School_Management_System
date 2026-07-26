@extends('layouts.app')
@section('title', 'Parents & Guardians')
@section('page-title', 'Parents & Guardians')

@section('content')
@php $peso = fn($v) => '₱' . number_format($v, 2); @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" class="d-flex gap-2">
        <select name="school_year_id" class="form-select form-select-sm" style="width: 200px;" onchange="this.form.submit()">
            <option value="">All School Years</option>
            @foreach($schoolYears as $y)
            <option value="{{ $y->id }}" {{ request('school_year_id') == $y->id || (!request()->has('school_year_id') && $activeYear?->id == $y->id) ? 'selected' : '' }}>
                SY {{ $y->name }}
            </option>
            @endforeach
        </select>
        
        <div class="input-group input-group-sm" style="width: 250px;">
            <input type="text" name="search" class="form-control" placeholder="Search by name..." value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
        </div>

        @if(request('search'))
            <a href="{{ route('parents.index') }}" class="btn btn-sm btn-light border text-muted">Clear</a>
        @endif
    </form>

    <div class="d-flex gap-2">
        @if(request('show_deleted'))
            <a href="{{ route('parents.index', request()->except('show_deleted')) }}" class="btn btn-sm btn-outline-secondary">
                Hide Deleted
            </a>
        @else
            <a href="{{ route('parents.index', array_merge(request()->all(), ['show_deleted' => 1])) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-trash"></i> Show Deleted
            </a>
        @endif
        <a href="{{ route('parents.export', request()->all()) }}" class="btn btn-sm btn-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Export
        </a>
        <a href="{{ route('parents.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Add Parent
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>School Year</th>
                        <th>Children Enrolled</th>
                        <th>Contact Number</th>
                        <th>Status</th>
                        @if(!request('show_deleted'))
                            <th>SPTA Payment Status</th>
                        @endif
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parents as $p)
                    <tr class="{{ $p->trashed() ? 'table-secondary text-muted' : '' }}">
                        <td class="fw-500 text-dark">
                            <a href="{{ route('parents.show', $p) }}" class="text-decoration-none {{ $p->trashed() ? 'text-muted' : 'text-primary' }}">
                                {{ $p->full_name }}
                            </a>
                            @if($p->is_4ps)
                                <span class="badge bg-success ms-1" title="4Ps Beneficiary">4Ps</span>
                            @endif
                            @if($p->trashed())
                                <span class="badge bg-secondary ms-1">Deleted</span>
                            @endif
                        </td>
                        <td>SY {{ $p->schoolYear->name }}</td>
                        <td>
                            @if($p->children->count())
                                <span class="badge bg-info text-dark">{{ $p->children->count() }} learner(s)</span>
                            @else
                                <span class="text-muted small">None</span>
                            @endif
                        </td>
                        <td>{{ $p->contact_number ?? '—' }}</td>
                        <td>
                            @if($p->paid_homeroom)
                                <span class="badge bg-success" title="Homeroom Paid">HR Paid</span>
                            @else
                                <span class="badge bg-secondary" title="Homeroom Unpaid">HR Unpaid</span>
                            @endif

                            @if($p->is_4ps)
                                @php
                                    $completedCount = is_array($p->brigada_months) ? count($p->brigada_months) : 0;
                                @endphp
                                <span class="badge bg-info text-dark ms-1" title="Brigada Months">Brigada: {{ $completedCount }}/12</span>
                            @else
                                @if($p->brigada_completed)
                                    <span class="badge bg-success ms-1" title="Brigada Completed">Brigada: Done</span>
                                @else
                                    <span class="badge bg-warning text-dark ms-1" title="Brigada Pending">Brigada: Pending</span>
                                @endif
                            @endif
                        </td>
                        
                        @if(!request('show_deleted'))
                        <td>
                            @if($fee && $p->school_year_id == $fee->school_year_id)
                                @php $st = $paymentMap[$p->id]['status'] ?? 'Unpaid'; @endphp
                                <span class="badge badge-{{ strtolower($st) }}">{{ $st }}</span>
                                @if($st === 'Partial')
                                    <div class="text-danger small fw-600 mt-1">Bal: {{ $peso($paymentMap[$p->id]['balance']) }}</div>
                                @endif
                            @else
                                <span class="text-muted small">N/A</span>
                            @endif
                        </td>
                        @endif

                        <td>
                            @if($p->trashed())
                                <form action="{{ route('parents.restore', $p->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-success" onclick="return confirm('Restore this parent?')">
                                        <i class="bi bi-arrow-counterclockwise"></i> Restore
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('parents.edit', $p) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                @if($fee && ($paymentMap[$p->id]['balance'] ?? 0) > 0)
                                    <a href="{{ route('payments.create', ['parent_id' => $p->id]) }}" class="btn btn-sm btn-outline-success" title="Record Payment">
                                        <i class="bi bi-cash"></i> Pay
                                    </a>
                                @endif
                                <form action="{{ route('parents.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this parent?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            No parents/guardians found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($parents->hasPages())
    <div class="card-footer bg-white border-top-0 pt-3">
        {{ $parents->links() }}
    </div>
    @endif
</div>
@endsection
