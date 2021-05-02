<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConditionalQuestionDetailsTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('conditional_question_details_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('conditional_question_id')->index();
            $table->string('conditional_question_campaign_id')->nullable();
            $table->string('question_for_option_1')->nullable();
            $table->string('question_for_option_2')->nullable();
            $table->string('question_for_option_3')->nullable();
            $table->string('question_for_option_4')->nullable();
            $table->string('question_for_option_5')->nullable();
            $table->string('question_for_option_6')->nullable();
            $table->string('question_for_option_7')->nullable();
            $table->string('question_for_option_8')->nullable();
            $table->string('question_for_option_9')->nullable();
            $table->string('question_for_option_10')->nullable();
            $table->string('conditional_question_status')->default(0);
            $table->string('conditional_question_created_by')->nullable();
            $table->string('conditional_question_updated_by')->nullable();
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
        Schema::dropIfExists('conditional_question_details_tbl');
    }
}
