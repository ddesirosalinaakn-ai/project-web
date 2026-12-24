@extends('layouts.app')
@section('title', 'Eksplorasi - Batik Beber Pace')

@section('content')
<div class="max-w-7xl mx-auto px-4 md:px-6 pt-4 md:pt-7 pb-28 md:pb-10">
    {{-- MOBILE TOP BAR (matches Figma Eksplor frame) --}}
    <div class="md:hidden flex items-center justify-between mb-4">
        <a href="{{ route('marketplace.index') }}" class="flex items-center gap-2 text-stone-900 font-bold text-base">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            Eksplorasi
        </a>
        <a href="{{ route('cart.index') }}" class="text-stone-800 p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>
        </a>
    </div>

    <div class="hidden md:flex items-center justify-between mb-5">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Eksplorasi Koleksi</h1>
            <p class="text-sm text-stone-500 mt-0.5">Temukan batik tulis, cap, dan busana siap pakai khas Pacitan.</p>
        </div>
        <span class="text-xs text-stone-500">{{ $products->count() }} produk ditemukan</span>
    </div>

    {{-- SEARCH PILL --}}
    <form action="{{ route('marketplace.explore') }}" method="GET" class="relative mb-4 max-w-xl">
        <svg class="w-4 h-4 text-stone-500 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
        <input name="q" value="{{ $q }}" placeholder="Batik Tulis Pacitan"
               class="w-full bg-stone-100 text-stone-800 placeholder-stone-400 text-sm rounded-full pl-11 pr-4 py-2.5 outline-none focus:ring-2 focus:ring-sogan-300">
        @if($cat !== '') <input type="hidden" name="category" value="{{ $cat }}"> @endif
        @if($sort !== '') <input type="hidden" name="sort" value="{{ $sort }}"> @endif
    </form>

    {{-- FILTER PILLS (matches Figma: Terpopuler, Terbaru, Batik Tulis, Batik Cap, ...) --}}
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-2 mb-5">
        <a href="{{ route('marketplace.explore', ['q' => $q, 'sort' => 'popular']) }}"
           class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $cat === '' && $sort === 'popular' ? 'bg-sogan-700 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
            Terpopuler
        </a>
        <a href="{{ route('marketplace.explore', ['q' => $q, 'sort' => 'latest']) }}"
           class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $cat === '' && $sort === 'latest' ? 'bg-sogan-700 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
            Terbaru
        </a>
        @foreach($categories as $c)
            <a href="{{ route('marketplace.explore', ['q' => $q, 'category' => $c->slug, 'sort' => $sort]) }}"
               class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold transition {{ $cat === $c->slug ? 'bg-sogan-700 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                {{ $c->name }}
            </a>
        @endforeach
    </div>

    {{-- 3-COL MOBILE GRID (matches Figma Eksplor frame), 4-5 COLS LAPTOP --}}
    <div class="grid grid-cols-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2.5 md:gap-4">
        @forelse($products as $p)
            <div class="bg-stone-100 rounded-xl overflow-hidden flex flex-col relative group">
                <a href="{{ route('marketplace.show', $p) }}" class="block aspect-[3/4] overflow-hidden bg-stone-200">
                    @if($p->image_url)
                        <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @endif
                </a>

                <div class="p-2 md:p-2.5 bg-white flex items-start justify-between gap-1 flex-1">
                    <a href="{{ route('marketplace.show', $p) }}" class="min-w-0 flex-1">
                        <div class="text-[11px] md:text-xs font-semibold text-stone-800 line-clamp-1">{{ $p->name }}</div>
                        <div class="text-[10px] md:text-xs font-bold text-sogan-700 mt-0.5">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                    </a>

                    @if($p->stock > 0)
                        <form action="{{ route('cart.add', $p) }}" method="POST" class="shrink-0">
                            @csrf
                            <input type="hidden" name="qty" value="1">
                            <input type="hidden" name="size" value="M">
                            <button type="submit" class="w-6 h-6 rounded-full border border-sogan-700 text-sogan-700 hover:bg-sogan-700 hover:text-white flex items-center justify-center transition" title="Tambah ke keranjang">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 text-stone-500 text-sm">
                Produk tidak ditemukan.
            </div>
        @endforelse
    </div>
</div>
@endsection
