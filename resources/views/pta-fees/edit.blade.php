@extends('layouts.app')
@section('title', 'Edit PTA Fee')
@section('page-title', 'Edit PTA Fee')

@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card">
    <div class="card-header"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit PTA Fee</div>
    <div class="card-body p-4">
    <form method="POST" action="{{ route('pta-fees.update', $ptaFee) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">School Year</label>
            <input type="text" class="form-control" value="{{ $ptaFee->schoolYear->name }}" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label">Description <span class="text-danger">*</span></label>
            <input type="text" name="description" class="form-control @error('description') is-invalid @enderror"
                   value="{{ old('description', $ptaFee->description) }}" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Amount (₱) <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text">₱</span>
                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror"
                       value="{{ old('amount', $ptaFee->amount) }}" min="1" step="0.01" required>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Fee</button>
            <a href="{{ route('pta-fees.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
    </div>
</div>
</div></div>
@endsection
