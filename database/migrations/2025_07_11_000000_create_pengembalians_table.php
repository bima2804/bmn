<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('pengembalians', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('peminjaman_id');
        $table->unsignedBigInteger('user_id');
        $table->date('tanggal');
        $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat']);
        $table->enum('status', ['diajukan', 'disetujui', 'ditolak'])->default('diajukan');
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });

    // Tambahkan foreign key secara terpisah
    Schema::table('pengembalians', function (Blueprint $table) {
        $table->foreign('peminjaman_id')
              ->references('id')
              ->on('peminjaman')
              ->onDelete('cascade');
              
        $table->foreign('user_id')
              ->references('id')
              ->on('users')
              ->onDelete('cascade');
    });
}

    public function down()
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->dropForeign(['peminjaman_id']);
            $table->dropForeign(['user_id']);
        });
        
        Schema::dropIfExists('pengembalians');
    }
};