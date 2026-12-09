@extends('layouts.main')

@section('title', 'Batches')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Medicine Batches</h1>
    @if(auth()->user() && (auth()->user()->role === 'admin' || auth()->user()->role === 'pharmacist'))
        <a href="/batches/create" class="btn btn-primary">+ Add Batch</a>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Medicine</th>
                    <th>Batch Number</th>
                    <th>Quantity</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($batches as $batch)
                    <tr>
                        <td>{{ $batch->id }}</td>
                        <td>
                            <a href="/medicines/{{ $batch->medicine->id }}">{{ $batch->medicine->name }}</a>
                        </td>
                        <td><strong>{{ $batch->batch_number }}</strong></td>
                        <td>{{ $batch->quantity }}</td>
                        <td>{{ $batch->expiry_date->format('Y-m-d') }}</td>
                        <td>
                            @if($batch->isExpired())
                                <span class="badge bg-danger">Expired</span>
                            @elseif($batch->quantity == 0)
                                <span class="badge bg-warning">Out of Stock</span>
                            @else
                                <span class="badge bg-success">In Stock</span>
                            @endif
                        </td>
                        <td>
                            <a href="/batches/{{ $batch->id }}" class="btn btn-sm btn-info">View</a>
                            @if(auth()->user() && (auth()->user()->role === 'admin' || auth()->user()->role === 'pharmacist'))
                                <a href="/batches/{{ $batch->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="/batches/{{ $batch->id }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            @endif
                        </td>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">No batches found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $batches->links() }}
</div>
@endsection
