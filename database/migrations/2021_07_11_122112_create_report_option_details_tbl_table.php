<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReportOptionDetailsTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_option_details_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('option_details_question_id');
            $table->string('option_details_question_title');
            $table->string('option_details_option');
            $table->string('option_details_option_title');
            $table->text('option_details_answer_count');
            $table->text('question_answer_anonymous_count')->nullable();
            $table->text('option_details_age')->nullable();
            $table->text('option_details_profession')->nullable();
            $table->text('option_details_gender')->nullable();
            $table->text('option_details_location')->nullable();
            $table->string('option_details_status')->default(0);
            $table->string('option_details_created_by')->nullable();
            $table->string('option_details_updated_by')->nullable();
            $table->string('option_details_created_at')->nullable();
            $table->string('option_details_updated_at')->nullable();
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
        Schema::dropIfExists('report_option_details_tbl');
    }
}
