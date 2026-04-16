@extends('layouts.app')

@section('title', 'Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Orders</h2>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">Create New Order</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Rice Product</th>
            <th>Quantity (KG)</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th>Payment</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->riceProduct->name }}</td>
                <td>{{ $order->quantity }}</td>
                <td>₱{{ number_format($order->total_amount, 2) }}</td>
                <td>
                    <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td>
                    @if($order->payment)
                        <span class="badge bg-{{ $order->payment->payment_status === 'paid' ? 'success' : 'danger' }}">
                            {{ ucfirst($order->payment->payment_status) }}
                        </span>
                    @else
                        <span class="badge bg-secondary">No Payment</span>
                    @endif
                </td>
                <td>
                    @if(!$order->payment || $order->payment->payment_status === 'unpaid')
                        <a href="{{ route('payments.for-order', $order->id) }}" class="btn btn-sm btn-success">Pay</a>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">No orders found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
