@extends('layouts.app')
@section('title', 'Pesanan Saya — KedaiKita')

@section('content')
@php
    $formatKode = function (?string $raw): string {
        $val = trim((string) $raw);
        if ($val === '') {
            return 'KD-000';
        }
        if (preg_match('/(\d+)$/', $val, $m)) {
            return 'KD-' . str_pad($m[1], 3, '0', STR_PAD_LEFT);
        }
        return $val;
    };

    $aktifCollection = $pesananSaya ?? collect();
    $historiCollection = $historiPembelian ?? collect();
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="rounded-3xl bg-gradient-to-r from-coffee-dark via-coffee to-stone-800 text-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
        <div>
            <p class="text-xs uppercase tracking-wider text-amber-200 font-semibold">Status Pesanan</p>
            <h1 class="text-2xl font-extrabold tracking-tight mt-0.5">Pesanan Saya</h1>
            <p class="text-xs text-stone-200 mt-1 tabular-nums">
                {{ $aktifCollection->count() }} aktif • {{ $historiCollection->count() }} selesai
            </p>
        </div>
        <a href="{{ route('user.menu.index') }}"
           class="px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-stone-950 text-sm font-extrabold shadow-xs transition shrink-0 text-center">
            + Pesan Lagi
        </a>
    </div>

    {{-- Pesanan Aktif --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-700">Antrean Aktif</h2>
            <span class="text-xs font-semibold text-stone-600 bg-white border border-stone-200 px-2.5 py-0.5 rounded-full tabular-nums">
                {{ $aktifCollection->count() }} pesanan
            </span>
        </div>

        <div class="space-y-4">
            @forelse($aktifCollection as $pesanan)
                @php
                    $kode = $formatKode($pesanan->nomor_antrean ?? null);
                    $urutan = $posisiAntrean[$pesanan->id] ?? null;
                    $step = match($pesanan->status) {
                        'Menunggu' => 1,
                        'Diproses', 'Siap' => 2,
                        'Selesai' => 3,
                        default => 1,
                    };
                    $statusText = match($pesanan->status) {
                        'Menunggu' => 'Menunggu konfirmasi kasir',
                        'Diproses' => 'Sedang dibuat di dapur',
                        'Siap' => 'Sedang disiapkan untuk diserahkan',
                        default => 'Selesai',
                    };
                    $badgeStatus = match($pesanan->status) {
                        'Menunggu' => 'bg-amber-100 text-amber-900',
                        'Diproses', 'Siap' => 'bg-blue-100 text-blue-900',
                        default => 'bg-emerald-100 text-emerald-900',
                    };
                    $accentBorder = match($pesanan->status) {
                        'Menunggu' => 'border-l-4 border-l-amber-400',
                        'Diproses', 'Siap' => 'border-l-4 border-l-blue-500',
                        default => 'border-l-4 border-l-emerald-500',
                    };
                    $pct = match($step) {
                        1 => 'w-1/3 bg-amber-400',
                        2 => 'w-2/3 bg-amber-500',
                        default => 'w-full bg-emerald-500',
                    };
                @endphp

                <div class="bg-white rounded-3xl border border-stone-200 {{ $accentBorder }} p-5 sm:p-6 shadow-sm space-y-4 transition hover:border-stone-300">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xl font-extrabold text-stone-900 tabular-nums">{{ $kode }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold {{ $badgeStatus }}">
                                    {{ $pesanan->status }}
                                </span>
                                @if($urutan)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-amber-100 text-amber-900 tabular-nums">
                                        Urutan ke-{{ $urutan }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm font-semibold text-stone-700">{{ $statusText }}</p>
                        </div>

                        <div class="sm:text-right">
                            <p class="text-base font-extrabold text-stone-900 tabular-nums">
                                Rp {{ number_format((int) $pesanan->total_harga, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-stone-500">{{ $pesanan->metode_pembayaran ?? 'Tunai di Kasir' }}</p>
                        </div>
                    </div>

                    {{-- Progress Step --}}
                    <div class="rounded-2xl bg-cream/35 border border-stone-100 p-3.5 space-y-2">
                        <div class="h-2 rounded-full bg-stone-100 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-300 {{ $pct }}"></div>
                        </div>
                        <div class="flex justify-between text-[11px] font-bold text-stone-500">
                            <span class="{{ $step >= 1 ? 'text-stone-900' : '' }}">Menunggu</span>
                            <span class="{{ $step >= 2 ? 'text-stone-900' : '' }}">Dibuat</span>
                            <span class="{{ $step >= 3 ? 'text-emerald-700' : '' }}">Selesai</span>
                        </div>
                    </div>

                    {{-- Item Pesanan --}}
                    <div class="flex flex-wrap gap-2 pt-0.5">
                        @foreach($pesanan->detailPesanans ?? collect() as $detail)
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-stone-100 border border-stone-200/70 text-xs font-semibold text-stone-700">
                                {{ $detail->menu->nama_menu ?? 'Menu' }} ×{{ $detail->jumlah }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-3xl border border-stone-200 p-8 text-center space-y-2">
                    <p class="text-sm font-semibold text-stone-700">Belum ada pesanan aktif.</p>
                    <p class="text-xs text-stone-400">Klik tombol “+ Pesan Lagi” di atas untuk mulai memesan.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Histori Pembelian --}}
    <section class="space-y-3 pt-2">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-600">Histori Pembelian Saya</h2>
            <span class="text-xs font-semibold text-stone-600 bg-white border border-stone-200 px-2.5 py-0.5 rounded-full tabular-nums">
                {{ $historiCollection->count() }} selesai
            </span>
        </div>

        <div class="space-y-2.5">
            @forelse($historiCollection as $riwayat)
                @php
                    $kodeRiwayat = $formatKode($riwayat->nomor_antrean ?? null);
                    $waktuSelesai = optional($riwayat->updated_at ?? $riwayat->created_at)
                        ->setTimezone('Asia/Jakarta')
                        ->locale('id')
                        ->translatedFormat('l, d M Y • H:i');
                    $itemsRiwayat = ($riwayat->detailPesanans ?? collect())
                        ->map(fn ($d) => ($d->menu->nama_menu ?? 'Menu') . ' ×' . $d->jumlah)
                        ->implode(', ');
                @endphp
                <div class="bg-white rounded-2xl border border-stone-200 px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition hover:border-stone-300">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-extrabold text-stone-900 tabular-nums">{{ $kodeRiwayat }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-900">Selesai</span>
                        </div>
                        <p class="text-xs text-stone-400">Selesai • {{ $waktuSelesai }} WIB</p>
                        @if($itemsRiwayat !== '')
                            <p class="text-xs text-stone-600 truncate">{{ $itemsRiwayat }}</p>
                        @endif
                    </div>
                    <p class="text-sm font-extrabold text-stone-900 tabular-nums shrink-0">
                        Rp {{ number_format((int) $riwayat->total_harga, 0, ',', '.') }}
                    </p>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-stone-200 p-6 text-center text-xs text-stone-400">
                    Belum ada riwayat selesai untuk akun/sesi ini.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
