@extends('layouts.app')
@section('title', 'School Years')
@section('page-title', 'School Year Management')

@section('content')
{{-- Add School Year --}}
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-plus-circle-fill me-2 text-primary"></i>Create New School Year</div>
    <div class="card-body">
        <form method="POST" action="{{ route('school-years.store') }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-4">
                <label class="form-label">School Year (YYYY-YYYY)</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       placeholder="2025-2026" value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-plus-lg me-1"></i>Create
                </button>
            </div>
        </form>
    </div>
</div>

{{-- School Years List --}}
<div class="card">
    <div class="card-header"><i class="bi bi-calendar3 me-2 text-primary"></i>All School Years</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th>School Year</th><th>Students</th><th>Status</th><th class="text-end">Actions</th>
                </tr></thead>
                <tbody>
                @foreach($schoolYears as $year)
                <tr>
                    <td class="fw-600">{{ $year->name }}</td>
                    <td>{{ number_format($year->students_count) }}</td>
                    <td>
                        @if($year->is_active)
                            <span class="status-badge status-badge-success">Active</span>
                        @elseif($year->is_archived)
                            <span class="status-badge status-badge-neutral">Archived</span>
                        @else
                            <span class="status-badge status-badge-neutral">Inactive</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if(!$year->is_active && !$year->is_archived)
                        <form action="{{ route('school-years.activate', $year) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary" title="Set as Active">
                                <i class="bi bi-check2-circle me-1"></i>Activate
                            </button>
                        </form>
                        @endif

                        @if(!$year->is_active && !$year->is_archived)
                        <form action="{{ route('school-years.archive', $year) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Archive {{ $year->name }}? This will lock all its data.')">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary" title="Archive">
                                <i class="bi bi-archive me-1"></i>Archive
                            </button>
                        </form>
                        @elseif($year->is_archived)
                        <form action="{{ route('school-years.unarchive', $year) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Unarchive {{ $year->name }}? This will unlock its data and allow activation.')">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary" title="Unarchive">
                                <i class="bi bi-unlock me-1"></i>Unarchive
                            </button>
                        </form>
                        @endif

                        {{-- Promote --}}
                        @if(!$year->is_archived && $year->students_count > 0)
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#promoteModal" data-year-id="{{ $year->id }}"
                                data-year-name="{{ $year->name }}">
                            <i class="bi bi-arrow-up-circle me-1"></i>Promote
                        </button>
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Promote Modal --}}
<div class="modal fade" id="promoteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;border:none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title"><i class="bi bi-arrow-up-circle-fill text-primary me-2"></i>Promote Students</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="promoteForm" method="POST" action="">
                @csrf
                <div class="modal-body">
                    <p style="font-size:.88rem;" class="text-muted">
                        All students in <strong id="promoteYearName">—</strong> will be copied to the selected
                        school year with their grade level incremented by one.
                        Grade 6 students will graduate and will not be carried over.
                    </p>
                    <label class="form-label">Promote To (School Year)</label>
                    <select name="target_school_year_id" class="form-select" required>
                        <option value="">Select target year…</option>
                        @foreach($schoolYears->where('is_archived', false) as $y)
                        <option value="{{ $y->id }}">{{ $y->name }}{{ $y->is_active?' (Active)':'' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-arrow-up-circle me-1"></i>Promote Now
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('promoteModal').addEventListener('show.bs.modal', function (e) {
    const btn  = e.relatedTarget;
    const id   = btn.dataset.yearId;
    const name = btn.dataset.yearName;
    document.getElementById('promoteYearName').textContent = name;
    document.getElementById('promoteForm').action = '/school-years/' + id + '/promote';
});
</script>
@endpush
