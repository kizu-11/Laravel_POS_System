@extends('layouts.app')

@section('title', $product->exists ? 'Edit product' : 'Add product')

@section('content')
<div class="page-heading"><div><p class="eyebrow">Inventory</p><h1>{{ $product->exists ? 'Edit product' : 'Add product' }}</h1></div><a class="button" href="{{ route('products.index') }}">Back to products</a></div>
<section class="panel form-panel">
    <form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" enctype="multipart/form-data" class="form-stack">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <label>Product name<input name="name" maxlength="100" value="{{ old('name', $product->name) }}" required></label>
        <div class="form-grid"><label>Price (₱)<input type="number" name="price" min="0.01" max="99999999.99" step="0.01" value="{{ old('price', $product->price) }}" required></label><label>Stock quantity<input type="number" name="stock_quantity" min="0" step="1" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required></label></div>
        <label>Product image <span class="muted">(JPG, PNG, or WebP; up to 2 MB)</span><input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
        @if ($product->image)<div class="current-image"><img class="thumb" src="{{ asset('storage/'.$product->image) }}" alt="Current image"><span class="muted">Current image; upload a new one to replace it.</span></div>@endif
        <div class="form-actions"><button class="button button-primary" type="submit">{{ $product->exists ? 'Save changes' : 'Add product' }}</button><a class="button button-quiet" href="{{ route('products.index') }}">Cancel</a></div>
    </form>
</section>
@endsection
