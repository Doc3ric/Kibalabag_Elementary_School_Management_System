@extends('layouts.app')
@section('title', 'Add Section')
@section('page-title', 'Add New Section')

@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card">
    <div class="card-header"><i class="bi bi-building me-2 text-primary"></i>Section Details</div>
    <div class="card-body p-4">
    <form method="POST" action="{{ route('sections.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Grade Level <span class="text-danger">*</span></label>
            <select name="grade_level" class="form-select @error('grade_level') is-invalid @enderror" required>
                <option value="">Select Grade</option>
                @foreach(['kinder','1','2','3','4','5','6'] as $g)
                <option value="{{ $g }}" {{ old('grade_level')==$g?'selected':'' }}>
                    {{ $g==='kinder'?'Kinder':'Grade '.$g }}
                </option>
                @endforeach
            </select>
            @error('grade_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Section Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" placeholder="A" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="form-label">Class Adviser <span class="text-danger">*</span></label>
            <input type="text" name="adviser_name" class="form-control @error('adviser_name') is-invalid @enderror"
                   value="{{ old('adviser_name') }}" placeholder="Mrs. Santos" required>
            @error('adviser_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Section</button>
            <a href="{{ route('sections.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
    </div>
</div>
</div></div>
@endsection
