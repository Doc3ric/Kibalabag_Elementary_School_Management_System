@extends('layouts.app')
@section('title', 'Record Payment')
@section('page-title', 'Record Payment')

@section('content')
@php $peso = fn($v) => '₱' . number_format($v, 2); @endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <div class="d-flex align-items-center justify-content-between mb-3">
            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Payments
            </a>
            @if(session('new_payment_id'))
                <a href="{{ route('print.receipt', session('new_payment_id')) }}" target="_blank" class="btn btn-sm btn-success fw-bold">
                    <i class="bi bi-printer-fill me-1"></i> Print Last Receipt
                </a>
            @endif
        </div>

        @if(!$activeYear)
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                No active school year set. Please activate a school year first.
            </div>
        @elseif(!$fee)
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                No PTA Fee is configured for SY {{ $activeYear->name }}. Please set it up in PTA Fee Setup.
            </div>
        @else
            <form action="{{ route('payments.store') }}" method="POST" id="paymentForm">
                @csrf
                <input type="hidden" name="pta_fee_id" value="{{ $fee->id }}">

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3 rounded-top">
                        <i class="bi bi-cash-stack me-2"></i> Payment Details
                    </div>
                    <div class="card-body p-4">
                        
                        <div class="row g-4">
                            <!-- Parent Selection -->
                            <div class="col-md-12">
                                <label class="form-label text-dark fw-bold">Select Parent/Guardian *</label>
                                <select name="parent_id" id="parentSelect" class="form-select form-select-lg" required>
                                    <option value="">-- Choose Parent --</option>
                                    @foreach($parents as $p)
                                        @php
                                            $bal = $parentData[$p->id]['balance'];
                                        @endphp
                                        <option value="{{ $p->id }}" 
                                            {{ (old('parent_id') ?? $guardian?->id) == $p->id ? 'selected' : '' }}
                                            data-balance="{{ $bal }}"
                                            data-paid="{{ $parentData[$p->id]['total_paid'] }}"
                                            data-children="{{ $parentData[$p->id]['children_count'] }}"
                                            data-suggested-learner="{{ $parentData[$p->id]['suggested_learner_fee'] }}"
                                        >
                                            {{ $p->full_name }} 
                                            (Bal: {{ $bal > 0 ? '₱' . number_format($bal, 2) : 'Fully Paid' }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text mt-2" id="parentInfoBox" style="display: none;">
                                    <div class="p-3 bg-light rounded border border-info">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="small text-muted">Children Enrolled</div>
                                                <div class="fw-bold fs-6 text-dark" id="infoChildrenCount">0</div>
                                            </div>
                                            <div class="col-sm-6 text-end">
                                                <div class="small text-muted">SPTA Balance</div>
                                                <div class="fw-bold fs-6 text-danger" id="infoBalance">₱0.00</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Date Paid *</label>
                                <input type="date" name="date_paid" class="form-control" value="{{ old('date_paid', date('Y-m-d')) }}" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">O.R. Number *</label>
                                <input type="text" name="or_number" class="form-control bg-light" value="{{ old('or_number', $nextOrNumber) }}" readonly>
                                <div class="form-text small">Auto-generated based on sequence</div>
                            </div>

                            <!-- SPTA Membership Fee -->
                            <div class="col-md-6">
                                <label class="form-label text-primary fw-bold">SPTA Membership Amount *</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold">₱</span>
                                    <input type="number" step="0.01" min="0" name="amount_paid" id="amountPaidInput" class="form-control form-control-lg text-primary fw-bold" value="{{ old('amount_paid') }}" required>
                                </div>
                                <div class="form-text">Mandatory fee (Total: {{ $peso($fee->amount) }})</div>
                            </div>

                            <!-- Voluntary Learner Fee -->
                            <div class="col-md-6">
                                <label class="form-label text-info fw-bold">Learner Fee (Voluntary)</label>
                                <div class="input-group">
                                    <span class="input-group-text fw-bold">₱</span>
                                    <input type="number" step="0.01" min="0" name="learner_fee" id="learnerFeeInput" class="form-control form-control-lg text-info fw-bold" value="{{ old('learner_fee') }}">
                                </div>
                                <div class="form-text d-flex justify-content-between">
                                    <span>Voluntary donation</span>
                                    <a href="#" id="applySuggestedLearnerFee" class="text-decoration-none small" style="display: none;">Apply Suggested: <span id="suggestedLearnerAmt">₱0</span></a>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="p-3 bg-light rounded text-end">
                                    <span class="text-muted fw-bold me-3">Total Payment:</span>
                                    <span class="fs-4 fw-bold text-success" id="totalPaymentDisplay">₱0.00</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Received By *</label>
                                <input type="text" name="received_by" class="form-control" value="{{ old('received_by', Auth::user()->name) }}" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Remarks (Optional)</label>
                                <input type="text" name="remarks" class="form-control" value="{{ old('remarks') }}" placeholder="e.g. Paid via Gcash">
                            </div>
                        </div>

                    </div>
                </div>

                <div class="text-end mb-5">
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm" id="submitBtn">
                        <i class="bi bi-check-circle me-2"></i> Save Payment
                    </button>
                </div>

            </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const parentSelect = document.getElementById('parentSelect');
    const infoBox = document.getElementById('parentInfoBox');
    const infoChildren = document.getElementById('infoChildrenCount');
    const infoBalance = document.getElementById('infoBalance');
    const amountPaidInput = document.getElementById('amountPaidInput');
    const learnerFeeInput = document.getElementById('learnerFeeInput');
    const totalPaymentDisplay = document.getElementById('totalPaymentDisplay');
    const submitBtn = document.getElementById('submitBtn');
    
    const applySuggestedLink = document.getElementById('applySuggestedLearnerFee');
    const suggestedAmtSpan = document.getElementById('suggestedLearnerAmt');

    let currentBalance = 0;
    let currentSuggestedLearnerFee = 0;

    function formatPeso(val) {
        return '₱' + parseFloat(val).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function updateTotal() {
        const spta = parseFloat(amountPaidInput.value) || 0;
        const learner = parseFloat(learnerFeeInput.value) || 0;
        totalPaymentDisplay.textContent = formatPeso(spta + learner);
    }

    function onParentChange() {
        const opt = parentSelect.options[parentSelect.selectedIndex];
        
        if (!opt.value) {
            infoBox.style.display = 'none';
            applySuggestedLink.style.display = 'none';
            amountPaidInput.value = '';
            learnerFeeInput.value = '';
            submitBtn.disabled = false;
            updateTotal();
            return;
        }

        currentBalance = parseFloat(opt.dataset.balance) || 0;
        const childrenCount = parseInt(opt.dataset.children) || 0;
        currentSuggestedLearnerFee = parseFloat(opt.dataset.suggestedLearner) || 0;

        infoBox.style.display = 'block';
        infoChildren.textContent = childrenCount + (childrenCount === 1 ? ' learner' : ' learners');
        
        if (currentBalance <= 0) {
            infoBalance.textContent = 'Fully Paid';
            infoBalance.className = 'fw-bold fs-6 text-success';
            amountPaidInput.value = '0';
            amountPaidInput.readOnly = true;
        } else {
            infoBalance.textContent = formatPeso(currentBalance);
            infoBalance.className = 'fw-bold fs-6 text-danger';
            amountPaidInput.value = currentBalance; // auto-fill remaining balance
            amountPaidInput.readOnly = false;
        }

        if (currentSuggestedLearnerFee > 0) {
            applySuggestedLink.style.display = 'inline';
            suggestedAmtSpan.textContent = formatPeso(currentSuggestedLearnerFee);
        } else {
            applySuggestedLink.style.display = 'none';
        }

        updateTotal();
        validateAmount();
    }

    function validateAmount() {
        const amount = parseFloat(amountPaidInput.value) || 0;
        if (currentBalance > 0 && amount > currentBalance) {
            amountPaidInput.classList.add('is-invalid');
            submitBtn.disabled = true;
        } else {
            amountPaidInput.classList.remove('is-invalid');
            submitBtn.disabled = false;
        }
    }

    parentSelect.addEventListener('change', onParentChange);
    amountPaidInput.addEventListener('input', () => {
        validateAmount();
        updateTotal();
    });
    learnerFeeInput.addEventListener('input', updateTotal);

    applySuggestedLink.addEventListener('click', function(e) {
        e.preventDefault();
        learnerFeeInput.value = currentSuggestedLearnerFee;
        updateTotal();
    });

    // Run on load in case of old input or pre-selection
    if(parentSelect.value) {
        onParentChange();
    }
});
</script>
@endpush
