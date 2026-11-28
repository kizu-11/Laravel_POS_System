@extends('layouts.app')

@section('title', $user->exists ? 'Edit staff' : 'Add staff')

@section('content')
<div class="page-heading"><div><p class="eyebrow">Access</p><h1>{{ $user->exists ? 'Edit staff account' : 'Add staff account' }}</h1></div><a class="button" href="{{ route('staff.index') }}">Back to staff</a></div>
<section class="panel form-panel"><form method="POST" action="{{ $user->exists ? route('staff.update', $user) : route('staff.store') }}" enctype="multipart/form-data" class="form-stack">
    @csrf @if ($user->exists) @method('PUT') @endif
    <label>Full name<input name="full_name" maxlength="100" value="{{ old('full_name', $user->full_name) }}" required></label>
    <label>Username<input name="username" maxlength="50" value="{{ old('username', $user->username) }}" required autocomplete="username"></label>
    <label>Password @if ($user->exists)<span class="muted">(leave blank to keep current password)</span>@else<span class="muted">(at least 8 characters)</span>@endif<input type="password" name="password" {{ $user->exists ? '' : 'required' }} minlength="8" autocomplete="new-password"></label>
    <label>Avatar <span class="muted">(JPG, PNG, or WebP; up to 2 MB)</span><input type="file" name="avatar" accept="image/jpeg,image/png,image/webp"></label>
    @if ($user->avatar)<div class="current-image"><img class="thumb" src="{{ asset('storage/'.$user->avatar) }}" alt="Current avatar"><span class="muted">Current avatar; upload a new one to replace it.</span></div>@endif
    <div class="form-actions"><button class="button button-primary" type="submit">{{ $user->exists ? 'Save changes' : 'Add staff' }}</button><a class="button button-quiet" href="{{ route('staff.index') }}">Cancel</a></div>
</form></section>
@endsection
