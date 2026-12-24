@extends('layouts.app')
@section('title', 'Keranjang - Batik Beber Pace')
@section('hide_bottom_nav', '1')

@section('content')
{{-- Mobile top solid brown strip (matches Figma Frame 11) --}}
<div class="md:hidden bg-sogan-700 text-white px-4 py-4 flex items-center justify-between">
    <a href="{{ route('marketplace.index') }}" class="flex items-center gap-2 font-bold text-base">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
        Keranjang
    </a>
    <span class="text-xs text-sogan-200">{{ $totalQty }} item</span>
</div>

<div class="max-w-6xl mx-auto px-4 md:px-6 pt-5 md:pt-8 pb-36 md:pb-12">
    <h1 class="hidden md:block text-2xl font-bold text-stone-900 mb-6">Keranjang Belanja</h1>

    @if($items->isEmpty())
        <div class="text-center py-20 bg-stone-50 rounded-2xl border border-stone-200">
            <p class="text-sm font-semibold text-stone-700">Keranjang belanja masih kosong.</p>
            <p class="text-xs text-stone-500 mt-1">Pilih batik favoritmu dari koleksi Batik Beber Pace.</p>
            <a href="{{ route('marketplace.explore') }}" class="inline-block mt-5 bg-sogan-700 hover:bg-sogan-800 text-white text-sm font-bold px-6 py-2.5 rounded-full">
                Lihat Koleksi
            </a>
        </div>
    @else
        <div class="grid md:grid-cols-3 gap-6 items-start">
            {{-- CART ITEMS --}}
            <div class="md:col-span-2 bg-white rounded-2xl md:border md:border-stone-200 divide-y divide-stone-100">
                @foreach($items as $item)
                    @if($item->product)
                        <div class="py-4 md:p-4 flex items-center gap-3">
                            {{-- Checked indicator matching Figma Frame 11 --}}
                            <div class="w-5 h-5 rounded bg-sogan-700 text-white flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            </div>

                            <a href="{{ route('marketplace.show', $item->product) }}" class="w-20 h-20 rounded-xl overflow-hidden bg-stone-100 shrink-0">
                                @if($item->product->image_url)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                @endif
                            </a>

                            <div class="flex-1 min-w-0">
                                <a href="{{ route('marketplace.show', $item->product) }}" class="text-xs md:text-sm font-bold text-stone-900 line-clamp-2 leading-snug">
                                    {{ $item->product->name }}
                                </a>
                                <div class="text-[11px] text-stone-500 mt-0.5">Ukuran: {{ $item->size ?? 'M' }}</div>
                                <div class="text-xs md:text-sm font-extrabold text-stone-900 mt-1">
                                    Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                </div>

                                <div class="flex items-center justify-between mt-2.5">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="inline-flex items-center gap-2 bg-stone-100 rounded-full px-1.5 py-0.5">
                                        @csrf @method('PATCH')
                                        <button name="qty" value="{{ $item->qty - 1 }}" class="w-6 h-6 rounded-full bg-white text-stone-700 font-bold text-xs flex items-center justify-center shadow-sm">−</button>
                                        <span class="text-xs font-bold min-w-[24px] text-center">{{ $item->qty }}x</span>
                                        <button name="qty" value="{{ $item->qty + 1 }}" class="w-6 h-6 rounded-full bg-white text-stone-700 font-bold text-xs flex items-center justify-center shadow-sm">+</button>
                                    </form>

                                    <form action="{{ route('cart.remove', $item) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-[11px] text-stone-400 hover:text-rose-700 font-medium">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- SUMMARY & VOUCHER --}}
            <div class="space-y-4 md:sticky md:top-24">
                {{-- Voucher row matching Figma Frame 11 --}}
                <div class="bg-white border border-stone-200 rounded-2xl p-4">
                    <form action="{{ route('cart.voucher') }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        <svg class="w-4 h-4 text-sogan-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>
                        <input name="voucher_code" value="{{ $voucherCode }}" placeholder="Tambah diskon atau voucher"
                               class="flex-1 text-xs outline-none text-stone-800 placeholder-stone-400 uppercase">
                        <button type="submit" class="text-xs font-bold text-sogan-700 hover:underline shrink-0">
                            {{ $voucherCode ? 'Ganti' : 'Pakai' }}
                        </button>
                    </form>
                    <div class="text-[10px] text-stone-400 mt-2">Kode demo: <span class="font-semibold text-stone-600">BEBER10</span> atau <span class="font-semibold text-stone-600">PACITAN20</span></div>
                </div>

                {{-- Totals Card --}}
                <div class="bg-white border border-stone-200 rounded-2xl p-4 space-y-2.5 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>Subtotal</span>
                        <span class="font-medium">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($discount > 0)
                        <div class="flex justify-between text-emerald-700">
                            <span>Diskon ({{ $voucherCode }})</span>
                            <span class="font-semibold">- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <hr class="border-stone-100">
                    <div class="flex justify-between font-extrabold text-stone-900 text-base">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('checkout.page') }}"
                       class="hidden md:block w-full mt-3 bg-sogan-700 hover:bg-sogan-800 text-white text-center font-bold py-3 rounded-full text-sm transition">
                        Checkout ({{ $totalQty }})
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

@if($items->isNotEmpty())
    {{-- Mobile sticky checkout bar --}}
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-stone-200 px-4 py-3 pb-safe z-50">
        <a href="{{ route('checkout.page') }}"
           class="block w-full bg-sogan-700 hover:bg-sogan-800 text-white text-center font-bold py-3 rounded-full text-sm">
            Checkout ({{ $totalQty }}) &middot; Rp {{ number_format($total, 0, ',', '.') }}
        </a>
    </div>
@endif
@endsection
