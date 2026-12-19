@extends('layouts.admin')
@section('title', 'Edit Produk')

@section('content')
<h1 class="mb-4 text-xl font-semibold">Edit Produk</h1>
<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
      class="max-w-3xl rounded-2xl bg-white p-6 shadow-sm">
    @method('PUT')
    @include('admin.products._form')
</form>
@endsection