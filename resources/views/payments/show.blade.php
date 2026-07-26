@extends('layouts.app')
@section('title', 'Payment Details')
@section('page-title', 'Payment Details')

@section('content')
@php $peso = fn($v) => '₱' . number_format($v, 2); @endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <div class="d-flex align-items-center justify-content-between mb-3">
            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Payments
            </a>
            <div class="d-flex gap-2">
                @if(!$payment->isVoided())
                    <a href="{{ route('print.receipt', $payment) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-printer"></i> Print Receipt
                    </a>
                    <a href="{{ route('print.certification', $payment) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-file-earmark-text"></i> Certification
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#voidModal">
                        <i class="bi bi-x-circle"></i> Void Payment
                    </button>
                @else
                    <span class="status-badge status-badge-danger fs-6 py-2 px-3"><i class="bi bi-slash-circle me-1"></i> VOIDED</span>
                @endif
            </div>
        </div>

        <div class="card shadow-sm border-0 position-relative {{ $payment->isVoided() ? 'opacity-75' : '' }}">
            @if($payment->isVoided())
                <!-- Void Watermark -->
                <div class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center" style="pointer-events: none; z-index: 10;">
                    <div style="font-size: 6rem; color: rgba(163, 45, 45, 0.15); font-weight: 900; transform: rotate(-30deg); letter-spacing: 10px;">VOIDED</div>
                </div>
            @endif

            <div class="card-body p-0">
                <!-- Header -->
                <div class="bg-light p-4 border-bottom text-center">
                    <h2 class="mb-1 text-dark fw-bold">{{ $peso($payment->total_amount) }}</h2>
                    <div class="text-muted">Total Amount Paid</div>
                    <div class="mt-2">
                        <span class="status-badge status-badge-{{ $payment->isVoided() ? 'danger' : strtolower($payment->payment_status) == 'paid' ? 'success' : (strtolower($payment->payment_status) == 'partial' ? 'warning' : 'danger') }}">{{ $payment->isVoided() ? 'Voided' : $payment->payment_status }}</span>
                    </div>
                </div>

                <div class="p-4 row g-4">
                    <div class="col-sm-6">
                        <div class="text-muted small mb-1">O.R. Number</div>
                        <div class="fw-bold fs-5 text-dark">{{ $payment->or_number }}</div>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <div class="text-muted small mb-1">Date Paid</div>
                        <div class="fw-bold fs-5 text-dark">{{ $payment->date_paid->format('F d, Y') }}</div>
                    </div>

                    <div class="col-12 border-top pt-4">
                        <h6 class="fw-bold text-muted text-uppercase mb-3">Parent Information</h6>
                        @if($payment->guardian)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Name:</span>
                                <a href="{{ route('parents.show', $payment->guardian) }}" class="fw-500 text-decoration-none">{{ $payment->guardian->full_name }}</a>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">School Year:</span>
                                <span class="fw-500">SY {{ $payment->guardian->schoolYear->name }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Children Enrolled:</span>
                                <span class="fw-500">{{ $payment->guardian->children->count() }} learner(s)</span>
                            </div>
                        @else
                            <div class="text-danger small"><i class="bi bi-exclamation-triangle"></i> Parent record not found or deleted.</div>
                        @endif
                    </div>

                    <div class="col-12 border-top pt-4">
                        <h6 class="fw-bold text-muted text-uppercase mb-3">Payment Breakdown</h6>
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item px-0 d-flex justify-content-between border-0 pb-1">
                                <span class="text-muted">SPTA Membership (Mandatory)</span>
                                <span class="fw-bold text-dark">{{ $peso($payment->amount_paid) }}</span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between border-0 pb-1">
                                <span class="text-muted">Learner Fee (Voluntary Donation)</span>
                                <span class="fw-bold text-dark">{{ $peso($payment->learner_fee) }}</span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between border-top pt-2 mt-2 bg-transparent">
                                <span class="fw-bold text-dark">Total</span>
                                <span class="fw-bold fs-5 text-dark">{{ $peso($payment->total_amount) }}</span>
                            </li>
                        </ul>
                        <div class="bg-light rounded p-3 text-center border">
                            <div class="text-muted small">Remaining SPTA Balance after this payment</div>
                            <div class="fw-bold text-{{ $payment->balance > 0 ? 'danger' : 'success' }} fs-5 mt-1">
                                {{ $peso($payment->balance) }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12 border-top pt-4">
                        <h6 class="fw-bold text-muted text-uppercase mb-3">Other Details</h6>
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <div class="text-muted small">Received By</div>
                                <div class="fw-500">{{ $payment->received_by }}</div>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <div class="text-muted small">Remarks</div>
                                <div class="fw-500 {{ !$payment->remarks ? 'text-muted fst-italic' : '' }}">
                                    {{ $payment->remarks ?: 'None' }}
                                </div>
                            </div>
                            @if($payment->isVoided())
                                <div class="col-12 mt-2">
                                    <div class="alert alert-danger py-2 mb-0 d-flex justify-content-between">
                                        <span><i class="bi bi-info-circle me-1"></i> Voided on {{ $payment->voided_at->format('M d, Y h:i A') }}</span>
                                        <span class="fw-bold">By: {{ $payment->voided_by }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<!-- Void Modal -->
@if(!$payment->isVoided())
<div class="modal fade" id="voidModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('payments.void', $payment) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill me-2"></i> Void Payment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to void <strong>OR# {{ $payment->or_number }}</strong>?</p>
                <p class="text-danger small mb-3">This action cannot be undone. It will zero out this transaction's contribution to totals, but the record will be kept for auditing.</p>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Reason for voiding *</label>
                    <textarea name="void_reason" class="form-control" rows="3" required placeholder="e.g. Bounced check, incorrect amount entered..."></textarea>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Confirm Void</button>
            </div>
        </form>
    </div>
</div>
@endif

@endsection
