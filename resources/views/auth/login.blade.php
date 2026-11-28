@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
<section class="auth-card">
    <p class="eyebrow">Staff access</p>
    <h1>Sign in to the POS</h1>
    <p class="muted">Use your staff username and password to open the management system.</p>
    <form method="POST" action="{{ route('login.store') }}" class="form-stack">
        @csrf
        <label>Username
            <input type="text" name="username" value="{{ old('username') }}" maxlength="50" required autofocus autocomplete="username">
        </label>
        <label>Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <button class="button button-primary button-full" type="submit">Sign in</button>
    </form>
</section>
@endsection
