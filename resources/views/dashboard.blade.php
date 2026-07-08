@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@php $peso = fn($v) => '₱' . number_format($v, 2); @endphp

@if(!$activeYear)
    <div class="alert alert-warning mb-4 shadow-sm border-0 d-flex align-items-center">
        <i class="bi bi-exclamation-triangle-fill fs-4 text-warning me-3"></i>
        <div>
            <div class="fw-bold text-dark">No Active School Year</div>
            <div class="small text-muted mt-1">Please set an active school year in the <a href="{{ route('school-years.index') }}" class="fw-bold">School Year settings</a> to view analytics and manage records.</div>
        </div>
    </div>
@else
    @if(!$fee)
        <div class="alert alert-info mb-4 shadow-sm border-0 d-flex align-items-center">
            <i class="bi bi-info-circle-fill fs-4 text-info me-3"></i>
            <div>
                <div class="fw-bold text-dark">No PTA Fee Configured</div>
                <div class="small text-muted mt-1">Setup the PTA Fee for SY {{ $activeYear->name }} in <a href="{{ route('pta-fees.index') }}" class="fw-bold">PTA Fee Setup</a>.</div>
            </div>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <!-- Stats -->
        <div class="col-md-3">
            <a href="{{ route('parents.index') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100" style="border-left: 4px solid var(--primary);">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ number_format($totalParents) }}</div>
                        <div class="stat-label">Total Parents</div>
                    </div>
                </div>
            </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="{{ route('sections.index') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100" style="border-left: 4px solid var(--secondary);">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon text-white me-3" style="background: var(--secondary);">
                        <i class="bi bi-backpack-fill"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ number_format($totalLearners) }}</div>
                        <div class="stat-label">Total Learners</div>
                    </div>
                </div>
            </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('payments.index') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100" style="border-left: 4px solid #10b981;">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $peso($totalCollected) }}</div>
                        <div class="stat-label">Total Collected</div>
                    </div>
                </div>
            </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('reports.unpaid', ['school_year_id' => $activeYear->id]) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100" style="border-left: 4px solid #f59e0b;">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <div class="stat-value text-warning">{{ $peso($totalPending) }}</div>
                        <div class="stat-label">Expected Pending (SPTA)</div>
                    </div>
                </div>
            </div>
            </a>
        </div>
    </div>

    <!-- New Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="{{ route('reports.fourps', ['school_year_id' => $activeYear->id]) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100" style="border-left: 4px solid #8b5cf6;">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon text-white me-3" style="background: #8b5cf6;">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ number_format($total4Ps) }}</div>
                        <div class="stat-label">4Ps Families</div>
                    </div>
                </div>
            </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('reports.homeroom', ['school_year_id' => $activeYear->id]) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100" style="border-left: 4px solid #14b8a6;">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon text-white me-3" style="background: #14b8a6;">
                        <i class="bi bi-house-check"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ number_format($totalPaidHomeroom) }}</div>
                        <div class="stat-label">Paid Homeroom</div>
                    </div>
                </div>
            </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('reports.brigada', ['school_year_id' => $activeYear->id]) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100" style="border-left: 4px solid #3b82f6;">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                        <i class="bi bi-patch-check"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $brigadaRate }}%</div>
                        <div class="stat-label">Brigada Completion</div>
                    </div>
                </div>
            </div>
            </a>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <!-- Left col: Recent Payments -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-clock-history text-primary me-1"></i> Recent Payments
                    </div>
                    <a href="{{ route('payments.index') }}" class="btn btn-sm btn-light border" style="font-size:.7rem;">View All</a>
                </div>
                <div class="card-body p-0">
                    @if($recentPayments->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            No payments recorded yet.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>OR #</th>
                                        <th>Parent Name</th>
                                        <th>Amount Paid</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentPayments as $p)
                                    <tr>
                                        <td style="font-size:.8rem;color:#64748b;">{{ $p->date_paid->format('M d, Y') }}</td>
                                        <td class="fw-500">{{ $p->or_number }}</td>
                                        <td>
                                            @if($p->guardian)
                                                <a href="{{ route('parents.show', $p->guardian) }}" class="text-decoration-none text-dark fw-500">
                                                    {{ $p->guardian->full_name }}
                                                </a>
                                            @else
                                                <span class="text-danger small">Deleted Parent</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold text-success">{{ $peso($p->total_amount) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right col: Learner Count per Grade (Bar) -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-bar-chart-fill text-secondary me-1"></i> Learners per Grade
                </div>
                <div class="card-body">
                    @if(empty($gradeStats))
                        <div class="text-center py-5 text-muted">No learners enrolled yet.</div>
                    @else
                        @php 
                            $maxCount = collect($gradeStats)->max('students') ?: 1; 
                        @endphp
                        <div class="d-flex flex-column gap-3 mt-2">
                            @foreach($gradeStats as $stat)
                            @php $w = round(($stat['students'] / $maxCount) * 100); @endphp
                            <div>
                                <div class="d-flex justify-content-between mb-1" style="font-size:.75rem;">
                                    <span class="fw-600 text-secondary">{{ $stat['grade'] }}</span>
                                    <span class="text-muted">{{ $stat['students'] }} learner(s)</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar" style="background: var(--secondary); width: {{ $w }}%;"></div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
