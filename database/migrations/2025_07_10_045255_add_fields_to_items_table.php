<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan field baru ke tabel items.
     */
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('kode_barang')->nullable();
            $table->string('nama_barang')->nullable();
            $table->string('tipe')->nullable();
            $table->year('tahun_perolehan')->nullable();
            $table->integer('harga_per_unit')->nullable();
            $table->integer('jumlah')->nullable();
            $table->string('satuan')->nullable();
            $table->string('kondisi')->nullable();
            $table->unsignedBigInteger('lokasi_id')->nullable();

            // Tambahkan foreign key ke tabel lokasis
            $table->foreign('lokasi_id')->references('id')->on('lokasis')->onDelete('cascade');
        });
    }

    /**
     * Menghapus field yang telah ditambahkan di atas, termasuk foreign key-nya.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // Hapus foreign key constraint terlebih dahulu
            $table->dropForeign(['lokasi_id']);

            // Hapus kolom yang ditambahkan
            $table->dropColumn([
                'kode_barang',
                'nama_barang',
                'tipe',
                'tahun_perolehan',
                'harga_per_unit',
                'jumlah',
                'satuan',
                'kondisi',
                'lokasi_id'
            ]);
        });
    }
};
