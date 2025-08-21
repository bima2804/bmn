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
    Schema::table('pemakaians', function (Blueprint $table) {
        if (!Schema::hasColumn('pemakaians', 'status')) {
            $table->string('status')->default('pending')->after('tanggal_kembali');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemakaians', function (Blueprint $table) {
            //
        });
    }
};
