@extends('layouts.admin')
@section('title', 'Produk')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-xl font-semibold">Produk</h1>
    <div class="flex items-center gap-2">
        <form method="GET" class="flex gap-2">
            <input type="hidden" name="category" value="{{ request('category') }}">
            <input name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                   class="rounded-full border-slate-200 px-4 py-2 text-sm">
        </form>
        <a href="{{ route('admin.products.create') }}"
           class="rounded-full bg-orange-500 px-4 py-2 text-sm font-medium text-white hover:bg-orange-600">
            + Tambah Produk
        </a>
    </div>
</div>

<div class="mb-5 flex flex-wrap gap-2">
    <a href="{{ route('admin.products.index', ['q' => request('q')]) }}"
       class="rounded-full px-4 py-1.5 text-sm {{ request('category') ? 'bg-white text-slate-600' : 'bg-slate-900 text-white' }}">Semua</a>
    @foreach ($categories as $c)
        <a href="{{ route('admin.products.index', ['category' => $c->id, 'q' => request('q')]) }}"
           class="rounded-full px-4 py-1.5 text-sm {{ request('category') == $c->id ? 'bg-slate-900 text-white' : 'bg-white text-slate-600' }}">
            {{ $c->name }}
        </a>
    @endforeach
</div>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    @forelse ($products as $p)
        <div class="rounded-2xl bg-white p-3 shadow-sm">
            <div class="flex h-40 items-center justify-center overflow-hidden rounded-xl bg-slate-50">
                @if ($p->image_url)
                    <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="h-full object-contain">
                @else
                    <span class="text-sm text-slate-400">Tanpa gambar</span>
                @endif
            </div>

            <div class="mt-3 flex items-start justify-between gap-2">
                <div class="font-medium leading-tight">{{ $p->name }}</div>
                @unless ($p->is_active)
                    <span class="rounded bg-slate-100 px-2 py-0.5 text-xs text-slate-500">Nonaktif</span>
                @endunless
            </div>
            <div class="text-xs text-slate-500">{{ $p->category->name }} · Stok {{ $p->stock }}</div>

            <div class="mt-2 flex items-baseline gap-2">
                <span class="font-semibold text-orange-500">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                @if ($p->compare_price)
                    <span class="text-xs text-slate-400 line-through">Rp {{ number_format($p->compare_price, 0, ',', '.') }}</span>
                @endif
            </div>

            <div class="mt-3 flex gap-2">
                <a href="{{ route('admin.products.edit', $p) }}"
                   class="flex-1 rounded-lg bg-slate-100 py-1.5 text-center text-sm hover:bg-slate-200">Edit</a>
                <form method="POST" action="{{ route('admin.products.destroy', $p) }}"
                      onsubmit="return confirm('Hapus produk ini?')" class="flex-1">
                    @csrf @method('DELETE')
                    <button class="w-full rounded-lg bg-red-50 py-1.5 text-sm text-red-600 hover:bg-red-100">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-slate-500">Belum ada produk.</p>
    @endforelse
</div>

<div class="mt-6">{{ $products->links() }}</div>
@endsection