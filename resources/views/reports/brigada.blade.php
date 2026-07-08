@extends('layouts.app')
@section('title', 'Brigada Summary')
@section('page-title', 'Brigada Summary')

@section('content')
{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">School Year</label>
                <select name="school_year_id" class="form-select">
                    @foreach($schoolYears as $y)
                    <option value="{{ $y->id }}" {{ $selectedYear?->id==$y->id?'selected':'' }}>
                        SY {{ $y->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-patch-check-fill text-success me-1"></i>
        <span>Brigada Completion Summary</span>
        @if($parents->count())
            <span class="badge bg-secondary ms-1">{{ $parents->count() }} Parents</span>
        @endif
    </div>
    <div class="card-body p-0">
        @if(!$selectedYear)
            <div class="text-center py-5 text-muted">Select a school year to view Brigada summary.</div>
        @elseif($parents->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                No parents found for this school year.
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th>#</th><th>Parent Name</th><th>Children Enrolled</th>
                    <th>4Ps Beneficiary?</th><th>Brigada Status</th>
                </tr></thead>
                <tbody>
                @foreach($parents->values() as $i => $p)
                <tr>
                    <td class="text-muted" style="font-size:.75rem;">{{ $i+1 }}</td>
                    <td>
                        <a href="{{ route('parents.show', $p) }}" class="fw-500 text-dark text-decoration-none">
                            {{ $p->full_name }}
                        </a>
                    </td>
                    <td>
                        <div class="small">
                            @foreach($p->children as $c)
                                <div>&bull; {{ $c->first_name }} ({{ $c->grade_label }})</div>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        @if($p->is_4ps)
                            <span class="badge bg-success">4Ps</span>
                        @else
                            <span class="text-muted small">No</span>
                        @endif
                    </td>
                    <td>
                        @if($p->is_4ps)
                            @php
                                $completedCount = is_array($p->brigada_months) ? count($p->brigada_months) : 0;
                            @endphp
                            <span class="badge bg-info text-dark">Monthly ({{ $completedCount }}/12)</span>
                        @else
                            @if($p->brigada_completed)
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
