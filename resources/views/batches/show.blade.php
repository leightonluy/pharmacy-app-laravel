@extends('layouts.main')

@section('title', 'Batch Details')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">{{ $batch->batch_number }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Medicine</h6>
                        <p>
                            <a href="/medicines/{{ $batch->medicine->id }}">{{ $batch->medicine->name }}</a>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Quantity</h6>
                        <p class="h5">{{ $batch->quantity }} units</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Expiry Date</h6>
                        <p>{{ $batch->expiry_date->format('Y-m-d') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Status</h6>
                        <p>
                            @if($batch->isExpired())
                                <span class="badge bg-danger">Expired</span>
                            @elseif($batch->quantity == 0)
                                <span class="badge bg-warning">Out of Stock</span>
                            @else
                                <span class="badge bg-success">In Stock</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted">Generic Name</h6>
                    <p>{{ $batch->medicine->generic_name }}</p>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted">Dosage & Form</h6>
                    <p>{{ $batch->medicine->dosage }} - {{ $batch->medicine->form }}</p>
                </div>

                <div class="d-flex gap-2">
                    <a href="/batches/{{ $batch->id }}/edit" class="btn btn-warning">Edit</a>
                    <form method="POST" action="/batches/{{ $batch->id }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                    <a href="/batches" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
