<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#5C2E11">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Beber Pace">
    <meta name="description" content="Batik Tulis Beber Pace — Marketplace & Sistem Kasir Batik asli Pacitan, Jawa Timur.">
    <title>@yield('title', 'Batik Beber Pace - Pacitan, Jawa Timur')</title>
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" sizes="192x192" href="/icons/icon-192.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/icon-180.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        sogan: {
                            50: '#FBF7F3',
                            100: '#F4EBE2',
                            200: '#E5D1BD',
                            300: '#CFA986',
                            400: '#B87E4B',
                            500: '#9A5B2A',
                            600: '#7C431C',
                            700: '#5C2E11',
                            800: '#49240D',
                            900: '#351A09',
                        },
                        ochre: {
                            500: '#C47B1A',
                            600: '#A96814',
                        },
                    },
                },
            },
        };
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #FFFFFF;
            color: #1F1916;
            -webkit-tap-highlight-color: transparent;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 0px); }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-white">

@php
    $navCartCount = auth()->check() ? auth()->user()->cartItems()->sum('qty') : 0;
    $navLikeCount = auth()->check() ? auth()->user()->wishlists()->count() : 0;
@endphp

{{-- DESKTOP TOP NAVBAR (Laptop / Tablet >= md) --}}
<header class="hidden md:block sticky top-0 z-50 bg-sogan-700 text-white shadow-sm">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center gap-6">
        <a href="{{ route('marketplace.index') }}" class="flex items-center gap-2.5 shrink-0">
            <img src="/icons/icon-192.png" alt="Batik Beber Pace" class="w-9 h-9 rounded-lg object-cover ring-1 ring-white/20">
            <div class="leading-tight">
                <div class="font-bold text-sm tracking-tight">Batik Beber Pace</div>
                <div class="text-[11px] text-sogan-200 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    Pace, Pacitan, Jawa Timur
                </div>
            </div>
        </a>

        <form action="{{ route('marketplace.explore') }}" method="GET" class="flex-1 max-w-md relative">
            <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
            <input name="q" value="{{ request('q') }}" placeholder="Batik Tulis Pacitan"
                   class="w-full bg-white text-stone-800 placeholder-stone-400 text-sm rounded-full pl-10 pr-4 py-2 outline-none focus:ring-2 focus:ring-sogan-300">
        </form>

        <nav class="flex items-center gap-5 text-sm font-medium ml-auto">
            <a href="{{ route('marketplace.index') }}" class="{{ request()->routeIs('marketplace.index') ? 'text-white font-semibold' : 'text-sogan-200 hover:text-white' }}">Home</a>
            <a href="{{ route('marketplace.explore') }}" class="{{ request()->routeIs('marketplace.explore') ? 'text-white font-semibold' : 'text-sogan-200 hover:text-white' }}">Eksplor</a>
            <a href="{{ route('wishlist.index') }}" class="flex items-center gap-1 {{ request()->routeIs('wishlist.*') ? 'text-white font-semibold' : 'text-sogan-200 hover:text-white' }}">
                Favorit
                @if($navLikeCount > 0)
                    <span class="bg-white/20 text-[11px] px-1.5 rounded-full">{{ $navLikeCount }}</span>
                @endif
            </a>
            <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'text-white font-semibold' : 'text-sogan-200 hover:text-white' }}">Pesanan</a>

            @auth
                @if(auth()->user()->isAdmin() || auth()->user()->isKasir())
                    <a href="{{ route('kasir.index') }}" class="bg-white/15 hover:bg-white/25 px-3 py-1.5 rounded-lg text-xs font-semibold">Kasir</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="bg-ochre-500 hover:bg-ochre-600 px-3 py-1.5 rounded-lg text-xs font-semibold">Admin</a>
                @endif
            @endauth

            <button type="button" data-pwa-install class="hidden bg-white/15 hover:bg-white/25 px-3 py-1.5 rounded-lg text-xs font-semibold items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                Install App
            </button>

            <a href="{{ route('cart.index') }}" class="relative p-1.5 text-white hover:text-sogan-200" title="Keranjang">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>
                @if($navCartCount > 0)
                    <span class="absolute -top-0.5 -right-1 bg-ochre-500 text-white text-[10px] font-bold min-w-[18px] h-[18px] flex items-center justify-center rounded-full px-1">{{ $navCartCount }}</span>
                @endif
            </a>

            @auth
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-1.5 text-sogan-100 hover:text-white">
                    <span class="w-7 h-7 rounded-full bg-white/15 flex items-center justify-center text-xs font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="bg-white text-sogan-700 hover:bg-sogan-50 px-4 py-1.5 rounded-full text-xs font-bold">Masuk</a>
            @endauth
        </nav>
    </div>
</header>

