@extends('layouts.main')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Order #{{ $order->id }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Customer</h6>
                        <p>{{ $order->user->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Order Date</h6>
                        <p>{{ $order->created_at->format('Y-m-d H:i') }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Total Price</h6>
                        <p class="h5 text-success">P{{ number_format($order->total_price, 2) }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Status</h6>
                        <p>
                            @switch($order->status)
                                @case('pending_payment')
                                    <span class="badge bg-warning">Pending Payment</span>
                                    @break
                                @case('pending_verification')
                                    <span class="badge bg-info">Pending Verification</span>
                                    @break
                                @case('processing')
                                    <span class="badge bg-primary">Processing</span>
                                    @break
                                @case('completed')
                                    <span class="badge bg-success">Completed</span>
                                    @break
                                @case('rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                    @break
                            @endswitch
                        </p>
                    </div>
                </div>

                @if($order->prescription_file)
                    <div class="mb-3">
                        <h6 class="text-muted">Prescription File</h6>
                        <a href="#" class="btn btn-sm btn-secondary">Download Prescription</a>
                    </div>
                @endif

                @if($order->rejection_reason)
                    <div class="alert alert-danger mb-3">
                        <strong>Rejection Reason:</strong> {{ $order->rejection_reason }}
                    </div>
                @endif

                <div class="mb-3">
                    <h6 class="text-muted">Verified By</h6>
                    <p>{{ $order->verifier?->name ?? 'Not verified yet' }}</p>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Order Items</h5>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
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
                                <td>
                                    <a href="/medicines/{{ $item->medicine->id }}">{{ $item->medicine->name }}</a>
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>P{{ number_format($item->price, 2) }}</td>
                                <td>P{{ number_format($item->quantity * $item->price, 2) }}</td>
                            </tr>
                        @endforeach
                        <tr class="table-light">
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td><strong>${{ number_format($order->total_price, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            <div class="btn-group">
                @if(auth()->user()?->role === 'admin')
                    <a href="/orders/{{ $order->id }}/edit" class="btn btn-warning">✏️ Edit Order Status</a>
                @elseif(auth()->id() === $order->user_id && $order->status === 'pending_payment')
                    <a href="/orders/{{ $order->id }}/edit" class="btn btn-warning">Edit Order</a>
                @endif
                
                @if(auth()->user()?->role === 'pharmacist' && $order->status === 'pending_verification')
                    <form method="POST" action="/orders/{{ $order->id }}/verify" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success">Verify Order</button>
                    </form>
                @endif

                @if(auth()->id() === $order->user_id || auth()->user()?->role !== 'customer')
                    @if($order->status !== 'completed' && $order->status !== 'rejected')
                        <form method="POST" action="/orders/{{ $order->id }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete Order</button>
                        </form>
                    @endif
                @endif
                
                <a href="/orders" class="btn btn-secondary">Back to Orders</a>
            </div>
        </div>
    </div>
</div>
@endsection
