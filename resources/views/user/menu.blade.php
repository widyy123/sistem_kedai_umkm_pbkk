@extends('layouts.app')
@section('title', 'Menu & Pesan — KedaiKita')

@section('content')
<div class="mb-6 rounded-3xl bg-gradient-to-r from-coffee-dark via-coffee to-stone-800 text-white p-6 sm:p-8 shadow-md">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-white/15 text-amber-100">
                Pesan Langsung Tanpa Daftar Akun
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Pilih Menu Favoritmu di KedaiKita
            </h1>
            <p class="text-sm sm:text-base text-stone-200">
                Tersedia Makanan Utama, Camilan, dan Minuman. Pilih jumlah porsi sesuai stok tersedia serta metode pembayaran sebelum membuat antrean.
            </p>
        </div>

        <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl px-5 py-4 shrink-0">
            <p class="text-xs uppercase tracking-wider text-amber-100">Antrean Aktif</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-white mt-0.5">{{ $jumlahAntreanAktif }} <span class="text-sm font-normal text-stone-200">pesanan</span></p>
            <p class="text-xs text-stone-300 mt-1">Sedang diproses di kedai</p>
        </div>
    </div>
</div>

@php
    $urutanKategori = ['Makanan Utama', 'Camilan', 'Minuman'];
    $groupedMenus = collect($urutanKategori)
        ->mapWithKeys(fn ($kat) => [$kat => $menus->where('kategori', $kat)->values()])
        ->filter(fn ($items) => $items->isNotEmpty());
@endphp

@if($groupedMenus->isNotEmpty())
    <div class="flex flex-wrap items-center gap-2 mb-6">
        <button type="button"
                data-filter="all"
                class="filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-coffee text-white shadow-sm transition">
            Semua Kategori ({{ $menus->count() }})
        </button>
        @foreach($groupedMenus as $kategori => $items)
            <button type="button"
                    data-filter="{{ $kategori }}"
                    class="filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-white text-stone-700 border border-stone-200 hover:border-coffee hover:text-coffee transition">
                {{ $kategori }} ({{ $items->count() }})
            </button>
        @endforeach
    </div>
@endif

