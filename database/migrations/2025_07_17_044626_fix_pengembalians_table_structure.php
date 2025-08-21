<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            // Perbaikan typo jika kolom 'ketenangan' ada
            if (Schema::hasColumn('pengembalians', 'ketenangan')) {
                $table->renameColumn('ketenangan', 'keterangan');
            }
            
            // Ubah tipe data status jika kolom sudah ada
            if (Schema::hasColumn('pengembalians', 'status')) {
                $table->enum('status', ['diajukan', 'disetujui', 'ditolak'])
                     ->default('diajukan')
                     ->change();
            } else {
                $table->enum('status', ['diajukan', 'disetujui', 'ditolak'])
                     ->default('diajukan');
            }
        });
    }

    public function down()
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            // Tidak perlu melakukan apa-apa di down untuk perubahan ini
        });
    }
};