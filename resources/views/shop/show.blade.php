@extends('layouts.shop')
@section('title', $product->name . ' - ' . config('app.name'))

@section('content')
@php
    $discount = ($product->compare_price && $product->compare_price > $product->price)
        ? round((1 - $product->price / $product->compare_price) * 100)
        : null;
@endphp

<div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6">
    <nav class="mb-4 text-sm text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-orange-600">Beranda</a>
        <span class="mx-1">/</span>
        <a href="{{ route('home', ['kategori' => $product->category->slug]) }}" class="hover:text-orange-600">{{ $product->category->name }}</a>
    </nav>

    <div class="grid gap-6 rounded-3xl bg-white p-4 shadow-sm sm:p-6 md:grid-cols-2 md:gap-10">
        <div class="flex aspect-square items-center justify-center overflow-hidden rounded-2xl bg-slate-50">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-contain p-6">
            @else
                <span class="text-slate-400">Tanpa gambar</span>
            @endif
        </div>

        <div class="flex flex-col">
            <span class="w-fit rounded-full bg-orange-50 px-3 py-1 text-xs font-medium text-orange-600">{{ $product->category->name }}</span>
            <h1 class="mt-3 text-2xl font-bold leading-snug sm:text-3xl">{{ $product->name }}</h1>

            <div class="mt-4 flex flex-wrap items-baseline gap-x-3">
                <span class="text-3xl font-bold text-orange-500">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @if ($discount)
                    <span class="text-base text-slate-400 line-through">Rp {{ number_format($product->compare_price, 0, ',', '.') }}</span>
                    <span class="rounded-full bg-orange-500 px-2 py-0.5 text-xs font-semibold text-white">-{{ $discount }}%</span>
                @endif
            </div>

            <div class="mt-3 text-sm">
                @if ($product->stock > 5)
                    <span class="font-medium text-emerald-600">Stok tersedia ({{ $product->stock }})</span>
                @elseif ($product->stock > 0)
                    <span class="font-medium text-orange-500">Sisa {{ $product->stock }} unit</span>
                @else
                    <span class="font-medium text-red-500">Stok habis</span>
                @endif
            </div>

            @if ($product->description)
                <div class="mt-5 border-t border-slate-100 pt-5">
                    <h2 class="mb-2 font-semibold">Deskripsi</h2>
                    <p class="whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $product->description }}</p>
                </div>
            @endif

            <div class="mt-auto pt-6">
                <button disabled class="w-full cursor-not-allowed rounded-xl bg-slate-200 py-3.5 text-sm font-semibold text-slate-500">
                    Keranjang segera hadir
                </button>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-10">
            <h2 class="mb-4 text-lg font-semibold">Produk Serupa</h2>
            <div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-4">
                @foreach ($related as $product)
                    @include('shop._card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection