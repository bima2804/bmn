<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('peminjaman', function (Blueprint $table) {
        $table->id(); // Ini harus bigIncrements (bigint unsigned)
        $table->foreignId('bmn_id')->constrained();
        $table->foreignId('user_id')->constrained();
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');
        $table->text('keperluan');
        $table->enum('status', ['diajukan', 'dipinjam', 'dikembalikan', 'ditolak']);
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('peminjaman');
    }
};