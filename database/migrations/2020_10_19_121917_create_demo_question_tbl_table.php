<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDemoQuestionTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('demo_question_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('question_category');
            $table->string('question_category_name')->nullable();
            $table->string('question_title');
            $table->string('question_type');
            $table->string('question_option_1');
            $table->string('question_option_2');
            $table->string('question_option_3');
            $table->string('question_option_4')->nullable();
            $table->string('question_image')->nullable();
            $table->string('question_description')->nullable();
            $table->string('question_status')->default(0);
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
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
        Schema::dropIfExists('demo_question_tbl');
    }
}
