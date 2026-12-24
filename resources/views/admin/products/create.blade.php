@extends('layouts.admin')
@section('title', 'Tambah Produk - BatikStore')

@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">➕ Tambah Produk</h1>
    <a href="{{ route('admin.products.index') }}" class="text-sm text-amber-800 hover:underline">← Kembali</a>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
      class="bg-white rounded-xl p-6 space-y-4 max-w-2xl shadow-sm">
    @csrf

    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="text-sm font-semibold">Kategori</label>
            <select name="category_id" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm font-semibold">Motif Batik</label>
            <input name="motif" value="{{ old('motif') }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm"
                   placeholder="Parang, Kawung, Mega Mendung">
        </div>
    </div>

    <div>
        <label class="text-sm font-semibold">Nama Produk</label>
        <input name="name" value="{{ old('name') }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm" required>
    </div>

    <div class="grid md:grid-cols-3 gap-4">
        <div>
            <label class="text-sm font-semibold">Harga Jual (Rp)</label>
            <input name="price" type="number" min="0" value="{{ old('price') }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm" required>
        </div>
        <div>
            <label class="text-sm font-semibold">Harga Coret (opsional)</label>
            <input name="old_price" type="number" min="0" value="{{ old('old_price') }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm">
        </div>
        <div>
            <label class="text-sm font-semibold">Stok</label>
            <input name="stock" type="number" min="0" value="{{ old('stock', 10) }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm" required>
        </div>
    </div>

    <div>
        <label class="text-sm font-semibold">Deskripsi</label>
        <textarea name="description" rows="4" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm"
                  placeholder="Jelaskan bahan, ukuran, dan keunggulan produk...">{{ old('description') }}</textarea>
    </div>

    <div>
        <label class="text-sm font-semibold">Foto Produk (opsional, maks 2MB)</label>
        <input name="image" type="file" accept="image/*" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm bg-gray-50">
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="rounded">
        <span>Tampilkan produk di Marketplace & Kasir</span>
    </label>

    <div class="pt-2 flex gap-2">
        <button type="submit" class="bg-amber-800 hover:bg-amber-900 text-white px-6 py-2.5 rounded-lg font-bold text-sm">
            Simpan Produk
        </button>
        <a href="{{ route('admin.products.index') }}" class="border px-6 py-2.5 rounded-lg text-sm">Batal</a>
    </div>
</form>
@endsection
