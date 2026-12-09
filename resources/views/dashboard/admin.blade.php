@extends('layouts.main')

@section('title', 'Admin Dashboard')

@section('content')
<h1 class="mb-4">Admin Dashboard</h1>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">💊 Medicines</h5>
                <p class="display-4">{{ $data['totalMedicines'] }}</p>
                <a href="/medicines" class="btn btn-sm btn-primary">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">📋 Orders</h5>
                <p class="display-4">{{ $data['totalOrders'] }}</p>
                <a href="/orders" class="btn btn-sm btn-primary">View</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">👥 Users</h5>
                <p class="display-4">{{ $data['totalUsers'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Recent Orders</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data['recentOrders'] as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>${{ number_format($order->total_price, 2) }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $order->status }}</span>
                        </td>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td><a href="/orders/{{ $order->id }}" class="btn btn-sm btn-info">View</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-3">No orders yet</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
