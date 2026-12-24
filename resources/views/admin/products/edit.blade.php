@extends('layouts.admin')
@section('title', 'Edit Produk - BatikStore')

@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">✏️ Edit Produk</h1>
    <a href="{{ route('admin.products.index') }}" class="text-sm text-amber-800 hover:underline">← Kembali</a>
</div>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
      class="bg-white rounded-xl p-6 space-y-4 max-w-2xl shadow-sm">
    @csrf @method('PUT')

    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="text-sm font-semibold">Kategori</label>
            <select name="category_id" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm" required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm font-semibold">Motif Batik</label>
            <input name="motif" value="{{ old('motif', $product->motif) }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm">
        </div>
    </div>

    <div>
        <label class="text-sm font-semibold">Nama Produk</label>
        <input name="name" value="{{ old('name', $product->name) }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm" required>
    </div>

    <div class="grid md:grid-cols-3 gap-4">
        <div>
            <label class="text-sm font-semibold">Harga Jual (Rp)</label>
            <input name="price" type="number" min="0" value="{{ old('price', (int) $product->price) }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm" required>
        </div>
        <div>
            <label class="text-sm font-semibold">Harga Coret (opsional)</label>
            <input name="old_price" type="number" min="0" value="{{ old('old_price', $product->old_price ? (int) $product->old_price : '') }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm">
        </div>
        <div>
            <label class="text-sm font-semibold">Stok</label>
            <input name="stock" type="number" min="0" value="{{ old('stock', $product->stock) }}" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm" required>
        </div>
    </div>

    <div>
        <label class="text-sm font-semibold">Deskripsi</label>
        <textarea name="description" rows="4" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm">{{ old('description', $product->description) }}</textarea>
    </div>

    <div>
        <label class="text-sm font-semibold">Ganti Foto Produk (opsional)</label>
        @if($product->image)
            <div class="mt-2 mb-2">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-24 h-24 object-cover rounded-lg border">
            </div>
        @endif
        <input name="image" type="file" accept="image/*" class="w-full border rounded-lg px-3 py-2 mt-1 text-sm bg-gray-50">
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="rounded">
        <span>Tampilkan produk di Marketplace & Kasir</span>
    </label>

    <div class="pt-2 flex gap-2">
        <button type="submit" class="bg-amber-800 hover:bg-amber-900 text-white px-6 py-2.5 rounded-lg font-bold text-sm">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.products.index') }}" class="border px-6 py-2.5 rounded-lg text-sm">Batal</a>
    </div>
</form>
@endsection
