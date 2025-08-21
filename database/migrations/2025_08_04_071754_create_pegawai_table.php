<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 18)->unique(); // NIP dengan panjang 18 karakter dan unik
            $table->string('nama', 100); // Nama lengkap
            $table->string('jabatan', 100); // Jabatan pegawai
            $table->string('unit_kerja', 100); // Unit kerja
            $table->timestamps(); // created_at dan updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('pegawai');
    }
};