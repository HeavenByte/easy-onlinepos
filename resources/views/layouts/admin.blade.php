<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>
    <style>[x-cloak]{display:none !important}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased" x-data="{ open: false }">

@php
    $menu = [
        ['admin.dashboard', 'Dashboard', 'admin.dashboard',
         'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
        ['admin.products.index', 'Produk', 'admin.products.*',
         'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
    ];
@endphp

{{-- Overlay untuk HP --}}
<div x-show="open" x-cloak @click="open = false" class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"></div>

{{-- Sidebar --}}
<aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-white p-5 shadow-xl transition-transform duration-200 lg:translate-x-0 lg:shadow-none"
       :class="open ? 'translate-x-0' : '-translate-x-full'">
    <div class="mb-8 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500 font-bold text-white">
                {{ strtoupper(substr(config('app.name'), 0, 1)) }}
            </div>
            <span class="text-lg font-bold">{{ config('app.name') }}</span>
        </div>
        <button @click="open = false" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Tutup menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Menu</p>
    <nav class="flex-1 space-y-1">
        @foreach ($menu as [$route, $label, $pattern, $icon])
            <a href="{{ route($route) }}"
               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition
               {{ request()->routeIs($pattern) ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                {{ $label }}
            </a>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="w-full rounded-xl px-3 py-2.5 text-left text-sm font-medium text-slate-500 hover:bg-red-50 hover:text-red-600">
            Keluar
        </button>
    </form>
</aside>

{{-- Konten --}}
<div class="lg:pl-64">
    <header class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200 bg-white/80 px-4 py-3 backdrop-blur sm:px-6">
        <div class="flex items-center gap-3">
            <button @click="open = true" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
            </button>
            <h1 class="text-lg font-semibold">@yield('title', 'Admin')</h1>
        </div>
        <div class="flex items-center gap-3">
            <div class="hidden text-right leading-tight sm:block">
                <div class="text-sm font-medium">{{ auth()->user()->name }}</div>
                <div class="text-xs text-slate-500">{{ auth()->user()->email }}</div>
            </div>
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 text-sm font-semibold text-emerald-700">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </header>

    <main class="p-4 sm:p-6">
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

</body>
</html>