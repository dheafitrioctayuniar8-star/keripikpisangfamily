@extends('layouts.app')

@section('title', $type === 'masuk' ? 'Barang Masuk' : 'Barang Keluar')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Catat Barang {{ $type === 'masuk' ? 'Masuk' : 'Keluar' }}</h1>
        <p class="mt-1 text-gray-500">Transaksi akan memperbarui stok dan tercatat di riwayat.</p>
    </div>

    @if ($products->isEmpty())
        <div class="max-w-2xl rounded-xl border border-amber-200 bg-amber-50 p-6 text-amber-900">
            <p class="font-semibold">Belum ada produk yang terdaftar.</p>
            <p class="mt-1 text-sm">Tambahkan produk terlebih dahulu sebelum mencatat pergerakan stok.</p>
            <a href="{{ route('products.create') }}" class="mt-4 inline-block rounded-lg bg-indigo-900 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-800">Tambah Produk</a>
        </div>
    @else
        <form method="POST" action="{{ route('movements.store') }}" class="max-w-2xl space-y-5 rounded-xl bg-white p-6 shadow-sm">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">
            <div>
                <label for="product_id" class="mb-1 block text-sm font-medium text-gray-700">Produk</label>
                <select id="product_id" name="product_id" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                            {{ $product->name }} (stok: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>
                @error('product_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="quantity" class="mb-1 block text-sm font-medium text-gray-700">Jumlah</label>
                <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
                @error('quantity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Keterangan (opsional)</label>
                <textarea id="description" name="description" rows="3" maxlength="255" class="w-full rounded-lg border border-gray-300 px-4 py-2.5">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="rounded-lg px-5 py-2.5 font-semibold text-white {{ $type === 'masuk' ? 'bg-green-700 hover:bg-green-800' : 'bg-orange-600 hover:bg-orange-700' }}">Simpan Transaksi</button>
                <a href="{{ route('dashboard') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 font-medium text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    @endif
@endsection
