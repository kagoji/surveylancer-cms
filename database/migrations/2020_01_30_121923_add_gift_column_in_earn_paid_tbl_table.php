<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddGiftColumnInEarnPaidTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('earn_paid_tbl', function (Blueprint $table) {
            $table->string('request_gift_id')->after('earn_paid_participate_mobile')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('earn_paid_tbl', function (Blueprint $table) {
            //
        });
    }
}
