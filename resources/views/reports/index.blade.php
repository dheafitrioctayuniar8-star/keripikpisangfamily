@extends('layouts.app')

@section('title', 'Laporan Stok')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Pergerakan Stok</h1>
        <p class="mt-1 text-gray-500">Ringkasan transaksi berdasarkan periode tanggal.</p>
    </div>

    <form method="GET" action="{{ route('reports.index') }}" class="mb-6 flex flex-wrap items-end gap-4 rounded-xl bg-white p-5 shadow-sm">
        <div>
            <label for="from" class="mb-1 block text-sm font-medium text-gray-700">Dari tanggal</label>
            <input id="from" name="from" type="date" value="{{ $from }}" required class="rounded-lg border border-gray-300 px-3 py-2">
            @error('from') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="to" class="mb-1 block text-sm font-medium text-gray-700">Sampai tanggal</label>
            <input id="to" name="to" type="date" value="{{ $to }}" required class="rounded-lg border border-gray-300 px-3 py-2">
            @error('to') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="rounded-lg bg-indigo-900 px-5 py-2 font-semibold text-white hover:bg-indigo-800">Tampilkan</button>
    </form>

    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-green-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Barang Masuk</p>
            <p class="mt-1 text-2xl font-bold text-green-700">{{ number_format($barangMasuk) }}</p>
        </div>
        <div class="rounded-xl border border-orange-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Barang Keluar</p>
            <p class="mt-1 text-2xl font-bold text-orange-700">{{ number_format($barangKeluar) }}</p>
        </div>
    </div>

    @include('movements._table')
@endsection
