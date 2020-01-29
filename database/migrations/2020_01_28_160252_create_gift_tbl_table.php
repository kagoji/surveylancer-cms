<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGiftTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gift_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('gift_name')->index();
            $table->string('gift_name_slug');
            $table->string('gift_points');
            $table->string('gift_amount')->nullable();
            $table->string('gift_image')->nullable();
            $table->string('gift_details')->nullable();
            $table->string('gift_status')->default(0);
            $table->string('gift_created_by')->nullable();
            $table->string('gift_updated_by')->nullable();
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
        Schema::dropIfExists('gift_tbl');
    }
}
