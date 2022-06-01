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
            $table->unsignedInteger('statistik_id')->default(0);
            $table->json('data')->nullable();
            $table->timestamps();

            $table->foreign('statistik_id')->references('id')->on('statistik')->onUpdate('cascade')->onDelete('cascade');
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
