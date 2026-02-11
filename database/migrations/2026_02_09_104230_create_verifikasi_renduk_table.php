<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVerifikasiRendukTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('verifikasi_renduk', function (Blueprint $table) {
            $table->id();
            $table->integer('renduk_id');
            $table->string('verifikator');
            $table->enum('status_verifikasi', ['Belum Verifikasi', 'Sudah Verifikasi', 'Perlu Perbaikan'])->default('Belum Verifikasi');
            $table->longText('keterangan')->nullable();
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
        Schema::dropIfExists('verifikasi_renduk');
    }
}
