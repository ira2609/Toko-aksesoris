<!DOCTYPE html>
<html>
<head>
    <title>Charmify</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-sky-50 min-h-screen text-slate-800">

<!-- NAVBAR -->
<nav class="bg-gradient-to-r from-sky-100 via-white to-blue-100 shadow-lg p-4 rounded-b-3xl flex flex-col md:flex-row md:justify-between md:items-center gap-4">

    <!-- LOGO -->
    <a href="/" class="flex items-center gap-3" title="Charmify">
        <div class="w-11 h-11 rounded-2xl bg-white shadow-sm overflow-hidden flex items-center justify-center">
            <img src="https://e7.pngegg.com/pngimages/726/384/png-clipart-ribbon-ribbon-blue-ribbon.png" alt="Logo Ribbon" class="w-10 h-10 object-contain">
        </div>
        <div>
            <div class="text-xl font-bold text-slate-900">Charmify</div>
            <div class="text-xs text-slate-500">Aksesoris biru</div>
        </div>
    </a>

    <!-- SEARCH -->
    <form action="/" method="GET" class="flex flex-1 max-w-2xl gap-2 bg-white p-2 rounded-full shadow-sm items-center">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aksesoris..."
            class="flex-1 border-0 focus:ring-0 focus:outline-none placeholder:text-slate-400 bg-transparent px-2 py-2 rounded-full">
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <select name="sort" class="border-0 bg-transparent text-sm focus:ring-0 focus:outline-none px-2">
            <option value="">Urutkan</option>
            <option value="low" {{ request('sort') === 'low' ? 'selected' : '' }}>Harga Termurah</option>
            <option value="high" {{ request('sort') === 'high' ? 'selected' : '' }}>Harga Termahal</option>
        </select>

        <button class="bg-blue-500 text-white px-4 py-2 rounded-full shadow-sm hover:bg-blue-600 transition">
            Cari
        </button>
    </form>

    <div class="flex items-center gap-3">
        <a href="/favorites" class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-rose-100 text-rose-600 hover:bg-rose-200 transition shadow-sm" title="Favorit">
            ❤️
        </a>

        <a href="/cart" class="relative inline-flex items-center justify-center w-11 h-11 rounded-full bg-blue-200 text-blue-700 hover:bg-blue-300 transition shadow-sm" title="Keranjang">
            🛒
            @php
                $cartCount = collect(session()->get('cart', []))->sum('quantity');
            @endphp
            @if($cartCount > 0)
                <span id="header-cart-count" class="absolute -top-1 -right-1 inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-red-600 text-[10px] font-semibold text-white px-1">
                    {{ $cartCount }}
                </span>
            @endif
        </a>

        @auth
            @if(auth()->user()->role === 'admin')
                <a href="/admin/dashboard" class="text-sm text-blue-600 hover:text-blue-800 transition border border-blue-200 rounded-full px-3 py-2 bg-white shadow-sm font-semibold">
                    📊 Admin
                </a>
            @endif
            <span class="text-sm font-medium text-slate-700">
                {{ auth()->user()->name }}
            </span>

            <span class="text-sm text-blue-600 border border-blue-200 rounded-full px-3 py-2 bg-white shadow-sm">
                Profil
            </span>

            <form action="/logout" method="POST" class="inline">
                @csrf
                <button class="text-blue-600 text-sm hover:text-blue-800 transition">
                    Logout
                </button>
            </form>
        @else
            <a href="/login" class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-blue-200 text-lg hover:bg-blue-300 transition shadow-sm" title="Login">
                👤
            </a>
        @endauth
    </div>
</nav>

@if(session('success') || session('error'))
    <div class="p-6 max-w-6xl mx-auto">
        @if(session('success'))
            <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700 shadow-sm mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-3xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700 shadow-sm mb-4">
                {{ session('error') }}
            </div>
        @endif
    </div>
@endif

@if(auth()->check() && auth()->user()->role === 'admin' && request()->is('admin*'))
    <div class="bg-white border-b border-slate-200 p-4 shadow-sm">
        <div class="max-w-6xl mx-auto flex flex-wrap gap-3">
            <a href="/admin/dashboard" class="rounded-full px-4 py-2 text-sm font-semibold {{ request()->is('admin/dashboard') ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} transition">Beranda</a>
            <a href="/admin/products" class="rounded-full px-4 py-2 text-sm font-semibold {{ request()->is('admin/products*') ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} transition">Produk</a>
            <a href="/admin/orders" class="rounded-full px-4 py-2 text-sm font-semibold {{ request()->is('admin/orders') ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} transition">Pesanan</a>
        </div>
    </div>
@endif

<!-- CONTENT -->
<div class="p-6">
    @yield('content')
</div>

</body>
</html>