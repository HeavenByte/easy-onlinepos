<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
<div class="flex min-h-screen items-center justify-center p-4 sm:p-6">
    <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl bg-white shadow-xl lg:grid-cols-2">

        {{-- Panel kiri (hanya tampil di layar besar) --}}
        <div class="relative m-4 hidden overflow-hidden rounded-3xl bg-gradient-to-br from-orange-500 to-orange-400 p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-24 -left-10 h-72 w-72 rounded-full bg-white/10"></div>

            <div class="relative">
                <h2 class="text-4xl font-bold leading-tight">
                    Kelola toko komputer kamu dengan mudah.
                </h2>
                <div class="mt-3 h-1 w-40 rounded-full bg-white/80"></div>
                <p class="mt-5 max-w-sm text-sm text-white/90">
                    Atur produk, pantau stok, dan lihat ringkasan penjualan dari satu dashboard yang rapi.
                </p>
            </div>

            <div class="relative flex flex-wrap gap-2">
                @foreach (['Laptop', 'Monitor', 'Processor', 'RAM', 'SSD', 'VGA Card', 'Keyboard'] as $tag)
                    <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-medium backdrop-blur">{{ $tag }}</span>
                @endforeach
            </div>
        </div>

        {{-- Panel kanan: form --}}
        <div class="flex flex-col justify-center px-6 py-10 sm:px-12 lg:px-14">
            <div class="mb-8 flex items-center justify-center gap-2">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-500 text-lg font-bold text-white">
                    {{ strtoupper(substr(config('app.name'), 0, 1)) }}
                </div>
                <span class="text-xl font-bold">{{ config('app.name') }}</span>
            </div>

            {{ $slot }}
        </div>
    </div>
</div>
</body>
</html>