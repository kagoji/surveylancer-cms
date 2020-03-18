<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateParticipateJoinPointTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('participate_join_point_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('point_type')->nullable();
            $table->string('points')->nullable();
            $table->string('date')->nullable();
            $table->string('point_status')->default(0);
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
        Schema::dropIfExists('participate_join_point_tbl');
    }
}
