@extends('layouts.app')
@section('title', $product->name . ' - Batik Beber Pace')
@section('hide_bottom_nav', '1')

@section('content')
<div class="max-w-6xl mx-auto md:px-6 md:py-8 pb-28 md:pb-12">
    <div class="grid md:grid-cols-2 gap-0 md:gap-10 items-start">
        {{-- IMAGE COLUMN --}}
        <div class="relative bg-stone-100 md:rounded-2xl overflow-hidden aspect-square">
            @if($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            @endif

            {{-- Floating Top Buttons (Mobile & Tablet) --}}
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('marketplace.index') }}"
               class="md:hidden absolute top-4 left-4 w-9 h-9 rounded-full bg-white/90 text-stone-800 flex items-center justify-center shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </a>

            <div class="md:hidden absolute top-4 right-4 flex items-center gap-2">
                @auth
                    <form action="{{ route('wishlist.toggle', $product) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-9 h-9 rounded-full bg-white/90 flex items-center justify-center shadow-sm {{ $isLiked ? 'text-sogan-700' : 'text-stone-700' }}">
                            <svg class="w-4 h-4" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                        </button>
                    </form>
                @endauth
                <button type="button" onclick="shareProduct()" class="w-9 h-9 rounded-full bg-white/90 text-stone-700 flex items-center justify-center shadow-sm" title="Bagikan">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 103.935 2.186 2.25 2.25 0 00-3.935-2.186zm0-12.814a2.25 2.25 0 103.933-2.185 2.25 2.25 0 00-3.933 2.185z"/></svg>
                </button>
            </div>
        </div>

        {{-- DETAIL COLUMN --}}
        <div class="px-4 pt-5 md:px-0 md:pt-2 space-y-5">
            <div>
                <div class="hidden md:flex items-center gap-2 text-xs text-stone-500 mb-2">
                    <a href="{{ route('marketplace.index') }}" class="hover:text-sogan-700">Home</a>
                    <span>/</span>
                    <a href="{{ route('marketplace.explore', ['category' => $product->category->slug]) }}" class="hover:text-sogan-700">{{ $product->category->name }}</a>
                </div>

                <h1 class="text-base md:text-2xl font-extrabold text-stone-900 uppercase tracking-tight leading-snug">
                    {{ $product->name }}
                </h1>

                <div class="flex items-baseline gap-2.5 mt-2">
                    <span class="text-xl md:text-2xl font-extrabold text-stone-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @if($product->old_price && $product->old_price > $product->price)
                        <span class="text-sm text-stone-400 line-through">Rp {{ number_format($product->old_price, 0, ',', '.') }}</span>
                    @endif
                </div>

                <div class="text-xs text-stone-500 mt-1.5 flex items-center gap-3">
                    <span>Rating {{ number_format($product->rating, 1) }}</span>
                    <span>&middot;</span>
                    <span>{{ $product->sold }} terjual</span>
                    <span>&middot;</span>
                    <span class="{{ $product->stock <= 5 ? 'text-rose-700 font-semibold' : '' }}">Stok {{ $product->stock }}</span>
                </div>
            </div>

            {{-- SIZE SELECTOR CIRCLES (matches Figma Frame 18) --}}
            <form id="productActionForm" action="{{ route('cart.add', $product) }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="qty" value="1">
                <input type="hidden" name="size" id="selectedSize" value="M">
                <input type="hidden" name="buy_now" id="buyNowFlag" value="0">

                <div>
                    <div class="text-xs font-semibold text-stone-600 mb-2">Pilih Ukuran</div>
                    <div class="flex items-center gap-3">
                        @foreach(['S', 'M', 'L', 'XL'] as $size)
                            <button type="button" data-size="{{ $size }}"
                                    class="size-pill w-10 h-10 rounded-full text-xs font-bold transition {{ $size === 'M' ? 'bg-sogan-700 text-white' : 'bg-sogan-300/70 text-stone-900 hover:bg-sogan-400 hover:text-white' }}">
                                {{ $size }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- STORE BADGE (matches Figma) --}}
                <div class="flex items-center justify-between py-3 border-y border-stone-200">
                    <div class="flex items-center gap-3">
                        <img src="/icons/icon-192.png" alt="Batik Beber Pace" class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <div class="text-sm font-bold text-stone-900">Batik Beber Pace</div>
                            <div class="text-xs text-stone-500">Pace, Pacitan, Jawa Timur</div>
                        </div>
                    </div>

                    @auth
                        <button type="button" onclick="toggleWishlist()"
                                class="hidden md:inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border border-stone-300 hover:border-sogan-600 {{ $isLiked ? 'text-sogan-700 border-sogan-600 bg-sogan-50' : 'text-stone-600' }}">
                            <svg class="w-3.5 h-3.5" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                            {{ $isLiked ? 'Disukai' : 'Simpan' }}
                        </button>
                    @endauth
                </div>

                {{-- DESKRIPSI --}}
                <div>
                    <h2 class="text-sm font-bold text-stone-900 mb-2">Deskripsi:</h2>
                    <div class="text-xs md:text-sm text-stone-700 leading-relaxed whitespace-pre-line">
                        {{ $product->description ?? 'Karya batik tulis asli perajin Pace, Pacitan, Jawa Timur berbahan katun primisima halus.' }}
                    </div>
                </div>

                {{-- DESKTOP ACTION BUTTONS --}}
                <div class="hidden md:flex items-center gap-3 pt-2">
                    <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Batik Beber Pace, saya ingin bertanya tentang ' . $product->name) }}"
                       target="_blank" rel="noopener"
                       class="px-5 py-3 rounded-full bg-sogan-700 hover:bg-sogan-800 text-white text-sm font-semibold inline-flex items-center gap-2 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                        Chat
                    </a>
                    @if($product->stock > 0)
                        <button type="submit" onclick="document.getElementById('buyNowFlag').value='0'"
                                class="flex-1 py-3 rounded-full bg-sogan-700 hover:bg-sogan-800 text-white text-sm font-bold transition">
                            + Keranjang
                        </button>
                        <button type="submit" onclick="document.getElementById('buyNowFlag').value='1'"
                                class="flex-1 py-3 rounded-full bg-ochre-500 hover:bg-ochre-600 text-white text-sm font-bold transition">
                            Beli Sekarang
                        </button>
                    @else
                        <button type="button" disabled class="flex-1 py-3 rounded-full bg-stone-200 text-stone-500 text-sm font-bold">
                            Stok Habis
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- PRODUK LAINNYA --}}
    @if($related->isNotEmpty())
        <div class="px-4 md:px-0 mt-10">
            <h3 class="text-sm md:text-base font-bold text-stone-900 mb-3">Koleksi Lainnya</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-5">
                @foreach($related as $r)
                    <a href="{{ route('marketplace.show', $r) }}" class="bg-white border border-stone-200 rounded-xl overflow-hidden hover:shadow-md transition">
                        <div class="aspect-square bg-stone-100 overflow-hidden">
                            @if($r->image_url)
                                <img src="{{ $r->image_url }}" alt="{{ $r->name }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="p-2.5">
                            <div class="text-xs font-semibold line-clamp-1 text-stone-900">{{ $r->name }}</div>
                            <div class="text-xs font-bold text-sogan-700 mt-0.5">Rp {{ number_format($r->price, 0, ',', '.') }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

{{-- MOBILE STICKY BOTTOM ACTION BAR (matches Figma Frame 18) --}}
<div class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-stone-200 px-3 py-2.5 pb-safe flex items-center gap-2 shadow-[0_-4px_16px_rgba(0,0,0,0.06)]">
    <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Batik Beber Pace, saya ingin bertanya tentang ' . $product->name) }}"
       target="_blank" rel="noopener"
       class="px-4 py-2.5 rounded-full bg-sogan-700 text-white text-xs font-semibold inline-flex items-center gap-1.5 shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
        Chat
    </a>

    @if($product->stock > 0)
        <button type="button" onclick="submitProductForm(0)"
                class="flex-1 py-2.5 rounded-full bg-sogan-700 text-white text-xs font-bold">
            + Keranjang
        </button>
        <button type="button" onclick="submitProductForm(1)"
                class="flex-1 py-2.5 rounded-full bg-ochre-500 text-white text-xs font-bold">
            Beli Sekarang
        </button>
    @else
        <button disabled class="flex-1 py-2.5 rounded-full bg-stone-200 text-stone-500 text-xs font-bold">
            Stok Habis
        </button>
    @endif
</div>

@auth
<form id="wishlistToggleForm" action="{{ route('wishlist.toggle', $product) }}" method="POST" class="hidden">@csrf</form>
@endauth
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.size-pill').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('selectedSize').value = btn.dataset.size;
            document.querySelectorAll('.size-pill').forEach((el) => {
                el.className = 'size-pill w-10 h-10 rounded-full text-xs font-bold transition bg-sogan-300/70 text-stone-900 hover:bg-sogan-400 hover:text-white';
            });
            btn.className = 'size-pill w-10 h-10 rounded-full text-xs font-bold transition bg-sogan-700 text-white';
        });
    });

    function submitProductForm(buyNow) {
        document.getElementById('buyNowFlag').value = String(buyNow);
        document.getElementById('productActionForm').submit();
    }

    function toggleWishlist() {
        document.getElementById('wishlistToggleForm')?.submit();
    }

    function shareProduct() {
        if (navigator.share) {
            navigator.share({ title: @json($product->name), url: window.location.href }).catch(() => {});
        } else if (navigator.clipboard) {
            navigator.clipboard.writeText(window.location.href);
        }
    }
</script>
@endpush
