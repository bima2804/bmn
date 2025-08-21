<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTandaTanganToDistribusisTable extends Migration
{
    public function up()
{
    Schema::table('distribusis', function (Blueprint $table) {
        // Tambahkan pengecekan kolom
        if (!Schema::hasColumn('distribusis', 'tanda_tangan')) {
            $table->string('tanda_tangan')->nullable()->after('dokumen_ba');
        }
    });
}

public function down()
{
    Schema::table('distribusis', function (Blueprint $table) {
        $table->dropColumn('tanda_tangan');
    });
}
}
