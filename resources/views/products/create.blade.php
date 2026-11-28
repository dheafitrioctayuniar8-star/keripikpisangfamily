@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tambah Produk</h1>
        <p class="mt-1 text-gray-500">Daftarkan produk baru ke dalam persediaan.</p>
    </div>

    <form method="POST" action="{{ route('products.store') }}" class="max-w-2xl space-y-5 rounded-xl bg-white p-6 shadow-sm">
        @csrf
        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Nama produk</label>
            <input id="name" name="name" value="{{ old('name') }}" required maxlength="255" class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="sku" class="mb-1 block text-sm font-medium text-gray-700">Kode produk (SKU)</label>
            <input id="sku" name="sku" value="{{ old('sku') }}" required maxlength="255" class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
            @error('sku') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="stock" class="mb-1 block text-sm font-medium text-gray-700">Stok awal</label>
                <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', 0) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
                @error('stock') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="min_stock" class="mb-1 block text-sm font-medium text-gray-700">Batas stok minimum</label>
                <input id="min_stock" name="min_stock" type="number" min="0" value="{{ old('min_stock', 10) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
                @error('min_stock') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="price" class="mb-1 block text-sm font-medium text-gray-700">Harga (Rp)</label>
                <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', 0) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
                @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-indigo-900 px-5 py-2.5 font-semibold text-white hover:bg-indigo-800">Simpan Produk</button>
            <a href="{{ route('dashboard') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 font-medium text-gray-700 hover:bg-gray-50">Batal</a>
        </div>
    </form>
@endsection
