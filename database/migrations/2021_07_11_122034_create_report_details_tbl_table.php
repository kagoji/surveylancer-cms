<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReportDetailsTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_details_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('report_details_campaign_id');
            $table->string('report_details_campaign_title');
            $table->bigInteger('report_details_question_id')->unique();
            $table->string('report_details_question_title');
            $table->string('report_question_option_1')->nullable();
            $table->string('report_question_option_2')->nullable();
            $table->string('report_question_option_3')->nullable();
            $table->string('report_question_option_4')->nullable();
            $table->string('report_question_option_5')->nullable();
            $table->string('report_question_option_6')->nullable();
            $table->string('report_question_option_7')->nullable();
            $table->string('report_question_option_8')->nullable();
            $table->string('report_question_option_9')->nullable();
            $table->string('report_question_option_10')->nullable();
            $table->string('report_question_option_11')->nullable();
            $table->string('report_answer_option_1_count')->nullable();
            $table->string('report_answer_option_2_count')->nullable();
            $table->string('report_answer_option_3_count')->nullable();
            $table->string('report_answer_option_4_count')->nullable();
            $table->string('report_answer_option_5_count')->nullable();
            $table->string('report_answer_option_6_count')->nullable();
            $table->string('report_answer_option_7_count')->nullable();
            $table->string('report_answer_option_8_count')->nullable();
            $table->string('report_answer_option_9_count')->nullable();
            $table->string('report_answer_option_10_count')->nullable();
            $table->string('report_answer_option_11_count')->nullable();
            $table->string('report_answer_1_percentage')->nullable();
            $table->string('report_answer_2_percentage')->nullable();
            $table->string('report_answer_3_percentage')->nullable();
            $table->string('report_answer_4_percentage')->nullable();
            $table->string('report_answer_5_percentage')->nullable();
            $table->string('report_answer_6_percentage')->nullable();
            $table->string('report_answer_7_percentage')->nullable();
            $table->string('report_answer_8_percentage')->nullable();
            $table->string('report_answer_9_percentage')->nullable();
            $table->string('report_answer_10_percentage')->nullable();
            $table->string('report_answer_11_percentage')->nullable();
            $table->string('report_details_status')->default(0);;
            $table->string('report_details_created_by')->nullable();
            $table->string('report_details_updated_by')->nullable();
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
        Schema::dropIfExists('report_details_tbl');
    }
}
