<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateOfficeRequestProcessInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('office_request_process_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('cpv_request_id')->nullable();
            $table->bigInteger('cpv_suveyer_id')->nullable();
            $table->boolean('process_status')->comment('0 pending 1 accepted 2 reject 3 expired')->default(0);
            $table->bigInteger('request_processes_id')->nullable();
            $table->softDeletes();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('office_request_process_infos');
    }
}
