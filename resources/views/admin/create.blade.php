@extends('layouts.app')

@section('title', 'Tambah Menu — Admin KedaiKita')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900">Tambah Menu Baru</h1>
            <p class="text-sm text-stone-600 mt-0.5">Lengkapi data menu, harga, stok awal, batas stok minimum, dan foto.</p>
        </div>
        <a href="{{ route('admin.menus.index') }}"
           class="px-4 py-2 rounded-xl border border-stone-300 bg-white text-stone-700 text-sm font-semibold hover:bg-stone-50 transition shrink-0">
            Kembali ke Daftar Menu
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="nama_menu" class="block text-xs font-semibold text-stone-700 mb-1">Nama Menu</label>
                <input type="text"
                       id="nama_menu"
                       name="nama_menu"
                       value="{{ old('nama_menu') }}"
                       required
                       placeholder="Contoh: Es Kopi Susu Gula Aren"
                       class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="kategori" class="block text-xs font-semibold text-stone-700 mb-1">Kategori</label>
                    <select id="kategori"
                            name="kategori"
                            required
                            class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-coffee">
                        <option value="Makanan Utama" {{ old('kategori') === 'Makanan Utama' ? 'selected' : '' }}>Makanan Utama</option>
                        <option value="Camilan" {{ old('kategori') === 'Camilan' ? 'selected' : '' }}>Camilan</option>
                        <option value="Minuman" {{ old('kategori') === 'Minuman' ? 'selected' : '' }}>Minuman</option>
                    </select>
                </div>

                <div>
                    <label for="harga" class="block text-xs font-semibold text-stone-700 mb-1">Harga (Rp)</label>
                    <input type="number"
                           id="harga"
                           name="harga"
                           value="{{ old('harga') }}"
                           min="500"
                           step="500"
                           required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
                </div>

                <div>
                    <label for="stok" class="block text-xs font-semibold text-stone-700 mb-1">Stok Awal</label>
                    <input type="number"
                           id="stok"
                           name="stok"
                           value="{{ old('stok', 10) }}"
                           min="0"
                           max="100000"
                           required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
                </div>

                <div>
                    <label for="stok_minimum" class="block text-xs font-semibold text-stone-700 mb-1">Stok Minimum</label>
                    <input type="number"
                           id="stok_minimum"
                           name="stok_minimum"
                           value="{{ old('stok_minimum', 5) }}"
                           min="0"
                           max="100000"
                           required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="gambar_file" class="block text-xs font-semibold text-stone-700 mb-1">
                        Upload Foto Menu <span class="font-normal text-stone-400">(JPG/PNG/WEBP, maks 2MB)</span>
                    </label>
                    <input type="file"
                           id="gambar_file"
                           name="gambar_file"
                           accept="image/*"
                           class="w-full rounded-xl border border-stone-300 px-3 py-2 text-xs text-stone-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-cream file:text-coffee hover:file:bg-stone-200">
                </div>

                <div>
                    <label for="gambar_nama" class="block text-xs font-semibold text-stone-700 mb-1">
                        Atau Nama File di <code>public/images/menus/</code>
                    </label>
                    <input type="text"
                           id="gambar_nama"
                           name="gambar_nama"
                           value="{{ old('gambar_nama') }}"
                           placeholder="Contoh: kopi.jpg"
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-coffee">
                </div>
            </div>

            <div class="pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-stone-700">
                    <input type="checkbox"
                           name="is_tersedia"
                           value="1"
                           {{ old('is_tersedia', '1') ? 'checked' : '' }}
                           class="rounded border-stone-300 text-coffee focus:ring-coffee">
                    <span>Menu tersedia untuk dipesan</span>
                </label>
            </div>

            <div class="pt-3 flex items-center justify-end gap-3">
                <a href="{{ route('admin.menus.index') }}"
                   class="px-4 py-2.5 rounded-xl bg-stone-100 text-stone-700 text-sm font-semibold hover:bg-stone-200 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-coffee hover:bg-coffee-dark text-white text-sm font-semibold transition">
                    Simpan Menu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection