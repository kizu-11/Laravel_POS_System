@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="page-heading"><div><p class="eyebrow">People</p><h1>Customers</h1><p class="muted">Keep customer contact details available for checkout.</p></div><a class="button button-primary" href="{{ route('customers.create') }}">＋ Add customer</a></div>
<section class="panel">
    @if ($customers->isEmpty())<p class="empty-state">No customers yet.</p>@else
    <div class="table-wrap"><table><thead><tr><th>Full name</th><th>Email</th><th>Phone</th><th>Sales</th><th>Actions</th></tr></thead><tbody>
    @foreach ($customers as $customer)<tr><td><strong>{{ $customer->full_name }}</strong></td><td>{{ $customer->email }}</td><td>{{ $customer->phone ?: '—' }}</td><td>{{ $customer->sales_count }}</td><td><div class="actions"><a class="button button-small" href="{{ route('customers.edit', $customer) }}">Edit</a><form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer? Existing sales will remain in history.');">@csrf @method('DELETE')<button class="button button-small button-danger" type="submit">Delete</button></form></div></td></tr>@endforeach
    </tbody></table></div><div class="pagination">{{ $customers->links() }}</div>
    @endif
</section>
@endsection
