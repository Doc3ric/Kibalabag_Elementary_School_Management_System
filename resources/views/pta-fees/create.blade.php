@extends('layouts.app')
@section('title', 'Add PTA Fee')
@section('page-title', 'Add PTA Fee')

@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card">
    <div class="card-header"><i class="bi bi-tag-fill me-2 text-primary"></i>PTA Fee Details</div>
    <div class="card-body p-4">
    <form method="POST" action="{{ route('pta-fees.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">School Year <span class="text-danger">*</span></label>
            <select name="school_year_id" class="form-select @error('school_year_id') is-invalid @enderror" required>
                <option value="">Select School Year</option>
                @foreach($schoolYears as $y)
                <option value="{{ $y->id }}" {{ old('school_year_id')==$y->id?'selected':'' }}>
                    {{ $y->name }}{{ $y->is_active?' (Active)':'' }}
                </option>
                @endforeach
            </select>
            @error('school_year_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Description <span class="text-danger">*</span></label>
            <input type="text" name="description" class="form-control @error('description') is-invalid @enderror"
                   value="{{ old('description', 'PTA Membership Fee') }}" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Amount (₱) <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text">₱</span>
                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror"
                       value="{{ old('amount', '500') }}" min="1" step="0.01" required>
                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Fee</button>
            <a href="{{ route('pta-fees.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
    </div>
</div>
</div></div>
@endsection
