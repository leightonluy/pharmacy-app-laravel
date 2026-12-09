@extends('layouts.main')

@section('title', 'Medicine Details')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">{{ $medicine->name }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Generic Name</h6>
                        <p>{{ $medicine->generic_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Price</h6>
                        <p class="h5 text-success">P{{ number_format($medicine->price, 2) }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Dosage</h6>
                        <p>{{ $medicine->dosage }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Form</h6>
                        <p>{{ $medicine->form }}</p>
                    </div>
                </div>

                @if($medicine->description)
                    <div class="mb-3">
                        <h6 class="text-muted">Description</h6>
                        <p>{{ $medicine->description }}</p>
                    </div>
                @endif

                <div class="mb-3">
                    <h6 class="text-muted">Requires Prescription</h6>
                    <p>
                        @if($medicine->is_prescription)
                            <span class="badge bg-warning">Yes - Prescription Required</span>
                        @else
                            <span class="badge bg-success">No - Available Over Counter</span>
                        @endif
                    </p>
                </div>

                <div class="d-flex gap-2">
                    <a href="/medicines/{{ $medicine->id }}/edit" class="btn btn-warning">Edit</a>
                    <form method="POST" action="/medicines/{{ $medicine->id }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                    <a href="/medicines" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Available Batches</h5>
            </div>
            <div class="card-body">
                @if($medicine->batches->count() > 0)
                    <div class="list-group">
                        @foreach($medicine->batches as $batch)
                            <a href="/batches/{{ $batch->id }}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $batch->batch_number }}</h6>
                                    <small>{{ $batch->quantity }} units</small>
                                </div>
                                <small class="text-muted">Expires: {{ $batch->expiry_date->format('Y-m-d') }}</small>
                            </a>
                        @endforeach
                    </div>
                    <hr>
                    <strong>Total Stock: </strong>{{ $medicine->getAvailableStock() }} units
                @else
                    <p class="text-muted">No batches available</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
