@extends('layouts.app')

@section('title', 'Record sale')

@section('content')
<div class="page-heading"><div><p class="eyebrow">Checkout</p><h1>Record a sale</h1><p class="muted">Stock is checked again when you submit, then updated in the same database transaction as the sale.</p></div><a class="button" href="{{ route('sales.index') }}">Sales history</a></div>
<section class="panel form-panel"><form method="POST" action="{{ route('sales.store') }}" class="form-stack" id="sale-form">
    @csrf
    <label>Product<select name="product_id" id="product_id" required><option value="">Choose a product</option>@foreach ($products as $product)<option value="{{ $product->id }}" data-stock="{{ $product->stock_quantity }}" data-price="{{ $product->price }}" @selected(old('product_id') == $product->id)>{{ $product->name }} — ₱{{ number_format((float) $product->price, 2) }} · {{ $product->stock_quantity }} in stock</option>@endforeach</select></label>
    <label>Customer <span class="muted">(optional; leave blank for a walk-in sale)</span><select name="customer_id"><option value="">Walk-in customer</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->full_name }}</option>@endforeach</select></label>
    <label>Quantity<input type="number" id="quantity" name="quantity" min="1" step="1" value="{{ old('quantity', 1) }}" required><span class="muted" id="stock-hint">Choose a product to see available stock.</span></label>
    <p class="total-preview">Estimated total <strong id="total-preview">₱0.00</strong></p>
    <div class="form-actions"><button class="button button-primary" type="submit" {{ $products->isEmpty() ? 'disabled' : '' }}>Record sale</button><a class="button button-quiet" href="{{ route('sales.index') }}">Cancel</a></div>
    @if ($products->isEmpty())<p class="muted">There are no active products with stock. Add stock before recording a sale.</p>@endif
</form></section>
<script>
(() => {
    const product = document.getElementById('product_id');
    const quantity = document.getElementById('quantity');
    const hint = document.getElementById('stock-hint');
    const total = document.getElementById('total-preview');
    const update = () => {
        const option = product.options[product.selectedIndex];
        const stock = Number(option?.dataset.stock || 0);
        const price = Number(option?.dataset.price || 0);
        quantity.max = stock || 1;
        hint.textContent = option?.value ? `${stock} unit(s) available.` : 'Choose a product to see available stock.';
        total.textContent = `₱${(price * Math.max(0, Number(quantity.value || 0))).toFixed(2)}`;
    };
    product.addEventListener('change', update);
    quantity.addEventListener('input', update);
    update();
})();
</script>
@endsection
