@extends('layouts.app')
@section('title', 'Daftar Akun - Batik Beber Pace')

@section('content')
<div class="max-w-md mx-auto px-4 py-8 pb-28">
    <div class="bg-white border border-stone-200 rounded-3xl p-6 md:p-8 shadow-sm">
        <div class="text-center mb-6">
            <img src="/icons/icon-192.png" alt="Batik Beber Pace" class="w-14 h-14 rounded-2xl mx-auto mb-3 object-cover">
            <h1 class="text-xl font-bold text-stone-900">Buat Akun Baru</h1>
            <p class="text-xs text-stone-500 mt-1">Belanja batik asli Pacitan lebih praktis</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs p-3 rounded-xl mb-4 space-y-0.5">
                @foreach($errors->all() as $error)
                    <div>&bull; {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">No. HP / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Alamat</label>
                <textarea name="address" rows="2"
                          class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">{{ old('address') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1">Ulangi Kata Sandi</label>
                <input type="password" name="password_confirmation" required
                       class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-sogan-700">
            </div>
            <button type="submit" class="w-full bg-sogan-700 hover:bg-sogan-800 text-white py-3 rounded-full font-bold text-sm transition">
                Daftar
            </button>
        </form>

        <p class="text-center text-xs text-stone-500 mt-5">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-sogan-700 font-bold hover:underline">Masuk</a>
        </p>
    </div>
</div>
@endsection
