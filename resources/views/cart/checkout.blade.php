@extends('layouts.app')
@section('title', 'Checkout - Batik Beber Pace')
@section('hide_bottom_nav', '1')

@section('content')
<div class="md:hidden bg-sogan-700 text-white px-4 py-4 flex items-center gap-2 font-bold text-base">
    <a href="{{ route('cart.index') }}" class="flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
        Checkout
    </a>
</div>

<div class="max-w-5xl mx-auto px-4 md:px-6 pt-5 md:pt-8 pb-16">
    <h1 class="hidden md:block text-2xl font-bold text-stone-900 mb-6">Checkout Pesanan</h1>

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs p-3.5 rounded-xl mb-4">
            @foreach($errors->all() as $error)
                <div>&bull; {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('cart.checkout') }}" method="POST" class="grid md:grid-cols-5 gap-6 items-start">
        @csrf
        <div class="md:col-span-3 bg-white border border-stone-200 rounded-2xl p-5 space-y-4">
            <h2 class="font-bold text-sm text-stone-900">Informasi Pengiriman</h2>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Nama Penerima</label>
                    <input name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required
                           class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">No. HP / WhatsApp</label>
                    <input name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone) }}" required
                           placeholder="08xxxxxxxxxx"
                           class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Alamat Lengkap</label>
                <textarea name="address" required rows="3" placeholder="Jalan, Desa/Kelurahan, Kecamatan, Kabupaten/Kota, Kode Pos"
                          class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">{{ old('address', auth()->user()->address) }}</textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Pengiriman</label>
                    <select name="courier" id="courierSelect" class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm bg-white outline-none focus:border-sogan-700">
                        <option value="JNE">JNE Reguler</option>
                        <option value="J&T">J&T Express</option>
                        <option value="SiCepat">SiCepat</option>
                        <option value="Ambil di Toko">Ambil di Toko (Pace, Pacitan)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1">Metode Pembayaran</label>
                    <select name="payment_method" class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm bg-white outline-none focus:border-sogan-700">
                        <option value="transfer">Transfer Bank</option>
                        <option value="e-wallet">QRIS / E-Wallet</option>
                        <option value="cod">Bayar di Tempat (COD)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Catatan (opsional)</label>
                <input name="notes" value="{{ old('notes') }}" placeholder="Contoh: bungkus kado, kirim sore"
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">
            </div>
        </div>

        <div class="md:col-span-2 bg-stone-50 border border-stone-200 rounded-2xl p-5 space-y-3 md:sticky md:top-24">
            <h2 class="font-bold text-sm text-stone-900">Ringkasan Pesanan</h2>
            <div class="space-y-2.5 text-xs">
                @foreach($items as $item)
                    <div class="flex justify-between gap-2">
                        <span class="text-stone-700">{{ $item->product->name }} ({{ $item->size ?? 'M' }}) &times; {{ $item->qty }}</span>
                        <span class="font-semibold whitespace-nowrap">Rp {{ number_format($item->product->price * $item->qty, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <hr class="border-stone-200">
                <div class="flex justify-between text-stone-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                @if($discount > 0)
                    <div class="flex justify-between text-emerald-700">
                        <span>Diskon ({{ $voucherCode }})</span>
                        <span>- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-stone-600">
                    <span>Ongkos Kirim</span>
                    <span id="shippingText">{{ $shippingCost == 0 ? 'GRATIS' : 'Rp ' . number_format($shippingCost, 0, ',', '.') }}</span>
                </div>
                <hr class="border-stone-200">
                <div class="flex justify-between font-extrabold text-base text-stone-900">
                    <span>Total Bayar</span>
                    <span id="grandTotalText">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>

            <button type="submit" class="w-full mt-2 bg-sogan-700 hover:bg-sogan-800 text-white py-3 rounded-full font-bold text-sm transition">
                Buat Pesanan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const subtotal = {{ (float) $subtotal }};
    const discount = {{ (float) $discount }};
    const defaultShipping = {{ (float) $shippingCost }};
    const fmt = n => Math.round(n).toLocaleString('id-ID');
    document.getElementById('courierSelect').addEventListener('change', (e) => {
        const shipping = e.target.value === 'Ambil di Toko' ? 0 : defaultShipping;
        document.getElementById('shippingText').textContent = shipping === 0 ? 'GRATIS' : 'Rp ' + fmt(shipping);
        document.getElementById('grandTotalText').textContent = 'Rp ' + fmt(Math.max(0, subtotal - discount + shipping));
    });
</script>
@endpush
