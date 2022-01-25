<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOfficeRequestProcessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('office_request_processes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('cpv_request_id')->nullable();
            $table->boolean('status')->comment('0 complete 1 processing 2 incomplete')->default(1);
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
        Schema::dropIfExists('office_request_processes');
    }
}
