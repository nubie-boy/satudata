<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJadwalRilisStatistikTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jadwal_rilis_statistik', function (Blueprint $table) {
            $table->id();
            $table->string('uuid');
            $table->text('kegiatan_statistik_sektoral');
            $table->text('nama_skpd');
            $table->string('frekuensi_penyelenggaraan');
            $table->string('no_rekomendasi_statistik');
            $table->date('tanggal_rilis');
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
        Schema::dropIfExists('jadwal_rilis_statistik');
    }
}
