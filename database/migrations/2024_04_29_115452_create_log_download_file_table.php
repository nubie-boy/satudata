<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogDownloadFileTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_download_file', function (Blueprint $table) {
            $table->id();
            $table->string('uuid');
            $table->unsignedInteger('jenis_data_id');
            $table->string('email');
            $table->string('jenis_file');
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
        Schema::dropIfExists('log_download_file');
    }
}
