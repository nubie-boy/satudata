<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEwalidataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ewalidata', function (Blueprint $table) {
            $table->id();
            $table->string('kodeindikator');
            $table->text('uraian_indikator');
            $table->string('satuan');
            $table->string('kodebidang');
            $table->text('uraibidang');
            $table->string('data_2020')->nullable();
            $table->string('data_2021')->nullable();
            $table->string('data_2022')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ewalidata');
    }
}
