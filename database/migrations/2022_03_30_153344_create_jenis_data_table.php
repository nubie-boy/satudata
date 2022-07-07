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
            $table->unsignedInteger('skpd_id')->default(0);
            $table->integer('tahun')->default(0);
            $table->timestamps();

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
