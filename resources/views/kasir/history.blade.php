<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kasir - Batik Beber Pace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
</head>
<body class="bg-stone-100 text-stone-900 min-h-screen">
<header class="bg-[#5C2E11] text-white px-4 py-3.5 shadow-sm">
    <div class="max-w-5xl mx-auto flex items-center justify-between">
        <h1 class="font-bold text-base">Riwayat Transaksi Kasir</h1>
        <a href="{{ route('kasir.index') }}" class="bg-white/15 hover:bg-white/25 text-xs font-semibold px-3 py-1.5 rounded-lg">Kembali ke Kasir</a>
    </div>
</header>

<div class="max-w-5xl mx-auto p-4 space-y-4">
    <div class="grid grid-cols-2 gap-3">
        <div class="bg-white rounded-2xl p-4 border border-stone-200">
            <div class="text-xs text-stone-500">Transaksi Hari Ini</div>
            <div class="text-2xl font-extrabold text-[#5C2E11] mt-1">{{ $todayCount }}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-stone-200">
            <div class="text-xs text-stone-500">Omzet Hari Ini</div>
            <div class="text-2xl font-extrabold text-emerald-700 mt-1">Rp {{ number_format($todayTotal, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-50 text-left text-xs text-stone-600">
                <tr>
                    <th class="p-3">Kode</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">Metode</th>
                    <th class="p-3">Item</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="border-t border-stone-100">
                        <td class="p-3 font-mono text-xs">{{ $order->order_code }}</td>
                        <td class="p-3 text-xs text-stone-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="p-3 text-xs">{{ $order->customer_name ?? 'Pelanggan Toko' }}</td>
                        <td class="p-3 text-xs uppercase">{{ $order->payment_method ?? 'cash' }}</td>
                        <td class="p-3 text-xs">{{ $order->items->sum('qty') }} pcs</td>
                        <td class="p-3 font-bold text-[#5C2E11]">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="p-3"><a href="{{ route('kasir.receipt', $order) }}" class="text-xs font-semibold text-[#5C2E11] hover:underline">Struk</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-10 text-center text-stone-500 text-xs">Belum ada transaksi kasir.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $orders->links() }}</div>
</div>
</body>
</html>
