<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · Laravel POS</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">Laravel POS</a>
    @auth
        <nav class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('customers.index') }}">Customers</a>
            <a href="{{ route('staff.index') }}">Staff</a>
            <a href="{{ route('sales.create') }}">Record Sale</a>
            <a href="{{ route('sales.index') }}">Sales History</a>
        </nav>
        <div class="account-chip">{{ auth()->user()->full_name }}</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="button button-quiet" type="submit">Sign out</button>
        </form>
    @endauth
</header>
<main class="page-shell">
    @if (session('success'))
        <div class="notice notice-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="notice notice-error">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
