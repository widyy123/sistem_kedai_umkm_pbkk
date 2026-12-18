@extends('layouts.app')
@section('title', 'KedaiKita')

@section('content')
<section class="rounded-2xl bg-coffee-dark text-white p-6 sm:p-9 mb-10 border border-stone-800">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-center">
        <div class="lg:col-span-7 space-y-3.5">
            <p class="text-xs uppercase tracking-widest text-amber-300 font-semibold">
                KedaiKita • Makan & Minum
            </p>
            <h1 class="text-2xl sm:text-4xl font-extrabold leading-snug">
                Pesan langsung dari meja, ambil antrean tanpa antre panjang.
            </h1>
            <p class="text-sm text-stone-300 leading-relaxed max-w-xl">
                Pilih makanan berat, camilan, atau minuman yang lagi tersedia, bayar tunai di kasir atau QRIS, lalu cek nomor antreanmu di halaman status.
            </p>
            <div class="pt-2 flex flex-wrap gap-3">
                <a href="{{ route('user.menu.index') }}"
                   class="px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-stone-950 font-bold text-sm transition">
                    Pesan Menu
                </a>
                <a href="{{ route('user.antrean.status') }}"
                   class="px-5 py-2.5 rounded-xl bg-stone-800 hover:bg-stone-700 text-stone-100 font-semibold text-sm border border-stone-700 transition">
                    Lihat Antrean
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 bg-stone-900/70 border border-stone-700/80 rounded-2xl p-5 divide-y divide-stone-800 text-sm">
            <div class="pb-3.5 flex items-baseline justify-between gap-4">
                <span class="text-stone-300">Rating pengunjung</span>
                <span class="font-bold text-amber-300">
                    ★ {{ $totalReview > 0 ? number_format($rataRating, 1) : '5.0' }}
                    <span class="text-xs font-normal text-stone-400">({{ $totalReview }} ulasan)</span>
                </span>
            </div>
            <div class="py-3.5 flex items-baseline justify-between gap-4">
                <span class="text-stone-300">Menu siap dipesan</span>
                <span class="font-bold text-white">{{ $menuUnggulan->count() }} menu pilihan</span>
            </div>
            <div class="pt-3.5 flex items-baseline justify-between gap-4">
                <span class="text-stone-300">Pembayaran</span>
                <span class="font-semibold text-stone-100">Tunai di Kasir / QRIS</span>
            </div>
        </div>
    </div>
</section>

<section class="mb-10">
    <div class="flex items-end justify-between gap-4 mb-4">
        <div>
            <h2 class="text-lg sm:text-xl font-extrabold text-stone-900">Pilihan Menu</h2>
            <p class="text-xs sm:text-sm text-stone-500">Menu yang sedang ada stoknya hari ini.</p>
        </div>
        <a href="{{ route('user.menu.index') }}" class="text-xs sm:text-sm font-semibold text-coffee hover:underline shrink-0">
            Lihat semua →
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($menuUnggulan as $menu)
            <a href="{{ route('user.menu.index') }}"
               class="bg-white rounded-2xl border border-stone-200 hover:border-stone-300 p-3 flex items-center gap-3.5 transition">
                <img src="{{ asset('images/menus/' . $menu->gambar) }}"
                     alt="{{ $menu->nama_menu }}"
                     class="w-20 h-20 rounded-xl object-cover shrink-0 bg-stone-100">
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-medium text-stone-500">{{ $menu->kategori }}</p>
                    <h3 class="font-bold text-stone-900 text-sm truncate mt-0.5">{{ $menu->nama_menu }}</h3>
                    <div class="flex items-center justify-between gap-2 mt-1.5">
                        <span class="text-sm font-extrabold text-coffee">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                        <span class="text-[11px] text-stone-500">Sisa {{ $menu->stok }}</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-7">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="text-lg font-extrabold text-stone-900">Catatan Pengunjung</h2>
            <p class="text-xs sm:text-sm text-stone-500">Ulasan singkat dari yang sudah mampir ke KedaiKita.</p>
        </div>
        <a href="{{ route('kontak') }}#form-ulasan"
           class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-stone-300 hover:bg-stone-50 text-stone-800 text-xs sm:text-sm font-semibold transition">
            Tulis ulasan
        </a>
    </div>

    @if($reviews->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($reviews as $rev)
                <div class="rounded-xl bg-cream/60 border border-stone-200/80 p-4">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="font-bold text-sm text-stone-800">{{ $rev->nama_pelanggan }}</span>
                        <span class="text-amber-500 text-xs font-bold">
                            {{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', 5 - $rev->rating) }}
                        </span>
                    </div>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        {{ $rev->komentar ?: 'Makanannya pas dan pelayanannya ramah.' }}
                    </p>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-xs sm:text-sm text-stone-500">Belum ada ulasan masuk.</p>
    @endif
</section>
@endsection