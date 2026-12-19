<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <style>[x-cloak]{display:none !important}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased" x-data="{ menu: false }">

<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 sm:px-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-orange-500 font-bold text-white">
                {{ strtoupper(substr(config('app.name'), 0, 1)) }}
            </div>
            <span class="hidden text-lg font-bold sm:block">{{ config('app.name') }}</span>
        </a>

        <form method="GET" action="{{ route('home') }}" class="relative hidden flex-1 md:block md:max-w-xl">
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <input name="q" value="{{ request('q') }}" placeholder="Cari laptop, monitor, SSD..."
                   class="w-full rounded-full border-0 bg-slate-100 py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-orange-500">
        </form>

        <nav class="ml-auto hidden items-center gap-2 md:flex">
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Panel Admin</a>
                @else
                    <a href="{{ route('dashboard') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Akun Saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-full bg-slate-100 px-4 py-2 text-sm font-medium hover:bg-slate-200">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-full bg-orange-500 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange-600">Daftar</a>
            @endauth
        </nav>

        <button @click="menu = !menu" class="ml-auto rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden" aria-label="Menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
        </button>
    </div>

    {{-- Menu HP --}}
    <div x-show="menu" x-cloak x-transition class="space-y-3 border-t border-slate-100 px-4 py-4 md:hidden">
        <form method="GET" action="{{ route('home') }}">
            <input name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                   class="w-full rounded-full border-0 bg-slate-100 px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500">
        </form>
        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="block rounded-xl bg-slate-100 py-2.5 text-center text-sm font-medium">Panel Admin</a>
            @else
                <a href="{{ route('dashboard') }}" class="block rounded-xl bg-slate-100 py-2.5 text-center text-sm font-medium">Akun Saya</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-xl bg-slate-100 py-2.5 text-sm font-medium">Keluar</button>
            </form>
        @else
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('login') }}" class="rounded-xl bg-slate-100 py-2.5 text-center text-sm font-medium">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-xl bg-orange-500 py-2.5 text-center text-sm font-semibold text-white">Daftar</a>
            </div>
        @endauth
    </div>
</header>

<main>@yield('content')</main>

<footer class="mt-16 border-t border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-6 text-sm text-slate-500 sm:flex-row sm:px-6">
        <div>&copy; {{ date('Y') }} {{ config('app.name') }}. Proyek open source.</div>
        <div>Dibuat dengan Laravel</div>
    </div>
</footer>

</body>
</html>