@extends('layouts.app')
@section('title', 'Edit Parent')
@section('page-title', 'Edit Parent/Guardian')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <div class="d-flex align-items-center mb-3">
            <a href="{{ route('parents.show', $parent) }}" class="btn btn-sm btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i> Back to Parent Profile
            </a>
            <h5 class="mb-0 text-dark fw-bold">Edit Parent Information</h5>
        </div>

        <form action="{{ route('parents.update', $parent) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label text-danger">Last Name *</label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $parent->last_name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-danger">First Name *</label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $parent->first_name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Middle Name</label>
                            <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $parent->middle_name) }}">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Contact Number</label>
                            <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number', $parent->contact_number) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-danger">School Year *</label>
                            <select name="school_year_id" class="form-select" required>
                                @foreach($schoolYears as $y)
                                    <option value="{{ $y->id }}" {{ (old('school_year_id', $parent->school_year_id)) == $y->id ? 'selected' : '' }}>
                                        SY {{ $y->name }} {!! $y->is_active ? '&#9733; Active' : '' !!}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $parent->address) }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white py-3 rounded-top" style="border-radius: 16px 16px 0 0 !important;">
                    <i class="bi bi-card-checklist me-2"></i>Additional Information (4Ps, Homeroom, Brigada)
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_4ps" name="is_4ps" value="1" {{ old('is_4ps', $parent->is_4ps) ? 'checked' : '' }} onchange="toggleBrigada()">
                                <label class="form-check-label fw-bold" for="is_4ps">Is 4Ps Beneficiary?</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="paid_homeroom" name="paid_homeroom" value="1" {{ old('paid_homeroom', $parent->paid_homeroom) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="paid_homeroom">Paid Homeroom?</label>
                            </div>
                        </div>

                        <div class="col-md-6 border-start">
                            <h6 class="fw-bold mb-3">Brigada Status</h6>
                            
                            <!-- For Non-4Ps -->
                            <div id="non_4ps_brigada">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="brigada_completed" name="brigada_completed" value="1" {{ old('brigada_completed', $parent->brigada_completed) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="brigada_completed">
                                        Brigada Completed (Once a year)
                                    </label>
                                </div>
                            </div>

                            <!-- For 4Ps -->
                            <div id="4ps_brigada" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <p class="small text-muted mb-0">Check the months completed:</p>
                                    <button type="button" class="btn btn-sm btn-link text-decoration-none p-0" onclick="toggleAllMonths()">Toggle All</button>
                                </div>
                                <div class="row g-2">
                                    @php
                                        $months = ['August', 'September', 'October', 'November', 'December', 'January', 'February', 'March', 'April', 'May', 'June', 'July'];
                                        $savedMonths = old('brigada_months', $parent->brigada_months ?? []);
                                    @endphp
                                    @foreach($months as $m)
                                        <div class="col-4">
                                            <div class="form-check form-check-inline w-100 m-0">
                                                <input class="form-check-input" type="checkbox" name="brigada_months[]" id="bmonth_{{ $m }}" value="{{ $m }}" {{ (is_array($savedMonths) && in_array($m, $savedMonths)) ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="bmonth_{{ $m }}">{{ $m }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold">
                    <i class="bi bi-save me-2"></i>Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleBrigada() {
        const is4Ps = document.getElementById('is_4ps').checked;
        document.getElementById('non_4ps_brigada').style.display = is4Ps ? 'none' : 'block';
        document.getElementById('4ps_brigada').style.display = is4Ps ? 'block' : 'none';
    }

    function toggleAllMonths() {
        const checkboxes = document.querySelectorAll('input[name="brigada_months[]"]');
        const anyUnchecked = Array.from(checkboxes).some(cb => !cb.checked);
        checkboxes.forEach(cb => cb.checked = anyUnchecked);
    }

    document.addEventListener('DOMContentLoaded', () => {
        toggleBrigada();
    });
</script>
@endpush
