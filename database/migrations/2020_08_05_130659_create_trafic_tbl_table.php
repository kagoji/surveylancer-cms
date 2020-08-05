<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTraficTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trafic_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('publisher_id');
            $table->string('click_id');
            $table->string('publisher_campaign_id');
            $table->string('publisher_msisdn');
            $table->string('click_date');
            $table->string('click_status')->default(0);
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
        Schema::dropIfExists('trafic_tbl');
    }
}
