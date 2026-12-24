@extends('layouts.app')
@section('title', 'Masuk - Batik Beber Pace')

@section('content')
<div class="max-w-md mx-auto px-4 py-10 pb-28">
    <div class="bg-white border border-stone-200 rounded-3xl p-6 md:p-8 shadow-sm">
        <div class="text-center mb-6">
            <img src="/icons/icon-192.png" alt="Batik Beber Pace" class="w-14 h-14 rounded-2xl mx-auto mb-3 object-cover">
            <h1 class="text-xl font-bold text-stone-900">Masuk ke Batik Beber Pace</h1>
            <p class="text-xs text-stone-500 mt-1">Pace, Pacitan, Jawa Timur</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs p-3 rounded-xl mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Kata Sandi</label>
                <input type="password" name="password" required placeholder="Masukkan kata sandi"
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">
            </div>
            <label class="flex items-center gap-2 text-xs text-stone-600">
                <input type="checkbox" name="remember" class="rounded accent-sogan-700"> Ingat saya
            </label>
            <button type="submit" class="w-full bg-sogan-700 hover:bg-sogan-800 text-white py-3 rounded-full font-bold text-sm transition">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-stone-500 mt-5">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-sogan-700 font-bold hover:underline">Daftar sekarang</a>
        </p>

        <div class="mt-6 p-3.5 bg-sogan-50 border border-sogan-100 rounded-xl text-[11px] text-sogan-900 space-y-0.5">
            <div class="font-bold mb-1">Akun Demo (kata sandi: password)</div>
            <div>Admin: admin@batik.com</div>
            <div>Kasir: kasir@batik.com</div>
            <div>Pembeli: pembeli@batik.com</div>
        </div>
    </div>
</div>
@endsection
