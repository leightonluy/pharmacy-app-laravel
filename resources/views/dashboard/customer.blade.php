@extends('layouts.main')

@section('title', 'Customer Dashboard')

@section('content')
<h1 class="mb-4">My Dashboard</h1>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">📋 My Orders</h5>
                <p class="display-4">{{ $data['myOrders'] }}</p>
                <a href="/orders" class="btn btn-sm btn-primary">View Orders</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">⏳ Pending Payment</h5>
                <p class="display-4">{{ $data['pendingOrders'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Quick Actions</h5>
    </div>
    <div class="card-body">
        <a href="/medicines" class="btn btn-primary me-2">Browse Medicines</a>
        <a href="/orders/create" class="btn btn-success">Create New Order</a>
    </div>
</div>
@endsection
