<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnInQuestionTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('question_tbl', function (Blueprint $table) {
            $table->string('question_answer_type')->after('question_type')->nullable()->default('mcq');
            $table->string('question_option_1')->nullable()->change();
            $table->string('question_option_2')->nullable()->change();
            $table->string('question_option_3')->nullable()->change();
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
