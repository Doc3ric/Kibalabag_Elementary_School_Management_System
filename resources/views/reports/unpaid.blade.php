@extends('layouts.app')
@section('title', 'Unpaid Parents')
@section('page-title', 'Unpaid / Partial Parents')

@section('content')
@php $peso = fn($v) => '₱' . number_format($v, 2); @endphp

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">School Year</label>
                <select name="school_year_id" class="form-select">
                    @foreach($schoolYears as $y)
                    <option value="{{ $y->id }}" {{ $selectedYear?->id==$y->id?'selected':'' }}>
                        SY {{ $y->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
            @if($selectedYear && $fee)
            <div class="col-auto">
                <a href="{{ route('reports.export.unpaid', request()->all()) }}" class="btn btn-outline-primary">
                    <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
                </a>
            </div>
            <div class="col-auto">
                <a href="{{ route('reports.export.pdf.unpaid', request()->all()) }}" class="btn btn-outline-danger" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                </a>
            </div>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill text-danger me-1"></i>
        <span>Unpaid / Partial Parents (SPTA)</span>
        @if($parents->count())
            <span class="badge bg-danger ms-1">{{ $parents->count() }}</span>
        @endif
    </div>
    <div class="card-body p-0">
        @if(!$selectedYear || !$fee)
            <div class="text-center py-5 text-muted">Select a school year to view unpaid parents.</div>
        @elseif($parents->isEmpty())
            <div class="text-center py-5 text-success">
                <i class="bi bi-check-circle-fill display-5 d-block mb-2"></i>
                All parents are fully paid! 🎉
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th>#</th><th>Parent Name</th><th>Children Enrolled</th>
                    <th>SPTA Paid</th><th>Balance</th><th>Status</th><th>Actions</th>
                </tr></thead>
                <tbody>
                @foreach($parents->values() as $i => $p)
                @php
                    $paid    = $p->payments->sum('amount_paid');
                    $balance = max(0, $fee->amount - $paid);
                    $status  = $paid <= 0 ? 'Unpaid' : ($paid >= $fee->amount ? 'Paid' : 'Partial');
                    $overdue = $balance > 0;
                @endphp
                <tr class="{{ $overdue ? 'table-danger' : '' }}">
                    <td class="text-muted" style="font-size:.75rem;">{{ $i+1 }}</td>
                    <td>
                        <a href="{{ route('parents.show', $p) }}" class="fw-500 text-dark text-decoration-none">
                            {{ $p->full_name }}
                        </a>
                    </td>
                    <td>
                        <div class="small">
                            @foreach($p->children as $c)
                                <div>&bull; {{ $c->first_name }} ({{ $c->grade_label }})</div>
                            @endforeach
                        </div>
                    </td>
                    <td class="{{ $paid > 0 ? 'text-warning fw-600' : 'text-muted' }}">{{ $peso($paid) }}</td>
                    <td class="fw-700 text-danger">{{ $peso($balance) }}</td>
                    <td>
                        <span class="badge badge-{{ strtolower($status) }}">{{ $status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('payments.create', ['parent_id'=>$p->id]) }}" class="btn btn-sm btn-outline-primary" title="Record Payment">
                            <i class="bi bi-cash"></i> Pay
                        </a>
                        <a href="{{ route('print.unpaid-notice', $p) }}" class="btn btn-sm btn-outline-secondary" target="_blank" title="Print Notice">
                            <i class="bi bi-printer"></i> Notice
                        </a>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
