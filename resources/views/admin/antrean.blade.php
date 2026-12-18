@extends('layouts.app')
@section('title', 'Kasir — KedaiKita')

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

    $tz = 'Asia/Jakarta';
    $nowWib = now($tz);

    $aktifList = $pesanans->whereIn('status', ['Menunggu', 'Diproses', 'Siap'])->values();
    $historiList = $pesanans->where('status', 'Selesai')->values();
    $totalOmzetSemua = $pesanans->sum('total_harga');
    $totalHistoriAwal = $historiList->sum('total_harga');

    $defaultMulai = $nowWib->copy()->startOfMonth()->toDateString();
    $defaultSampai = $nowWib->copy()->startOfMonth()->addDays(9)->toDateString();
@endphp

<div class="max-w-5xl mx-auto space-y-6">
    {{-- Header layar kasir --}}
    <div class="rounded-3xl bg-gradient-to-r from-coffee-dark via-coffee to-stone-800 text-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm no-print">
        <div>
            <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-amber-300/90 mb-1">Panel Kasir</span>
            <h1 class="text-2xl font-extrabold tracking-tight">Kasir KedaiKita</h1>
            <p class="text-sm text-stone-200 mt-0.5 tabular-nums">
                {{ $aktifList->count() }} aktif • {{ $historiList->count() }} selesai • Total Rp {{ number_format($totalOmzetSemua, 0, ',', '.') }}
            </p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button"
                    id="btnCetakLaporan"
                    class="px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-stone-950 text-sm font-extrabold shadow-xs transition cursor-pointer">
                Cetak Laporan
            </button>
            <a href="{{ route('admin.menus.index') }}"
               class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-sm font-semibold transition">
                Menu
            </a>
        </div>
    </div>

    {{-- 1. ANTREAN AKTIF (layar saja) --}}
    <section class="space-y-3 no-print">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-700">Antrean Aktif</h2>
            <span class="text-xs font-semibold text-stone-600 bg-white border border-stone-200 px-2.5 py-0.5 rounded-full tabular-nums">
                {{ $aktifList->count() }} pesanan
            </span>
        </div>

        <div class="space-y-2.5">
            @forelse($aktifList as $pesanan)
                @php
                    $kode = $formatKode($pesanan->nomor_antrean ?? null);
                    $statusTampil = $pesanan->status === 'Siap' ? 'Diproses' : $pesanan->status;
                    $namaPelanggan = $pesanan->nama_pelanggan ?? ($pesanan->user->name ?? 'Pelanggan');
                    $waktuMasuk = optional($pesanan->created_at)
                        ->setTimezone($tz)
                        ->locale('id')
                        ->translatedFormat('l, d M Y • H:i');
                    $badge = $statusTampil === 'Menunggu'
                        ? 'bg-amber-100 text-amber-900'
                        : 'bg-blue-100 text-blue-900';
                    $accentBorder = $statusTampil === 'Menunggu'
                        ? 'border-l-4 border-l-amber-400'
                        : 'border-l-4 border-l-blue-500';
                @endphp

                <div class="bg-white rounded-2xl border border-stone-200 {{ $accentBorder }} px-5 py-4 flex flex-col md:flex-row md:items-center justify-between gap-3.5 shadow-2xs transition hover:border-stone-300">
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-extrabold text-stone-900 tabular-nums">{{ $kode }}</span>
                            <span class="text-sm font-bold text-stone-800">{{ $namaPelanggan }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold {{ $badge }}">{{ $statusTampil }}</span>
                        </div>
                        <p class="text-xs text-stone-400">Masuk • {{ $waktuMasuk }} WIB</p>
                        <p class="text-xs font-medium text-stone-700">
                            <span class="font-bold text-stone-900 tabular-nums">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                            <span class="text-stone-400 mx-1">•</span>
                            @foreach($pesanan->detailPesanans as $detail)
                                {{ $detail->menu->nama_menu ?? 'Menu' }} ×{{ $detail->jumlah }}{{ !$loop->last ? ', ' : '' }}
                            @endforeach
                        </p>
                    </div>

                    @if($pesanan->status === 'Menunggu')
                        <form action="{{ route('admin.antrean.status', $pesanan) }}" method="POST" class="shrink-0">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="Diproses">
                            <input type="hidden" name="status_pembayaran" value="Lunas">
                            <button type="submit" class="w-full md:w-auto px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-stone-950 text-xs font-extrabold transition cursor-pointer">
                                Terima & Masak
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.antrean.status', $pesanan) }}" method="POST" class="shrink-0">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="Selesai">
                            <input type="hidden" name="status_pembayaran" value="Lunas">
                            <button type="submit" class="w-full md:w-auto px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold transition cursor-pointer">
                                Selesai
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-stone-200 p-7 text-center text-sm text-stone-400">
                    Tidak ada antrean aktif saat ini.
                </div>
            @endforelse
        </div>
    </section>

    {{-- 2. HISTORI PEMESANAN (layar) --}}
    <section class="space-y-3 pt-2 no-print">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-stone-700">Histori Pemesanan</h2>
                <span id="historiCountLabel" class="text-xs font-semibold text-stone-600 bg-white border border-stone-200 px-2.5 py-0.5 rounded-full tabular-nums">
                    {{ $historiList->count() }} selesai
                </span>
            </div>
            <input type="text"
                   id="cariHistoriAdmin"
                   placeholder="Cari kode / nama"
                   class="w-full sm:w-64 rounded-xl border border-stone-300 bg-white px-3.5 py-2 text-sm text-stone-900 placeholder:text-stone-400 transition focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 p-3.5 space-y-2.5 shadow-2xs">
            <div class="flex flex-wrap items-center gap-2">
                @foreach([
                    'all' => 'Semua',
                    'today' => 'Hari Ini',
                    'range' => 'Rentang Tanggal',
                ] as $mode => $label)
                    <button type="button"
                            data-periode-mode="{{ $mode }}"
                            class="periode-btn px-3.5 py-1.5 rounded-full text-xs font-bold border transition cursor-pointer {{ $mode === 'all' ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-600 border-stone-200 hover:border-stone-300' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div id="rangePickerBox" class="hidden flex-wrap items-center gap-3 pt-2 border-t border-stone-100">
                <label class="flex items-center gap-2 text-xs font-semibold text-stone-600">
                    <span>Mulai</span>
                    <input type="date"
                           id="tglMulai"
                           value="{{ $defaultMulai }}"
                           class="rounded-xl border border-stone-300 bg-white px-3 py-1.5 text-xs font-medium text-stone-800 focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                </label>
                <label class="flex items-center gap-2 text-xs font-semibold text-stone-600">
                    <span>Sampai</span>
                    <input type="date"
                           id="tglSelesai"
                           value="{{ $defaultSampai }}"
                           class="rounded-xl border border-stone-300 bg-white px-3 py-1.5 text-xs font-medium text-stone-800 focus:outline-none focus:border-coffee focus:ring-2 focus:ring-coffee/15">
                </label>
            </div>
        </div>

        <div id="historiListContainer" class="space-y-2.5">
            @forelse($historiList as $pesanan)
                @php
                    $kode = $formatKode($pesanan->nomor_antrean ?? null);
                    $namaPelanggan = $pesanan->nama_pelanggan ?? ($pesanan->user->name ?? 'Pelanggan');
                    $dtWib = optional($pesanan->updated_at ?? $pesanan->created_at)->setTimezone($tz);
                    $waktuSelesai = $dtWib?->locale('id')->translatedFormat('l, d M Y • H:i');
                    $tglIso = $dtWib?->format('Y-m-d') ?? '';
                    $hargaAngka = (int) $pesanan->total_harga;
                    $itemsText = $pesanan->detailPesanans
                        ->map(fn ($d) => ($d->menu->nama_menu ?? 'Menu') . ' ×' . $d->jumlah)
                        ->implode(', ');
                @endphp

                <div class="histori-pesanan-card bg-white rounded-2xl border border-stone-200 px-5 py-4 flex flex-col md:flex-row md:items-center justify-between gap-3 transition hover:border-stone-300"
                     data-search="{{ strtolower($kode . ' ' . $namaPelanggan) }}"
                     data-date="{{ $tglIso }}"
                     data-total="{{ $hargaAngka }}">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-extrabold text-stone-900 tabular-nums">{{ $kode }}</span>
                            <span class="text-sm font-bold text-stone-800">{{ $namaPelanggan }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-900">Selesai</span>
                        </div>
                        <p class="text-xs text-stone-400">Selesai • {{ $waktuSelesai }} WIB</p>
                        <p class="text-xs font-medium text-stone-700">
                            <span class="font-bold text-stone-900 tabular-nums">Rp {{ number_format($hargaAngka, 0, ',', '.') }}</span>
                            <span class="text-stone-400 mx-1">•</span>
                            {{ $itemsText }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-stone-200 p-7 text-center text-sm text-stone-400">
                    Belum ada histori pemesanan.
                </div>
            @endforelse
        </div>

        <div id="historiEmptyFiltered" class="hidden bg-white rounded-2xl border border-stone-200 p-7 text-center text-sm text-stone-400">
            Tidak ada histori yang cocok dengan filter yang dipilih.
        </div>

        <div class="bg-cream/40 rounded-2xl border border-stone-200 px-5 py-4 flex items-center justify-between gap-4">
            <div>
                <p id="historiFooterLabel" class="text-xs font-semibold text-stone-600">Total Periode (Semua Data)</p>
                <p id="historiFooterCount" class="text-xs text-stone-500 tabular-nums">{{ $historiList->count() }} transaksi selesai</p>
            </div>
            <p id="historiFooterTotal" class="text-lg font-extrabold text-stone-900 tabular-nums">
                Rp {{ number_format($totalHistoriAwal, 0, ',', '.') }}
            </p>
        </div>
    </section>

    {{-- 3. FORMAT CETAK LAPORAN (muncul saat print saja) --}}
    <section class="print-only hidden text-black">
        <div class="flex items-start justify-between border-b-2 border-black pb-2.5 mb-3">
            <div>
                <h1 class="text-lg font-bold tracking-tight">KEDAIKITA</h1>
                <p class="text-xs font-semibold">Laporan Rekap Penjualan Kasir</p>
                <p id="printPeriodeLabel" class="text-[11px] text-neutral-700 mt-0.5">Periode: Semua Data</p>
            </div>
            <div class="text-right text-[11px] text-neutral-700">
                <p>Dicetak: {{ $nowWib->locale('id')->translatedFormat('d M Y, H:i') }} WIB</p>
                <p id="printCountLabel">Jumlah: {{ $historiList->count() }} transaksi</p>
            </div>
        </div>

        <table class="w-full border-collapse text-[11px]">
            <thead>
                <tr class="border-b border-black text-left">
                    <th class="py-1.5 pr-2 w-8">No</th>
                    <th class="py-1.5 pr-2 w-20">Kode</th>
                    <th class="py-1.5 pr-2 w-32">Pelanggan</th>
                    <th class="py-1.5 pr-2">Pesanan</th>
                    <th class="py-1.5 pr-2 w-28">Waktu</th>
                    <th class="py-1.5 text-right w-24">Nominal</th>
                </tr>
            </thead>
            <tbody id="printTableBody">
                @foreach($historiList as $pesanan)
                    @php
                        $kode = $formatKode($pesanan->nomor_antrean ?? null);
                        $namaPelanggan = $pesanan->nama_pelanggan ?? ($pesanan->user->name ?? 'Pelanggan');
                        $dtWib = optional($pesanan->updated_at ?? $pesanan->created_at)->setTimezone($tz);
                        $tglIso = $dtWib?->format('Y-m-d') ?? '';
                        $jamSingkat = $dtWib?->format('d/m/Y H:i') ?? '-';
                        $hargaAngka = (int) $pesanan->total_harga;
                        $itemsText = $pesanan->detailPesanans
                            ->map(fn ($d) => ($d->menu->nama_menu ?? 'Menu') . ' ×' . $d->jumlah)
                            ->implode(', ');
                    @endphp
                    <tr class="print-row border-b border-neutral-300 align-top"
                        data-search="{{ strtolower($kode . ' ' . $namaPelanggan) }}"
                        data-date="{{ $tglIso }}"
                        data-total="{{ $hargaAngka }}">
                        <td class="py-1.5 pr-2 print-no"></td>
                        <td class="py-1.5 pr-2 font-semibold">{{ $kode }}</td>
                        <td class="py-1.5 pr-2">{{ $namaPelanggan }}</td>
                        <td class="py-1.5 pr-2">{{ $itemsText }}</td>
                        <td class="py-1.5 pr-2 whitespace-nowrap">{{ $jamSingkat }}</td>
                        <td class="py-1.5 text-right whitespace-nowrap">Rp {{ number_format($hargaAngka, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-black font-bold">
                    <td colspan="5" class="py-2 text-right pr-3">Total Omzet</td>
                    <td id="printTotalOmzet" class="py-2 text-right whitespace-nowrap">
                        Rp {{ number_format($totalHistoriAwal, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </section>
</div>

<style>
@media print {
    @page { size: A4 portrait; margin: 12mm; }
    .no-print, nav, header, footer { display: none !important; }
    .print-only { display: block !important; }
    body { background: #fff !important; color: #000 !important; }
    tr { page-break-inside: avoid; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modeButtons = document.querySelectorAll('.periode-btn');
    const rangeBox = document.getElementById('rangePickerBox');
    const tglMulai = document.getElementById('tglMulai');
    const tglSelesai = document.getElementById('tglSelesai');
    const searchInput = document.getElementById('cariHistoriAdmin');
    const cards = document.querySelectorAll('.histori-pesanan-card');
    const printRows = document.querySelectorAll('.print-row');
    const countLabel = document.getElementById('historiCountLabel');
    const footerLabel = document.getElementById('historiFooterLabel');
    const footerCount = document.getElementById('historiFooterCount');
    const footerTotal = document.getElementById('historiFooterTotal');
    const emptyFiltered = document.getElementById('historiEmptyFiltered');
    const printPeriodeLabel = document.getElementById('printPeriodeLabel');
    const printCountLabel = document.getElementById('printCountLabel');
    const printTotalOmzet = document.getElementById('printTotalOmzet');
    const btnCetak = document.getElementById('btnCetakLaporan');

    const nowWib = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
    const pad2 = (n) => String(n).padStart(2, '0');
    const todayIso = `${nowWib.getFullYear()}-${pad2(nowWib.getMonth() + 1)}-${pad2(nowWib.getDate())}`;

    let mode = 'all';

    const formatRp = (num) => 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    const formatTglId = (iso) => {
        if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return '...';
        const [y, m, d] = iso.split('-');
        return `${Number(d)}/${m}/${y}`;
    };

    const isMatch = (el, kw, start, end) => {
        const d = el.dataset.date || '';
        const s = el.dataset.search || '';
        if (mode === 'today' && d !== todayIso) return false;
        if (mode === 'range') {
            if (start && d < start) return false;
            if (end && d > end) return false;
        }
        if (kw && !s.includes(kw)) return false;
        return true;
    };

    const applyFilter = () => {
        const kw = (searchInput?.value || '').trim().toLowerCase();
        const start = tglMulai?.value || '';
        const end = tglSelesai?.value || '';

        let visibleCount = 0;
        let totalSum = 0;

        cards.forEach((card) => {
            const show = isMatch(card, kw, start, end);
            card.classList.toggle('hidden', !show);
            if (show) {
                visibleCount++;
                totalSum += Number(card.dataset.total || 0);
            }
        });

        let rowNo = 0;
        printRows.forEach((row) => {
            const show = isMatch(row, kw, start, end);
            row.classList.toggle('hidden', !show);
            if (show) {
                rowNo++;
                const noCell = row.querySelector('.print-no');
                if (noCell) noCell.textContent = String(rowNo);
            }
        });

        if (countLabel) countLabel.textContent = `${visibleCount} selesai`;
        if (emptyFiltered) emptyFiltered.classList.toggle('hidden', visibleCount > 0 || cards.length === 0);

        let periodeText = 'Semua Data';
        if (mode === 'today') periodeText = `Hari Ini (${formatTglId(todayIso)})`;
        if (mode === 'range') periodeText = `${formatTglId(start)} – ${formatTglId(end)}`;

        if (footerLabel) footerLabel.textContent = `Total Periode (${periodeText})`;
        if (footerCount) footerCount.textContent = `${visibleCount} transaksi selesai`;
        if (footerTotal) footerTotal.textContent = formatRp(totalSum);

        if (printPeriodeLabel) printPeriodeLabel.textContent = `Periode: ${periodeText}`;
        if (printCountLabel) printCountLabel.textContent = `Jumlah: ${visibleCount} transaksi`;
        if (printTotalOmzet) printTotalOmzet.textContent = formatRp(totalSum);
    };

    modeButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            mode = btn.dataset.periodeMode || 'all';
            modeButtons.forEach((b) => {
                b.className = 'periode-btn px-3.5 py-1.5 rounded-full text-xs font-bold border transition cursor-pointer ' +
                    (b === btn
                        ? 'bg-stone-900 text-white border-stone-900'
                        : 'bg-white text-stone-600 border-stone-200 hover:border-stone-300');
            });
            rangeBox?.classList.toggle('hidden', mode !== 'range');
            rangeBox?.classList.toggle('flex', mode === 'range');
            applyFilter();
        });
    });

    tglMulai?.addEventListener('change', applyFilter);
    tglSelesai?.addEventListener('change', applyFilter);
    searchInput?.addEventListener('input', applyFilter);

    btnCetak?.addEventListener('click', () => {
        applyFilter();
        window.print();
    });

    applyFilter();
});
</script>
@endsection
