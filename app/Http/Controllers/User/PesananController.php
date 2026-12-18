<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use RuntimeException;

class PesananController extends Controller
{
    public function indexMenu(): View
    {
        $menus = Menu::query()
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        $jumlahAntreanAktif = Pesanan::query()
            ->whereIn('status', ['Menunggu', 'Diproses', 'Siap'])
            ->count();

        return view('user.menu', compact('menus', 'jumlahAntreanAktif'));
    }

    public function store(Request $request): RedirectResponse
    {
        $normalizedItems = $this->normalizeItems($request->input('items', []));
        $request->merge(['items' => $normalizedItems]);

        $validated = $request->validate([
            'nama_pelanggan' => ['nullable', 'string', 'max:120'],
            'metode_pembayaran' => ['required', 'in:Tunai di Kasir,QRIS'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'exists:menus,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:50'],
        ], [
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in' => 'Metode pembayaran tidak valid.',
            'items.required' => 'Pilih minimal 1 porsi menu sebelum membuat pesanan.',
            'items.min' => 'Pilih minimal 1 porsi menu sebelum membuat pesanan.',
            'items.*.menu_id.exists' => 'Salah satu menu yang dipilih tidak ditemukan.',
            'items.*.jumlah.min' => 'Jumlah porsi minimal 1.',
            'items.*.jumlah.max' => 'Jumlah porsi maksimal 50 per item.',
        ]);

        try {
            $pesanan = DB::transaction(function () use ($validated, $request): Pesanan {
                $totalHarga = 0.0;
                $detailRows = [];

                foreach ($validated['items'] as $item) {
                    /** @var Menu $menu */
                    $menu = Menu::query()->lockForUpdate()->findOrFail($item['menu_id']);
                    $jumlah = (int) $item['jumlah'];

                    if ($menu->stok <= 0 || ! $menu->is_tersedia) {
                        throw new RuntimeException(
                            "Stok {$menu->nama_menu} sudah habis."
                        );
                    }

                    if ($menu->stok < $jumlah) {
                        throw new RuntimeException(
                            "Stok untuk {$menu->nama_menu} tidak mencukupi (sisa stok: {$menu->stok})."
                        );
                    }

                    $hargaSatuan = (float) $menu->harga;
                    $subtotal = $hargaSatuan * $jumlah;
                    $totalHarga += $subtotal;

                    $sisaStok = max(0, (int) $menu->stok - $jumlah);
                    $menu->update([
                        'stok' => $sisaStok,
                        'is_tersedia' => $sisaStok > 0,
                    ]);

                    $detailRows[] = [
                        'menu_id' => $menu->id,
                        'jumlah' => $jumlah,
                        'harga_satuan' => $hargaSatuan,
                        'subtotal_harga' => $subtotal,
                    ];
                }

                $nomorTerbesar = Pesanan::query()
                    ->lockForUpdate()
                    ->pluck('nomor_antrean')
                    ->map(function (?string $val): int {
                        if (preg_match('/(\d+)$/', (string) $val, $m)) {
                            return (int) $m[1];
                        }

                        return 0;
                    })
                    ->max() ?? 0;

                $nomorAntrean = 'KD-' . str_pad((string) ($nomorTerbesar + 1), 3, '0', STR_PAD_LEFT);

                $namaPelanggan = trim((string) ($validated['nama_pelanggan'] ?? ''));
                if ($namaPelanggan === '') {
                    $namaPelanggan = Auth::user()->name ?? 'Pelanggan KedaiKita';
                }

                $payloadPesanan = [
                    'user_id' => Auth::id(),
                    'nomor_antrean' => $nomorAntrean,
                    'total_harga' => $totalHarga,
                    'status' => 'Menunggu',
                ];

                if (Schema::hasColumn('pesanans', 'nama_pelanggan')) {
                    $payloadPesanan['nama_pelanggan'] = $namaPelanggan;
                }
                if (Schema::hasColumn('pesanans', 'metode_pembayaran')) {
                    $payloadPesanan['metode_pembayaran'] = $validated['metode_pembayaran'];
                }
                if (Schema::hasColumn('pesanans', 'status_pembayaran')) {
                    $payloadPesanan['status_pembayaran'] = 'Belum Bayar';
                }

                /** @var Pesanan $order */
                $order = Pesanan::query()->create($payloadPesanan);

                foreach ($detailRows as $row) {
                    $payloadDetail = [
                        'pesanan_id' => $order->id,
                        'menu_id' => $row['menu_id'],
                        'jumlah' => $row['jumlah'],
                        'subtotal_harga' => $row['subtotal_harga'],
                    ];

                    if (Schema::hasColumn('detail_pesanans', 'harga_satuan')) {
                        $payloadDetail['harga_satuan'] = $row['harga_satuan'];
                    }

                    DetailPesanan::query()->create($payloadDetail);
                }

                $idsDiSesi = collect($request->session()->get('pesanan_ids', []))
                    ->push($order->id)
                    ->unique()
                    ->values()
                    ->all();
                $request->session()->put('pesanan_ids', $idsDiSesi);

                return $order;
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('user.antrean.status')
            ->with(
                'success',
                'Pesanan ' . $pesanan->nomor_antrean . ' berhasil dibuat! Pantau status antreanmu di bawah ini.'
            );
    }

    public function statusAntrean(Request $request): View
    {
        $sessionIds = collect($request->session()->get('pesanan_ids', []))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $semuaPesananSaya = Pesanan::query()
            ->with(['detailPesanans.menu'])
            ->when(Auth::check(), function ($query) {
                $query->where('user_id', Auth::id());
            }, function ($query) use ($sessionIds) {
                if (! empty($sessionIds)) {
                    $query->whereIn('id', $sessionIds)->whereNull('user_id');
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->latest()
            ->get();

        $pesananSaya = $semuaPesananSaya->whereIn('status', ['Menunggu', 'Diproses', 'Siap'])->values();
        $historiPembelian = $semuaPesananSaya->where('status', 'Selesai')->values();

        $antreanAktifIds = Pesanan::query()
            ->whereIn('status', ['Menunggu', 'Diproses', 'Siap'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->pluck('id')
            ->values();

        $posisiAntrean = $antreanAktifIds
            ->flip()
            ->map(fn (int $index): int => $index + 1);

        $jumlahAntreanAktif = $antreanAktifIds->count();

        return view('user.antrean', compact(
            'pesananSaya',
            'historiPembelian',
            'posisiAntrean',
            'jumlahAntreanAktif'
        ));
    }

    /**
     * @param  mixed  $rawItems
     * @return array<int, array{menu_id: int, jumlah: int}>
     */
    private function normalizeItems(mixed $rawItems): array
    {
        if (! is_array($rawItems)) {
            return [];
        }

        $normalizedItems = [];

        foreach ($rawItems as $key => $val) {
            $rawId = is_array($val) ? ($val['menu_id'] ?? $key) : $key;
            $qty = is_array($val)
                ? (int) ($val['jumlah'] ?? $val['qty'] ?? 0)
                : (int) $val;

            if (is_numeric($rawId) && $qty > 0) {
                $normalizedItems[] = [
                    'menu_id' => (int) $rawId,
                    'jumlah' => $qty,
                ];
            }
        }

        return $normalizedItems;
    }
}