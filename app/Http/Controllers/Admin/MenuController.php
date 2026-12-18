<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::orderBy('kategori')->orderBy('nama_menu')->get();
        $peringatanStok = Menu::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->orderBy('nama_menu')
            ->get();

        return view('admin.menus.index', compact('menus', 'peringatanStok'));
    }

    public function create(): View
    {
        return view('admin.menus.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:60'],
            'harga' => ['required', 'numeric', 'min:500'],
            'stok' => ['required', 'integer', 'min:0', 'max:100000'],
            'stok_minimum' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_tersedia' => ['nullable', 'boolean'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gambar_nama' => ['nullable', 'string', 'max:150'],
        ]);

        $namaGambar = $this->resolveGambar($request, null);
        $stok = (int) $validated['stok'];

        Menu::create([
            'nama_menu' => $validated['nama_menu'],
            'kategori' => $validated['kategori'],
            'gambar' => $namaGambar,
            'harga' => $validated['harga'],
            'stok' => $stok,
            'stok_minimum' => (int) $validated['stok_minimum'],
            'is_tersedia' => $stok > 0 && $request->boolean('is_tersedia'),
        ]);

        return redirect()->route('admin.menus.index')->with('success', 'Menu & stok berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'string', 'max:60'],
            'harga' => ['required', 'numeric', 'min:500'],
            'stok' => ['required', 'integer', 'min:0', 'max:100000'],
            'stok_minimum' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_tersedia' => ['nullable', 'boolean'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gambar_nama' => ['nullable', 'string', 'max:150'],
        ]);

        $namaGambar = $this->resolveGambar($request, $menu->gambar);
        $stok = (int) $validated['stok'];

        $menu->update([
            'nama_menu' => $validated['nama_menu'],
            'kategori' => $validated['kategori'],
            'gambar' => $namaGambar,
            'harga' => $validated['harga'],
            'stok' => $stok,
            'stok_minimum' => (int) $validated['stok_minimum'],
            'is_tersedia' => $stok > 0 && $request->boolean('is_tersedia'),
        ]);

        return redirect()->route('admin.menus.index')->with('success', 'Data menu & stok berhasil diperbarui.');
    }

    public function restok(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah_restok' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        $stokBaru = $menu->stok + (int) $validated['jumlah_restok'];

        $menu->update([
            'stok' => $stokBaru,
            'is_tersedia' => $stokBaru > 0,
        ]);

        return back()->with('success', "Stok {$menu->nama_menu} berhasil ditambah menjadi {$stokBaru}.");
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        try {
            $menu->delete();
        } catch (\Throwable $e) {
            return back()->with('error', 'Menu tidak dapat dihapus karena sudah tercatat pada riwayat pesanan.');
        }

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus.');
    }

    private function resolveGambar(Request $request, ?string $gambarLama): ?string
    {
        if ($request->hasFile('gambar_file')) {
            $file = $request->file('gambar_file');
            $dirTujuan = public_path('images/menus');

            if (! is_dir($dirTujuan)) {
                mkdir($dirTujuan, 0755, true);
            }

            $namaFile = Str::slug($request->input('nama_menu', 'menu')) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dirTujuan, $namaFile);

            return $namaFile;
        }

        $namaManual = trim((string) $request->input('gambar_nama', ''));
        if ($namaManual !== '') {
            return basename($namaManual);
        }

        return $gambarLama;
    }
}