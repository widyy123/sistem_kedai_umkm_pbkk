@extends('layouts.app')
@section('title', 'Tentang Kami & Penilaian — KedaiKita')

@section('content')
@php
    $reviewList = $reviews ?? collect();
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    {{-- Hero & Pilar Kedai --}}
    <section class="space-y-4">
        <div class="bg-white rounded-3xl border border-stone-200/90 overflow-hidden shadow-sm">
            <div class="px-6 sm:px-8 pt-6 sm:pt-8 pb-6 bg-cream/40 border-b border-stone-100 space-y-3 max-w-3xl">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200/80">
                    Tentang KedaiKita
                </span>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight leading-snug">
                    Makan Hangat, Nunggu Nggak Nebak-Nebak
                </h1>

                <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                    Dari nasi goreng, ayam geprek & penyet bersambal merah atau ijo, sampai cireng, dimsum, dan kopi—semua dimasak segar setelah pesanan masuk.
                </p>
            </div>

            <div class="px-6 sm:px-8 py-5">
                <p class="text-sm sm:text-base text-stone-600 leading-relaxed max-w-3xl">
                    Kamu cukup pilih menu, tulis nama panggilan atau nomor meja, lalu pantau giliranmu langsung dari layar tanpa harus berdiri menumpuk di depan kasir.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-stone-200/90 border-t-4 border-t-coffee p-5 space-y-1.5 shadow-sm transition hover:border-stone-300">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-coffee">Langsung Pesan</p>
                <h2 class="text-base font-extrabold text-stone-900">Tanpa Daftar Akun</h2>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                    Pilih menu, isi nama atau nomor meja, dan nomor antrean langsung keluar.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/90 border-t-4 border-t-coffee p-5 space-y-1.5 shadow-sm transition hover:border-stone-300">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-coffee">Racikan Pas</p>
                <h2 class="text-base font-extrabold text-stone-900">Pedas & Segar Sesuai Selera</h2>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                    Atur pilihan sambal merah atau ijo, rasa minuman, maupun penyajian es atau hangat.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/90 border-t-4 border-t-coffee p-5 space-y-1.5 shadow-sm transition hover:border-stone-300">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-coffee">Pantau Giliran</p>
                <h2 class="text-base font-extrabold text-stone-900">Estimasi Waktu Jelas</h2>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                    Perkiraan siap dihitung dari antrean dapur yang sedang berjalan.
                </p>
            </div>
        </div>
    </section>

    {{-- Form Penilaian --}}
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden" id="form-ulasan">
        <div class="px-6 py-5 border-b border-stone-100 bg-cream/35 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-extrabold text-stone-900 tracking-tight">Beri Penilaian Bintang</h2>
                <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Bagikan pengalamanmu tentang rasa makanan, kecepatan antrean, dan pelayanan kami.</p>
            </div>
            @if($reviewList->isNotEmpty())
                <div class="sm:text-right shrink-0 bg-white border border-stone-200 rounded-2xl px-3.5 py-2">
                    <span class="text-base font-extrabold text-amber-500 tabular-nums">★ {{ number_format($rataRating ?? 0, 1) }}</span>
                    <span class="block text-[11px] text-stone-500 tabular-nums">dari {{ $reviewList->count() }} ulasan</span>
                </div>
            @endif
        </div>

        <div class="p-6 space-y-4">
            @if(session('success'))
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm text-emerald-800 font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-2xl bg-stone-50 border border-stone-300 px-4 py-3 text-xs text-stone-700">
                    <p class="font-semibold text-stone-900 mb-1">Periksa kembali input Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ulasan.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="rounded-2xl border border-stone-200 bg-cream/30 px-4 py-3.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 mb-1.5">Pilih Bintang Penilaian</label>
                    <div class="flex flex-wrap items-center gap-1.5" id="starContainer">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button"
                                    data-star="{{ $i }}"
                                    aria-label="Beri {{ $i }} bintang"
                                    class="star-btn text-3xl leading-none text-amber-400 hover:scale-110 transition focus:outline-none cursor-pointer">
                                ★
                            </button>
                        @endfor
                        <span id="starLabel" class="ml-2 text-xs font-semibold text-stone-700 bg-white border border-stone-200 px-2.5 py-1 rounded-full">
                            5 / 5 (Sangat Puas)
                        </span>
                    </div>
                    <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', 5) }}">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-1">
                        <label for="nama_pelanggan" class="block text-xs font-semibold text-stone-700 mb-1.5">
                            Nama Anda <span class="font-normal text-stone-400">(Opsional)</span>
                        </label>
                        <input type="text"
                               id="nama_pelanggan"
                               name="nama_pelanggan"
                               value="{{ old('nama_pelanggan') }}"
                               placeholder="Contoh: Widya"
                               class="w-full rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="komentar" class="block text-xs font-semibold text-stone-700 mb-1.5">Ulasan / Masukan</label>
                        <textarea id="komentar"
                                  name="komentar"
                                  rows="2"
                                  placeholder="Tulis kesanmu tentang menu atau pelayanan KedaiKita..."
                                  class="w-full rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">{{ old('komentar') }}</textarea>
                    </div>
                </div>

                <div class="pt-1 flex justify-end">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-coffee hover:bg-coffee-dark text-white font-semibold text-sm shadow-xs transition cursor-pointer">
                        Kirim Penilaian
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Ulasan Pelanggan --}}
    <section class="space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-stone-800">Ulasan Pelanggan Terbaru</h3>
            <span class="text-xs font-semibold text-stone-600 bg-white border border-stone-200 px-2.5 py-0.5 rounded-full tabular-nums">
                {{ $reviewList->count() }} ulasan
            </span>
        </div>

        <div class="space-y-2.5">
            @forelse($reviewList as $rev)
                <div class="bg-white rounded-2xl border border-stone-200 px-5 py-4 shadow-2xs transition hover:border-stone-300">
                    <div class="flex items-center justify-between gap-3 mb-1.5">
                        <span class="font-bold text-sm text-stone-900">{{ $rev->nama_pelanggan ?: 'Pelanggan' }}</span>
                        <span class="text-amber-500 text-sm font-bold tracking-tight shrink-0">
                            {{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', 5 - $rev->rating) }}
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">{{ $rev->komentar ?: 'Mantap, recommended!' }}</p>
                    <p class="text-[11px] text-stone-400 mt-1.5">{{ optional($rev->created_at)->diffForHumans() }}</p>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-stone-200 p-6 text-center text-sm text-stone-500">
                    Belum ada ulasan masuk.
                </div>
            @endforelse
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const labels = {
            1: '1 / 5 (Kurang)',
            2: '2 / 5 (Cukup)',
            3: '3 / 5 (Baik)',
            4: '4 / 5 (Puas)',
            5: '5 / 5 (Sangat Puas)'
        };
        const stars = document.querySelectorAll('.star-btn');
        const input = document.getElementById('ratingInput');
        const label = document.getElementById('starLabel');

        const renderStars = (val) => {
            stars.forEach((btn) => {
                const s = parseInt(btn.dataset.star, 10);
                btn.classList.toggle('text-amber-400', s <= val);
                btn.classList.toggle('text-stone-300', s > val);
            });
            if (label) label.textContent = labels[val] || '';
        };

        stars.forEach((btn) => {
            btn.addEventListener('click', () => {
                const val = parseInt(btn.dataset.star, 10);
                input.value = val;
                renderStars(val);
            });
        });

        const initialVal = Math.min(5, Math.max(1, parseInt(input?.value || '5', 10) || 5));
        renderStars(initialVal);
    });
</script>
@endsection
