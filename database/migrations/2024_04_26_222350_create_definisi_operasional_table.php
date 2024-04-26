<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDefinisiOperasionalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('definisi_operasional', function (Blueprint $table) {
            $table->id();
            $table->string('uuid');
            $table->unsignedInteger('jenis_data_id');
            $table->string('variabel')->nullable();
            $table->text('definisi_operasional')->nullable();
            $table->timestamps();

            $table->foreign('jenis_data_id')->references('id')->on('jenis_data')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('definisi_operasional');
    }
}
