@extends('layouts.app')
@section('title', 'Profil Saya - Batik Beber Pace')

@section('content')
<div class="max-w-xl mx-auto px-4 md:px-6 pt-6 pb-28 space-y-4">
    <div class="bg-white border border-stone-200 rounded-2xl p-5 md:p-6">
        <div class="flex items-center gap-3.5 mb-5">
            <div class="w-12 h-12 rounded-full bg-sogan-700 text-white flex items-center justify-center text-lg font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <div class="font-bold text-stone-900 truncate">{{ $user->name }}</div>
                <div class="text-xs text-stone-500 truncate">{{ $user->email }}</div>
                <span class="inline-block mt-1 text-[10px] px-2 py-0.5 rounded-full bg-sogan-100 text-sogan-800 uppercase font-bold">{{ $user->role }}</span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 mb-5">
            <a href="{{ route('orders.index') }}" class="text-center border border-stone-200 hover:border-sogan-400 py-2 rounded-xl text-xs font-semibold text-stone-700">Pesanan Saya</a>
            <a href="{{ route('wishlist.index') }}" class="text-center border border-stone-200 hover:border-sogan-400 py-2 rounded-xl text-xs font-semibold text-stone-700">Koleksi Favorit</a>
            @if($user->isAdmin() || $user->isKasir())
                <a href="{{ route('kasir.index') }}" class="text-center bg-sogan-700 text-white py-2 rounded-xl text-xs font-semibold">Buka Kasir</a>
            @endif
            @if($user->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="text-center bg-ochre-500 text-white py-2 rounded-xl text-xs font-semibold">Panel Admin</a>
            @endif
        </div>

        <button type="button" data-pwa-install class="hidden w-full mb-4 bg-sogan-50 border border-sogan-200 text-sogan-800 py-2.5 rounded-xl text-xs font-bold items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
            Install Aplikasi di Perangkat Ini
        </button>

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs p-3 rounded-xl mb-4">
                @foreach($errors->all() as $error)
                    <div>&bull; {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Nama</label>
                <input name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm outline-none focus:border-sogan-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">No. HP / WhatsApp</label>
                <input name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm outline-none focus:border-sogan-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Alamat Default</label>
                <textarea name="address" rows="2" class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm outline-none focus:border-sogan-700">{{ old('address', $user->address) }}</textarea>
            </div>
            <hr class="border-stone-100">
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Kata Sandi Baru (opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak diganti"
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm outline-none focus:border-sogan-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation"
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm outline-none focus:border-sogan-700">
            </div>
            <button type="submit" class="w-full bg-sogan-700 hover:bg-sogan-800 text-white py-2.5 rounded-full font-bold text-sm">
                Simpan Profil
            </button>
        </form>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="w-full bg-white border border-rose-200 text-rose-700 py-2.5 rounded-full font-semibold text-xs hover:bg-rose-50">
            Keluar dari Akun
        </button>
    </form>
</div>
@endsection
