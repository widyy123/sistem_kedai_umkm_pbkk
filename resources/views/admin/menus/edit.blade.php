@extends('layouts.app')

@section('title', 'Edit Menu — Admin KedaiKita')

@section('content')
@php
    $previewGambar = $menu->gambar && file_exists(public_path('images/menus/' . $menu->gambar))
        ? asset('images/menus/' . $menu->gambar)
        : null;
@endphp

<div class="max-w-2xl mx-auto bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-sm">
    <h1 class="text-xl font-extrabold text-stone-900 mb-1">Edit Menu & Stok</h1>
    <p class="text-sm text-stone-500 mb-6">Perbarui informasi menu, harga, stok, batas stok minimum, dan foto.</p>

    <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nama_menu" class="block text-xs font-semibold text-stone-700 mb-1">Nama Menu</label>
            <input type="text"
                   name="nama_menu"
                   id="nama_menu"
                   value="{{ old('nama_menu', $menu->nama_menu) }}"
                   required
                   class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
        </div>

        <div>
            <label for="kategori" class="block text-xs font-semibold text-stone-700 mb-1">Kategori</label>
            <select name="kategori"
                    id="kategori"
                    class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-coffee">
                @foreach(['Makanan Utama', 'Camilan', 'Minuman'] as $kat)
                    <option value="{{ $kat }}" {{ old('kategori', $menu->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="harga" class="block text-xs font-semibold text-stone-700 mb-1">Harga (Rp)</label>
                <input type="number"
                       name="harga"
                       id="harga"
                       value="{{ old('harga', (int) $menu->harga) }}"
                       min="500"
                       step="500"
                       required
                       class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
            </div>

            <div>
                <label for="stok" class="block text-xs font-semibold text-stone-700 mb-1">Stok Saat Ini</label>
                <input type="number"
                       name="stok"
                       id="stok"
                       value="{{ old('stok', $menu->stok) }}"
                       min="0"
                       max="100000"
                       required
                       class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
            </div>

            <div>
                <label for="stok_minimum" class="block text-xs font-semibold text-stone-700 mb-1">Stok Minimum</label>
                <input type="number"
                       name="stok_minimum"
                       id="stok_minimum"
                       value="{{ old('stok_minimum', $menu->stok_minimum) }}"
                       min="0"
                       max="100000"
                       required
                       class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
            </div>
        </div>

        <div class="flex items-center gap-4">
            @if($previewGambar)
                <img src="{{ $previewGambar }}"
                     alt="{{ $menu->nama_menu }}"
                     class="w-16 h-16 rounded-xl object-cover border border-stone-200 shrink-0">
            @endif
            <div class="flex-1 space-y-2">
                <div>
                    <label for="gambar_file" class="block text-xs font-semibold text-stone-700 mb-1">Ganti Foto Menu</label>
                    <input type="file"
                           name="gambar_file"
                           id="gambar_file"
                           accept="image/*"
                           class="w-full rounded-xl border border-stone-300 px-3 py-1.5 text-xs text-stone-700 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-cream file:text-coffee">
                </div>
                <div>
                    <label for="gambar_nama" class="block text-xs font-semibold text-stone-700 mb-1">Nama File Saat Ini</label>
                    <input type="text"
                           name="gambar_nama"
                           id="gambar_nama"
                           value="{{ old('gambar_nama', $menu->gambar) }}"
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-xs focus:outline-none focus:border-coffee">
                </div>
            </div>
        </div>

        <div class="pt-1">
            <label class="inline-flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox"
                       name="is_tersedia"
                       id="is_tersedia"
                       value="1"
                       {{ old('is_tersedia', $menu->is_tersedia) ? 'checked' : '' }}
                       class="rounded border-stone-300 text-coffee">
                <span>Menu tersedia untuk dipesan</span>
            </label>
        </div>

        <div class="pt-3 flex items-center justify-end gap-3">
            <a href="{{ route('admin.menus.index') }}" class="px-4 py-2.5 rounded-xl bg-stone-100 text-stone-700 text-sm font-semibold">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-coffee hover:bg-coffee-dark text-white text-sm font-semibold">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection