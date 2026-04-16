@extends('layouts.app')

@section('title', 'Process Payment')

@section('content')
<h2>Process Payment for Order #{{ $order->id }}</h2>

<div class="card mb-3">
    <div class="card-body">
        <h5 class="card-title">Order Details</h5>
        <p><strong>Rice Product:</strong> {{ $order->riceProduct->name }}</p>
        <p><strong>Quantity:</strong> {{ $order->quantity }} kg</p>
        <p><strong>Total Amount:</strong> ₱{{ number_format($order->total_amount, 2) }}</p>
    </div>
</div>

<form method="POST" action="{{ route('payments.store-for-order', $order->id) }}">
    @csrf
    <div class="mb-3">
        <label for="payment_method" class="form-label">Payment Method</label>
        <select class="form-control" id="payment_method" name="payment_method" required>
            <option value="">-- Select --</option>
            <option value="Cash">Cash</option>
            <option value="Credit Card">Credit Card</option>
            <option value="Debit Card">Debit Card</option>
            <option value="Bank Transfer">Bank Transfer</option>
            <option value="Gcash">Gcash</option>
        </select>
        @error('payment_method')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-success">Process Payment</button>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
