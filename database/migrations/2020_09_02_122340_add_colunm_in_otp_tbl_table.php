<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColunmInOtpTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('otp_tbl', function (Blueprint $table) {
            $table->string('send_date')->after('send_time')->nullable();
            $table->string('otp_status')->after('verify_status')->default('1')->nullable();
            $table->string('otp_desc')->after('expired_time')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('otp_tbl', function (Blueprint $table) {
            //
        });
    }
}
