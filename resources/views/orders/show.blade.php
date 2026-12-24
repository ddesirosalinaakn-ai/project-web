@extends('layouts.app')
@section('title', 'Pesanan ' . $order->order_code)

@section('content')
<div class="max-w-3xl mx-auto px-4 md:px-6 pt-5 md:pt-8 pb-28 md:pb-12 space-y-4">
    <div class="flex items-center justify-between">
        <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-sogan-700 hover:underline inline-flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            Daftar Pesanan
        </a>
        <span class="text-xs font-semibold px-3 py-1 rounded-full {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
    </div>

    <div class="bg-white border border-stone-200 rounded-2xl p-5 text-xs space-y-1.5">
        <div class="font-mono font-bold text-sm text-stone-900">{{ $order->order_code }}</div>
        <div class="text-stone-500">{{ $order->created_at->format('d M Y, H:i') }}</div>
        <hr class="my-3 border-stone-100">
        <div><strong>Penerima:</strong> {{ $order->customer_name ?? '-' }} ({{ $order->customer_phone ?? '-' }})</div>
        <div><strong>Alamat:</strong> {{ $order->shipping_address ?? '-' }}</div>
        <div><strong>Pengiriman:</strong> {{ $order->courier ?? '-' }}</div>
        <div><strong>Pembayaran:</strong> {{ strtoupper($order->payment_method ?? '-') }}</div>
        @if($order->notes)
            <div><strong>Catatan:</strong> {{ $order->notes }}</div>
        @endif
    </div>

    <div class="bg-white border border-stone-200 rounded-2xl p-5">
        <h2 class="font-bold text-sm mb-3">Rincian Produk</h2>
        <div class="space-y-2.5 text-xs">
            @foreach($order->items as $item)
                <div class="flex justify-between gap-2 border-b border-stone-100 pb-2">
                    <div>
                        <div class="font-semibold text-stone-900">{{ $item->product_name }} @if($item->size) ({{ $item->size }}) @endif</div>
                        <div class="text-stone-500">{{ $item->qty }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                    </div>
                    <div class="font-bold whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                </div>
            @endforeach
            <div class="flex justify-between text-stone-600 pt-1">
                <span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($order->discount > 0)
                <div class="flex justify-between text-emerald-700">
                    <span>Diskon ({{ $order->voucher_code }})</span><span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between text-stone-600">
                <span>Ongkos Kirim</span><span>{{ $order->shipping_cost == 0 ? 'GRATIS' : 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between font-extrabold text-sm text-sogan-700 pt-2 border-t border-stone-100">
                <span>Total Bayar</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    @if($order->status === 'pending' && $order->payment_method === 'transfer')
        <div class="bg-sogan-50 border border-sogan-200 rounded-2xl p-4 text-xs text-sogan-900">
            <div class="font-bold mb-1">Instruksi Pembayaran Transfer</div>
            <div>Transfer sejumlah <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong> ke rekening toko (demo):</div>
            <div class="mt-2 font-mono bg-white px-3 py-2 rounded-lg border border-sogan-200">BRI 1234-01-000000-50-0 a.n. Batik Beber Pace</div>
        </div>
    @endif

    @if($order->status === 'pending' && $order->user_id === auth()->id())
        <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')">
            @csrf
            <button type="submit" class="w-full border border-rose-300 text-rose-700 py-2.5 rounded-full font-semibold text-xs hover:bg-rose-50">
                Batalkan Pesanan
            </button>
        </form>
    @endif
</div>
@endsection
