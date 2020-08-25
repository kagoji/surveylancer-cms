<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCampaignCountdownSummeryTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('campaign_countdown_summery_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('countdown_date');
            $table->string('countdown_campaign_id');
            $table->string('countdown_requester_id')->nullable();
            $table->string('countdown_requester_mobile')->nullable();
            $table->string('total_participate')->nullable()->default(0);
            $table->string('total_field_participate')->nullable();
            $table->string('total_individual_participate')->nullable()->default(0);
            $table->string('total_anonymous_participate')->nullable()->default(0);
            $table->string('total_assign_surveyer')->nullable();
            $table->string('countdown_campaign_start_date')->nullable();
            $table->string('countdown_campaign_end_date')->nullable();
            $table->string('countdown_campaign_target')->nullable();
            $table->string('countdown_summery_status')->default(0);
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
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
        Schema::dropIfExists('campaign_countdown_summery_tbl');
    }
}
