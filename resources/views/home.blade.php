@extends('layouts.main')

@section('title', 'Home - Pharmacy System')

@section('content')
<div class="jumbotron text-center mb-5">
    <h1 class="display-4">Welcome to Pharmacy System</h1>
    <p class="lead">Manage medicines, batches, and orders efficiently</p>
    @guest
        <a href="/login" class="btn btn-primary btn-lg me-2">Login</a>
        <a href="/register" class="btn btn-secondary btn-lg">Register</a>
    @else
        <a href="/dashboard" class="btn btn-primary btn-lg">Go to Dashboard</a>
    @endguest
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">💊 Medicines</h5>
                <p class="card-text">Browse and manage medicines in our system</p>
                <a href="/medicines" class="btn btn-sm btn-primary">View Medicines</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">📦 Batches</h5>
                <p class="card-text">Track medicine batches and expiry dates</p>
                <a href="/batches" class="btn btn-sm btn-primary">View Batches</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">📋 Orders</h5>
                <p class="card-text">Manage your medicine orders</p>
                @auth
                    <a href="/orders" class="btn btn-sm btn-primary">View Orders</a>
                @else
                    <a href="/login" class="btn btn-sm btn-primary">Login to Order</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
