@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="text-center mt-5">
    <h1>Welcome to Rice Business Management</h1>
    <p class="lead">Manage your rice products, orders, and payments in one centralized system.</p>
    <div class="mt-4">
        <a href="{{ route('rice.index') }}" class="btn btn-primary btn-lg">Manage Rice Products</a>
        <a href="{{ route('orders.index') }}" class="btn btn-success btn-lg">Manage Orders</a>
        <a href="{{ route('payments.index') }}" class="btn btn-info btn-lg">Manage Payments</a>
    </div>
</div>
@endsection
