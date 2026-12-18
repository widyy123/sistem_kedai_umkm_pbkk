<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AntreanController extends Controller
{
    public function index(): View
    {
        $antrean = Pesanan::query()
            ->with(['detailPesanans.menu', 'user'])
            ->whereIn('status', ['Menunggu', 'Diproses', 'Siap'])
            ->orderBy('created_at')
            ->get();

        $pesanans = Pesanan::query()
            ->with(['detailPesanans.menu', 'user'])
            ->latest()
            ->get();

        $ringkasan = [
            'menunggu' => $pesanans->where('status', 'Menunggu')->count(),
            'diproses' => $pesanans->where('status', 'Diproses')->count(),
            'siap' => $pesanans->where('status', 'Siap')->count(),
            'selesai' => $pesanans->where('status', 'Selesai')->count(),
        ];

        return view('admin.antrean', compact('antrean', 'pesanans', 'ringkasan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu,Diproses,Siap,Selesai,Dibatalkan'],
            'status_pembayaran' => ['nullable', 'in:Belum Bayar,Lunas'],
            'konfirmasi_bayar' => ['nullable', 'boolean'],
        ]);

        $payload = ['status' => $validated['status']];

        if (Schema::hasColumn('pesanans', 'status_pembayaran')) {
            if (($validated['status_pembayaran'] ?? null) === 'Lunas'
                || $request->boolean('konfirmasi_bayar')
                || in_array($validated['status'], ['Diproses', 'Siap', 'Selesai'], true)
            ) {
                $payload['status_pembayaran'] = 'Lunas';
            } elseif (isset($validated['status_pembayaran'])) {
                $payload['status_pembayaran'] = $validated['status_pembayaran'];
            }
        }

        $pesanan->update($payload);

        return back()->with('success', "Status {$pesanan->nomor_antrean} diperbarui ke {$validated['status']}.");
    }

    public function konfirmasiBayar(Pesanan $pesanan): RedirectResponse
    {
        $payload = ['status' => 'Selesai'];

        if (Schema::hasColumn('pesanans', 'status_pembayaran')) {
            $payload['status_pembayaran'] = 'Lunas';
        }

        $pesanan->update($payload);

        return back()->with('success', "Pembayaran {$pesanan->nomor_antrean} lunas dan selesai.");
    }

    public function laporanSelesai(): View
    {
        $orders = Pesanan::query()
            ->with(['detailPesanans.menu', 'user'])
            ->where('status', 'Selesai')
            ->latest()
            ->get();

        return view('admin.reports.completed', compact('orders'));
    }
}