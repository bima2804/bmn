<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Cek apakah kolom sudah ada sebelum menambahkan
        if (!Schema::hasColumn('distribusis', 'tanggal_distribusi')) {
            Schema::table('distribusis', function (Blueprint $table) {
                $table->date('tanggal_distribusi')->nullable();
            });
        }
        
        // Jika kolom sudah ada, cukup ubah tipe atau propertinya
        Schema::table('distribusis', function (Blueprint $table) {
            $table->date('tanggal_distribusi')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('distribusis', function (Blueprint $table) {
            $table->dropColumn('tanggal_distribusi');
        });
    }
};