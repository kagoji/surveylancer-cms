<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReportTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('report_campaign_id')->unique();
            $table->string('report_campaign_title');
            $table->string('survey_start_date');
            $table->string('survey_end_date');
            $table->string('total_surveyer')->nullable();
            $table->string('assign_surveyer')->nullable();
            $table->string('target_participant');
            $table->string('number_of_participant');
            $table->string('completaion_status');
            $table->string('individual_participant');
            $table->string('anonymous_participant');
            $table->string('hidden_participant');
            $table->string('report_status')->default(0);
            $table->string('report_created_by')->nullable();
            $table->string('report_updated_by')->nullable();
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
        Schema::dropIfExists('report_tbl');
    }
}
