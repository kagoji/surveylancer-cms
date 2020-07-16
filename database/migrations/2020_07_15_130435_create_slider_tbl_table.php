<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSliderTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('slider_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('slider_title')->index();
            $table->string('slider_image');
            $table->string('slider_web_image')->nullable();
            $table->string('slider_url')->nullable();
            $table->string('slider_status')->default(0);
            $table->string('slider_created_by')->nullable();
            $table->string('slider_updated_by')->nullable();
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
        Schema::dropIfExists('slider_tbl');
    }
}
