@extends('layouts.app')
@section('title', 'PTA Fee Setup')
@section('page-title', 'PTA Fee Setup')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('pta-fees.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Fee
    </a>
</div>

@foreach($schoolYears as $year)
@php $fees = $year->ptaFees; @endphp
@if($fees->isEmpty()) @continue @endif
<div class="card mb-3">
    <div class="card-header d-flex align-items-center gap-2">
        <span class="fw-600">SY {{ $year->name }}</span>
        @if($year->is_active)<span class="status-badge status-badge-success ms-1">Active</span>@endif
        @if($year->is_archived)<span class="status-badge status-badge-neutral ms-1">Archived</span>@endif
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th>Description</th><th>Amount</th><th>Created</th>
                @if(!$year->is_archived)<th class="text-end">Actions</th>@endif
            </tr></thead>
            <tbody>
            @foreach($fees as $fee)
            <tr>
                <td class="fw-500">{{ $fee->description }}</td>
                <td class="fw-700 text-dark">₱{{ number_format($fee->amount, 2) }}</td>
                <td style="font-size:.78rem;color:#64748b;">{{ $fee->created_at->format('M d, Y') }}</td>
                @if(!$year->is_archived)
                <td class="text-end">
                    <a href="{{ route('pta-fees.edit', $fee) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('pta-fees.destroy', $fee) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this fee?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                    </form>
                </td>
                @endif
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endforeach

@if($schoolYears->pluck('ptaFees')->flatten()->isEmpty())
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <i class="bi bi-tag fs-2"></i>
                <div>No fees set up yet. Click "Add Fee" to create one.</div>
            </div>
        </div>
    </div>
@endif
@endsection
