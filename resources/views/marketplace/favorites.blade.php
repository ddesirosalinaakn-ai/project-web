@extends('layouts.app')
@section('title', 'Koleksi Favorit - Batik Beber Pace')

@section('content')
<div class="max-w-7xl mx-auto px-4 md:px-6 pt-5 md:pt-7 pb-28 md:pb-10">
    <h1 class="text-lg md:text-2xl font-bold text-stone-900 mb-4">Koleksi Favorit</h1>

    {{-- SEARCH PILL (matches Figma Frame 9) --}}
    <form action="{{ route('wishlist.index') }}" method="GET" class="relative mb-4 max-w-xl">
        <svg class="w-4 h-4 text-stone-500 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
        <input name="q" value="{{ $q }}" placeholder="Cari di koleksi favorit"
               class="w-full bg-stone-100 text-stone-800 placeholder-stone-400 text-sm rounded-full pl-11 pr-4 py-2.5 outline-none focus:ring-2 focus:ring-sogan-300">
    </form>

    {{-- FILTER PILLS --}}
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-2 mb-5">
        <a href="{{ route('wishlist.index', ['q' => $q]) }}"
           class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold {{ $cat === '' ? 'bg-sogan-700 text-white' : 'bg-stone-100 text-stone-600' }}">
            Semua
        </a>
        @foreach($categories as $c)
            <a href="{{ route('wishlist.index', ['q' => $q, 'category' => $c->slug]) }}"
               class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold {{ $cat === $c->slug ? 'bg-sogan-700 text-white' : 'bg-stone-100 text-stone-600' }}">
                {{ $c->name }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 md:gap-5">
        @forelse($products as $p)
            <div class="bg-stone-100 rounded-2xl p-2 border border-stone-200 flex flex-col">
                <a href="{{ route('marketplace.show', $p) }}" class="block aspect-[4/5] rounded-xl overflow-hidden bg-white">
                    @if($p->image_url)
                        <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                    @endif
                </a>
                <div class="pt-2.5 px-1 flex items-start justify-between gap-2">
                    <a href="{{ route('marketplace.show', $p) }}" class="min-w-0">
                        <div class="text-xs font-semibold text-stone-900 line-clamp-1">{{ $p->name }}</div>
                        <div class="text-xs font-bold text-sogan-700 mt-0.5">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                    </a>
                    <form action="{{ route('wishlist.toggle', $p) }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="w-7 h-7 rounded-full bg-white text-sogan-700 flex items-center justify-center shadow-sm" title="Hapus dari favorit">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 text-stone-500">
                <p class="text-sm font-medium text-stone-700">Belum ada batik di koleksi favorit.</p>
                <a href="{{ route('marketplace.explore') }}" class="inline-block mt-4 bg-sogan-700 text-white text-xs font-bold px-5 py-2.5 rounded-full">
                    Jelajahi Koleksi
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection
