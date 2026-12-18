<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->boolean('punya_suhu')->default(false)->after('varian_opsi');
        });

        Schema::table('pesanans', function (Blueprint $table) {
            $table->string('metode_pembayaran', 30)->default('Tunai di Kasir')->after('status');
            $table->string('status_pembayaran', 30)->default('Belum Bayar')->after('metode_pembayaran');
        });

        Schema::table('detail_pesanans', function (Blueprint $table) {
            $table->string('suhu_dipilih', 30)->nullable()->after('varian_dipilih');
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan', 100)->default('Pelanggan');
            $table->unsignedTinyInteger('rating'); // 1 - 5
            $table->text('komentar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::table('detail_pesanans', fn (Blueprint $table) => $table->dropColumn('suhu_dipilih'));
        Schema::table('pesanans', fn (Blueprint $table) => $table->dropColumn(['metode_pembayaran', 'status_pembayaran']));
        Schema::table('menus', fn (Blueprint $table) => $table->dropColumn('punya_suhu'));
    }
};