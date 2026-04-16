@extends('layouts.app')

@section('title', 'Edit Rice Product')

@section('content')
<h2>Edit Rice Product</h2>
<form method="POST" action="{{ route('rice.update', $rice->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Rice Name</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ $rice->name }}" required>
        @error('name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="price_per_kg" class="form-label">Price per KG</label>
        <input type="number" step="0.01" class="form-control" id="price_per_kg" name="price_per_kg" value="{{ $rice->price_per_kg }}" required>
        @error('price_per_kg')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="stock_quantity" class="form-label">Stock Quantity (KG)</label>
        <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" value="{{ $rice->stock_quantity }}" required>
        @error('stock_quantity')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3">{{ $rice->description }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('rice.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
