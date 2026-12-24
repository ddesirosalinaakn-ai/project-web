@extends('layouts.app')
@section('title', 'Pesanan Saya - Batik Beber Pace')

@section('content')
<div class="max-w-4xl mx-auto px-4 md:px-6 pt-5 md:pt-8 pb-28 md:pb-12">
    <h1 class="text-lg md:text-2xl font-bold text-stone-900 mb-4">Pesanan Saya</h1>

    @forelse($orders as $order)
        <a href="{{ route('orders.show', $order) }}" class="block bg-white border border-stone-200 rounded-2xl p-4 mb-3 hover:border-sogan-400 transition">
            <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-xs font-bold text-stone-800">{{ $order->order_code }}</span>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $order->status_badge_class }}">
                    {{ $order->status_label }}
                </span>
            </div>
            <div class="text-xs text-stone-500 mt-1">
                {{ $order->created_at->format('d M Y, H:i') }} &middot; {{ $order->items->sum('qty') }} pcs
            </div>
            <div class="flex items-center justify-between mt-3 pt-2.5 border-t border-stone-100 text-sm">
                <span class="text-xs text-stone-500 uppercase">{{ $order->payment_method ?? '-' }}</span>
                <span class="font-extrabold text-sogan-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </a>
    @empty
        <div class="bg-stone-50 border border-stone-200 rounded-2xl text-center py-16 px-4">
            <p class="text-sm font-semibold text-stone-700">Belum ada pesanan</p>
            <a href="{{ route('marketplace.explore') }}" class="inline-block mt-4 bg-sogan-700 text-white px-5 py-2.5 rounded-full text-xs font-bold">
                Mulai Belanja
            </a>
        </div>
    @endforelse

    <div class="mt-4">{{ $orders->links() }}</div>
</div>
@endsection
