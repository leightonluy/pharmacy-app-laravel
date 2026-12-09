@extends('layouts.main')

@section('title', 'Medicines')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Medicines</h1>
    @if(auth()->user() && (auth()->user()->role === 'admin' || auth()->user()->role === 'pharmacist'))
        <a href="/medicines/create" class="btn btn-primary">+ Add Medicine</a>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Generic Name</th>
                    <th>Dosage</th>
                    <th>Form</th>
                    <th>Price</th>
                    <th>Prescription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($medicines as $medicine)
                    <tr>
                        <td>{{ $medicine->id }}</td>
                        <td><strong>{{ $medicine->name }}</strong></td>
                        <td>{{ $medicine->generic_name }}</td>
                        <td>{{ $medicine->dosage }}</td>
                        <td>{{ $medicine->form }}</td>
                        <td>P{{ number_format($medicine->price, 2) }}</td>
                        <td>
                            @if($medicine->is_prescription)
                                <span class="badge bg-warning">Yes</span>
                            @else
                                <span class="badge bg-success">No</span>
                            @endif
                        </td>
                        <td>
                            <a href="/medicines/{{ $medicine->id }}" class="btn btn-sm btn-info">View</a>
                            @if(auth()->user() && (auth()->user()->role === 'admin' || auth()->user()->role === 'pharmacist'))
                                <a href="/medicines/{{ $medicine->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="/medicines/{{ $medicine->id }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">No medicines found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $medicines->links() }}
</div>
@endsection
