<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReportAnalyticTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_analytic_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('analytic_report_campaign_id');
            $table->string('analytic_report_campaign_title');
            $table->bigInteger('analytic_report_details_question_id')->unique();
            $table->string('analytic_report_details_question_title');
            $table->string('analytic_report_is_nps')->default(0);
            $table->string('analytic_report_nps_value')->nullable();
            $table->string('analytic_report_nps_percent_value')->nullable();
            $table->string('analytic_report_nps_detractors')->nullable();
            $table->string('analytic_report_nps_passives')->nullable();
            $table->string('analytic_report_nps_promoters')->nullable();
            $table->string('analytic_report_is_ces')->default(0);
            $table->string('analytic_report_ces_value')->nullable();
            $table->string('analytic_report_ces_difficult')->nullable();
            $table->string('analytic_report_ces_moderate')->nullable();
            $table->string('analytic_report_ces_easy')->nullable();
            $table->string('analytic_report_is_csat')->default(0);
            $table->string('analytic_report_csat_value')->nullable();
            $table->string('analytic_report_status')->default(0);
            $table->string('analytic_report_created_by')->nullable();
            $table->string('analytic_report_updated_by')->nullable();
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
        Schema::dropIfExists('report_analytic_tbl');
    }
}
