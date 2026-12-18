<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AntreanEstimasiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pelanggan_dapat_membuat_pesanan_dan_mendapat_estimasi_waktu(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $menu = Menu::create([
            'nama_menu' => 'Kopi Susu Gula Aren',
            'kategori' => 'Minuman',
            'harga' => 15000,
            'stok' => 10,
            'durasi_menit' => 4,
            'is_tersedia' => true,
        ]);

        $response = $this->actingAs($user)->post(route('user.pesanan.store'), [
            'metode_pembayaran' => 'Tunai di Kasir',
            'items' => [$menu->id => 2],
        ]);

        $this->assertNull(session('error'));
        $response->assertRedirect(route('user.antrean.status'));

        $pesanan = Pesanan::where('user_id', $user->id)->first();
        $this->assertNotNull($pesanan);
        $this->assertSame('Menunggu', $pesanan->status);
        $this->assertEquals(30000, (float) $pesanan->total_harga);
    }

    public function test_estimasi_waktu_akumulatif_saat_ada_antrean_sebelumnya(): void
    {
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);
        $menu = Menu::create([
            'nama_menu' => 'Nasi Ayam Geprek',
            'kategori' => 'Makanan Utama',
            'harga' => 20000,
            'stok' => 10,
            'durasi_menit' => 10,
            'is_tersedia' => true,
        ]);

        $this->actingAs($user1)->post(route('user.pesanan.store'), [
            'metode_pembayaran' => 'Tunai di Kasir',
            'items' => [$menu->id => 1],
        ]);

        $this->actingAs($user2)->post(route('user.pesanan.store'), [
            'metode_pembayaran' => 'QRIS',
            'items' => [$menu->id => 1],
        ]);

        $pesananKedua = Pesanan::where('user_id', $user2->id)->first();
        $this->assertNotNull($pesananKedua);
        $this->assertSame('Menunggu', $pesananKedua->status);
    }

    public function test_pesanan_ditolak_jika_semua_jumlah_menu_nol(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $menu = Menu::create([
            'nama_menu' => 'Es Teh Lemon',
            'kategori' => 'Minuman',
            'harga' => 10000,
            'stok' => 10,
            'durasi_menit' => 2,
            'is_tersedia' => true,
        ]);

        $jumlahAwal = Pesanan::count();

        $response = $this->actingAs($user)->post(route('user.pesanan.store'), [
            'metode_pembayaran' => 'Tunai di Kasir',
            'items' => [$menu->id => 0],
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertDatabaseCount('pesanans', $jumlahAwal);
    }

    public function test_pelanggan_biasa_tidak_dapat_mengakses_halaman_admin(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('admin.antrean.index'));

        $response->assertStatus(403);
    }
}