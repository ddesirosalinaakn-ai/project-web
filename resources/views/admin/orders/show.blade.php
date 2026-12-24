@extends('layouts.admin')
@section('title', 'Detail Pesanan ' . $order->order_code)

@section('content')
<div class="flex items-center justify-between mb-4">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="text-xs text-amber-800 hover:underline">← Daftar Pesanan</a>
        <h1 class="text-2xl font-bold font-mono mt-1">{{ $order->order_code }}</h1>
    </div>
    <span class="text-xs font-bold px-3 py-1.5 rounded-full {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
</div>

<div class="grid lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2 bg-white rounded-xl p-5 shadow-sm">
        <h2 class="font-bold mb-3">Item Pesanan</h2>
        <table class="w-full text-sm">
            <thead class="text-left text-xs text-gray-500 border-b">
                <tr>
                    <th class="pb-2">Produk</th>
                    <th class="pb-2">Harga</th>
                    <th class="pb-2">Qty</th>
                    <th class="pb-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr class="border-b last:border-0">
                        <td class="py-2 font-medium">{{ $item->product_name }}</td>
                        <td class="py-2 text-xs">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="py-2 text-xs">{{ $item->qty }}</td>
                        <td class="py-2 text-right font-semibold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="border-t mt-3 pt-3 text-sm space-y-1 max-w-xs ml-auto">
            <div class="flex justify-between text-gray-500"><span>Subtotal</span><span>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-gray-500"><span>Ongkir</span><span>Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
            <div class="flex justify-between font-extrabold text-amber-800 text-base"><span>Total</span><span>Rp{{ number_format($order->total, 0, ',', '.') }}</span></div>
        </div>
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded-xl p-5 shadow-sm text-sm space-y-1.5">
            <h2 class="font-bold mb-2">Info Pelanggan</h2>
            <div><strong>Nama:</strong> {{ $order->customer_name ?? $order->user?->name ?? '-' }}</div>
            <div><strong>Tipe:</strong> <span class="uppercase text-xs">{{ $order->type }}</span></div>
            <div><strong>Telepon:</strong> {{ $order->customer_phone ?? '-' }}</div>
            <div><strong>Alamat:</strong> {{ $order->shipping_address ?? '-' }}</div>
            <div><strong>Kurir:</strong> {{ $order->courier ?? '-' }}</div>
            <div><strong>Pembayaran:</strong> {{ strtoupper($order->payment_method ?? '-') }}</div>
            @if($order->transaction)
                <hr class="my-2">
                <div><strong>Kasir:</strong> {{ $order->transaction->cashier?->name ?? '-' }}</div>
                <div><strong>Dibayar:</strong> Rp{{ number_format($order->transaction->paid, 0, ',', '.') }}</div>
                <div><strong>Kembali:</strong> Rp{{ number_format($order->transaction->change, 0, ',', '.') }}</div>
                <a href="{{ route('kasir.receipt', $order) }}" class="inline-block mt-2 text-xs text-amber-800 font-semibold hover:underline">🖨️ Buka Struk</a>
            @endif
        </div>

        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="bg-white rounded-xl p-5 shadow-sm space-y-3">
            @csrf @method('PATCH')
            <h2 class="font-bold text-sm">Ubah Status Pesanan</h2>
            <select name="status" class="w-full border rounded-lg px-3 py-2 text-sm">
                @foreach(['pending' => 'Menunggu', 'paid' => 'Dibayar', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $key => $label)
                    <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="w-full bg-amber-800 hover:bg-amber-900 text-white py-2 rounded-lg font-bold text-sm">
                Perbarui Status
            </button>
        </form>
    </div>
</div>
@endsection
