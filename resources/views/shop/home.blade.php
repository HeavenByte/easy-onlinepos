@extends('layouts.shop')

@section('content')
{{-- Hero --}}
<section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6">
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-orange-500 to-orange-400 px-6 py-10 text-white sm:px-12 sm:py-14">
        <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-24 right-24 h-72 w-72 rounded-full bg-white/10"></div>

        <div class="relative max-w-xl">
            <h1 class="text-3xl font-bold leading-tight sm:text-5xl">Semua kebutuhan komputer, di satu toko.</h1>
            <div class="mt-3 h-1 w-32 rounded-full bg-white/80"></div>
            <p class="mt-4 text-sm text-white/90 sm:text-base">
                Laptop, monitor, komponen PC, hingga aksesoris dengan harga bersahabat.
            </p>

            <form method="GET" action="{{ route('home') }}" class="mt-6 flex max-w-md gap-2">
                <input name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                       class="min-w-0 flex-1 rounded-full border-0 px-5 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-white">
                <button class="rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800">Cari</button>
            </form>
        </div>
    </div>
</section>

{{-- Kategori --}}
<section class="mx-auto mt-8 max-w-7xl px-4 sm:px-6">
    <div class="-mx-4 overflow-x-auto px-4 sm:mx-0 sm:px-0">
        <div class="flex w-max gap-2 pb-1">
            <a href="{{ route('home', array_filter(['q' => request('q'), 'urut' => request('urut')])) }}"
               class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-medium {{ request('kategori') ? 'bg-white text-slate-600 shadow-sm hover:bg-slate-100' : 'bg-slate-900 text-white' }}">
                Semua
            </a>
            @foreach ($categories as $c)
                <a href="{{ route('home', array_filter(['kategori' => $c->slug, 'q' => request('q'), 'urut' => request('urut')])) }}"
                   class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-medium {{ request('kategori') == $c->slug ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 shadow-sm hover:bg-slate-100' }}">
                    {{ $c->name }}
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Produk --}}
<section class="mx-auto mt-6 max-w-7xl px-4 sm:px-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-lg font-semibold">
            @if (request('q'))
                Hasil untuk "{{ request('q') }}"
            @else
                Produk Terbaru
            @endif
            <span class="ml-1 text-sm font-normal text-slate-400">({{ $products->total() }})</span>
        </h2>

        <form method="GET" action="{{ route('home') }}">
            <input type="hidden" name="q" value="{{ request('q') }}">
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            <select name="urut" onchange="this.form.submit()"
                    class="rounded-full border-0 bg-white py-2 pl-4 pr-9 text-sm shadow-sm focus:ring-2 focus:ring-orange-500">
                <option value="">Terbaru</option>
                <option value="termurah" @selected(request('urut') === 'termurah')>Harga terendah</option>
                <option value="termahal" @selected(request('urut') === 'termahal')>Harga tertinggi</option>
            </select>
        </form>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
        @forelse ($products as $product)
            @include('shop._card', ['product' => $product])
        @empty
            <div class="col-span-full rounded-2xl bg-white py-16 text-center shadow-sm">
                <p class="font-medium">Produk tidak ditemukan</p>
                <p class="mt-1 text-sm text-slate-500">Coba kata kunci atau kategori lain.</p>
                <a href="{{ route('home') }}" class="mt-4 inline-block rounded-full bg-orange-500 px-5 py-2 text-sm font-medium text-white hover:bg-orange-600">Lihat semua produk</a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $products->links() }}</div>
</section>
@endsection