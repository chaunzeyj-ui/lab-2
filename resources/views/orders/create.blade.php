@extends('layouts.app')

@section('title', 'Create Order')

@section('content')
<h2>Create New Order</h2>
<form method="POST" action="{{ route('orders.store') }}">
    @csrf
    <div class="mb-3">
        <label for="rice_product_id" class="form-label">Select Rice Product</label>
        <select class="form-control" id="rice_product_id" name="rice_product_id" required>
            <option value="">-- Select --</option>
            @foreach($riceProducts as $rice)
                <option value="{{ $rice->id }}" data-price="{{ $rice->price_per_kg }}" data-stock="{{ $rice->stock_quantity }}">
                    {{ $rice->name }} - ₱{{ number_format($rice->price_per_kg, 2) }}/kg (Stock: {{ $rice->stock_quantity }} kg)
                </option>
            @endforeach
        </select>
        @error('rice_product_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="quantity" class="form-label">Quantity (KG)</label>
        <input type="number" step="0.1" class="form-control" id="quantity" name="quantity" value="{{ old('quantity') }}" required>
        @error('quantity')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Total Cost</label>
        <div id="total-cost" class="form-control-plaintext">₱0.00</div>
    </div>
    <button type="submit" class="btn btn-primary">Create Order</button>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
</form>

<script>
document.getElementById('rice_product_id').addEventListener('change', function() {
    calculateTotal();
});
document.getElementById('quantity').addEventListener('input', function() {
    calculateTotal();
});

function calculateTotal() {
    const select = document.getElementById('rice_product_id');
    const quantity = parseFloat(document.getElementById('quantity').value) || 0;
    const option = select.options[select.selectedIndex];
    const price = option && option.dataset.price ? parseFloat(option.dataset.price) : 0;
    const total = price * quantity;
    document.getElementById('total-cost').textContent = '₱' + total.toFixed(2);
}
</script>
@endsection
