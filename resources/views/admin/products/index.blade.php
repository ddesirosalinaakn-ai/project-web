@extends('layouts.admin')
@section('title', 'Kelola Produk - BatikStore')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold">🧵 Kelola Produk</h1>
    <div class="flex gap-2">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex gap-1">
            <input name="q" value="{{ $q }}" placeholder="Cari produk..." class="bg-white border rounded-lg px-3 py-2 text-sm">
            <button type="submit" class="bg-white border rounded-lg px-3 text-sm">🔍</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="bg-amber-800 hover:bg-amber-900 text-white px-4 py-2 rounded-lg text-sm font-semibold">➕ Tambah</a>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-amber-50 text-left text-xs text-gray-600">
            <tr>
                <th class="p-3">Produk</th>
                <th class="p-3">Kategori</th>
                <th class="p-3">Harga</th>
                <th class="p-3">Stok</th>
                <th class="p-3">Terjual</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                <tr class="border-t">
                    <td class="p-3 flex items-center gap-3">
                        <div class="w-10 h-10 bg-amber-50 rounded-lg flex items-center justify-center overflow-hidden shrink-0">
                            @if($p->image)
                                <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-xl">🧵</span>
                            @endif
                        </div>
                        <div>
                            <div class="font-semibold">{{ $p->name }}</div>
                            <div class="text-xs text-gray-400">{{ $p->motif ?: '-' }}</div>
                        </div>
                    </td>
                    <td class="p-3 text-xs">{{ $p->category->name }}</td>
                    <td class="p-3">
                        <div class="font-semibold text-amber-800">Rp{{ number_format($p->price, 0, ',', '.') }}</div>
                        @if($p->old_price)
                            <div class="text-[10px] text-gray-400 line-through">Rp{{ number_format($p->old_price, 0, ',', '.') }}</div>
                        @endif
                    </td>
                    <td class="p-3 {{ $p->stock < 5 ? 'text-red-600 font-bold' : '' }}">{{ $p->stock }}</td>
                    <td class="p-3 text-xs">{{ $p->sold }}</td>
                    <td class="p-3">
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $p->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600' }}">
                            {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="p-3 space-x-2 whitespace-nowrap text-xs">
                        <a href="{{ route('admin.products.edit', $p) }}" class="text-blue-600 font-semibold hover:underline">Edit</a>
                        <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk {{ $p->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-8 text-center text-gray-500">Produk tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $products->links() }}</div>
@endsection
