@extends('layouts.main')

@section('title', 'Edit Order #' . $order->id)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Edit Order #{{ $order->id }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="/orders/{{ $order->id }}">
                    @csrf
                    @method('PUT')
                    
                    @if(auth()->user()->role === 'customer')
                        <!-- Customer can edit order items -->
                        <div class="mb-4">
                            <h5 class="mb-3">Order Items</h5>
                            <div id="order-items">
                                @foreach($order->orderItems as $index => $item)
                                    <div class="card mb-3 order-item" data-index="{{ $index }}">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-5">
                                                    <label class="form-label">Medicine</label>
                                                    <select class="form-control @error('items.'.$index.'.medicine_id') is-invalid @enderror" 
                                                            name="items[{{ $index }}][medicine_id]" required>
                                                        <option value="">Select Medicine</option>
                                                        @foreach($medicines as $medicine)
                                                            <option value="{{ $medicine->id }}" 
                                                                    data-price="{{ $medicine->price }}"
                                                                    {{ old('items.'.$index.'.medicine_id', $item->medicine_id) == $medicine->id ? 'selected' : '' }}>
                                                                {{ $medicine->name }} - ${{ number_format($medicine->price, 2) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('items.'.$index.'.medicine_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Quantity</label>
                                                    <input type="number" 
                                                           class="form-control @error('items.'.$index.'.quantity') is-invalid @enderror" 
                                                           name="items[{{ $index }}][quantity]" 
                                                           value="{{ old('items.'.$index.'.quantity', $item->quantity) }}" 
                                                           min="1" required>
                                                    @error('items.'.$index.'.quantity')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Subtotal</label>
                                                    <input type="text" class="form-control item-subtotal" readonly 
                                                           value="${{ number_format($item->quantity * $item->price, 2) }}">
                                                </div>
                                                <div class="col-md-1">
                                                    <label class="form-label d-block">&nbsp;</label>
                                                    <button type="button" class="btn btn-danger btn-sm remove-item" 
                                                            {{ count($order->orderItems) <= 1 ? 'disabled' : '' }}>
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <button type="button" class="btn btn-success mb-3" id="add-item">
                                <i class="bi bi-plus-circle"></i> Add Item
                            </button>

                            <div class="alert alert-info">
                                <strong>Total: $<span id="order-total">{{ number_format($order->total_price, 2) }}</span></strong>
                            </div>

                            @error('items')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Order Status</label>
                            <input type="text" class="form-control" 
                                   value="{{ ucfirst(str_replace('_', ' ', $order->status)) }}" readonly>
                            <small class="text-muted">Status can only be changed by admin or pharmacist</small>
                        </div>
                    @else
                        <!-- Admin/Pharmacist can only edit status -->
                        <div class="mb-3">
                            <h5 class="mb-3">Order Items (Read-only)</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Medicine</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->orderItems as $item)
                                            <tr>
                                                <td>{{ $item->medicine->name }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>${{ number_format($item->price, 2) }}</td>
                                                <td>${{ number_format($item->quantity * $item->price, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end">Total:</th>
                                            <th>${{ number_format($order->total_price, 2) }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Order Status</label>
                            <select class="form-control @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                @if(auth()->user()->role === 'admin')
                                    <!-- Admin can change between: Not Paid, Pending, Paid -->
                                    <option value="pending_payment" {{ old('status', $order->status) === 'pending_payment' ? 'selected' : '' }}>
                                        💰 Not Paid
                                    </option>
                                    <option value="processing" {{ old('status', $order->status) === 'processing' ? 'selected' : '' }}>
                                        ⏳ Pending
                                    </option>
                                    <option value="completed" {{ old('status', $order->status) === 'completed' ? 'selected' : '' }}>
                                        ✅ Paid
                                    </option>
                                @elseif(auth()->user()->role === 'pharmacist')
                                    <!-- Pharmacist can only set to processing or rejected -->
                                    <option value="pending_verification" {{ old('status', $order->status) === 'pending_verification' ? 'selected' : '' }}>
                                        Pending Verification
                                    </option>
                                    <option value="processing" {{ old('status', $order->status) === 'processing' ? 'selected' : '' }}>
                                        Processing
                                    </option>
                                    <option value="rejected" {{ old('status', $order->status) === 'rejected' ? 'selected' : '' }}>
                                        Rejected
                                    </option>
                                @endif
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3" id="rejection-reason-div" style="display: none;">
                            <label for="rejection_reason" class="form-label">Rejection Reason</label>
                            <textarea class="form-control @error('rejection_reason') is-invalid @enderror" 
                                      id="rejection_reason" name="rejection_reason" rows="3" 
                                      placeholder="Explain why this order is being rejected...">{{ old('rejection_reason', $order->rejection_reason) }}</textarea>
                            @error('rejection_reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Order</button>
                        <a href="/orders/{{ $order->id }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->role === 'customer')
<script>
let itemIndex = {{ count($order->orderItems) }};

// Add new item
document.getElementById('add-item').addEventListener('click', function() {
    const container = document.getElementById('order-items');
    const newItem = `
        <div class="card mb-3 order-item" data-index="${itemIndex}">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <label class="form-label">Medicine</label>
                        <select class="form-control medicine-select" name="items[${itemIndex}][medicine_id]" required>
                            <option value="">Select Medicine</option>
                            @foreach($medicines as $medicine)
                                <option value="{{ $medicine->id }}" data-price="{{ $medicine->price }}">
                                    {{ $medicine->name }} - ${{ number_format($medicine->price, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control quantity-input" name="items[${itemIndex}][quantity]" value="1" min="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Subtotal</label>
                        <input type="text" class="form-control item-subtotal" readonly value="$0.00">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label d-block">&nbsp;</label>
                        <button type="button" class="btn btn-danger btn-sm remove-item">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newItem);
    itemIndex++;
    updateRemoveButtons();
    attachEventListeners();
});

// Remove item
function attachEventListeners() {
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.replaceWith(btn.cloneNode(true));
    });
    
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.order-item').remove();
            updateRemoveButtons();
            calculateTotal();
        });
    });

    document.querySelectorAll('.medicine-select').forEach(select => {
        select.replaceWith(select.cloneNode(true));
    });

    document.querySelectorAll('.medicine-select, .quantity-input').forEach(input => {
        input.addEventListener('change', calculateTotal);
        input.addEventListener('input', calculateTotal);
    });
}

function updateRemoveButtons() {
    const items = document.querySelectorAll('.order-item');
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.disabled = items.length <= 1;
    });
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.order-item').forEach(item => {
        const select = item.querySelector('.medicine-select');
        const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
        const price = parseFloat(select.options[select.selectedIndex]?.dataset?.price || 0);
        const subtotal = quantity * price;
        
        item.querySelector('.item-subtotal').value = '$' + subtotal.toFixed(2);
        total += subtotal;
    });
    
    document.getElementById('order-total').textContent = total.toFixed(2);
}

attachEventListeners();
calculateTotal();
</script>
@else
<script>
const statusSelect = document.getElementById('status');
const rejectionDiv = document.getElementById('rejection-reason-div');

function toggleRejectionReason() {
    if (statusSelect.value === 'rejected') {
        rejectionDiv.style.display = 'block';
    } else {
        rejectionDiv.style.display = 'none';
    }
}

statusSelect.addEventListener('change', toggleRejectionReason);
toggleRejectionReason();
</script>
@endif
@endsection
