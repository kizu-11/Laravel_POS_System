@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Overview</p>
        <h1>Point of Sale</h1>
        <p class="muted">Manage inventory, customers, staff, and sales in one place.</p>
    </div>
    <a class="button button-primary" href="{{ route('sales.create') }}">＋ Record a sale</a>
</div>
<div class="stat-grid">
    <article class="stat-card"><span>Active products</span><strong>{{ $productCount }}</strong><a href="{{ route('products.index') }}">Manage products →</a></article>
    <article class="stat-card"><span>Customers</span><strong>{{ $customerCount }}</strong><a href="{{ route('customers.index') }}">Manage customers →</a></article>
    <article class="stat-card"><span>Staff accounts</span><strong>{{ $staffCount }}</strong><a href="{{ route('staff.index') }}">Manage staff →</a></article>
    <article class="stat-card"><span>Transactions</span><strong>{{ $salesCount }}</strong><a href="{{ route('sales.index') }}">View history →</a></article>
</div>
<section class="panel">
    <div class="section-heading"><div><p class="eyebrow">Latest activity</p><h2>Recent sales</h2></div><a href="{{ route('sales.index') }}">Full history →</a></div>
    @if ($recentSales->isEmpty())
        <p class="empty-state">No sales have been recorded yet.</p>
    @else
        <div class="table-wrap"><table><thead><tr><th>Product</th><th>Customer</th><th>Staff</th><th>Qty</th><th>Total</th><th>Date</th></tr></thead><tbody>
        @foreach ($recentSales as $sale)
            <tr><td>{{ $sale->product->name }}</td><td>{{ $sale->customer?->full_name ?? 'Walk-in' }}</td><td>{{ $sale->staff->full_name }}</td><td>{{ $sale->quantity }}</td><td>₱{{ number_format((float) $sale->total_price, 2) }}</td><td>{{ $sale->created_at->format('M j, Y g:i A') }}</td></tr>
        @endforeach
        </tbody></table></div>
    @endif
</section>
@endsection
