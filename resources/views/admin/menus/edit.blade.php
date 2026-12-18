@extends('layouts.app')

@section('title', 'Edit Menu — Admin KedaiKita')

@section('content')
@php
    $previewGambar = $menu->gambar && file_exists(public_path('images/menus/' . $menu->gambar))
        ? asset('images/menus/' . $menu->gambar)
        : null;
@endphp

<div class="max-w-2xl mx-auto">
    {{-- Header Navigasi Ringkas --}}
    <div class="mb-4 flex items-center justify-between gap-3">
        <a href="{{ route('admin.menus.index') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-600 hover:text-coffee transition">
            <span>←</span>
            <span>Kembali ke Daftar Menu</span>
        </a>
        <span class="text-[11px] font-medium text-stone-500 bg-stone-100 border border-stone-200 px-2.5 py-1 rounded-full">
            ID #{{ $menu->id }}
        </span>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        {{-- Top Accent & Title --}}
        <div class="px-6 sm:px-8 pt-6 sm:pt-8 pb-5 border-b border-stone-100 bg-cream/40">
            <h1 class="text-xl font-extrabold text-stone-900 tracking-tight">Edit Menu & Stok</h1>
            <p class="text-sm text-stone-500 mt-1">Perbarui informasi menu, harga, stok, batas stok minimum, dan foto.</p>
        </div>

        {{-- Error Validasi (jika ada) --}}
        @if($errors->any())
            <div class="mx-6 sm:mx-8 mt-6 rounded-xl border border-stone-300 bg-stone-50 px-4 py-3 text-xs text-stone-700">
                <p class="font-semibold text-stone-900 mb-1">Periksa kembali input Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.menus.update', $menu->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            {{-- Bagian 1: Informasi Dasar --}}
            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label for="nama_menu" class="block text-xs font-semibold text-stone-700 mb-1.5">Nama Menu</label>
                        <input type="text"
                               name="nama_menu"
                               id="nama_menu"
                               value="{{ old('nama_menu', $menu->nama_menu) }}"
                               required
                               placeholder="Contoh: Kopi Susu Gula Aren"
                               class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                    </div>

                    <div>
                        <label for="kategori" class="block text-xs font-semibold text-stone-700 mb-1.5">Kategori</label>
                        <select name="kategori"
                                id="kategori"
                                class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                            @foreach(['Makanan Utama', 'Camilan', 'Minuman'] as $kat)
                                <option value="{{ $kat }}" {{ old('kategori', $menu->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Harga & Stok --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="harga" class="block text-xs font-semibold text-stone-700 mb-1.5">Harga (Rp)</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-xs font-semibold text-stone-400">Rp</span>
                            <input type="number"
                                   name="harga"
                                   id="harga"
                                   value="{{ old('harga', (int) $menu->harga) }}"
                                   min="500"
                                   step="500"
                                   required
                                   class="w-full rounded-xl border border-stone-300 bg-white pl-10 pr-3.5 py-2.5 text-sm text-stone-900 tabular-nums transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                        </div>
                    </div>

                    <div>
                        <label for="stok" class="block text-xs font-semibold text-stone-700 mb-1.5">Stok Saat Ini</label>
                        <input type="number"
                               name="stok"
                               id="stok"
                               value="{{ old('stok', $menu->stok) }}"
                               min="0"
                               max="100000"
                               required
                               class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 tabular-nums transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                    </div>

                    <div>
                        <label for="stok_minimum" class="block text-xs font-semibold text-stone-700 mb-1.5">Stok Minimum</label>
                        <input type="number"
                               name="stok_minimum"
                               id="stok_minimum"
                               value="{{ old('stok_minimum', $menu->stok_minimum) }}"
                               min="0"
                               max="100000"
                               required
                               class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 tabular-nums transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                    </div>
                </div>
            </div>

            {{-- Bagian 2: Foto Menu --}}
            <div class="rounded-2xl border border-stone-200 bg-stone-50/70 p-4 sm:p-5">
                <div class="flex flex-col sm:flex-row items-start gap-4">
                    <div class="shrink-0">
                        <p class="text-[11px] font-semibold text-stone-500 mb-1.5">Preview</p>
                        @if($previewGambar)
                            <img id="preview_img"
                                 src="{{ $previewGambar }}"
                                 alt="{{ $menu->nama_menu }}"
                                 class="w-24 h-24 rounded-xl object-cover border border-stone-200 bg-white shadow-xs">
                        @else
                            <div id="preview_placeholder"
                                 class="w-24 h-24 rounded-xl border border-dashed border-stone-300 bg-white flex flex-col items-center justify-center text-stone-400 px-2 text-center">
                                <span class="text-[11px] font-medium">Belum ada foto</span>
                            </div>
                            <img id="preview_img"
                                 src=""
                                 alt="{{ $menu->nama_menu }}"
                                 class="hidden w-24 h-24 rounded-xl object-cover border border-stone-200 bg-white shadow-xs">
                        @endif
                    </div>

                    <div class="flex-1 w-full space-y-3">
                        <div>
                            <label for="gambar_file" class="block text-xs font-semibold text-stone-700 mb-1.5">Ganti Foto Menu</label>
                            <input type="file"
                                   name="gambar_file"
                                   id="gambar_file"
                                   accept="image/*"
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3 py-1.5 text-xs text-stone-700 transition file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-cream file:text-coffee hover:file:bg-cream/80 focus:outline-none focus:border-coffee">
                        </div>

                        <div>
                            <label for="gambar_nama" class="block text-xs font-semibold text-stone-700 mb-1.5">Nama File Saat Ini</label>
                            <input type="text"
                                   name="gambar_nama"
                                   id="gambar_nama"
                                   value="{{ old('gambar_nama', $menu->gambar) }}"
                                   placeholder="contoh: kopi-susu.jpg"
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2 text-xs text-stone-800 placeholder:text-stone-400 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian 3: Status Ketersediaan --}}
            <label for="is_tersedia"
                   class="flex items-center justify-between gap-4 rounded-xl border border-stone-200 bg-cream/30 px-4 py-3.5 cursor-pointer transition hover:bg-cream/60">
                <div>
                    <span class="block text-sm font-semibold text-stone-800">Menu tersedia untuk dipesan</span>
                    <span class="block text-xs text-stone-500">Nonaktifkan jika menu sedang kosong atau dihentikan sementara.</span>
                </div>
                <input type="checkbox"
                       name="is_tersedia"
                       id="is_tersedia"
                       value="1"
                       {{ old('is_tersedia', $menu->is_tersedia) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-stone-300 text-coffee focus:ring-coffee/25 shrink-0">
            </label>

            {{-- Aksi --}}
            <div class="pt-2 border-t border-stone-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3">
                <a href="{{ route('admin.menus.index') }}"
                   class="px-4 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-sm font-semibold text-center transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-coffee hover:bg-coffee-dark text-white text-sm font-semibold shadow-xs transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('gambar_file');
        const previewImg = document.getElementById('preview_img');
        const placeholder = document.getElementById('preview_placeholder');
        const fileNameInput = document.getElementById('gambar_nama');

        if (!fileInput || !previewImg) return;

        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);

            if (fileNameInput && !fileNameInput.value.trim()) {
                fileNameInput.value = file.name;
            }
        });
    });
</script>
@endpush
@endsection
