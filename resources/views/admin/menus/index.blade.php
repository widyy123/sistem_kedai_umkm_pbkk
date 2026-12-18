@extends('layouts.app')

@section('title', 'Kelola Menu & Stok — KedaiKita')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900">Kelola Menu & Inventaris KedaiKita</h1>
            <p class="text-sm text-stone-600 mt-0.5">Kelola menu, pantau peringatan stok minimum, dan lakukan restok cepat.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.menus.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-stone-300 bg-white text-stone-700 text-sm font-semibold hover:bg-stone-50 transition">
                + Form Lengkap
            </a>
            <a href="{{ route('admin.antrean.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-coffee text-white text-sm font-semibold hover:bg-coffee-dark transition">
                Lihat Antrean Aktif
            </a>
        </div>
    </div>

    {{-- Peringatan Stok Minimum --}}
    @if(($peringatanStok ?? collect())->isNotEmpty())
        <div class="rounded-2xl bg-amber-50 border border-amber-300 p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-extrabold text-amber-950">
                        Peringatan Stok Minimum ({{ $peringatanStok->count() }} item)
                    </h2>
                    <p class="text-xs text-amber-800 mt-0.5">
                        Item berikut berada pada atau di bawah batas stok minimum dan perlu segera di-restok.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2.5">
                @foreach($peringatanStok as $itemAlert)
                    <span class="px-3 py-1.5 rounded-xl bg-white border border-amber-300 text-xs font-semibold text-amber-950">
                        {{ $itemAlert->nama_menu }} — Stok: <strong>{{ $itemAlert->stok }}</strong> / Min: <strong>{{ $itemAlert->stok_minimum }}</strong>
                    </span>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Form Tambah Menu Cepat --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6">
        <h2 class="text-lg font-bold text-stone-900 mb-4">Tambah Menu Baru</h2>
        <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-4">
                    <label for="nama_menu" class="block text-xs font-semibold text-stone-700 mb-1">Nama Menu</label>
                    <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu') }}" required
                           placeholder="Contoh: Kopi Susu Gula Aren"
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm focus:outline-none focus:border-coffee">
                </div>

                <div class="md:col-span-3">
                    <label for="kategori" class="block text-xs font-semibold text-stone-700 mb-1">Kategori</label>
                    <select id="kategori" name="kategori" required
                            class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm bg-white focus:outline-none focus:border-coffee">
                        <option value="Makanan Utama" {{ old('kategori') === 'Makanan Utama' ? 'selected' : '' }}>Makanan Utama</option>
                        <option value="Camilan" {{ old('kategori') === 'Camilan' ? 'selected' : '' }}>Camilan</option>
                        <option value="Minuman" {{ old('kategori') === 'Minuman' ? 'selected' : '' }}>Minuman</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="harga" class="block text-xs font-semibold text-stone-700 mb-1">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" value="{{ old('harga') }}" min="500" step="500" required
                           placeholder="15000"
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2 text-sm focus:outline-none focus:border-coffee">
                </div>

                <div class="md:col-span-1">
                    <label for="stok" class="block text-xs font-semibold text-stone-700 mb-1">Stok</label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', 10) }}" min="0" max="100000" required
                           class="w-full rounded-xl border border-stone-300 px-2.5 py-2 text-sm focus:outline-none focus:border-coffee">
                </div>

                <div class="md:col-span-2">
                    <label for="stok_minimum" class="block text-xs font-semibold text-stone-700 mb-1">Stok Minimum</label>
                    <input type="number" id="stok_minimum" name="stok_minimum" value="{{ old('stok_minimum', 5) }}" min="0" max="100000" required
                           class="w-full rounded-xl border border-stone-300 px-3 py-2 text-sm focus:outline-none focus:border-coffee">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="gambar_file" class="block text-xs font-semibold text-stone-700 mb-1">
                        Foto Menu <span class="font-normal text-stone-400">(Opsional, JPG/PNG/WEBP)</span>
                    </label>
                    <input type="file" id="gambar_file" name="gambar_file" accept="image/*"
                           class="w-full rounded-xl border border-stone-300 px-3 py-1.5 text-xs text-stone-700 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-cream file:text-coffee">
                </div>

                <div class="flex items-end justify-between gap-4">
                    <label class="inline-flex items-center gap-2 text-sm text-stone-700 py-2">
                        <input type="checkbox" name="is_tersedia" value="1" {{ old('is_tersedia', '1') ? 'checked' : '' }}
                               class="rounded border-stone-300 text-coffee focus:ring-coffee">
                        <span>Menu tersedia untuk dipesan</span>
                    </label>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-coffee text-white text-sm font-semibold hover:bg-coffee-dark transition shrink-0">
                        Simpan Menu
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Daftar Menu & Inventaris --}}
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-200 flex items-center justify-between">
            <h2 class="text-lg font-bold text-stone-900">Daftar Menu & Stok ({{ $menus->count() }})</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-stone-700 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Menu</th>
                        <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                        <th class="px-4 py-3 text-left font-semibold">Harga</th>
                        <th class="px-4 py-3 text-left font-semibold">Stok / Min</th>
                        <th class="px-4 py-3 text-left font-semibold">Peringatan</th>
                        <th class="px-4 py-3 text-right font-semibold">Restok & Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 bg-white">
                    @forelse ($menus as $menu)
                        @php
                            $thumbUrl = $menu->gambar && file_exists(public_path('images/menus/' . $menu->gambar))
                                ? asset('images/menus/' . $menu->gambar)
                                : null;
                            $menipis = $menu->isStokMenipis();
                        @endphp
                        <tr class="{{ $menipis ? 'bg-amber-50/40' : '' }}">
                            <td class="px-4 py-3 font-semibold text-stone-900">
                                <div class="flex items-center gap-3">
                                    @if($thumbUrl)
                                        <img src="{{ $thumbUrl }}" alt="{{ $menu->nama_menu }}"
                                             class="w-11 h-11 rounded-xl object-cover border border-stone-200 shrink-0">
                                    @else
                                        <div class="w-11 h-11 rounded-xl bg-cream text-coffee font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($menu->nama_menu, 0, 2)) }}
                                        </div>
                                    @endif
                                    <span>{{ $menu->nama_menu }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-stone-600 whitespace-nowrap">
                                {{ $menu->kategori }}
                            </td>
                            <td class="px-4 py-3 text-stone-800 font-medium whitespace-nowrap">
                                Rp {{ number_format((float) $menu->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-stone-800 font-bold whitespace-nowrap">
                                {{ $menu->stok }} <span class="text-xs font-normal text-stone-500">/ min {{ $menu->stok_minimum }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($menu->stok <= 0)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                        Stok Habis
                                    </span>
                                @elseif ($menipis)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-900">
                                        Stok Menipis
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-sage-light text-sage">
                                        Aman
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <form action="{{ route('admin.menus.restok', $menu) }}" method="POST" class="inline-flex items-center gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="jumlah_restok" value="5" min="1" max="100000"
                                               class="w-16 rounded-lg border border-stone-300 text-xs py-1 px-2">
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                                            + Stok
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.menus.edit', $menu) }}"
                                       class="px-2.5 py-1 rounded-lg border border-stone-300 text-stone-700 text-xs font-semibold hover:bg-stone-50 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST"
                                          onsubmit="return confirm('Hapus menu {{ addslashes($menu->nama_menu) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded-lg bg-red-600 text-white text-xs font-semibold hover:bg-red-700 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-stone-500">
                                Belum ada data menu. Silakan tambah menu baru di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection