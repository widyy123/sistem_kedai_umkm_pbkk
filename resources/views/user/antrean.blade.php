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
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-coffee-dark via-coffee to-stone-800 text-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
        <div>
            <p class="text-xs uppercase tracking-wider text-amber-200 font-semibold">Status Pesanan</p>
            <h1 class="text-2xl font-extrabold mt-0.5">Pesanan Saya</h1>
        </div>
        <a href="{{ route('user.menu.index') }}"
           class="px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-stone-950 text-sm font-extrabold transition shrink-0 text-center">
            + Pesan Lagi
        </a>
    </div>

    <div class="space-y-4">
        @forelse($pesananSaya ?? collect() as $pesanan)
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
                $pct = match($step) {
                    1 => 'w-1/3 bg-amber-400',
                    2 => 'w-2/3 bg-amber-500',
                    default => 'w-full bg-emerald-500',
                };
            @endphp

            <div class="bg-white rounded-3xl border border-stone-200 p-5 shadow-sm space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xl font-extrabold text-stone-900">{{ $kode }}</span>
                            @if($urutan)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-amber-100 text-amber-900">
                                    Urutan ke-{{ $urutan }}
                                </span>
                            @endif
                        </div>
                        <p class="text-sm font-semibold text-stone-700 mt-1">{{ $statusText }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-base font-extrabold text-stone-900">
                            Rp {{ number_format((int) $pesanan->total_harga, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-stone-400">{{ $pesanan->metode_pembayaran ?? 'Tunai di Kasir' }}</p>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="h-2 rounded-full bg-stone-100 overflow-hidden">
                        <div class="h-full rounded-full transition-all {{ $pct }}"></div>
                    </div>
                    <div class="flex justify-between text-[11px] font-bold text-stone-500">
                        <span class="{{ $step >= 1 ? 'text-stone-900' : '' }}">Menunggu</span>
                        <span class="{{ $step >= 2 ? 'text-stone-900' : '' }}">Dibuat</span>
                        <span class="{{ $step >= 3 ? 'text-emerald-700' : '' }}">Selesai</span>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 pt-1">
                    @foreach($pesanan->detailPesanans ?? collect() as $detail)
                        <span class="px-3 py-1 rounded-full bg-stone-100 text-xs font-semibold text-stone-700">
                            {{ $detail->menu->nama_menu ?? 'Menu' }} ×{{ $detail->jumlah }}
                        </span>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl border border-stone-200 p-6 text-center text-sm text-stone-500">
                Belum ada pesanan aktif.
            </div>
        @endforelse
    </div>

    <div class="space-y-3 pt-2">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-500">Histori Pembelian Saya</h2>
            <span class="text-xs font-bold text-stone-500">{{ ($historiPembelian ?? collect())->count() }} selesai</span>
        </div>

        @forelse($historiPembelian ?? collect() as $riwayat)
            @php
                $kodeRiwayat = $formatKode($riwayat->nomor_antrean ?? null);
                $waktuSelesai = optional($riwayat->updated_at ?? $riwayat->created_at)
                    ->setTimezone('Asia/Jakarta')
                    ->locale('id')
                    ->translatedFormat('l, d M Y • H:i');
            @endphp
            <div class="bg-white rounded-2xl border border-stone-200 px-4 py-3.5 flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-extrabold text-stone-900">{{ $kodeRiwayat }}</p>
                    <p class="text-xs text-stone-400">Selesai • {{ $waktuSelesai }} WIB</p>
                </div>
                <p class="text-sm font-extrabold text-stone-900">
                    Rp {{ number_format((int) $riwayat->total_harga, 0, ',', '.') }}
                </p>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-stone-200 p-5 text-center text-xs text-stone-400">
                Belum ada riwayat selesai untuk akun/sesi ini.
            </div>
        @endforelse
    </div>
</div>
@endsection