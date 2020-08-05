<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePartnerTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('partner_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('partner_name');
            $table->string('owner_name')->nullable();
            $table->string('partner_mobile')->nullable();
            $table->string('partner_email');
            $table->string('partner_tin')->nullable()->default(0);
            $table->string('partner_trade_lisence')->nullable()->default(0);
            $table->string('partner_total_campaign')->nullable()->default(0);
            $table->string('partner_logo')->nullable();
            $table->string('partner_status')->default(0);
            $table->string('partner_created_by')->nullable();
            $table->string('partner_updated_by')->nullable();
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
        Schema::dropIfExists('partner_tbl');
    }
}
