<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNewsTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('news_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('news_date')->nullable();
            $table->string('news_type')->nullable();
            $table->string('author')->nullable();
            $table->string('news_title')->index();
            $table->string('news_details');
            $table->string('news_image')->nullable();
            $table->string('news_web_image')->nullable();
            $table->string('news_special')->default(0);
            $table->string('news_status')->default(0);
            $table->string('news_created_by')->nullable();
            $table->string('news_updated_by')->nullable();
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
        Schema::dropIfExists('news_tbl');
    }
}
