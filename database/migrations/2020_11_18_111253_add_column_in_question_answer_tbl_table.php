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
            $table->string('question_answer_audio_value')->after('question_answer_text_value')->nullable();
            $table->string('question_answer_video_value')->after('question_answer_text_value')->nullable();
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
