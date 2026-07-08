@extends('layouts.app')
@section('title', '4Ps Beneficiaries')
@section('page-title', '4Ps Beneficiaries & Brigada Matrix')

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
        <i class="bi bi-people-fill text-primary me-1"></i>
        <span>4Ps Beneficiaries</span>
        @if($parents->count())
            <span class="badge bg-secondary ms-1">{{ $parents->count() }} 4Ps Parents</span>
        @endif
    </div>
    <div class="card-body p-0">
        @if(!$selectedYear)
            <div class="text-center py-5 text-muted">Select a school year to view 4Ps beneficiaries.</div>
        @elseif($parents->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                No 4Ps beneficiaries found for this school year.
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0 table-bordered">
                <thead>
                    <tr>
                        <th rowspan="2" class="align-middle border-end">Parent Name</th>
                        <th colspan="12" class="text-center bg-light">Monthly Brigada Tracking</th>
                    </tr>
                    <tr>
                        @foreach(['Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar','Apr','May','Jun','Jul'] as $m)
                            <th class="text-center" style="font-size:.65rem; width:5%;">{{ $m }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                @foreach($parents->values() as $i => $p)
                <tr>
                    <td class="border-end">
                        <a href="{{ route('parents.show', $p) }}" class="fw-500 text-dark text-decoration-none">
                            {{ $p->full_name }}
                        </a>
                    </td>
                    @php $monthsArr = is_array($p->brigada_months) ? $p->brigada_months : []; @endphp
                    @foreach(['August','September','October','November','December','January','February','March','April','May','June','July'] as $m)
                        <td class="text-center">
                            @if(in_array($m, $monthsArr))
                                <i class="bi bi-check-circle-fill text-success" style="font-size: 1.1rem;"></i>
                            @else
                                <i class="bi bi-dash text-muted"></i>
                            @endif
                        </td>
                    @endforeach
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
