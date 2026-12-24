@extends('layouts.admin')
@section('title', 'Laporan Penjualan - BatikStore')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold">📈 Laporan Penjualan</h1>
    <a href="{{ route('admin.reports.export', ['from' => $from, 'to' => $to]) }}"
       class="bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">
        ⬇️ Export CSV
    </a>
</div>

<form method="GET" action="{{ route('admin.reports.index') }}" class="bg-white rounded-xl p-4 shadow-sm flex flex-wrap items-end gap-3 mb-6">
    <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">Dari Tanggal</label>
        <input type="date" name="from" value="{{ $from }}" class="border rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">Sampai Tanggal</label>
        <input type="date" name="to" value="{{ $to }}" class="border rounded-lg px-3 py-2 text-sm">
    </div>
    <button type="submit" class="bg-amber-800 hover:bg-amber-900 text-white px-5 py-2 rounded-lg text-sm font-semibold">
        Tampilkan
    </button>
</form>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm">
        <div class="text-xs text-gray-500">Total Transaksi</div>
        <div class="text-2xl font-extrabold text-amber-800 mt-1">{{ $summary['total_orders'] }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm">
        <div class="text-xs text-gray-500">Total Pendapatan</div>
        <div class="text-2xl font-extrabold text-green-700 mt-1">Rp{{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm">
        <div class="text-xs text-gray-500">Pendapatan Online</div>
        <div class="text-2xl font-bold text-blue-700 mt-1">Rp{{ number_format($summary['online_revenue'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm">
        <div class="text-xs text-gray-500">Pendapatan Kasir (Offline)</div>
        <div class="text-2xl font-bold text-emerald-700 mt-1">Rp{{ number_format($summary['offline_revenue'], 0, ',', '.') }}</div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <div class="p-4 border-b font-bold">Penjualan Harian</div>
    <table class="w-full text-sm">
        <thead class="bg-amber-50 text-left text-xs text-gray-600">
            <tr>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Jumlah Order</th>
                <th class="p-3 text-right">Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dailySales as $day)
                <tr class="border-t">
                    <td class="p-3">{{ \Carbon\Carbon::parse($day->date)->format('d M Y') }}</td>
                    <td class="p-3">{{ $day->count }}</td>
                    <td class="p-3 text-right font-bold text-amber-800">Rp{{ number_format($day->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-8 text-center text-gray-500">Belum ada data penjualan pada rentang tanggal ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
