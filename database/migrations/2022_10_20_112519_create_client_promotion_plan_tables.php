<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClientPromotionPlanTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('client_promotion_plan_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('plan_client_user_id');
            $table->bigInteger('plan_campaign_id');
            $table->string('plan_campaign_name');
            $table->enum('plan_type',['broadcast','purchase_opinion']);
            $table->integer('plan_target_user');
            $table->enum('plan_channel',['sms','email','both'])->nullable();
            $table->integer('plan_target_sms')->default(0);
            $table->integer('plan_target_email')->default(0);
            $table->enum('plan_target_gender',['male','female','both']);
            $table->string('plan_target_aged_group');
            $table->string('plan_target_location');
            $table->string('plan_target_profession');
            $table->float('plan_target_sms_cost')->default(0);
            $table->float('plan_target_email_cost')->default(0);
            $table->float('plan_target_subtotal_cost')->default(0);
            $table->float('plan_target_service_cost')->default(0);
            $table->float('plan_target_grand_total_cost')->default(0);
            $table->enum('plan_paymnet_channel',['cash','mfs','card'])->nullable();
            $table->enum('plan_paymnet_status',['due','paid'])->default('due');
            $table->enum('plan_status',['pending','published','is_progress','completed','cancel'])->default('pending');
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
        Schema::dropIfExists('client_promotion_plan_tbl');
    }
}
