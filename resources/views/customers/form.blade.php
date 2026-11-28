@extends('layouts.app')

@section('title', $customer->exists ? 'Edit customer' : 'Add customer')

@section('content')
<div class="page-heading"><div><p class="eyebrow">People</p><h1>{{ $customer->exists ? 'Edit customer' : 'Add customer' }}</h1></div><a class="button" href="{{ route('customers.index') }}">Back to customers</a></div>
<section class="panel form-panel"><form method="POST" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}" class="form-stack">
    @csrf @if ($customer->exists) @method('PUT') @endif
    <label>Full name<input name="full_name" maxlength="100" value="{{ old('full_name', $customer->full_name) }}" required></label>
    <label>Email address<input type="email" name="email" maxlength="100" value="{{ old('email', $customer->email) }}" required></label>
    <label>Phone number <span class="muted">(optional)</span><input name="phone" maxlength="20" value="{{ old('phone', $customer->phone) }}"></label>
    <div class="form-actions"><button class="button button-primary" type="submit">{{ $customer->exists ? 'Save changes' : 'Add customer' }}</button><a class="button button-quiet" href="{{ route('customers.index') }}">Cancel</a></div>
</form></section>
@endsection
