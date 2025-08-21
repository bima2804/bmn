<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('distribusis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items');
            $table->date('tanggal_distribusi');
            $table->foreignId('lokasi_tujuan_id')->constrained('lokasis');
            $table->string('penerima');
            $table->string('dokumen_ba')->nullable();
            $table->string('tanda_tangan')->nullable();
            $table->text('catatan')->nullable();
            $table->string('status')->default('diproses');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('distribusi');
    }
};