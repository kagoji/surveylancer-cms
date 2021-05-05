<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddsNewColumnInConditionalQuestionDetailsTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('conditional_question_details_tbl', function (Blueprint $table) {
            $table->string('name_of_option_1')->after('question_for_option_1')->nullable();
            $table->string('name_of_option_2')->after('question_for_option_2')->nullable();
            $table->string('name_of_option_3')->after('question_for_option_3')->nullable();
            $table->string('name_of_option_4')->after('question_for_option_4')->nullable();
            $table->string('name_of_option_5')->after('question_for_option_5')->nullable();
            $table->string('name_of_option_6')->after('question_for_option_6')->nullable();
            $table->string('name_of_option_7')->after('question_for_option_7')->nullable();
            $table->string('name_of_option_8')->after('question_for_option_8')->nullable();
            $table->string('name_of_option_9')->after('question_for_option_9')->nullable();
            $table->string('name_of_option_10')->after('question_for_option_10')->nullable();
            $table->string('name_of_option_11')->after('question_for_option_11')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('conditional_question_details_tbl', function (Blueprint $table) {
            //
        });
    }
}
