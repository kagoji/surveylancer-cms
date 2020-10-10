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
            $table->string('is_ces')->after('question_status')->nullable()->default(0);
            $table->string('is_nps')->after('question_status')->nullable()->default(0);
            $table->string('is_csat')->after('question_status')->nullable()->default(0);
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
