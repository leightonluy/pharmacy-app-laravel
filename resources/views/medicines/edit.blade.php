@extends('layouts.main')

@section('title', 'Edit Medicine')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Edit Medicine</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="/medicines/{{ $medicine->id }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Medicine Name (Brand Name)</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $medicine->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="generic_name" class="form-label">Generic Name</label>
                        <input type="text" class="form-control @error('generic_name') is-invalid @enderror" 
                               id="generic_name" name="generic_name" value="{{ old('generic_name', $medicine->generic_name) }}" required>
                        @error('generic_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="dosage" class="form-label">Dosage</label>
                        <input type="text" class="form-control @error('dosage') is-invalid @enderror" 
                               id="dosage" name="dosage" value="{{ old('dosage', $medicine->dosage) }}" required>
                        @error('dosage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="form" class="form-label">Form</label>
                        <input type="text" class="form-control @error('form') is-invalid @enderror" 
                               id="form" name="form" value="{{ old('form', $medicine->form) }}" required>
                        @error('form')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description', $medicine->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Price (P)</label>
                        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                               id="price" name="price" value="{{ old('price', $medicine->price) }}" required>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_prescription" name="is_prescription" 
                               value="1" {{ old('is_prescription', $medicine->is_prescription) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_prescription">Requires Prescription</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Medicine</button>
                        <a href="/medicines/{{ $medicine->id }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
