@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Riwayat Transaksi</h1>
            <p class="mt-1 text-gray-500">Daftar perubahan stok yang telah dicatat.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('movements.create', 'masuk') }}" class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">Barang Masuk</a>
            <a href="{{ route('movements.create', 'keluar') }}" class="rounded-lg bg-orange-600 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-700">Barang Keluar</a>
        </div>
    </div>
    @include('movements._table')
@endsection