{{-- FLASH TOAST --}}
@if(session('success'))
    <div id="flashBanner" class="fixed top-4 md:top-20 left-1/2 -translate-x-1/2 z-[60] max-w-sm w-[90%] bg-stone-900 text-white text-xs font-medium px-4 py-3 rounded-xl shadow-lg flex items-center gap-2.5">
        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
        <span class="flex-1">{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-stone-400 hover:text-white">×</button>
    </div>
@endif
@if(session('error'))
    <div id="flashBanner" class="fixed top-4 md:top-20 left-1/2 -translate-x-1/2 z-[60] max-w-sm w-[90%] bg-rose-700 text-white text-xs font-medium px-4 py-3 rounded-xl shadow-lg flex items-center gap-2.5">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
        <span class="flex-1">{{ session('error') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-200 hover:text-white">×</button>
    </div>
@endif

{{-- MAIN CONTENT --}}
<main class="flex-1 w-full">
    @yield('content')
</main>

{{-- DESKTOP FOOTER --}}
<footer class="hidden md:block border-t border-stone-200 bg-sogan-50 mt-12">
    <div class="max-w-7xl mx-auto px-6 py-8 flex flex-wrap items-center justify-between gap-4 text-xs text-stone-600">
        <div>
            <div class="font-bold text-sogan-700 text-sm">Batik Beber Pace</div>
            <div class="mt-0.5">Pace, Pacitan, Jawa Timur &middot; Karya batik tulis &amp; cap asli perajin lokal.</div>
        </div>
        <div class="flex gap-5">
            <a href="{{ route('marketplace.index') }}" class="hover:text-sogan-700">Home</a>
            <a href="{{ route('marketplace.explore') }}" class="hover:text-sogan-700">Eksplor</a>
            <a href="{{ route('wishlist.index') }}" class="hover:text-sogan-700">Favorit</a>
            <a href="{{ route('orders.index') }}" class="hover:text-sogan-700">Pesanan</a>
        </div>
    </div>
</footer>

{{-- MOBILE BOTTOM NAVIGATION (matches Figma mockup) --}}
@unless(View::hasSection('hide_bottom_nav'))
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-sogan-700 text-white pb-safe shadow-[0_-4px_20px_rgba(0,0,0,0.12)]">
    <div class="grid grid-cols-5 items-end h-16 px-1">
        <a href="{{ route('marketplace.index') }}" class="flex flex-col items-center justify-center h-full gap-0.5 text-[10px] {{ request()->routeIs('marketplace.index') ? 'text-white font-semibold' : 'text-sogan-200' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>
            <span>Home</span>
        </a>

        <a href="{{ route('marketplace.explore') }}" class="flex flex-col items-center justify-center h-full gap-0.5 text-[10px] {{ request()->routeIs('marketplace.explore') ? 'text-white font-semibold' : 'text-sogan-200' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
            <span>Eksplor</span>
        </a>

        <div class="flex items-center justify-center h-full relative">
            <a href="{{ route('cart.index') }}" class="-mt-6 w-14 h-14 rounded-full bg-sogan-700 border-4 border-white flex items-center justify-center shadow-lg relative">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>
                @if($navCartCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 bg-ochre-500 text-white text-[10px] font-bold min-w-[18px] h-[18px] flex items-center justify-center rounded-full px-1">{{ $navCartCount }}</span>
                @endif
            </a>
        </div>

        <a href="{{ route('wishlist.index') }}" class="flex flex-col items-center justify-center h-full gap-0.5 text-[10px] {{ request()->routeIs('wishlist.*') ? 'text-white font-semibold' : 'text-sogan-200' }}">
            <svg class="w-5 h-5" fill="{{ request()->routeIs('wishlist.*') ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
            <span>Like</span>
        </a>

        <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}" class="flex flex-col items-center justify-center h-full gap-0.5 text-[10px] {{ request()->routeIs('profile.*', 'login', 'register', 'orders.*') ? 'text-white font-semibold' : 'text-sogan-200' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
            <span>Profil</span>
        </a>
    </div>
</nav>
@endunless

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        });
    }

    let deferredInstallPrompt = null;
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredInstallPrompt = e;
        document.querySelectorAll('[data-pwa-install]').forEach((btn) => {
            btn.classList.remove('hidden');
            btn.classList.add('inline-flex');
        });
    });

    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-pwa-install]');
        if (!btn) return;
        if (deferredInstallPrompt) {
            deferredInstallPrompt.prompt();
            await deferredInstallPrompt.userChoice;
            deferredInstallPrompt = null;
            btn.classList.add('hidden');
        }
    });

    setTimeout(() => {
        const flash = document.getElementById('flashBanner');
        if (flash) flash.remove();
    }, 3500);
</script>
@stack('scripts')
</body>
</html>
