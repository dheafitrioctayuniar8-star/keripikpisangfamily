<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead class="border-b bg-gray-50 text-gray-500">
            <tr>
                <th class="px-5 py-3 font-medium">Tanggal</th>
                <th class="px-5 py-3 font-medium">Jenis</th>
                <th class="px-5 py-3 font-medium">Produk</th>
                <th class="px-5 py-3 font-medium">Jumlah</th>
                <th class="px-5 py-3 font-medium">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($movements as $movement)
                <tr class="border-b last:border-0">
                    <td class="whitespace-nowrap px-5 py-3">{{ $movement->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-5 py-3">
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $movement->type === 'masuk' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                            {{ ucfirst($movement->type) }}
                        </span>
                    </td>
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $movement->product->name }}</td>
                    <td class="px-5 py-3">{{ number_format($movement->quantity) }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $movement->description ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-gray-500">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $movements->links() }}</div>
