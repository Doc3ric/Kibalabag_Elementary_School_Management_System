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

    <!-- 1. Financial Stats (Top Priority) -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <a href="{{ route('payments.index') }}" class="text-decoration-none d-block h-100">
            <div class="card stat-card h-100" style="background: var(--status-success-bg); border-color: rgba(59, 109, 17, 0.2);">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon me-4" style="background: var(--status-success); color: #fff; width: 64px; height: 64px; font-size: 1.8rem;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color: var(--status-success-text); font-size: 2rem;">{{ $peso($totalCollected) }}</div>
                        <div class="stat-label text-uppercase mt-1" style="color: var(--status-success-text); opacity: 0.8; letter-spacing: 0.05em;">Total Collected (SPTA)</div>
                    </div>
                </div>
            </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="{{ route('reports.unpaid', ['school_year_id' => $activeYear->id]) }}" class="text-decoration-none d-block h-100">
            <div class="card stat-card h-100" style="background: var(--status-warning-bg); border-color: rgba(186, 117, 23, 0.2);">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon me-4" style="background: var(--status-warning); color: #fff; width: 64px; height: 64px; font-size: 1.8rem;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color: var(--status-warning-text); font-size: 2rem;">{{ $peso($totalPending) }}</div>
                        <div class="stat-label text-uppercase mt-1" style="color: var(--status-warning-text); opacity: 0.8; letter-spacing: 0.05em;">Expected Pending</div>
                    </div>
                </div>
            </div>
            </a>
        </div>
    </div>

    <!-- 2. Neutral Stats (Population) -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <a href="{{ route('parents.index') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon me-3" style="background: var(--status-neutral-bg); color: var(--status-neutral-text);">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color: var(--status-neutral-text);">{{ number_format($totalParents) }}</div>
                        <div class="stat-label">Total Parents</div>
                    </div>
                </div>
            </div>
            </a>
        </div>
        
        <div class="col-md-6">
            <a href="{{ route('sections.index') }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon me-3" style="background: var(--status-neutral-bg); color: var(--status-neutral-text);">
                        <i class="bi bi-backpack-fill"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color: var(--status-neutral-text);">{{ number_format($totalLearners) }}</div>
                        <div class="stat-label">Total Learners</div>
                    </div>
                </div>
            </div>
            </a>
        </div>
    </div>

    <!-- 3. Compliance Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="{{ route('reports.fourps', ['school_year_id' => $activeYear->id]) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon me-3" style="background: var(--status-neutral-bg); color: var(--status-neutral-text);">
                        <i class="bi bi-person-hearts"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color: var(--status-neutral-text);">{{ number_format($total4Ps) }}</div>
                        <div class="stat-label">4Ps Families</div>
                    </div>
                </div>
            </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('reports.homeroom', ['school_year_id' => $activeYear->id]) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon me-3" style="background: var(--status-neutral-bg); color: var(--status-neutral-text);">
                        <i class="bi bi-house-check"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color: var(--status-neutral-text);">{{ number_format($totalPaidHomeroom) }}</div>
                        <div class="stat-label">Paid Homeroom</div>
                    </div>
                </div>
            </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('reports.brigada', ['school_year_id' => $activeYear->id]) }}" class="text-decoration-none text-dark d-block h-100">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon me-3" style="background: {{ $brigadaRate == 100 ? 'var(--status-success)' : 'var(--status-neutral-bg)' }}; color: {{ $brigadaRate == 100 ? '#fff' : 'var(--status-neutral-text)' }};">
                        <i class="bi bi-patch-check"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="color: {{ $brigadaRate == 100 ? 'var(--status-success)' : 'var(--status-neutral-text)' }};">{{ $brigadaRate }}%</div>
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
                    <div class="fw-bold text-dark">
                        Recent Payments
                    </div>
                    <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary" style="font-size:.7rem;">View All</a>
                </div>
                <div class="card-body p-0">
                    @if($recentPayments->isEmpty())
                        <div class="empty-state">
                            <i class="bi bi-inbox fs-2"></i>
                            <div>No payments recorded yet.</div>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>OR #</th>
                                        <th>Parent Name</th>
                                        <th class="text-end">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentPayments as $p)
                                    <tr>
                                        <td class="text-muted">{{ $p->date_paid->format('M d, Y') }}</td>
                                        <td class="fw-500">{{ $p->or_number }}</td>
                                        <td>
                                            @if($p->guardian)
                                                <a href="{{ route('parents.show', $p->guardian) }}" class="text-decoration-none text-dark fw-500">
                                                    {{ $p->guardian->full_name }}
                                                </a>
                                            @else
                                                <span class="status-badge status-badge-danger">Deleted Parent</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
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
                <div class="card-header fw-bold text-dark">
                    Learners per Grade
                </div>
                <div class="card-body">
                    @if(empty($gradeStats))
                        <div class="empty-state">
                            <div>No learners enrolled yet.</div>
                        </div>
                    @else
                        @php 
                            $maxCount = collect($gradeStats)->max('students') ?: 1; 
                        @endphp
                        <div class="d-flex flex-column gap-3 mt-2">
                            @foreach($gradeStats as $stat)
                            @php $w = round(($stat['students'] / $maxCount) * 100); @endphp
                            <div>
                                <div class="d-flex justify-content-between mb-1" style="font-size:.75rem;">
                                    <span class="fw-600 text-dark">{{ $stat['grade'] }}</span>
                                    <span class="text-muted">{{ $stat['students'] }} learner(s)</span>
                                </div>
                                <div class="progress" style="height: 8px; background-color: var(--status-neutral-bg);">
                                    <div class="progress-bar" style="background: var(--primary); width: {{ $w }}%;"></div>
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
