<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfileCompleteTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profile_complete_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('profile_complete_title')->nullable();
            $table->string('profile_complete_points')->nullable();
            $table->string('profile_complete_date')->nullable();
            $table->string('profile_complete_status')->default(0);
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
        Schema::dropIfExists('profile_complete_tbl');
    }
}
