@extends('layouts.app')
@section('title', 'Edit Section')
@section('page-title', 'Edit Section')

@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card">
    <div class="card-header"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Section</div>
    <div class="card-body p-4">
    <form method="POST" action="{{ route('sections.update', $section) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Grade Level <span class="text-danger">*</span></label>
            <select name="grade_level" class="form-select @error('grade_level') is-invalid @enderror" required>
                @foreach(['kinder','1','2','3','4','5','6'] as $g)
                <option value="{{ $g }}" {{ old('grade_level',$section->grade_level)==$g?'selected':'' }}>
                    {{ $g==='kinder'?'Kinder':'Grade '.$g }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Section Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $section->name) }}" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Class Adviser <span class="text-danger">*</span></label>
            <input type="text" name="adviser_name" class="form-control @error('adviser_name') is-invalid @enderror"
                   value="{{ old('adviser_name', $section->adviser_name) }}" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Section</button>
            <a href="{{ route('sections.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
    </div>
</div>
</div></div>
@endsection
