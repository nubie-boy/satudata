<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataStatistikTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_statistik', function (Blueprint $table) {
            $table->increments('id');
            $table->string('uuid');
            $table->unsignedInteger('jenis_data_id')->default(0);
            $table->unsignedInteger('attribute_id')->default(0);
            $table->unsignedInteger('attribute_detail_id')->default(0)->nullable();
            $table->string('input');
            $table->string('kode_input');
            $table->timestamps();

            $table->foreign('jenis_data_id')->references('id')->on('jenis_data')->onUpdate('cascade')->onDelete('cascade');
            // $table->foreign('statistik_attribute_id')->references('id')->on('statistik_attribute')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('data_statistik');
    }
}
