<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTraficDetailsTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trafic_details_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('summery_date');
            $table->string('partner_id');
            $table->string('partner_campaign_id');
            $table->string('total_visitor');
            $table->string('total_sign_up');
            $table->string('trafic_details_status')->default(0);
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
        Schema::dropIfExists('trafic_details_tbl');
    }
}
