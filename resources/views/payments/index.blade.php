@extends('layouts.app')
@section('title', 'Payments')
@section('page-title', 'Payment Records')

@section('content')
@php $peso = fn($v) => '₱' . number_format($v, 2); @endphp

<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('payments.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Record Payment
    </a>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label">School Year</label>
                <select name="school_year_id" class="form-select">
                    <option value="">All Years</option>
                    @foreach($schoolYears as $y)
                    <option value="{{ $y->id }}" {{ request('school_year_id')==$y->id?'selected':'' }}>
                        {{ $y->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Grade</label>
                <select name="grade_level" class="form-select">
                    <option value="">All Grades</option>
                    @foreach(['kinder','1','2','3','4','5','6'] as $g)
                    <option value="{{ $g }}" {{ request('grade_level')==$g?'selected':'' }}>
                        {{ $g==='kinder'?'Kinder':'Grade '.$g }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="Paid"    {{ request('status')=='Paid'?'selected':'' }}>Paid</option>
                    <option value="Partial" {{ request('status')=='Partial'?'selected':'' }}>Partial</option>
                    <option value="Unpaid"  {{ request('status')=='Unpaid'?'selected':'' }}>Unpaid</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">OR Number</label>
                <input type="text" name="or_number" class="form-control" placeholder="PTA-2024-…"
                       value="{{ request('or_number') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Search Student</label>
                <input type="text" name="search" class="form-control" placeholder="Name…"
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-1 d-grid">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-bold text-dark"><i class="bi bi-receipt me-2" style="color: var(--primary);"></i>Payments
            <span class="status-badge status-badge-neutral ms-1">{{ $payments->total() }}</span>
        </span>
        <a href="{{ route('reports.export.payments', request()->all()) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
        </a>
    </div>
    <div class="card-body p-0">
        @if($payments->isEmpty())
            <div class="empty-state">
                <i class="bi bi-inbox fs-2"></i>
                <div>No payment records found.</div>
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date Paid</th>
                        <th>OR Number</th>
                        <th>Parent Name</th>
                        <th>SPTA Paid</th>
                        <th>Learner Fee</th>
                        <th>Total Paid</th>
                        <th>Status</th>
                        <th>Received By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                    <tr class="{{ $p->isVoided() ? 'table-secondary text-muted' : '' }}">
                        <td>{{ $p->date_paid->format('M d, Y') }}</td>
                        <td class="fw-500">{{ $p->or_number }}</td>
                        <td>
                            @if($p->guardian)
                                <a href="{{ route('parents.show', $p->guardian) }}" class="text-decoration-none {{ $p->isVoided() ? 'text-muted' : 'text-primary fw-500' }}">
                                    {{ $p->guardian->full_name }}
                                </a>
                            @else
                                <span class="status-badge status-badge-danger">Deleted Parent</span>
                            @endif
                        </td>
                        <td class="{{ $p->isVoided() ? '' : 'text-dark fw-500' }}">{{ $peso($p->amount_paid) }}</td>
                        <td class="{{ $p->isVoided() ? '' : 'text-dark fw-500' }}">{{ $peso($p->learner_fee) }}</td>
                        <td class="fw-bold {{ $p->isVoided() ? '' : 'text-dark' }}">{{ $peso($p->total_amount) }}</td>
                        <td>
                            @php
                                $sBadge = 'neutral';
                                if ($p->isVoided()) $sBadge = 'danger';
                                elseif ($p->payment_status === 'Paid') $sBadge = 'success';
                                elseif ($p->payment_status === 'Partial') $sBadge = 'warning';
                                elseif ($p->payment_status === 'Unpaid') $sBadge = 'danger';
                            @endphp
                            <span class="status-badge status-badge-{{ $sBadge }}">
                                {{ $p->isVoided() ? 'Voided' : $p->payment_status }}
                            </span>
                        </td>
                        <td style="font-size:.75rem;">{{ $p->received_by }}</td>
                        <td>
                            <a href="{{ route('payments.show', $p) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                <i class="bi bi-eye"></i> View
                            </a>
                            @if(!$p->isVoided())
                                <a href="{{ route('print.receipt', $p) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Print Receipt">
                                    <i class="bi bi-printer"></i> Print
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $payments->links() }}</div>
        @endif
    </div>
</div>
@endsection
