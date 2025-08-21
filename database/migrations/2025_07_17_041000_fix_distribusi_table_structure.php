<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    if (!Schema::hasTable('distribusi')) {
        Schema::create('distribusi', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_distribusi');
            // tambahkan kolom lainnya
            $table->timestamps();
        });
    }

    if (Schema::hasTable('distribusi')) {
        Schema::table('distribusi', function (Blueprint $table) {
            if (!Schema::hasColumn('distribusi', 'penerima')) {
                $table->string('penerima')->after('tanggal_distribusi');
            }
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
