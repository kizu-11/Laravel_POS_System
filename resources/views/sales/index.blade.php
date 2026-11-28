@extends('layouts.app')

@section('title', 'Sales history')

@section('content')
<div class="page-heading"><div><p class="eyebrow">Transactions</p><h1>Sales history</h1><p class="muted">Each row records one product line, customer when supplied, staff member, quantity, and total.</p></div><a class="button button-primary" href="{{ route('sales.create') }}">＋ Record a sale</a></div>
<section class="panel">
    @if ($sales->isEmpty())<p class="empty-state">No sales have been recorded yet.</p>@else
    <div class="table-wrap"><table><thead><tr><th>Date</th><th>Product</th><th>Customer</th><th>Staff</th><th>Quantity</th><th>Total price</th></tr></thead><tbody>
    @foreach ($sales as $sale)<tr><td>{{ $sale->created_at->format('M j, Y g:i A') }}</td><td>{{ $sale->product->name }}</td><td>{{ $sale->customer?->full_name ?? 'Walk-in' }}</td><td>{{ $sale->staff->full_name }}</td><td>{{ $sale->quantity }}</td><td><strong>₱{{ number_format((float) $sale->total_price, 2) }}</strong></td></tr>@endforeach
    </tbody></table></div><div class="pagination">{{ $sales->links() }}</div>
    @endif
</section>
@endsection
