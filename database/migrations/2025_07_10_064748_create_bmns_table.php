<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('bmns', function (Blueprint $table) {
        $table->id();
        $table->string('kode_barang', 20)->unique();
        $table->string('nama_barang', 100);
        $table->enum('jenis_bmn', ['TANAH', 'ALAT', 'KENDARAAN', 'BANGUNAN', 'PERALATAN']);
        $table->string('merk', 50)->nullable();
        $table->string('tipe', 50)->nullable();
        $table->integer('tahun_perolehan');
        $table->decimal('nilai_perolehan', 15, 2);
        $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat']);
        $table->enum('status_penggunaan', ['Digunakan', 'Tidak Digunakan', 'Dalam Perbaikan']);
        $table->string('lokasi', 100);
        $table->string('penanggung_jawab', 100);
        $table->text('keterangan')->nullable();
        $table->string('foto')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });

    }

    public function down(): void
    {
        Schema::dropIfExists('bmns');
    }
};