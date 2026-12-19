@extends('layouts.admin')
@section('title', 'Tambah Produk')

@section('content')
<h1 class="mb-4 text-xl font-semibold">Tambah Produk</h1>
<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data"
      class="max-w-3xl rounded-2xl bg-white p-6 shadow-sm">
    @include('admin.products._form')
</form>
@endsection