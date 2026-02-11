<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRendukDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('renduk_detail', function (Blueprint $table) {
            $table->id();
            $table->string('uuid');
            $table->unsignedInteger('renduk_id');
            $table->string('nama_data');
            $table->string('produsen_data');
            $table->string('klasifikasi_data');
            $table->string('satuan');
            $table->string('nilai_2025');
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
        Schema::dropIfExists('renduk_detail');
    }
}
