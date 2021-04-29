<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnInQuestionAnswerTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('question_answer_tbl', function (Blueprint $table) {
            $table->string('question_answer_option_5')->after('question_answer_option_4')->nullable();
            $table->string('question_answer_option_6')->after('question_answer_option_5')->nullable();
            $table->string('question_answer_option_7')->after('question_answer_option_6')->nullable();
            $table->string('question_answer_option_8')->after('question_answer_option_7')->nullable();
            $table->string('question_answer_option_9')->after('question_answer_option_8')->nullable();
            $table->string('question_answer_option_10')->after('question_answer_option_9')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('question_answer_tbl', function (Blueprint $table) {
            //
        });
    }
}
