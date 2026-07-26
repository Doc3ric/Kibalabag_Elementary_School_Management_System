@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')

@section('content')
@php $peso = fn($v) => '₱' . number_format($v, 2); @endphp

{{-- Filter --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">School Year</label>
                <select name="school_year_id" class="form-select" onchange="this.form.submit()">
                    @foreach($schoolYears as $y)
                    <option value="{{ $y->id }}" {{ $selectedYear?->id==$y->id?'selected':'' }}>
                        SY {{ $y->name }}{{ $y->is_active?' (Active)':'' }}
                    </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>
</div>

@if($selectedYear && $fee)
{{-- Grade Summary Table --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-2 text-primary"></i>Grade-Level Summary — SY {{ $selectedYear->name }}</span>
        <div class="d-flex gap-2">
            <a href="{{ route('reports.export.pdf.grade-summary', ['school_year_id'=>$selectedYear->id]) }}"
               class="btn btn-sm btn-outline-danger" target="_blank">
                <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
            </a>
            <a href="{{ route('reports.export.payments', ['school_year_id'=>$selectedYear->id]) }}"
               class="btn btn-sm btn-outline-primary">
                <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th>Grade</th><th>Students</th><th>Expected</th>
                    <th>Collected</th><th>Pending</th><th>Rate</th><th>Progress</th>
                </tr></thead>
                <tbody>
                @php $totals = ['students'=>0,'expected'=>0,'collected'=>0,'pending'=>0]; @endphp
                @foreach($gradeSummary as $row)
                @php
                    $totals['students']  += $row['students'];
                    $totals['expected']  += $row['expected'];
                    $totals['collected'] += $row['collected'];
                    $totals['pending']   += $row['pending'];
                @endphp
                <tr>
                    <td class="fw-600">{{ $row['grade'] }}</td>
                    <td>{{ $row['students'] }}</td>
                    <td>{{ $peso($row['expected']) }}</td>
                    <td class="text-success fw-600">{{ $peso($row['collected']) }}</td>
                    <td class="{{ $row['pending']>0?'text-danger':'text-success' }}">{{ $peso($row['pending']) }}</td>
                    <td>
                        @php
                            $sBadge = 'neutral';
                            if ($row['pct'] >= 100) $sBadge = 'success';
                            elseif ($row['pct'] > 0) $sBadge = 'warning';
                            else $sBadge = 'danger';
                        @endphp
                        <span class="status-badge status-badge-{{ $sBadge }}">
                            {{ $row['pct'] }}%
                        </span>
                    </td>
                    <td style="min-width:120px;">
                        <div class="progress" style="height:6px;border-radius:4px;">
                            <div class="progress-bar {{ $row['pct']>=100?'bg-success':($row['pct']>0?'bg-warning':'bg-danger') }}"
                                 style="width:{{ min($row['pct'],100) }}%"></div>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
                <tfoot style="background:#f8fafc;">
                    <tr class="fw-700">
                        <td>TOTAL</td>
                        <td>{{ $totals['students'] }}</td>
                        <td>{{ $peso($totals['expected']) }}</td>
                        <td class="text-success">{{ $peso($totals['collected']) }}</td>
                        <td class="text-danger">{{ $peso($totals['pending']) }}</td>
                        <td colspan="2">
                            @php $totalPct = $totals['expected']>0?round(($totals['collected']/$totals['expected'])*100):0; @endphp
                            {{ $totalPct }}% collected
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

{{-- Monthly Summary --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-calendar-month me-2 text-primary"></i>Monthly Collection</span>
        <a href="{{ route('reports.monthly', ['school_year_id'=>$selectedYear->id]) }}" class="btn btn-sm btn-outline-primary">
            View Full Report
        </a>
    </div>
    <div class="card-body p-0">
        @if($monthlyData->isEmpty())
            <div class="text-center py-4 text-muted" style="font-size:.85rem;">No payment data yet.</div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Month</th><th>Transactions</th><th>Total Collected</th></tr></thead>
                <tbody>
                @foreach($monthlyData as $row)
                <tr>
                    <td>{{ \Carbon\Carbon::createFromDate($row->yr, $row->mo, 1)->format('F Y') }}</td>
                    <td>{{ $row->txn }}</td>
                    <td class="fw-600 text-success">{{ $peso($row->total) }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

{{-- Quick Links --}}
<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-center p-4">
            <i class="bi bi-exclamation-triangle-fill text-danger display-5 mb-2"></i>
            <div class="fw-600">Unpaid Students</div>
            <div class="text-muted" style="font-size:.82rem;">{{ $unpaidCount }} student(s) unpaid or partial</div>
            <a href="{{ route('reports.unpaid', ['school_year_id'=>$selectedYear->id]) }}"
               class="btn btn-danger btn-sm mt-3">View List</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-4">
            <i class="bi bi-file-earmark-excel-fill text-success display-5 mb-2"></i>
            <div class="fw-600">Export Unpaid List</div>
            <div class="text-muted" style="font-size:.82rem;">Download to Excel</div>
            <a href="{{ route('reports.export.unpaid', ['school_year_id'=>$selectedYear->id]) }}"
               class="btn btn-outline-primary btn-sm mt-3">Export Excel</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-4">
            <i class="bi bi-file-earmark-pdf-fill text-danger display-5 mb-2"></i>
            <div class="fw-600">PDF Reports</div>
            <div class="text-muted" style="font-size:.82rem;">Printable official PDF</div>
            <div class="d-flex flex-column gap-1 mt-3">
                <a href="{{ route('reports.export.pdf.grade-summary', ['school_year_id'=>$selectedYear->id]) }}"
                   class="btn btn-danger btn-sm" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Grade Summary PDF
                </a>
                <a href="{{ route('reports.export.pdf.unpaid', ['school_year_id'=>$selectedYear->id]) }}"
                   class="btn btn-outline-danger btn-sm" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Unpaid PDF
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-4">
            <i class="bi bi-printer-fill text-primary display-5 mb-2"></i>
            <div class="fw-600">Print Section List</div>
            <div class="text-muted" style="font-size:.82rem;">Bulk printable for advisers</div>
            <form action="{{ route('print.section-list') }}" method="GET" target="_blank" class="mt-3 text-start">
                <input type="hidden" name="school_year_id" value="{{ $selectedYear->id }}">
                <div class="input-group input-group-sm">
                    <select name="section_id" class="form-select" required style="font-size:.8rem;">
                        <option value="">Select Section...</option>
                        @foreach($sections as $sec)
                            <option value="{{ $sec->id }}">{{ $sec->name }} ({{ $sec->grade_label }})</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-printer"></i> Print</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <i class="bi bi-people-fill text-primary display-5 mb-2"></i>
            <div class="fw-600">4Ps Beneficiaries</div>
            <div class="text-muted" style="font-size:.82rem;">List and Brigada progress</div>
            <a href="{{ route('reports.fourps', ['school_year_id'=>$selectedYear->id]) }}"
               class="btn btn-primary btn-sm mt-3">View Report</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4">
            <i class="bi bi-patch-check-fill text-success display-5 mb-2"></i>
            <div class="fw-600">Brigada Summary</div>
            <div class="text-muted" style="font-size:.82rem;">Completion status of all parents</div>
            <a href="{{ route('reports.brigada', ['school_year_id'=>$selectedYear->id]) }}"
               class="btn btn-outline-primary btn-sm mt-3">View Report</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4">
            <i class="bi bi-house-check-fill text-info display-5 mb-2"></i>
            <div class="fw-600">Homeroom Payments</div>
            <div class="text-muted" style="font-size:.82rem;">Homeroom payment tracking</div>
            <a href="{{ route('reports.homeroom', ['school_year_id'=>$selectedYear->id]) }}"
               class="btn btn-info text-white btn-sm mt-3">View Report</a>
        </div>
    </div>
</div>
@else
<div class="alert alert-warning">
    <i class="bi bi-info-circle-fill me-2"></i>
    No PTA fee is configured for this school year.
    <a href="{{ route('pta-fees.create') }}" class="alert-link">Set up a fee</a> first.
</div>
@endif
@endsection
