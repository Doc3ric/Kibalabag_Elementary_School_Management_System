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
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-receipt me-2 text-primary"></i>Payments
            <span class="badge bg-secondary ms-1">{{ $payments->total() }}</span>
        </span>
        <a href="{{ route('reports.export.payments', request()->all()) }}" class="btn btn-sm btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
        </a>
    </div>
    <div class="card-body p-0">
        @if($payments->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox display-5 d-block mb-2"></i>No payment records found.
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
                                <span class="text-danger small fst-italic">Deleted Parent</span>
                            @endif
                        </td>
                        <td class="{{ $p->isVoided() ? '' : 'text-primary' }}">{{ $peso($p->amount_paid) }}</td>
                        <td class="{{ $p->isVoided() ? '' : 'text-info' }}">{{ $peso($p->learner_fee) }}</td>
                        <td class="fw-bold {{ $p->isVoided() ? '' : 'text-success' }}">{{ $peso($p->total_amount) }}</td>
                        <td>
                            @if($p->isVoided())
                                <span class="badge bg-secondary">Voided</span>
                            @else
                                <span class="badge badge-{{ strtolower($p->payment_status) }}">{{ $p->payment_status }}</span>
                            @endif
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
