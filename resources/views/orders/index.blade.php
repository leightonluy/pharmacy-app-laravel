@extends('layouts.main')

@section('title', 'Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Orders</h1>
    @auth
        <a href="/orders/create" class="btn btn-primary">+ Create Order</a>
    @endauth
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Items</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>P{{ number_format($order->total_price, 2) }}</td>
                        <td>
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
                                @default
                                    <span class="badge bg-secondary">{{ $order->status }}</span>
                            @endswitch
                        </td>
                        <td>{{ $order->orderItems->count() }} item(s)</td>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="/orders/{{ $order->id }}" class="btn btn-sm btn-info">View</a>
                            @if(auth()->id() === $order->user_id || auth()->user()?->role !== 'customer')
                                @if($order->status === 'pending_verification' && auth()->user()?->role === 'pharmacist')
                                    <form method="POST" action="/orders/{{ $order->id }}/verify" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Verify</button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">No orders found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection
