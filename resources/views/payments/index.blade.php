@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Payment History</h2>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Order ID</th>
            <th>Rice Product</th>
            <th>Amount</th>
            <th>Payment Method</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse($payments as $payment)
            <tr>
                <td>{{ $payment->id }}</td>
                <td>{{ $payment->order_id }}</td>
                <td>{{ $payment->order->riceProduct->name }}</td>
                <td>₱{{ number_format($payment->amount, 2) }}</td>
                <td>{{ $payment->payment_method }}</td>
                <td>
                    <span class="badge bg-{{ $payment->payment_status === 'paid' ? 'success' : 'danger' }}">
                        {{ ucfirst($payment->payment_status) }}
                    </span>
                </td>
                <td>{{ $payment->created_at->format('Y-m-d H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">No payments found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
