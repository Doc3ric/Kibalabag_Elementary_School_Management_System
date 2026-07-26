@extends('layouts.app')
@section('title', 'Monthly Collection')
@section('page-title', 'Monthly Collection Report')

@section('content')
@php $peso = fn($v) => '₱' . number_format($v, 2); @endphp

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">School Year</label>
                <select name="school_year_id" class="form-select">
                    @foreach($schoolYears as $y)
                    <option value="{{ $y->id }}" {{ $selectedYear?->id==$y->id?'selected':'' }}>
                        SY {{ $y->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Month</label>
                <input type="month" name="month" class="form-control" value="{{ request('month') }}">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
            
            @if($selectedYear)
            <div class="col-auto">
                <a href="{{ route('reports.export.monthly', request()->all()) }}" class="btn btn-outline-primary">
                    <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
                </a>
            </div>
            <div class="col-auto">
                <a href="{{ route('reports.export.pdf.monthly', request()->all()) }}" class="btn btn-outline-danger" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                </a>
            </div>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="bi bi-calendar2-check text-primary me-1"></i> 
            Collection Details — 
            @if(request('month'))
                {{ \Carbon\Carbon::parse(request('month').'-01')->format('F Y') }}
            @else
                All Months
            @endif
        </div>
        <div class="fw-bold text-success fs-5">
            Total: {{ $peso($payments->sum('total_amount')) }}
        </div>
    </div>
    <div class="card-body p-0">
        @if(!$selectedYear)
            <div class="text-center py-5 text-muted">Select a school year to view report.</div>
        @elseif($payments->isEmpty())
            <div class="text-center py-5 text-muted">No payments found for the selected period.</div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th>Date</th>
                    <th>OR Number</th>
                    <th>Parent Name</th>
                    <th>Learners Enrolled</th>
                    <th>SPTA Paid</th>
                    <th>Learner Fee</th>
                    <th>Total Collected</th>
                </tr></thead>
                <tbody>
                @foreach($payments as $p)
                <tr>
                    <td>{{ $p->date_paid->format('M d, Y') }}</td>
                    <td class="fw-500">{{ $p->or_number }}</td>
                    <td>
                        @if($p->guardian)
                            <a href="{{ route('parents.show', $p->guardian) }}" class="text-dark fw-500 text-decoration-none">
                                {{ $p->guardian->full_name }}
                            </a>
                        @else
                            <span class="text-danger small">Deleted Parent</span>
                        @endif
                    </td>
                    <td style="font-size:.78rem;color:#64748b;">
                        {{ $p->guardian ? $p->guardian->children->count() . ' learner(s)' : '—' }}
                    </td>
                    <td class="text-primary">{{ $peso($p->amount_paid) }}</td>
                    <td class="text-info">{{ $peso($p->learner_fee) }}</td>
                    <td class="fw-bold text-success">{{ $peso($p->total_amount) }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
