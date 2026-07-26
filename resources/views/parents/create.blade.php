@extends('layouts.app')
@section('title', 'Add Parent & Children')
@section('page-title', 'Add Parent/Guardian')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        
        <div class="d-flex align-items-center mb-3">
            <a href="{{ route('parents.index') }}" class="btn btn-sm btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            <h5 class="mb-0 text-dark fw-bold">Register New Family</h5>
        </div>

        <form action="{{ route('parents.store') }}" method="POST" id="parentForm">
            @csrf

            <!-- Parent Information -->
            @if ($errors->has('father_last_name') || $errors->has('mother_last_name'))
                <div class="alert alert-danger mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ $errors->first('father_last_name') ?? $errors->first('mother_last_name') }}
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header bg-primary text-white py-3 rounded-top" style="border-radius: 16px 16px 0 0 !important;">
                    <i class="bi bi-person-badge me-2"></i>Parent / Guardian Information (Fill out Father, Mother, or Both)
                </div>
                <div class="card-body">
                    
                    <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">Father's Information</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Father Last Name</label>
                            <input type="text" name="father_last_name" class="form-control" value="{{ old('father_last_name') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Father First Name</label>
                            <input type="text" name="father_first_name" class="form-control" value="{{ old('father_first_name') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Father Middle Name</label>
                            <input type="text" name="father_middle_name" class="form-control" value="{{ old('father_middle_name') }}">
                        </div>
                    </div>

                    <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">Mother's Information</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Mother Last Name</label>
                            <input type="text" name="mother_last_name" class="form-control" value="{{ old('mother_last_name') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Mother First Name</label>
                            <input type="text" name="mother_first_name" class="form-control" value="{{ old('mother_first_name') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Mother Middle Name</label>
                            <input type="text" name="mother_middle_name" class="form-control" value="{{ old('mother_middle_name') }}">
                        </div>
                    </div>

                    <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">Contact Details</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Contact Number</label>
                            <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-danger">School Year *</label>
                            <select name="school_year_id" class="form-select" required>
                                @foreach($schoolYears as $y)
                                    <option value="{{ $y->id }}" {{ (old('school_year_id') ?? $activeYear?->id) == $y->id ? 'selected' : '' }}>
                                        SY {{ $y->name }} {!! $y->is_active ? '&#9733; Active' : '' !!}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}">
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
                                <input class="form-check-input" type="checkbox" role="switch" id="is_4ps" name="is_4ps" value="1" {{ old('is_4ps') ? 'checked' : '' }} onchange="toggleBrigada()">
                                <label class="form-check-label fw-bold" for="is_4ps">Is 4Ps Beneficiary?</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="paid_homeroom" name="paid_homeroom" value="1" {{ old('paid_homeroom') ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="paid_homeroom">Paid Homeroom?</label>
                            </div>
                        </div>

                        <div class="col-md-6 border-start">
                            <h6 class="fw-bold mb-3">Brigada Status</h6>
                            
                            <!-- For Non-4Ps -->
                            <div id="non_4ps_brigada">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="brigada_completed" name="brigada_completed" value="1" {{ old('brigada_completed') ? 'checked' : '' }}>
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
                                    @endphp
                                    @foreach($months as $m)
                                        <div class="col-4">
                                            <div class="form-check form-check-inline w-100 m-0">
                                                <input class="form-check-input" type="checkbox" name="brigada_months[]" id="bmonth_{{ $m }}" value="{{ $m }}" {{ (is_array(old('brigada_months')) && in_array($m, old('brigada_months'))) ? 'checked' : '' }}>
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

            <!-- Children Information -->
            <div class="card mb-4">
                <div class="card-header bg-info text-dark py-3 rounded-top d-flex justify-content-between align-items-center" style="border-radius: 16px 16px 0 0 !important;">
                    <div><i class="bi bi-people-fill me-2"></i>Enrolled Children</div>
                    <button type="button" class="btn btn-sm btn-dark" onclick="addChildRow()">
                        <i class="bi bi-plus-lg"></i> Add Child
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0" id="childrenTable">
                            <thead class="bg-light">
                                <tr>
                                    <th>Last Name</th>
                                    <th>First Name</th>
                                    <th>Middle Name</th>
                                    <th>Grade</th>
                                    <th>Section</th>
                                    <th width="50"></th>
                                </tr>
                            </thead>
                            <tbody id="childrenBody">
                                <!-- Dynamic rows go here -->
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 text-center text-muted" id="noChildrenMsg">
                        <i class="bi bi-info-circle me-1"></i> No children added yet. Click "Add Child" to enroll learners under this parent.
                    </div>
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold" style="font-size: 1.1rem;">
                    <i class="bi bi-save me-2"></i>Save Parent & Children
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let childIndex = 0;
    const sections = @json($sections);

    function syncChildrenNames() {
        const fLastName = document.querySelector('input[name="father_last_name"]').value.trim();
        const mLastName = document.querySelector('input[name="mother_last_name"]').value.trim();
        const mMiddleName = document.querySelector('input[name="mother_middle_name"]').value.trim();

        const targetLastName = mLastName || fLastName;
        const targetMiddleName = mMiddleName;

        const rows = document.querySelectorAll('#childrenBody tr');
        rows.forEach((row, index) => {
            // Find inputs inside this specific row by their name attributes dynamically or just by selecting inputs in the td
            const lastNameInput = row.querySelector('td:nth-child(1) input');
            const middleNameInput = row.querySelector('td:nth-child(3) input');

            if (lastNameInput) lastNameInput.value = targetLastName;
            if (middleNameInput) middleNameInput.value = targetMiddleName;
        });
    }

    function addChildRow() {
        document.getElementById('noChildrenMsg').style.display = 'none';
        
        const fLastName = document.querySelector('input[name="father_last_name"]').value.trim();
        const mLastName = document.querySelector('input[name="mother_last_name"]').value.trim();
        const mMiddleName = document.querySelector('input[name="mother_middle_name"]').value.trim();

        const parentLastName = mLastName || fLastName;
        const parentMiddleName = mMiddleName;

        let options = '<option value="">Select Section...</option>';
        sections.forEach(s => {
            let label = s.grade_level === 'kinder' ? 'Kinder' : 'Grade ' + s.grade_level;
            options += `<option value="${s.id}" data-grade="${s.grade_level}">${label} - ${s.name}</option>`;
        });

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="children[${childIndex}][last_name]" class="form-control form-control-sm" value="${parentLastName}" required></td>
            <td><input type="text" name="children[${childIndex}][first_name]" class="form-control form-control-sm" required></td>
            <td><input type="text" name="children[${childIndex}][middle_name]" class="form-control form-control-sm" value="${parentMiddleName}"></td>
            <td>
                <select name="children[${childIndex}][grade_level]" class="form-select form-select-sm grade-select" required onchange="filterSections(this)">
                    <option value="">Grade...</option>
                    <option value="kinder">Kinder</option>
                    <option value="1">Grade 1</option>
                    <option value="2">Grade 2</option>
                    <option value="3">Grade 3</option>
                    <option value="4">Grade 4</option>
                    <option value="5">Grade 5</option>
                    <option value="6">Grade 6</option>
                </select>
            </td>
            <td>
                <select name="children[${childIndex}][section_id]" class="form-select form-select-sm section-select" required>
                    ${options}
                </select>
            </td>
            <td class="text-center align-middle">
                <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="this.closest('tr').remove(); checkChildren();">
                    <i class="bi bi-x-lg"></i>
                </button>
            </td>
        `;
        document.getElementById('childrenBody').appendChild(tr);
        childIndex++;
    }

    function checkChildren() {
        const rows = document.querySelectorAll('#childrenBody tr');
        if(rows.length === 0) {
            document.getElementById('noChildrenMsg').style.display = 'block';
        }
    }

    function filterSections(gradeSelect) {
        const grade = gradeSelect.value;
        const sectionSelect = gradeSelect.closest('tr').querySelector('.section-select');
        Array.from(sectionSelect.options).forEach(opt => {
            if(opt.value === "") return;
            opt.style.display = (opt.dataset.grade === grade || !grade) ? '' : 'none';
        });
        sectionSelect.value = "";
    }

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

    // Add event listeners
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelector('input[name="father_last_name"]').addEventListener('input', syncChildrenNames);
        document.querySelector('input[name="mother_last_name"]').addEventListener('input', syncChildrenNames);
        document.querySelector('input[name="mother_middle_name"]').addEventListener('input', syncChildrenNames);

        addChildRow();
        toggleBrigada();
    });
</script>
@endpush
