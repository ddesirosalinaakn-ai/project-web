<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#5C2E11">
    <title>@yield('title', 'Admin - Batik Beber Pace')</title>
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" href="/icons/icon-192.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        sogan: { 50: '#FBF7F3', 100: '#F4EBE2', 200: '#E5D1BD', 400: '#B87E4B', 600: '#7C431C', 700: '#5C2E11', 800: '#49240D', 900: '#351A09' },
                        ochre: { 500: '#C47B1A', 600: '#A96814' },
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-stone-100 text-stone-900 font-sans">
<div class="min-h-screen md:flex">
    <aside class="md:w-60 bg-sogan-800 text-white p-4 flex flex-col">
        <div class="flex items-center justify-between md:mb-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <img src="/icons/icon-192.png" alt="Logo" class="w-8 h-8 rounded-lg object-cover">
                <div class="leading-tight">
                    <div class="font-bold text-sm">Batik Beber Pace</div>
                    <div class="text-[10px] text-sogan-200 uppercase tracking-wider">Admin Panel</div>
                </div>
            </a>
        </div>

        <nav class="mt-4 md:mt-0 flex md:flex-col gap-1 overflow-x-auto text-sm">
            <a href="{{ route('admin.dashboard') }}" class="whitespace-nowrap px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-sogan-600 font-semibold' : 'text-sogan-100 hover:bg-sogan-700' }}">Dashboard</a>
            <a href="{{ route('admin.products.index') }}" class="whitespace-nowrap px-3 py-2 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-sogan-600 font-semibold' : 'text-sogan-100 hover:bg-sogan-700' }}">Produk</a>
            <a href="{{ route('admin.categories.index') }}" class="whitespace-nowrap px-3 py-2 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-sogan-600 font-semibold' : 'text-sogan-100 hover:bg-sogan-700' }}">Kategori</a>
            <a href="{{ route('admin.orders.index') }}" class="whitespace-nowrap px-3 py-2 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-sogan-600 font-semibold' : 'text-sogan-100 hover:bg-sogan-700' }}">Pesanan</a>
            <a href="{{ route('admin.reports.index') }}" class="whitespace-nowrap px-3 py-2 rounded-lg {{ request()->routeIs('admin.reports.*') ? 'bg-sogan-600 font-semibold' : 'text-sogan-100 hover:bg-sogan-700' }}">Laporan</a>
            <a href="{{ route('kasir.index') }}" class="whitespace-nowrap px-3 py-2 rounded-lg text-sogan-100 hover:bg-sogan-700">Kasir POS</a>
            <hr class="hidden md:block my-2 border-sogan-700">
            <a href="{{ route('marketplace.index') }}" class="whitespace-nowrap px-3 py-2 rounded-lg text-sogan-100 hover:bg-sogan-700">Lihat Toko</a>
            <form action="{{ route('logout') }}" method="POST" class="inline md:block">
                @csrf
                <button type="submit" class="w-full text-left whitespace-nowrap px-3 py-2 rounded-lg text-sogan-200 hover:bg-rose-800 hover:text-white">Keluar</button>
            </form>
        </nav>

        <div class="hidden md:block mt-auto pt-5 text-xs text-sogan-200 border-t border-sogan-700">
            <div>Login sebagai</div>
            <div class="text-white font-semibold mt-0.5">{{ auth()->user()->name }}</div>
        </div>
    </aside>

    <main class="flex-1 p-4 md:p-6">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2.5 rounded-xl mb-4 text-xs font-medium">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-2.5 rounded-xl mb-4 text-xs font-medium">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-2.5 rounded-xl mb-4 text-xs">
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
