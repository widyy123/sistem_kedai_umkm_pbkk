<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->string('gambar')->nullable()->after('kategori');
            $table->json('varian_opsi')->nullable()->after('gambar');
        });

        Schema::table('detail_pesanans', function (Blueprint $table) {
            $table->string('varian_dipilih')->nullable()->after('jumlah');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['gambar', 'varian_opsi']);
        });

        Schema::table('detail_pesanans', function (Blueprint $table) {
            $table->dropColumn('varian_dipilih');
        });
    }
};