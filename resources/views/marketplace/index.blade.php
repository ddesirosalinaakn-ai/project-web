@extends('layouts.app')
@section('title', 'Batik Beber Pace - Pacitan, Jawa Timur')

@section('content')
{{-- MOBILE TOP HEADER (matches Figma Home frame) --}}
<div class="md:hidden bg-sogan-700 text-white px-4 pt-3 pb-5 rounded-b-[28px]">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-1.5 text-xs">
            <svg class="w-4 h-4 text-sogan-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
            <div class="leading-tight">
                <div class="text-[10px] text-sogan-200">Lokasi</div>
                <div class="font-semibold text-xs">Pace, Pacitan, Jawa Timur</div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('orders.index') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center" title="Pesanan">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
            </a>
            <a href="{{ route('cart.index') }}" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center relative" title="Keranjang">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>
            </a>
        </div>
    </div>

    <form action="{{ route('marketplace.explore') }}" method="GET" class="relative">
        <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
        <input name="q" value="{{ $q }}" placeholder="Batik Tulis Pacitan"
               class="w-full bg-white text-stone-800 placeholder-stone-400 text-sm rounded-full pl-10 pr-4 py-2.5 outline-none shadow-sm">
    </form>
</div>

<div class="max-w-7xl mx-auto px-4 md:px-6 pt-4 md:pt-7 pb-28 md:pb-10 space-y-6">
    {{-- HERO BANNER --}}
    <div class="relative rounded-2xl md:rounded-3xl overflow-hidden shadow-sm h-40 sm:h-52 md:h-80 bg-stone-900">
        <img src="{{ asset('images/hero-banner.jpg') }}" alt="Koleksi Batik Tulis Beber Pace"
             class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-stone-950/75 via-stone-950/35 to-transparent flex flex-col justify-end md:justify-center p-4 md:p-12">
            <p class="hidden md:block text-xs uppercase tracking-[0.2em] text-sogan-200 font-semibold mb-2">Pace, Pacitan &middot; Jawa Timur</p>
            <h1 class="text-white font-bold text-lg sm:text-2xl md:text-4xl max-w-md leading-tight">
                Warisan Batik Tulis Beber Pace
            </h1>
            <p class="hidden md:block text-sm text-stone-200 max-w-md mt-2">
                Dibuat dengan canting tulis tangan mengangkat kisah Wayang Beber dan motif khas Pacitan.
            </p>
            <div class="mt-3 md:mt-6">
                <a href="{{ route('marketplace.explore') }}"
                   class="inline-flex items-center gap-2 bg-stone-900/75 md:bg-sogan-700 hover:bg-sogan-800 text-white text-xs md:text-sm font-semibold px-4 md:px-6 py-2 md:py-2.5 rounded-full border border-white/25 backdrop-blur-sm transition">
                    Lihat koleksi
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </div>

    {{-- CIRCULAR CATEGORY THUMBNAILS (matches Figma mockup) --}}
    <div>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm md:text-base font-bold text-stone-900">Kategori</h2>
            <a href="{{ route('marketplace.explore') }}" class="text-xs font-semibold text-sogan-700 hover:underline">Semua</a>
        </div>
        <div class="flex items-start gap-4 md:gap-8 overflow-x-auto no-scrollbar pb-1 md:justify-start">
            @foreach($categories as $c)
                @php
                    $isActive = $cat === $c->slug;
                    $catImg = $c->icon && str_starts_with($c->icon, 'images/') ? asset($c->icon) : asset('images/products/kain-tulis-beber.jpg');
                @endphp
                <a href="{{ route('marketplace.index', ['category' => $isActive ? '' : $c->slug]) }}"
                   class="flex flex-col items-center shrink-0 w-16 md:w-20 group">
                    <div class="w-16 h-16 md:w-20 md:h-20 rounded-full overflow-hidden border-2 transition {{ $isActive ? 'border-sogan-700 ring-2 ring-sogan-200' : 'border-stone-200 group-hover:border-sogan-400' }}">
                        <img src="{{ $catImg }}" alt="{{ $c->name }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                    </div>
                    <span class="text-[11px] md:text-xs mt-1.5 text-center leading-tight {{ $isActive ? 'font-bold text-sogan-700' : 'font-medium text-stone-700' }}">{{ $c->name }}</span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- PRODUCT GRID (3 cols on mobile like mockup? 2 cols clean readable or 3 cols compact!) --}}
    <div>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm md:text-lg font-bold text-stone-900">
                @if($cat !== '')
                    {{ optional($categories->firstWhere('slug', $cat))->name ?? 'Koleksi' }}
                @else
                    Koleksi Pilihan
                @endif
            </h2>
            @if($cat !== '')
                <a href="{{ route('marketplace.index') }}" class="text-xs text-sogan-700 font-semibold hover:underline">Reset</a>
            @else
                <a href="{{ route('marketplace.explore') }}" class="text-xs text-sogan-700 font-semibold hover:underline">Eksplorasi</a>
            @endif
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-5">
            @forelse($products as $p)
                @php $liked = in_array($p->id, $likedIds, true); @endphp
                <div class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-[0_2px_10px_rgba(0,0,0,0.03)] hover:shadow-md transition flex flex-col">
                    <a href="{{ route('marketplace.show', $p) }}" class="relative block aspect-square bg-stone-100 overflow-hidden">
                        @if($p->image_url)
                            <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full h-full object-cover hover:scale-[1.03] transition duration-300">
                        @endif
                        @if($p->stock <= 0)
                            <div class="absolute inset-0 bg-stone-900/55 text-white text-xs font-semibold flex items-center justify-center">Habis</div>
                        @endif
                    </a>

                    <div class="p-2.5 md:p-3.5 flex flex-col flex-1">
                        <a href="{{ route('marketplace.show', $p) }}" class="text-xs md:text-sm font-semibold text-stone-900 line-clamp-2 leading-snug hover:text-sogan-700">
                            {{ $p->name }}
                        </a>
                        <div class="text-[10px] md:text-xs text-stone-500 mt-0.5">{{ $p->motif ?: $p->category->name }}</div>

                        <div class="mt-auto pt-2 flex items-end justify-between gap-2">
                            <div>
                                <div class="text-xs md:text-sm font-bold text-sogan-700">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                                @if($p->old_price && $p->old_price > $p->price)
                                    <div class="text-[10px] text-stone-400 line-through">Rp {{ number_format($p->old_price, 0, ',', '.') }}</div>
                                @endif
                            </div>

                            @auth
                                <form action="{{ route('wishlist.toggle', $p) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-7 h-7 rounded-full border border-stone-200 flex items-center justify-center hover:border-sogan-400 transition {{ $liked ? 'text-sogan-700 bg-sogan-50' : 'text-stone-400' }}" title="Simpan ke Favorit">
                                        <svg class="w-3.5 h-3.5" fill="{{ $liked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="w-7 h-7 rounded-full border border-stone-200 flex items-center justify-center text-stone-400 hover:border-sogan-400 transition" title="Masuk untuk menyukai">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-14 text-stone-500 text-sm">
                    Tidak ada produk yang cocok.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
