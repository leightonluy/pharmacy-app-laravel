@extends('layouts.main')

@section('title', 'Create Order')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Create New Order</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="/orders" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Order Items</label>
                        <div id="items-container">
                            <div class="order-item border rounded p-3 mb-3">
                                <div class="row mb-2">
                                    <div class="col-md-8">
                                        <label class="form-label">Medicine</label>
                                        <select class="form-control medicine-select @error('items.0.medicine_id') is-invalid @enderror" 
                                                name="items[0][medicine_id]" required>
                                            <option value="">-- Select Medicine --</option>
                                            @foreach($medicines as $medicine)
                                                <option value="{{ $medicine->id }}">
                                                    {{ $medicine->name }} - {{ $medicine->dosage }} (${{number_format($medicine->price, 2) }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Quantity</label>
                                        <input type="number" class="form-control @error('items.0.quantity') is-invalid @enderror" 
                                               name="items[0][quantity]" min="1" value="1" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary" id="add-item">+ Add Another Item</button>
                    </div>

                    <div class="mb-3">
                        <label for="prescription_file" class="form-label">Prescription File (if needed)</label>
                        <input type="file" class="form-control @error('prescription_file') is-invalid @enderror" 
                               id="prescription_file" name="prescription_file" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="form-text text-muted">Accepted: PDF, JPG, JPEG, PNG (Max 5MB)</small>
                        @error('prescription_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Create Order</button>
                        <a href="/orders" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let itemCount = 1;
document.getElementById('add-item').addEventListener('click', function() {
    const container = document.getElementById('items-container');
    const itemHtml = `
        <div class="order-item border rounded p-3 mb-3">
            <div class="row mb-2">
                <div class="col-md-8">
                    <label class="form-label">Medicine</label>
                    <select class="form-control medicine-select" name="items[${itemCount}][medicine_id]" required>
                        <option value="">-- Select Medicine --</option>
                        @foreach($medicines as $medicine)
                            <option value="{{ $medicine->id }}">
                                {{ $medicine->name }} - {{ $medicine->dosage }} (${{ number_format($medicine->price, 2) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" class="form-control" name="items[${itemCount}][quantity]" min="1" value="1" required>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-sm btn-danger remove-item">Remove</button>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', itemHtml);
    itemCount++;
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-item')) {
        e.target.closest('.order-item').remove();
    }
});
</script>
@endsection
