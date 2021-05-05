<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNewColumnInConditionalQuestionDetailsTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('conditional_question_details_tbl', function (Blueprint $table) {
            $table->string('question_for_option_11')->after('question_for_option_10')->nullable();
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
