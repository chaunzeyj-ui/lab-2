@extends('layouts.app')

@section('title', 'Rice Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Rice Products</h2>
    <a href="{{ route('rice.create') }}" class="btn btn-primary">Add New Rice Product</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price per KG</th>
            <th>Stock Quantity</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($riceProducts as $rice)
            <tr>
                <td>{{ $rice->id }}</td>
                <td>{{ $rice->name }}</td>
                <td>₱{{ number_format($rice->price_per_kg, 2) }}</td>
                <td>{{ $rice->stock_quantity }} kg</td>
                <td>{{ $rice->description }}</td>
                <td>
                    <a href="{{ route('rice.edit', $rice->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form method="POST" action="{{ route('rice.destroy', $rice->id) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No rice products found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
