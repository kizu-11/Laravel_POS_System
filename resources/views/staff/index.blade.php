@extends('layouts.app')

@section('title', 'Staff')

@section('content')
<div class="page-heading"><div><p class="eyebrow">Access</p><h1>Staff accounts</h1><p class="muted">Only authenticated staff can open the management pages.</p></div><a class="button button-primary" href="{{ route('staff.create') }}">＋ Add staff</a></div>
<section class="panel">
    @if ($staff->isEmpty())<p class="empty-state">No staff accounts found.</p>@else
    <div class="table-wrap"><table><thead><tr><th>Staff member</th><th>Username</th><th>Recorded sales</th><th>Actions</th></tr></thead><tbody>
    @foreach ($staff as $user)<tr><td><div class="product-cell">@if ($user->avatar)<img class="thumb" src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->full_name }}">@else<div class="thumb thumb-empty">{{ strtoupper(substr($user->full_name, 0, 1)) }}</div>@endif<strong>{{ $user->full_name }}</strong></div></td><td>{{ $user->username }}</td><td>{{ $user->sales_count }}</td><td><div class="actions"><a class="button button-small" href="{{ route('staff.edit', $user) }}">Edit</a><form method="POST" action="{{ route('staff.destroy', $user) }}" onsubmit="return confirm('Delete this staff account?');">@csrf @method('DELETE')<button class="button button-small button-danger" type="submit" {{ $user->is(auth()->user()) || $user->sales_count > 0 || $staff->total() <= 1 ? 'disabled' : '' }}>Delete</button></form></div></td></tr>@endforeach
    </tbody></table></div><div class="pagination">{{ $staff->links() }}</div>
    @endif
</section>
@endsection
