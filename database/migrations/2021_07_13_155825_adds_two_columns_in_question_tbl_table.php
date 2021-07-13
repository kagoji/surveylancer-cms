<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddsTwoColumnsInQuestionTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('question_tbl', function (Blueprint $table) {
            $table->string('matrix_set_title')->after('matrix_question_set')->nullable();
            $table->string('is_matrix_title')->after('matrix_set_title')->default(0);
            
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
