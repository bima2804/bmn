<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPenerimaToDistribusisTable extends Migration
{
    public function up()
{
    Schema::table('distribusis', function (Blueprint $table) {
        // Tambahkan pengecekan apakah kolom sudah ada
        if (!Schema::hasColumn('distribusis', 'penerima')) {
            $table->string('penerima')->after('tanggal_distribusi');
        }
    });
}

public function down()
{
    Schema::table('distribusis', function (Blueprint $table) {
        $table->dropColumn('penerima');
    });
}
}
