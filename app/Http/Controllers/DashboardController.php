<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Product::sum('stock');
        $barangMasuk = StockMovement::where('type', 'masuk')->sum('quantity');
        $barangKeluar = StockMovement::where('type', 'keluar')->sum('quantity');
        $stokTersisa = Product::where('stock', '>', 0)->count();
        $chartData = $this->getChartData();
        $topProducts = Product::orderByDesc('stock')->take(5)->get();
        $recentMovements = StockMovement::with('product')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalBarang',
            'barangMasuk',
            'barangKeluar',
            'stokTersisa',
            'chartData',
            'topProducts',
            'recentMovements'
        ));
    }

    private function getChartData(): array
    {
        $labels = [];
        $dataMasuk = [];
        $dataKeluar = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->translatedFormat('D');
            $dataMasuk[] = StockMovement::where('type', 'masuk')
                ->whereDate('created_at', $date)->sum('quantity');
            $dataKeluar[] = StockMovement::where('type', 'keluar')
                ->whereDate('created_at', $date)->sum('quantity');
        }

        return [
            'labels' => $labels,
            'masuk' => $dataMasuk,
            'keluar' => $dataKeluar,
        ];
    }
}
