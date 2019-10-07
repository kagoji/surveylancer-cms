<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOtpTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('otp_tbl', function (Blueprint $table) {
            $table->string('msisdn')->index();
            $table->string('operator')->nullable();
            $table->string('secret_key')->index();
            $table->dateTime('send_time')->nullable();
            $table->dateTime('expired_time')->nullable();
            $table->integer('verify_status')->default(0);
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
        Schema::dropIfExists('otp_tbl');
    }
}
