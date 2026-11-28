@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="page-heading"><div><p class="eyebrow">Inventory</p><h1>Products</h1><p class="muted">Add and update products. Archived products stay linked to existing sales.</p></div><a class="button button-primary" href="{{ route('products.create') }}">＋ Add product</a></div>
<section class="panel">
    @if ($products->isEmpty())
        <p class="empty-state">No products yet. Add your first product to start tracking stock.</p>
    @else
        <div class="table-wrap"><table><thead><tr><th>Product</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        @foreach ($products as $product)
            <tr>
                <td><div class="product-cell">@if ($product->image)<img class="thumb" src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">@else<div class="thumb thumb-empty">—</div>@endif<div><strong>{{ $product->name }}</strong><small>{{ $product->sales_count }} recorded sale(s)</small></div></div></td>
                <td>₱{{ number_format((float) $product->price, 2) }}</td><td>{{ $product->stock_quantity }}</td>
                <td><span class="badge {{ $product->is_active ? 'badge-green' : 'badge-gray' }}">{{ $product->is_active ? 'Active' : 'Archived' }}</span></td>
                <td><div class="actions"><a class="button button-small" href="{{ route('products.edit', $product) }}">Edit</a><form method="POST" action="{{ route('products.archive', $product) }}">@csrf @method('PATCH')<button class="button button-small {{ $product->is_active ? 'button-warn' : '' }}" type="submit">{{ $product->is_active ? 'Archive' : 'Restore' }}</button></form></div></td>
            </tr>
        @endforeach
        </tbody></table></div>
        <div class="pagination">{{ $products->links() }}</div>
    @endif
</section>
@endsection
