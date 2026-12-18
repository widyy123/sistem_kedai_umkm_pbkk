@extends('layouts.app')
@section('title', 'Tentang Kami & Penilaian — KedaiKita')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <section class="space-y-4">
        <div class="bg-white rounded-3xl border border-stone-200/90 p-6 sm:p-8 shadow-sm">
            <div class="space-y-3.5 max-w-3xl">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200/80">
                    Tentang KedaiKita
                </span>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight leading-snug">
                    Makan Hangat, Nunggu Nggak Nebak-Nebak
                </h1>

                <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                    Dari nasi goreng, ayam geprek &amp; penyet bersambal merah atau ijo, sampai cireng, dimsum, dan kopi—semua dimasak segar setelah pesanan masuk.
                </p>

                <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                    Kamu cukup pilih menu, tulis nama panggilan atau nomor meja, lalu pantau giliranmu langsung dari layar tanpa harus berdiri menumpuk di depan kasir.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-stone-200/90 p-5 space-y-1.5 shadow-sm">
                <p class="text-xs font-extrabold uppercase tracking-wider text-coffee">Langsung Pesan</p>
                <h2 class="text-base font-extrabold text-stone-900">Tanpa Daftar Akun</h2>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                    Pilih menu, isi nama atau nomor meja, dan nomor antrean langsung keluar.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/90 p-5 space-y-1.5 shadow-sm">
                <p class="text-xs font-extrabold uppercase tracking-wider text-coffee">Racikan Pas</p>
                <h2 class="text-base font-extrabold text-stone-900">Pedas &amp; Segar Sesuai Selera</h2>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                    Atur pilihan sambal merah atau ijo, rasa minuman, maupun penyajian es atau hangat.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/90 p-5 space-y-1.5 shadow-sm">
                <p class="text-xs font-extrabold uppercase tracking-wider text-coffee">Pantau Giliran</p>
                <h2 class="text-base font-extrabold text-stone-900">Estimasi Waktu Jelas</h2>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                    Perkiraan siap dihitung dari antrean dapur yang sedang berjalan.
                </p>
            </div>
        </div>
    </section>

    <div class="bg-white rounded-3xl border border-stone-200 p-6 shadow-sm" id="form-ulasan">
        <div class="flex items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-xl font-extrabold text-stone-900">Beri Penilaian Bintang</h2>
                <p class="text-xs sm:text-sm text-stone-500">Bagikan pengalamanmu tentang rasa makanan, kecepatan antrean, dan pelayanan kami.</p>
            </div>
            @if(($reviews ?? collect())->isNotEmpty())
                <div class="text-right shrink-0">
                    <span class="text-lg font-extrabold text-amber-500">★ {{ number_format($rataRating ?? 0, 1) }}</span>
                    <span class="block text-[11px] text-stone-400">dari {{ $reviews->count() }} ulasan</span>
                </div>
            @endif
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm text-emerald-800 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('ulasan.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">Pilih Bintang Penilaian</label>
                <div class="flex items-center gap-2" id="starContainer">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button"
                                data-star="{{ $i }}"
                                class="star-btn text-3xl text-amber-400 hover:scale-110 transition focus:outline-none">
                            ★
                        </button>
                    @endfor
                    <span id="starLabel" class="ml-2 text-xs font-semibold text-stone-600">5 / 5 (Sangat Puas)</span>
                </div>
                <input type="hidden" name="rating" id="ratingInput" value="5">
            </div>

            <div>
                <label for="nama_pelanggan" class="block text-sm font-semibold text-stone-700 mb-1">
                    Nama Anda <span class="text-xs font-normal text-stone-400">(Opsional)</span>
                </label>
                <input type="text"
                       id="nama_pelanggan"
                       name="nama_pelanggan"
                       placeholder="Contoh: Widya"
                       class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:outline-none focus:border-coffee">
            </div>

            <div>
                <label for="komentar" class="block text-sm font-semibold text-stone-700 mb-1">Ulasan / Masukan</label>
                <textarea id="komentar"
                          name="komentar"
                          rows="3"
                          placeholder="Tulis kesanmu tentang menu atau pelayanan KedaiKita..."
                          class="w-full rounded-xl border border-stone-300 px-4 py-2.5 text-sm focus:outline-none focus:border-coffee"></textarea>
            </div>

            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-coffee hover:bg-coffee-dark text-white font-semibold text-sm shadow-sm transition">
                Kirim Penilaian
            </button>
        </form>
    </div>

    <div class="space-y-3">
        <h3 class="text-base font-bold text-stone-800">Ulasan Pelanggan Terbaru</h3>
        @forelse($reviews ?? collect() as $rev)
            <div class="bg-white rounded-2xl border border-stone-200 p-4 shadow-sm">
                <div class="flex items-center justify-between mb-1">
                    <span class="font-bold text-sm text-stone-900">{{ $rev->nama_pelanggan }}</span>
                    <span class="text-amber-500 text-sm font-bold">
                        {{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', 5 - $rev->rating) }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-stone-600">{{ $rev->komentar ?: 'Mantap, recommended!' }}</p>
                <p class="text-[11px] text-stone-400 mt-1">{{ $rev->created_at->diffForHumans() }}</p>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-stone-200 p-6 text-center text-sm text-stone-500">
                Belum ada ulasan masuk.
            </div>
        @endforelse
    </div>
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

        renderStars(5);
    });
</script>
@endsection