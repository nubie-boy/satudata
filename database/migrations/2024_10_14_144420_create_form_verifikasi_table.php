<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFormVerifikasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('form_verifikasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jenis_data_id');
            $table->string('verifikator');
            // $table->text('judul_pertanyaan_1');
            // $table->text('judul_pertanyaan_2');
            // $table->text('judul_pertanyaan_3');
            // $table->text('judul_pertanyaan_4');
            // $table->text('judul_pertanyaan_5');
            // $table->text('judul_pertanyaan_6');
            // $table->text('pertanyaan_1');
            // $table->text('pertanyaan_2');
            // $table->text('pertanyaan_3');
            // $table->text('pertanyaan_4');
            // $table->text('pertanyaan_5');
            // $table->text('pertanyaan_6');
            $table->string('jawaban_1');
            $table->string('jawaban_2');
            $table->string('jawaban_3');
            $table->string('jawaban_4');
            $table->string('jawaban_5');
            $table->string('jawaban_6');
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
        Schema::dropIfExists('form_verifikasi');
    }
}
