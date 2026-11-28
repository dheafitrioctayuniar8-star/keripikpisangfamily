<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Keripik Pisang Family</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="relative flex min-h-screen">
        <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-black/50 md:hidden" aria-hidden="true"></div>

        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 -translate-x-full flex-col bg-primary text-white transition-transform duration-300 md:static md:translate-x-0">
            <button id="sidebar-close" type="button" class="absolute right-4 top-4 rounded p-2 text-gray-300 hover:bg-white/10 hover:text-white md:hidden" aria-label="Tutup sidebar">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 border-b border-gray-600 p-6">
                <i class="fa-solid fa-box-open text-2xl"></i>
                <span>
                    <span class="block text-lg font-bold">Keripik Pisang</span>
                    <span class="block text-xs text-gray-300">Family</span>
                </span>
            </a>
            <nav class="flex-1 space-y-1 p-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-gauge w-5"></i> Dashboard
                </a>
                <a href="{{ route('movements.create', 'masuk') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('movements.create') && request()->route('type') === 'masuk' ? 'bg-white/15 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-circle-plus w-5"></i> Barang Masuk
                </a>
                <a href="{{ route('movements.create', 'keluar') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('movements.create') && request()->route('type') === 'keluar' ? 'bg-white/15 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-circle-minus w-5"></i> Barang Keluar
                </a>
                <a href="{{ route('products.create') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('products.*') ? 'bg-white/15 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-box w-5"></i> Tambah Produk
                </a>
                <a href="{{ route('movements.index') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('movements.index') ? 'bg-white/15 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-clock-rotate-left w-5"></i> Riwayat Transaksi
                </a>
                <a href="{{ route('reports.index') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('reports.*') ? 'bg-white/15 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-chart-column w-5"></i> Laporan
                </a>
                <a href="{{ route('settings.edit') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ request()->routeIs('settings.*') ? 'bg-white/15 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-gear w-5"></i> Pengaturan Akun
                </a>
            </nav>
            <div class="border-t border-gray-600 p-4">
                <p class="truncate px-4 pb-2 text-sm text-gray-300">{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-4 py-2 text-left text-gray-300 hover:bg-white/5 hover:text-white">
                        <i class="fa-solid fa-right-from-bracket w-5"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <main class="min-w-0 flex-1 overflow-y-auto p-5 md:p-8">
            <button id="sidebar-open" type="button" class="mb-5 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-white shadow-sm hover:opacity-90 md:hidden" aria-controls="sidebar" aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
                <span>Menu</span>
            </button>
            @if (session('success'))
                <div role="status" class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
