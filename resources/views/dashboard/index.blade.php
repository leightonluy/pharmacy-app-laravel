@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<h1 class="mb-4">Dashboard</h1>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">💊 Total Medicines</h5>
                <p class="display-4">{{ $data['totalMedicines'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">📋 Total Orders</h5>
                <p class="display-4">{{ $data['totalOrders'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">👥 Total Users</h5>
                <p class="display-4">{{ $data['totalUsers'] }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
