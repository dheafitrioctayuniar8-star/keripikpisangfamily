@extends('layouts.app')

@section('content')
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
            <p class="text-gray-500">Selamat datang di Sistem Manajemen Stok Keripik Pisang Family</p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('settings.edit') }}" class="flex items-center gap-2 rounded-full bg-white px-3 py-1 shadow-sm hover:bg-gray-50">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-purple-100 font-bold text-purple-600">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
                <i class="fa-solid fa-gear text-xs text-gray-400"></i>
            </a>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Barang -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-blue-100 flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm">Total Barang</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($totalBarang) }}</h3>
                <p class="text-green-500 text-xs mt-2"><i class="fa-solid fa-arrow-up"></i> 12%</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full text-blue-500">
                <i class="fa-solid fa-box fa-lg"></i>
            </div>
        </div>
        <!-- Barang Masuk -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-green-100 flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm">Barang Masuk</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($barangMasuk) }}</h3>
                <p class="text-green-500 text-xs mt-2"><i class="fa-solid fa-arrow-up"></i> 8%</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full text-green-500">
                <i class="fa-solid fa-download fa-lg"></i>
            </div>
        </div>
        <!-- Barang Keluar -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-red-100 flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm">Barang Keluar</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($barangKeluar) }}</h3>
                <p class="text-green-500 text-xs mt-2"><i class="fa-solid fa-arrow-up"></i> 5%</p>
            </div>
            <div class="bg-red-100 p-3 rounded-full text-red-500">
                <i class="fa-solid fa-upload fa-lg"></i>
            </div>
        </div>
        <!-- Stok Tersisa -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-purple-100 flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm">Stok Tersisa</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($stokTersisa) }}</h3>
                <p class="text-green-500 text-xs mt-2"><i class="fa-solid fa-arrow-up"></i> 10%</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full text-purple-500">
                <i class="fa-solid fa-clipboard-list fa-lg"></i>
            </div>
        </div>
    </div>

    <!-- Chart & Menu Cepat -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Grafik Pergerakan Stok -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-bold text-gray-800"><i class="fa-solid fa-chart-line text-blue-500 mr-2"></i> Grafik Pergerakan Stok</h4>
                <select class="border rounded-md px-3 py-1 text-sm text-gray-600">
                    <option>7 Hari Terakhir</option>
                </select>
            </div>
            <div class="flex gap-4 mb-2 text-sm">
                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Barang Masuk</span>
                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-orange-500"></span> Barang Keluar</span>
            </div>
            <canvas id="stockChart" height="100"></canvas>
        </div>

        <!-- Menu Cepat -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h4 class="font-bold text-gray-800 mb-4"><i class="fa-solid fa-bolt text-yellow-500 mr-2"></i> Menu Cepat</h4>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('movements.create', 'masuk') }}" class="bg-blue-50 p-4 rounded-lg text-center hover:bg-blue-100 transition">
                    <i class="fa-solid fa-box-open text-2xl text-blue-500 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-700">Input Barang</p>
                    <p class="text-xs text-gray-500">Tambah stok</p>
                </a>
                <a href="{{ route('movements.create', 'keluar') }}" class="bg-red-50 p-4 rounded-lg text-center hover:bg-red-100 transition">
                    <i class="fa-solid fa-box text-2xl text-red-500 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-700">Output Barang</p>
                    <p class="text-xs text-gray-500">Kurangi stok</p>
                </a>
                <a href="{{ route('movements.index') }}" class="bg-purple-50 p-4 rounded-lg text-center hover:bg-purple-100 transition">
                    <i class="fa-solid fa-clock-rotate-left text-2xl text-purple-500 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-700">Lihat Riwayat</p>
                    <p class="text-xs text-gray-500">Transaksi barang</p>
                </a>
                <a href="{{ route('reports.index') }}" class="bg-green-50 p-4 rounded-lg text-center hover:bg-green-100 transition">
                    <i class="fa-solid fa-file-invoice text-2xl text-green-500 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-700">Lihat Laporan</p>
                    <p class="text-xs text-gray-500">Cetak laporan</p>
                </a>
            </div>
        </div>
    </div>

    <!-- Tabel Bawah -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Stok Barang Terbanyak -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h4 class="font-bold text-gray-800 mb-4"><i class="fa-solid fa-cubes text-blue-500 mr-2"></i> Stok Barang Terbanyak</h4>
            <table class="w-full text-sm text-left">
                <thead class="text-gray-500 border-b">
                    <tr>
                        <th class="pb-2">No</th>
                        <th class="pb-2">Nama Barang</th>
                        <th class="pb-2">Stok</th>
                        <th class="pb-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topProducts as $index => $product)
                    <tr class="border-b last:border-0">
                        <td class="py-3">{{ $index + 1 }}</td>
                        <td class="py-3 font-medium">{{ $product->name }}</td>
                        <td class="py-3">{{ $product->stock }}</td>
                        <td class="py-3">
                            @if($product->stock > $product->min_stock)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Aman</span>
                            @else
                                <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded-full text-xs">Menipis</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Riwayat Transaksi Terbaru -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-bold text-gray-800"><i class="fa-solid fa-clock-rotate-left text-blue-500 mr-2"></i> Riwayat Transaksi Terbaru</h4>
                <a href="{{ route('movements.index') }}" class="text-sm text-blue-500 hover:underline">Lihat Semua <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="text-gray-500 border-b">
                    <tr>
                        <th class="pb-2">Tanggal</th>
                        <th class="pb-2">Jenis</th>
                        <th class="pb-2">Barang</th>
                        <th class="pb-2">Jumlah</th>
                        <th class="pb-2">Ket</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentMovements as $movement)
                    <tr class="border-b last:border-0">
                        <td class="py-3 text-xs">{{ $movement->created_at->format('d M Y, H:i') }}</td>
                        <td class="py-3">
                            @if($movement->type == 'masuk')
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Masuk</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">Keluar</span>
                            @endif
                        </td>
                        <td class="py-3 font-medium">{{ $movement->product->name }}</td>
                        <td class="py-3 {{ $movement->type == 'masuk' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $movement->type == 'masuk' ? '+' : '-' }}{{ $movement->quantity }}
                        </td>
                        <td class="py-3 text-xs text-gray-500">{{ $movement->description }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('stockChart').getContext('2d');
        const chartData = @json($chartData);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Barang Masuk',
                        data: chartData.masuk,
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true,
                    },
                    {
                        label: 'Barang Keluar',
                        data: chartData.keluar,
                        borderColor: '#F97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.1)',
                        tension: 0.4,
                        fill: true,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endpush