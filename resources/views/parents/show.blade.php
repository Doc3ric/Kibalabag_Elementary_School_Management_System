@extends('layouts.app')
@section('title', 'Parent Profile')
@section('page-title', 'Parent / Guardian Profile')

@section('content')
@php $peso = fn($v) => '₱' . number_format($v, 2); @endphp

<div class="d-flex align-items-center justify-content-between mb-4">
    <a href="{{ route('parents.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to List
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('parents.edit', $parent) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil"></i> Edit Info
        </a>
        <form action="{{ route('parents.destroy', $parent) }}" method="POST" onsubmit="return confirm('Delete this parent record?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-trash"></i> Delete
            </button>
        </form>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Parent Info & Children -->
    <div class="col-lg-4">
        
        <!-- Parent Details -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-person-badge fs-2"></i>
                    </div>
                    <div class="ms-3">
                        <h4 class="mb-0 fw-bold">{{ $parent->full_name }}</h4>
                        <div class="text-muted small">Parent / Guardian</div>
                    </div>
                </div>

                <ul class="list-group list-group-flush small">
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Father's Name:</span>
                        <span class="fw-500">{{ $parent->father_last_name ? ($parent->father_first_name . ' ' . $parent->father_last_name) : '—' }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Mother's Name:</span>
                        <span class="fw-500">{{ $parent->mother_last_name ? ($parent->mother_first_name . ' ' . $parent->mother_last_name) : '—' }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">School Year:</span>
                        <span class="fw-500">SY {{ $parent->schoolYear->name }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Contact:</span>
                        <span class="fw-500">{{ $parent->contact_number ?? '—' }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Address:</span>
                        <span class="fw-500 text-end">{{ $parent->address ?? '—' }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="card mb-4">
            <div class="card-header fw-bold">
                <i class="bi bi-card-checklist me-1"></i> Additional Information
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">4Ps Beneficiary:</span>
                        <span class="fw-500">{!! $parent->is_4ps ? '<span class="status-badge status-badge-neutral">Yes</span>' : '<span class="status-badge status-badge-neutral">No</span>' !!}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-muted">Paid Homeroom:</span>
                        <span class="fw-500">{!! $parent->paid_homeroom ? '<span class="status-badge status-badge-success">Yes</span>' : '<span class="status-badge status-badge-danger">No</span>' !!}</span>
                    </li>
                    <li class="list-group-item px-0 flex-column align-items-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Brigada Status:</span>
                            @if(!$parent->is_4ps)
                                <span class="fw-500">{!! $parent->brigada_completed ? '<span class="status-badge status-badge-success">Completed</span>' : '<span class="status-badge status-badge-danger">Pending</span>' !!}</span>
                            @else
                                <span class="fw-500 text-muted small">(Monthly)</span>
                            @endif
                        </div>
                        @if($parent->is_4ps)
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                @php
                                    $months = ['August', 'September', 'October', 'November', 'December', 'January', 'February', 'March', 'April', 'May', 'June', 'July'];
                                    $completed = is_array($parent->brigada_months) ? $parent->brigada_months : [];
                                @endphp
                                @foreach($months as $m)
                                    @if(in_array($m, $completed))
                                        <span class="status-badge status-badge-success"><i class="bi bi-check2"></i> {{ substr($m, 0, 3) }}</span>
                                    @else
                                        <span class="status-badge status-badge-neutral" style="opacity: 0.6">{{ substr($m, 0, 3) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </li>
                </ul>
            </div>
        </div>

        <!-- Enrolled Children -->
        <div class="card mb-4">
            <div class="card-header fw-bold">
                <i class="bi bi-people-fill me-1"></i> Enrolled Children ({{ $parent->children->count() }})
            </div>
            <div class="card-body p-0">
                @if($parent->children->isEmpty())
                    <div class="empty-state">
                        <i class="bi bi-people"></i>
                        <div>No children enrolled under this parent.</div>
                    </div>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($parent->children as $child)
                        <li class="list-group-item p-3">
                            <div class="fw-bold">{{ $child->full_name }}</div>
                            <div class="text-muted small">
                                {{ $child->grade_label }} - {{ $child->section?->name ?? 'No Section' }}
                            </div>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        
    </div>

    <!-- Right Column: Financials -->
    <div class="col-lg-8">
        
        <!-- Summary Cards -->
        @if($fee)
        @php
            $paid = $parent->totalSptaPaid($fee->id);
            $learnerPaid = $parent->totalLearnerPaid($fee->id);
            $balance = max(0, $fee->amount - $paid);
            $status = $parent->paymentStatusFor($fee->id);
            $badgeColor = match($status) { 'Paid' => 'success', 'Partial' => 'warning', default => 'danger' };
        @endphp
        <div class="row g-3 mb-4">
            <!-- SPTA Membership Status -->
            <div class="col-md-6">
                <div class="card h-100 border-0" style="background: var(--status-{{ $badgeColor }}-bg);">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-uppercase" style="color: var(--status-{{ $badgeColor }}-text); opacity: 0.8">SPTA Membership (Mandatory)</span>
                            <span class="status-badge status-badge-{{ $badgeColor }}">{{ $status }}</span>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <div class="small" style="color: var(--status-{{ $badgeColor }}-text); opacity: 0.8">Fee Amount</div>
                                <div class="fs-5 fw-bold" style="color: var(--status-{{ $badgeColor }}-text);">{{ $peso($fee->amount) }}</div>
                            </div>
                            <div class="col-6 text-end">
                                <div class="small" style="color: var(--status-{{ $badgeColor }}-text); opacity: 0.8">SPTA Balance</div>
                                <div class="fs-5 fw-bold" style="color: var(--status-{{ $badgeColor }}-text);">{{ $peso($balance) }}</div>
                            </div>
                        </div>
                        @if($balance > 0)
                            <div class="mt-3 text-end">
                                <a href="{{ route('payments.create', ['parent_id' => $parent->id]) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-cash me-1"></i> Record Payment
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Voluntary Learner Fee Status -->
            <div class="col-md-6">
                <div class="card h-100 border-0" style="background: var(--status-neutral-bg);">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-uppercase" style="color: var(--status-neutral-text); opacity: 0.8">Learner Fee (Voluntary)</span>
                            <span class="status-badge status-badge-neutral"><i class="bi bi-heart-fill text-danger me-1"></i>Donation</span>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <div class="small" style="color: var(--status-neutral-text); opacity: 0.8">Suggested (₱100/child)</div>
                                <div class="fs-5 fw-bold" style="color: var(--status-neutral-text);">{{ $peso($parent->suggestedLearnerFee()) }}</div>
                            </div>
                            <div class="col-6 text-end">
                                <div class="small" style="color: var(--status-neutral-text); opacity: 0.8">Total Donated</div>
                                <div class="fs-5 fw-bold" style="color: var(--status-success);">{{ $peso($learnerPaid) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
            <div class="alert alert-warning">
                No PTA Fee is set for SY {{ $parent->schoolYear->name }}. Financial records cannot be displayed.
            </div>
        @endif

        <!-- Payment History -->
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <div class="fw-bold"><i class="bi bi-clock-history me-1"></i> Payment History</div>
                @if($fee)
                    <a href="{{ route('print.unpaid-notice', $parent->id) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                        <i class="bi bi-printer"></i> Print Statement
                    </a>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Date</th>
                                <th>OR #</th>
                                <th>SPTA Amt</th>
                                <th>Learner Fee</th>
                                <th>Total</th>
                                <th>Received By</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($parent->payments as $payment)
                            <tr class="{{ $payment->isVoided() ? 'table-secondary text-muted text-decoration-line-through' : '' }}">
                                <td>{{ $payment->date_paid->format('M d, Y') }}</td>
                                <td>{{ $payment->or_number }}</td>
                                <td class="fw-500">{{ $peso($payment->amount_paid) }}</td>
                                <td class="fw-500">{{ $peso($payment->learner_fee) }}</td>
                                <td class="fw-bold text-success">{{ $peso($payment->total_amount) }}</td>
                                <td>{{ $payment->received_by }}</td>
                                <td>
                                    <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox fs-2"></i>
                                        <div>No payments recorded.</div>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
