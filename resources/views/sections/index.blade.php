@extends('layouts.app')
@section('title', 'Sections & Grades')
@section('page-title', 'Sections & Grades')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('sections.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Section
    </a>
</div>

@foreach(['kinder','1','2','3','4','5','6'] as $grade)
@php
    $gradeSections = $sections->get($grade, collect());
    $gradeLabel    = $grade === 'kinder' ? 'Kinder' : 'Grade ' . $grade;
@endphp
@if($gradeSections->isEmpty()) @continue @endif

<div class="card mb-3">
    <div class="card-header d-flex align-items-center gap-2">
        <span class="badge" style="background:#eff6ff;color:#3b82f6;font-size:.75rem;">{{ $gradeLabel }}</span>
        <span style="font-size:.82rem;color:#64748b;">{{ $gradeSections->count() }} section(s)</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th>Section</th>
                    <th>Class Adviser</th>
                    <th>Students Enrolled</th>
                    <th class="text-end">Actions</th>
                </tr></thead>
                <tbody>
                @foreach($gradeSections as $section)
                <tr>
                    <td class="fw-600">
                        <a href="{{ route('sections.show', $section) }}" class="text-decoration-none">
                            Section {{ $section->name }}
                        </a>
                    </td>
                    <td>{{ $section->adviser_name }}</td>
                    <td>
                        <span class="status-badge status-badge-neutral">{{ $section->students_count }} students</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('sections.edit', $section) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('sections.destroy', $section) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete Section {{ $section->name }}? This cannot be undone.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endforeach

@if($sections->isEmpty())
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <i class="bi bi-building fs-2"></i>
                <div>No sections yet. Click "Add Section" to get started.</div>
            </div>
        </div>
    </div>
@endif
@endsection
