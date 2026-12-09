@extends('layouts.main')

@section('title', 'Pharmacist Dashboard')

@section('content')
<h1 class="mb-4">Pharmacist Dashboard</h1>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">⏳ Pending Verification</h5>
                <p class="display-4 text-warning">{{ $data['pendingVerification'] }}</p>
                <a href="/orders" class="btn btn-sm btn-primary">Review Orders</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">🔄 Processing</h5>
                <p class="display-4 text-info">{{ $data['processingOrders'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Stats</h5>
    </div>
    <div class="card-body">
        <p><strong>Total Medicines:</strong> {{ $data['totalMedicines'] }}</p>
        <p><strong>Total Orders in System:</strong> {{ $data['totalOrders'] }}</p>
        <p><strong>Total Registered Users:</strong> {{ $data['totalUsers'] }}</p>
    </div>
</div>
@endsection