@if(session('error'))
    <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 p-4 text-xs sm:text-sm text-red-800 shadow-sm font-medium">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 p-4 text-xs sm:text-sm text-red-800 shadow-sm">
        <p class="font-bold mb-1">Pesanan belum dapat diproses, periksa kembali isian berikut:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach(collect($errors->all())->unique()->take(5) as $err)
                <li>{{ $err === 'validation.required' ? 'Pastikan menu dan data pesanan sudah dipilih dengan benar.' : $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div id="peringatanPesananKosong" class="hidden mb-5 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs sm:text-sm text-rose-800 font-semibold">
    Pilih minimal 1 porsi menu terlebih dahulu sebelum membuat antrean.
</div>

<div id="peringatanStok" class="hidden mb-5 rounded-2xl bg-amber-50 border border-amber-300 px-4 py-3 text-xs sm:text-sm text-amber-950 font-semibold"></div>

<form action="{{ route('user.pesanan.store') }}" method="POST" id="formPesanan">
    @csrf

    <div class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 mb-7 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="nama_pelanggan" class="block text-sm font-bold text-stone-800 mb-1">
                    Nama Panggilan / No. Meja <span class="text-xs font-normal text-stone-400">(Opsional)</span>
                </label>
                <input type="text"
                       id="nama_pelanggan"
                       name="nama_pelanggan"
                       value="{{ old('nama_pelanggan') }}"
                       placeholder="Contoh: Widya / Meja 03"
                       class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:outline-none focus:border-coffee">
            </div>

            <div>
                <label for="metode_pembayaran" class="block text-sm font-bold text-stone-800 mb-1">
                    Metode Pembayaran
                </label>
                <select id="metode_pembayaran"
                        name="metode_pembayaran"
                        class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm font-medium text-stone-800 focus:outline-none focus:border-coffee">
                    <option value="Tunai di Kasir" {{ old('metode_pembayaran') === 'Tunai di Kasir' ? 'selected' : '' }}>
                        Tunai di Kasir (Bayar saat pesan / ambil)
                    </option>
                    <option value="QRIS" {{ old('metode_pembayaran') === 'QRIS' ? 'selected' : '' }}>
                        QRIS KedaiKita (Scan QR di kasir / layar antrean)
                    </option>
                </select>
            </div>
        </div>
    </div>

    <div class="space-y-10 mb-28">
        @forelse($groupedMenus as $kategori => $itemsKategori)
            <section class="kategori-section" data-kategori="{{ $kategori }}">
                <div class="flex items-center justify-between border-b border-stone-200 pb-2.5 mb-4">
                    <div>
                        <h2 class="text-xl font-extrabold text-stone-900">{{ $kategori }}</h2>
                        <p class="text-xs text-stone-500">
                            @if($kategori === 'Makanan Utama')
                                Hidangan utama yang disajikan segar sesuai ketersediaan stok.
                            @elseif($kategori === 'Camilan')
                                Camilan pendamping yang siap dipesan selama stok tersedia.
                            @else
                                Pilihan minuman segar untuk melengkapi pesananmu.
                            @endif
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-cream text-coffee border border-stone-200">
                        {{ $itemsKategori->count() }} menu
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($itemsKategori as $menu)
                        @php
                            $gambarPath = $menu->gambar ? 'images/menus/' . $menu->gambar : null;
                            $gambarUrl = ($gambarPath && file_exists(public_path($gambarPath)))
                                ? asset($gambarPath)
                                : ($menu->gambar && file_exists(public_path('storage/' . $menu->gambar))
                                    ? asset('storage/' . $menu->gambar)
                                    : null);
                            $stokAktual = max(0, (int) $menu->stok);
                            $maxStok = min(50, $stokAktual);
                            $initialQty = min($maxStok, (int) old('items.' . $menu->id, 0));
                        @endphp

                        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between {{ $stokAktual <= 0 ? 'opacity-75' : '' }}">
                            <div>
                                <div class="relative h-44 bg-stone-100 overflow-hidden">
                                    @if($gambarUrl)
                                        <img src="{{ $gambarUrl }}"
                                             alt="{{ $menu->nama_menu }}"
                                             class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-cream to-stone-200 text-coffee font-bold text-lg">
                                            {{ strtoupper(substr($menu->nama_menu, 0, 2)) }}
                                        </div>
                                    @endif

                                    @if($stokAktual <= 0)
                                        <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-700 text-white">
                                            Habis
                                        </span>
                                    @else
                                        <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-full text-xs font-semibold bg-stone-900/80 text-white">
                                            Stok: {{ $stokAktual }}
                                        </span>
                                    @endif
                                </div>

                                <div class="p-4 sm:p-5 space-y-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="text-base font-bold text-stone-900 leading-snug">{{ $menu->nama_menu }}</h3>
                                        <span class="text-base font-extrabold text-coffee shrink-0">
                                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-stone-500">
                                        @if($stokAktual <= 0)
                                            <strong class="text-rose-700">Stok habis</strong>
                                        @else
                                            Tersedia <strong class="text-stone-800">{{ $stokAktual }}</strong> porsi
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="px-4 sm:px-5 py-3.5 bg-stone-50 border-t border-stone-100 flex items-center justify-between">
                                <span class="text-xs font-medium text-stone-500">Jumlah porsi</span>

                                <div class="inline-flex items-center rounded-xl border border-stone-300 bg-white overflow-hidden">
                                    <button type="button"
                                            data-target="item_{{ $menu->id }}"
                                            data-step="-1"
                                            {{ $maxStok <= 0 ? 'disabled' : '' }}
                                            class="qty-btn w-8 h-8 flex items-center justify-center text-stone-700 hover:bg-stone-100 disabled:opacity-40 font-bold text-base">
                                        −
                                    </button>
                                    <input type="number"
                                           id="item_{{ $menu->id }}"
                                           name="items[{{ $menu->id }}]"
                                           value="{{ $initialQty }}"
                                           min="0"
                                           max="{{ $maxStok }}"
                                           data-max="{{ $maxStok }}"
                                           data-stok="{{ $stokAktual }}"
                                           data-nama="{{ $menu->nama_menu }}"
                                           data-harga="{{ (float) $menu->harga }}"
                                           {{ $maxStok <= 0 ? 'disabled' : '' }}
                                           class="qty-input w-12 h-8 text-center text-sm font-bold text-stone-900 border-x border-stone-200 focus:outline-none disabled:bg-stone-100">
                                    <button type="button"
                                            data-target="item_{{ $menu->id }}"
                                            data-step="1"
                                            {{ $maxStok <= 0 ? 'disabled' : '' }}
                                            class="qty-btn w-8 h-8 flex items-center justify-center text-stone-950 bg-amber-400 hover:bg-amber-300 disabled:opacity-40 font-bold text-base">
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="bg-white rounded-2xl border border-stone-200 p-10 text-center text-stone-500">
                Belum ada menu yang tersedia saat ini.
            </div>
        @endforelse
    </div>

    @if($menus->isNotEmpty())
        <div class="fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur border-t-2 border-amber-400 shadow-2xl">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-4 sm:gap-6 text-sm text-stone-900">
                    <div>
                        <span class="text-xs text-stone-500 block">Total Item</span>
                        <span id="ringkasanItem" class="font-extrabold text-coffee">0 porsi</span>
                    </div>
                    <div>
                        <span class="text-xs text-stone-500 block">Total Pembayaran</span>
                        <span id="ringkasanHarga" class="text-base sm:text-lg font-extrabold text-stone-950">Rp 0</span>
                    </div>
                    <p id="barAlertKosong" class="hidden text-xs font-bold text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-lg">
                        Pilih minimal 1 porsi menu dulu.
                    </p>
                </div>

                <button type="submit"
                        class="w-full sm:w-auto px-6 py-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-stone-950 font-extrabold text-sm shadow-md ring-2 ring-amber-500/40 transition shrink-0">
                    Buat Pesanan & Ambil Antrean
                </button>
            </div>
        </div>
    @endif
</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('formPesanan');
        const peringatanKosong = document.getElementById('peringatanPesananKosong');
        const peringatanStok = document.getElementById('peringatanStok');
        const barAlertKosong = document.getElementById('barAlertKosong');
        const inputs = Array.from(document.querySelectorAll('.qty-input'));
        const ringkasanItem = document.getElementById('ringkasanItem');
        const ringkasanHarga = document.getElementById('ringkasanHarga');
        let stokTimer = null;

        const formatRupiah = (angka) => 'Rp ' + Math.round(angka).toLocaleString('id-ID');

        const tampilkanPeringatanStok = (nama, batas) => {
            if (!peringatanStok) return;
            peringatanStok.textContent = `Jumlah ${nama} tidak bisa melebihi stok tersedia (${batas} porsi). Disesuaikan otomatis.`;
            peringatanStok.classList.remove('hidden');
            clearTimeout(stokTimer);
            stokTimer = setTimeout(() => peringatanStok.classList.add('hidden'), 3500);
        };

        const hitungRingkasan = (cekLewatBatas = false) => {
            let totalQty = 0;
            let totalHarga = 0;

            inputs.forEach((input) => {
                if (input.disabled) return;
                const maxStok = parseInt(input.dataset.max || '0', 10) || 0;
                const rawQty = parseInt(input.value || '0', 10) || 0;
                const qty = Math.max(0, Math.min(maxStok, rawQty));

                if (cekLewatBatas && rawQty > maxStok) {
                    tampilkanPeringatanStok(input.dataset.nama || 'menu', maxStok);
                }

                input.value = qty;
                const harga = parseFloat(input.dataset.harga || '0') || 0;

                totalQty += qty;
                totalHarga += qty * harga;
            });

            if (totalQty > 0) {
                if (peringatanKosong) peringatanKosong.classList.add('hidden');
                if (barAlertKosong) barAlertKosong.classList.add('hidden');
            }

            if (ringkasanItem) ringkasanItem.textContent = `${totalQty} porsi`;
            if (ringkasanHarga) ringkasanHarga.textContent = formatRupiah(totalHarga);

            return totalQty;
        };

        document.querySelectorAll('.qty-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = document.getElementById(btn.dataset.target);
                if (!target || target.disabled) return;
                const maxStok = parseInt(target.dataset.max || '0', 10) || 0;
                const current = parseInt(target.value || '0', 10) || 0;
                const step = parseInt(btn.dataset.step || '0', 10) || 0;
                const next = current + step;

                if (step > 0 && next > maxStok) {
                    tampilkanPeringatanStok(target.dataset.nama || 'menu', maxStok);
                }

                target.value = Math.max(0, Math.min(maxStok, next));
                hitungRingkasan(false);
            });
        });

        inputs.forEach((input) => input.addEventListener('input', () => hitungRingkasan(true)));

        form?.addEventListener('submit', (e) => {
            const totalQty = hitungRingkasan(true);
            if (totalQty <= 0) {
                e.preventDefault();
                e.stopPropagation();

                if (peringatanKosong) {
                    peringatanKosong.classList.remove('hidden');
                    peringatanKosong.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                if (barAlertKosong) {
                    barAlertKosong.classList.remove('hidden');
                }
            }
        }, true);

        const filterBtns = document.querySelectorAll('.filter-btn');
        const sections = document.querySelectorAll('.kategori-section');

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.dataset.filter;

                filterBtns.forEach((b) => {
                    b.classList.remove('bg-coffee', 'text-white', 'shadow-sm');
                    b.classList.add('bg-white', 'text-stone-700', 'border', 'border-stone-200');
                });

                btn.classList.remove('bg-white', 'text-stone-700', 'border', 'border-stone-200');
                btn.classList.add('bg-coffee', 'text-white', 'shadow-sm');

                sections.forEach((sec) => {
                    const match = selected === 'all' || sec.dataset.kategori === selected;
                    sec.classList.toggle('hidden', !match);
                });
            });
        });

        hitungRingkasan(false);
    });
</script>
@endsection