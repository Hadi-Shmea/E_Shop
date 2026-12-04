<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Culters Dashboard' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="dashboard-app">
        <aside class="dashboard-sidebar">
            <div class="sidebar-brand">
                <a class="sidebar-brand-link" href="{{ route('dashboard') }}"><span class="brand-mark"><i></i><b></b></span><strong>Culters</strong></a>
                <button class="collapse-button" type="button" aria-label="Collapse sidebar">◧</button>
            </div>
            <div class="company-switcher"><span class="company-mark">K</span><span><small>Company</small><strong>{{ auth()->user()->name }}</strong></span></div>
            <p class="sidebar-label">General</p>
            <nav class="sidebar-nav" aria-label="General navigation">
                <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon">⌂</span><span>Dashboard</span></a>
                <a class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}"><span class="nav-icon">▥</span><span>Product (119)</span><b>⌃</b></a>
            </nav>
            <div class="product-nav">
                <a class="product-link" href="{{ route('products.index', ['category' => 'sneakers']) }}">Sneakers</a>
                <a class="product-link" href="{{ route('products.index', ['category' => 'jacket']) }}">Jacket</a>
                <a class="product-link" href="{{ route('products.index', ['category' => 't-shirt']) }}">T-Shirt</a>
                <a class="product-link" href="{{ route('products.index', ['category' => 'bag']) }}">Bag</a>
            </div>
            <a class="sidebar-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}"><span class="nav-icon">▤</span><span>Transaction (441)</span></a>
            <a class="sidebar-link {{ request()->routeIs('admin.customers') ? 'active' : '' }}" href="{{ route('admin.customers') }}"><span class="nav-icon">♧</span><span>Customers</span></a>
            <a class="sidebar-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}"><span class="nav-icon">⌁</span><span>Sales Report</span></a>
            <p class="sidebar-label tools-label">Tools</p>
            <nav class="sidebar-nav tools-nav" aria-label="Tools navigation">
                <a class="sidebar-link {{ request()->routeIs('account.settings') ? 'active' : '' }}" href="{{ route('account.settings') }}"><span class="nav-icon">⚙</span><span>Account &amp; Settings</span></a>
                <a class="sidebar-link {{ request()->routeIs('help') ? 'active' : '' }}" href="{{ route('help') }}"><span class="nav-icon">?</span><span>Help</span></a>
                <button class="sidebar-link dark-mode-link" type="button"><span class="nav-icon">☾</span><span>Dark Mode</span><i class="toggle"></i></button>
            </nav>
            <a class="profile-switcher" href="{{ route('dashboard') }}"><span class="profile-avatar">GH</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></span><b>⌄</b></a>
        </aside>
        <div class="dashboard-content">
            <header class="dashboard-topbar">
                <label class="global-search"><span>⌕</span><input type="search" placeholder="Search product"></label>
                <div class="topbar-actions"><button class="topbar-icon" type="button" aria-label="Messages">▱<sup>2</sup></button><button class="topbar-icon" type="button" aria-label="Notifications">♧<sup>8</sup></button><div class="topbar-user"><span class="profile-avatar">GH</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></span><i></i></div></div>
            </header>
            {{ $slot }}
        </div>
    </div>
</body>
</html>
