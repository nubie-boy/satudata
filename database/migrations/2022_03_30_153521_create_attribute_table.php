<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttributeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('attribute', function (Blueprint $table) {
            $table->increments('id');
            $table->string('uuid');
            $table->unsignedInteger('jenis_data_id')->default(0);
            $table->text('nama_attribute')->nullable();
            $table->string('tipe_data')->nullable();
            // $table->string('rowspan')->nullable();
            // $table->string('colspan')->nullable();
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
        Schema::dropIfExists('statistik_attribute');
    }
}
