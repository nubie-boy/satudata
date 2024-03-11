<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJenisDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jenis_data', function (Blueprint $table) {
            $table->increments('id');
            $table->string('uuid');
            $table->text('jenis_data')->nullable();
            $table->unsignedInteger('bidang_urusan_id')->default(0);
            $table->unsignedInteger('skpd_id')->default(0);
            $table->integer('tahun')->default(0);
            $table->string('no_rekomendasi_statistik')->nullable(0);
            $table->text('alamat_penyelenggara')->nullable(0);
            $table->text('penanggung_jawab')->nullable(0);
            $table->text('jabatan_penanggung_jawab')->nullable(0);
            $table->text('tujuan_kegiatan')->nullable(0);
            $table->text('frekuensi_penyelenggaraan')->nullable(0);
            $table->text('frekuensi_pengumpulan_data')->nullable(0);
            $table->text('variabel_utama')->nullable(0);
            $table->text('cakupan_wilayah')->nullable(0);
            $table->text('cara_pengumpulan_data')->nullable(0);
            $table->text('petugas_pengumpulan_data')->nullable(0);
            $table->timestamps();

            $table->foreign('bidang_urusan_id')->references('id')->on('bidang_urusan')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('skpd_id')->references('id')->on('skpd')->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('jenis_data');
    }
}
