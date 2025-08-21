<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePenghapusansTable extends Migration
{
    public function up()
    {
        Schema::create('penghapusans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sk')->unique();
            $table->date('tanggal');
            $table->unsignedBigInteger('item_id');
            $table->text('alasan');
            $table->timestamps();

            $table->foreign('item_id')
                  ->references('id')->on('items')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('penghapusans');
    }
}
