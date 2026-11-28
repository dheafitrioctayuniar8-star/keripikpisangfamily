<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    public function createProduct()
    {
        return view('products.create');
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::create($validated);

            if ($product->stock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'masuk',
                    'quantity' => $product->stock,
                    'description' => 'Stok awal produk',
                ]);
            }
        });

        return redirect()->route('dashboard')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function createMovement(string $type)
    {
        abort_unless(in_array($type, ['masuk', 'keluar'], true), 404);

        return view('movements.create', [
            'type' => $type,
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function storeMovement(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:masuk,keluar'],
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::query()->lockForUpdate()->findOrFail($validated['product_id']);
            $quantity = (int) $validated['quantity'];

            if ($validated['type'] === 'keluar' && $product->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi. Stok tersedia: '.$product->stock.'.',
                ]);
            }

            $product->increment(
                'stock',
                $validated['type'] === 'masuk' ? $quantity : -$quantity
            );

            StockMovement::create($validated);
        });

        return redirect()->route('movements.index')->with('success', 'Transaksi stok berhasil dicatat.');
    }

    public function movements()
    {
        $movements = StockMovement::with('product')->latest()->paginate(15);

        return view('movements.index', compact('movements'));
    }

    public function report(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $validated['from'] ?? now()->startOfMonth()->toDateString();
        $to = $validated['to'] ?? now()->toDateString();
        $query = StockMovement::with('product')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        $movements = (clone $query)->latest()->paginate(15)->withQueryString();
        $barangMasuk = (clone $query)->where('type', 'masuk')->sum('quantity');
        $barangKeluar = (clone $query)->where('type', 'keluar')->sum('quantity');

        return view('reports.index', compact('movements', 'from', 'to', 'barangMasuk', 'barangKeluar'));
    }
}
