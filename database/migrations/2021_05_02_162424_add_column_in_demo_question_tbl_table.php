<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnInDemoQuestionTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('demo_question_tbl', function (Blueprint $table) {
            $table->string('question_option_5')->after('question_option_4')->nullable();
            $table->string('question_option_6')->after('question_option_5')->nullable();
            $table->string('question_option_7')->after('question_option_6')->nullable();
            $table->string('question_option_8')->after('question_option_7')->nullable();
            $table->string('question_option_9')->after('question_option_8')->nullable();
            $table->string('question_option_10')->after('question_option_9')->nullable();
            $table->string('question_option_11')->after('question_option_10')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('demo_question_tbl', function (Blueprint $table) {
            //
        });
    }
}
