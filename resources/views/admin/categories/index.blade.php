@extends('layouts.admin')
@section('title', 'Kelola Kategori - Batik Beber Pace')

@section('content')
<h1 class="text-xl md:text-2xl font-bold mb-4">Kelola Kategori</h1>

<div class="grid lg:grid-cols-3 gap-4">
    <form action="{{ route('admin.categories.store') }}" method="POST" class="bg-white rounded-2xl p-5 border border-stone-200 h-fit space-y-3">
        @csrf
        <h2 class="font-bold text-sm">Tambah Kategori</h2>
        <div>
            <label class="text-xs font-semibold text-stone-600">Nama Kategori</label>
            <input name="name" required placeholder="Contoh: Batik Tulis" class="w-full border border-stone-300 rounded-xl px-3 py-2 text-sm mt-1 outline-none focus:border-sogan-700">
        </div>
        <div>
            <label class="text-xs font-semibold text-stone-600">Path Foto / Ikon (opsional)</label>
            <input name="icon" placeholder="images/products/..." class="w-full border border-stone-300 rounded-xl px-3 py-2 text-sm mt-1 outline-none focus:border-sogan-700">
        </div>
        <div>
            <label class="text-xs font-semibold text-stone-600">Deskripsi</label>
            <textarea name="description" rows="2" class="w-full border border-stone-300 rounded-xl px-3 py-2 text-sm mt-1 outline-none focus:border-sogan-700"></textarea>
        </div>
        <button type="submit" class="w-full bg-sogan-700 hover:bg-sogan-800 text-white py-2.5 rounded-full font-bold text-xs">Simpan Kategori</button>
    </form>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-stone-50 text-left text-xs text-stone-600">
                <tr><th class="p-3">Kategori</th><th class="p-3">Produk</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($categories as $c)
                    <tr class="border-t border-stone-100">
                        <td class="p-3">
                            <form action="{{ route('admin.categories.update', $c) }}" method="POST" class="flex flex-wrap gap-2 items-center">
                                @csrf @method('PUT')
                                <input name="name" value="{{ $c->name }}" required class="border border-stone-300 rounded-lg px-2.5 py-1 text-xs font-medium">
                                <input name="description" value="{{ $c->description }}" placeholder="Deskripsi" class="border border-stone-300 rounded-lg px-2.5 py-1 text-xs flex-1 min-w-[140px]">
                                <input type="hidden" name="icon" value="{{ $c->icon }}">
                                <button type="submit" class="text-xs bg-sogan-700 text-white px-3 py-1 rounded-lg font-semibold">Simpan</button>
                            </form>
                        </td>
                        <td class="p-3 text-xs text-stone-600">{{ $c->products_count }}</td>
                        <td class="p-3">
                            <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $c->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-700 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-8 text-center text-stone-500 text-xs">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
