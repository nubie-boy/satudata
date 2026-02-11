<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRendukTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('renduk', function (Blueprint $table) {
            $table->id();
            $table->string('uuid');
            $table->unsignedInteger('skpd_id');
            $table->integer('status_pengajuan')->default(0);
            $table->integer('status_publish')->default(0);
            $table->enum('status_verifikasi', ['produsen data', 'walidata pendukung', 'walidata', 'bps'])->default('produsen data');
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
        Schema::dropIfExists('renduk');
    }
}
