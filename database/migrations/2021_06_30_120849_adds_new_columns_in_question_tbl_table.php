<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddsNewColumnsInQuestionTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('question_tbl', function (Blueprint $table) {
            $table->string('question_option_1_image')->after('question_option_1')->nullable();
            $table->string('question_option_2_image')->after('question_option_2')->nullable();
            $table->string('question_option_3_image')->after('question_option_3')->nullable();
            $table->string('question_option_4_image')->after('question_option_4')->nullable();
            $table->string('question_option_5_image')->after('question_option_5')->nullable();
            $table->string('question_option_6_image')->after('question_option_6')->nullable();
            $table->string('question_option_7_image')->after('question_option_7')->nullable();
            $table->string('question_option_8_image')->after('question_option_8')->nullable();
            $table->string('question_option_9_image')->after('question_option_9')->nullable();
            $table->string('question_option_10_image')->after('question_option_10')->nullable();
            $table->string('question_option_11_image')->after('question_option_11')->nullable();
            $table->string('matrix_question_set')->after('question_option_new')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('question_tbl', function (Blueprint $table) {
            //
        });
    }
}
