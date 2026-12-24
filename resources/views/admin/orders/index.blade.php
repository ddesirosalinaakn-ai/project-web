@extends('layouts.admin')
@section('title', 'Kelola Pesanan - BatikStore')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold">📦 Kelola Pesanan</h1>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap gap-2 text-sm">
        <select name="type" class="bg-white border rounded-lg px-3 py-2">
            <option value="">Semua Tipe</option>
            <option value="online" @selected(request('type') === 'online')>Online</option>
            <option value="offline" @selected(request('type') === 'offline')>Offline (Kasir)</option>
        </select>
        <select name="status" class="bg-white border rounded-lg px-3 py-2">
            <option value="">Semua Status</option>
            @foreach(['pending' => 'Menunggu', 'paid' => 'Dibayar', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-amber-800 text-white px-4 py-2 rounded-lg font-semibold">Filter</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-amber-50 text-left text-xs text-gray-600">
            <tr>
                <th class="p-3">Kode Order</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Pelanggan</th>
                <th class="p-3">Tipe</th>
                <th class="p-3">Total</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $o)
                <tr class="border-t">
                    <td class="p-3 font-mono text-xs">{{ $o->order_code }}</td>
                    <td class="p-3 text-xs text-gray-500">{{ $o->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3 text-xs">{{ $o->customer_name ?? $o->user?->name ?? '-' }}</td>
                    <td class="p-3">
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded {{ $o->type === 'online' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ $o->type }}
                        </span>
                    </td>
                    <td class="p-3 font-semibold text-amber-800">Rp{{ number_format($o->total, 0, ',', '.') }}</td>
                    <td class="p-3">
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $o->status_badge_class }}">{{ $o->status_label }}</span>
                    </td>
                    <td class="p-3 text-xs">
                        <a href="{{ route('admin.orders.show', $o) }}" class="text-amber-800 font-semibold hover:underline">Detail →</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-8 text-center text-gray-500">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection
