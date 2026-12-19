@php
    $discount = ($product->compare_price && $product->compare_price > $product->price)
        ? round((1 - $product->price / $product->compare_price) * 100)
        : null;
@endphp

<a href="{{ route('products.show', $product) }}"
   class="group flex flex-col rounded-2xl bg-white p-3 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <div class="relative flex aspect-square items-center justify-center overflow-hidden rounded-xl bg-slate-50">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
                 class="h-full w-full object-contain p-3 transition group-hover:scale-105">
        @else
            <span class="text-sm text-slate-400">Tanpa gambar</span>
        @endif

        @if ($discount)
            <span class="absolute left-2 top-2 rounded-full bg-orange-500 px-2 py-0.5 text-xs font-semibold text-white">-{{ $discount }}%</span>
        @endif
        @if ($product->stock == 0)
            <span class="absolute inset-0 flex items-center justify-center bg-white/70 text-sm font-semibold text-slate-600">Stok habis</span>
        @endif
    </div>

    <div class="mt-3 flex-1">
        <div class="text-xs text-slate-400">{{ $product->category->name }}</div>
        <div class="mt-0.5 line-clamp-2 text-sm font-medium leading-snug">{{ $product->name }}</div>
    </div>

    <div class="mt-2 flex flex-wrap items-baseline gap-x-2">
        <span class="font-semibold text-orange-500">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
        @if ($discount)
            <span class="text-xs text-slate-400 line-through">Rp {{ number_format($product->compare_price, 0, ',', '.') }}</span>
        @endif
    </div>
</a>