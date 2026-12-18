@extends('layouts.app')
@section('title', 'Kontak — KedaiKita')

@section('content')
<div class="max-w-5xl mx-auto py-2 space-y-6">
    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            {{-- Kolom kiri: informasi & kanal kedai --}}
            <div class="lg:col-span-7 p-6 sm:p-8 lg:p-10 space-y-6">
                <div class="space-y-2.5">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-cream text-coffee border border-stone-200">
                        Hubungi KedaiKita
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">
                        Informasi &amp; Lokasi Kedai
                    </h1>
                    <p class="text-sm text-stone-600 leading-relaxed max-w-xl">
                        Ada pertanyaan seputar pesanan rombongan, ketersediaan menu, atau kerja sama? Hubungi kami melalui kanal berikut.
                    </p>
                </div>

                <dl class="divide-y divide-stone-200 border-t border-b border-stone-200 text-sm">
                    <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-xs font-bold uppercase tracking-wider text-stone-400">Alamat Kedai</dt>
                        <dd class="mt-1 sm:mt-0 sm:col-span-2 font-semibold text-stone-800 leading-relaxed">
                            Jl. Kandang Limun, Kec. Muara Bangka Hulu, Kota Bengkulu
                        </dd>
                    </div>

                    <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-xs font-bold uppercase tracking-wider text-stone-400">Jam Operasional</dt>
                        <dd class="mt-1 sm:mt-0 sm:col-span-2 font-semibold text-stone-800">
                            Setiap Hari &bull; 10.00 &ndash; 22.00 WIB
                        </dd>
                    </div>

                    <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-xs font-bold uppercase tracking-wider text-stone-400">WhatsApp &amp; Instagram</dt>
                        <dd class="mt-1 sm:mt-0 sm:col-span-2 font-semibold text-stone-800">
                            0812-3456-7890 &bull; @kedaikita.bkl
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Kolom kanan: panel kedai tanpa tombol --}}
            <div class="lg:col-span-5 bg-cream/60 border-t lg:border-t-0 lg:border-l border-stone-200/80 p-6 sm:p-8 flex flex-col justify-between gap-5">
                <div class="rounded-2xl bg-gradient-to-br from-coffee-dark via-coffee to-stone-800 text-white p-5 space-y-2 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-amber-200/90">
                        KedaiKita &bull; Bengkulu
                    </p>
                    <p class="text-lg font-extrabold leading-snug">
                        Buka Setiap Hari
                    </p>
                    <p class="text-xs text-stone-200 leading-relaxed">
                        Melayani makan di tempat maupun antrean online mulai pukul 10.00 sampai 22.00 WIB.
                    </p>
                </div>

                <div class="rounded-2xl bg-white border border-stone-200/90 p-5 border-l-4 border-l-coffee space-y-1.5">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-coffee">Pesanan Rombongan</p>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                        Untuk kebutuhan rapat, kegiatan kampus, atau kumpul keluarga, hubungi kami lebih awal agar penyiapan menu lebih teratur.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection