@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label class="text-sm font-medium">Nama produk</label>
        <input name="name" value="{{ old('name', $product->name) }}" class="mt-1 w-full rounded-lg border-slate-200">
        @error('name') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium">Kategori</label>
        <select name="category_id" class="mt-1 w-full rounded-lg border-slate-200">
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" class="mt-1 w-full rounded-lg border-slate-200">
        @error('stock') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium">Harga (Rp)</label>
        <input type="number" name="price" value="{{ old('price', $product->price) }}" class="mt-1 w-full rounded-lg border-slate-200">
        @error('price') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium">Harga coret (opsional)</label>
        <input type="number" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}" class="mt-1 w-full rounded-lg border-slate-200">
    </div>

    <div class="sm:col-span-2">
        <label class="text-sm font-medium">Deskripsi</label>
        <textarea name="description" rows="4" class="mt-1 w-full rounded-lg border-slate-200">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label class="text-sm font-medium">Gambar</label>
        <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm">
        @error('image') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" class="mt-2 h-24 rounded-lg">
        @endif
    </div>

    <label class="flex items-center gap-2 text-sm sm:col-span-2">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))>
        Tampilkan di toko
    </label>
</div>

<div class="mt-6 flex gap-2">
    <button class="rounded-full bg-orange-500 px-5 py-2 text-sm font-medium text-white hover:bg-orange-600">Simpan</button>
    <a href="{{ route('admin.products.index') }}" class="rounded-full bg-slate-100 px-5 py-2 text-sm">Batal</a>
</div>