@extends('layouts.app')
@section('title', 'Section ' . $section->name)
@section('page-title', 'Section Details')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('sections.index') }}" class="btn btn-sm btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i> Back to Sections
    </a>
    <h5 class="mb-0 text-dark fw-bold">Grade {{ $section->grade_level === 'kinder' ? 'Kinder' : $section->grade_level }} - Section {{ $section->name }}</h5>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card h-100" style="border-left: 4px solid var(--primary);">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase mb-1">Class Adviser</div>
                <div class="fs-5 fw-bold text-dark">{{ $section->adviser_name }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100" style="border-left: 4px solid var(--info);">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase mb-1">Enrolled Students</div>
                <div class="fs-5 fw-bold text-dark">
                    {{ $section->students->count() }}
                    <i class="bi bi-people text-info ms-2"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-primary bg-gradient text-white py-3" style="border-radius: 12px 12px 0 0 !important;">
        <i class="bi bi-person-lines-fill me-2"></i>Student List
    </div>
    <div class="card-body p-0">
        @if($section->students->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-person-x display-5 d-block mb-2"></i>
                No students enrolled in this section.
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th width="50" class="text-center">#</th>
                        <th>Student Name</th>
                        <th>Parent / Guardian</th>
                        <th>School Year</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($section->students as $i => $student)
                    <tr>
                        <td class="text-muted text-center" style="font-size: .85rem;">{{ $i + 1 }}</td>
                        <td class="fw-500 text-dark">
                            {{ mb_strtoupper($student->last_name) }}, {{ $student->first_name }} {{ $student->middle_name }}
                        </td>
                        <td>
                            @if($student->parent)
                                <a href="{{ route('parents.show', $student->parent) }}" class="text-decoration-none fw-500">
                                    {{ $student->parent->full_name }}
                                </a>
                            @else
                                <span class="badge bg-secondary">No Parent Recorded</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge border border-secondary text-secondary">
                                SY {{ $student->schoolYear->name ?? '—' }}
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
@endsection
