@extends('layouts.admin')
@section('title', 'Dashboard - Batik Beber Pace')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-2 mb-6">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-stone-900">Dashboard</h1>
        <p class="text-xs text-stone-500">Ringkasan penjualan online dan kasir toko Batik Beber Pace.</p>
    </div>
    <a href="{{ route('kasir.index') }}" class="bg-sogan-700 hover:bg-sogan-800 text-white px-4 py-2 rounded-full text-xs font-bold">Buka Kasir</a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-4 border border-stone-200">
        <div class="text-xs text-stone-500">Total Produk</div>
        <div class="text-2xl font-extrabold text-sogan-700 mt-1">{{ $stats['total_products'] }}</div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-stone-200">
        <div class="text-xs text-stone-500">Total Pesanan</div>
        <div class="text-2xl font-extrabold text-sogan-700 mt-1">{{ $stats['total_orders'] }}</div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-stone-200 col-span-2 lg:col-span-1">
        <div class="text-xs text-stone-500">Total Pendapatan</div>
        <div class="text-2xl font-extrabold text-emerald-700 mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-stone-200">
        <div class="text-xs text-stone-500">Order Online</div>
        <div class="text-2xl font-bold text-stone-900 mt-1">{{ $stats['online_orders'] }}</div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-stone-200">
        <div class="text-xs text-stone-500">Transaksi Kasir</div>
        <div class="text-2xl font-bold text-stone-900 mt-1">{{ $stats['offline_orders'] }}</div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-stone-200">
        <div class="text-xs text-stone-500">Pelanggan</div>
        <div class="text-2xl font-bold text-stone-900 mt-1">{{ $stats['total_customers'] }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-4">
    <div class="bg-white rounded-2xl p-4 border border-stone-200 overflow-x-auto">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-bold text-sm">Pesanan Terbaru</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-sogan-700 font-semibold hover:underline">Lihat semua</a>
        </div>
        <table class="w-full text-sm">
            <thead class="text-left text-xs text-stone-500">
                <tr><th class="pb-2">Kode</th><th class="pb-2">Tipe</th><th class="pb-2">Total</th><th class="pb-2">Status</th></tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $o)
                    <tr class="border-t border-stone-100">
                        <td class="py-2 font-mono text-xs"><a href="{{ route('admin.orders.show', $o) }}" class="text-sogan-700 hover:underline">{{ $o->order_code }}</a></td>
                        <td class="py-2"><span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-stone-100 text-stone-700 uppercase">{{ $o->type }}</span></td>
                        <td class="py-2 font-semibold text-xs">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                        <td class="py-2"><span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $o->status_badge_class }}">{{ $o->status_label }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-6 text-center text-stone-400 text-xs">Belum ada pesanan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded-2xl p-4 border border-stone-200">
            <h3 class="font-bold text-sm mb-3">Stok Menipis (&lt; 5)</h3>
            @forelse($lowStock as $p)
                <div class="flex justify-between py-1.5 border-b border-stone-100 last:border-0 text-xs">
                    <a href="{{ route('admin.products.edit', $p) }}" class="hover:text-sogan-700 font-medium">{{ $p->name }}</a>
                    <span class="text-rose-700 font-bold">{{ $p->stock }} pcs</span>
                </div>
            @empty
                <p class="text-stone-500 text-xs">Semua stok produk aman.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl p-4 border border-stone-200">
            <h3 class="font-bold text-sm mb-3">Produk Terlaris</h3>
            @forelse($topProducts as $p)
                <div class="flex justify-between py-1.5 border-b border-stone-100 last:border-0 text-xs">
                    <span class="font-medium">{{ $p->name }}</span>
                    <span class="text-sogan-700 font-bold">{{ $p->sold }} terjual</span>
                </div>
            @empty
                <p class="text-stone-500 text-xs">Belum ada data penjualan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
