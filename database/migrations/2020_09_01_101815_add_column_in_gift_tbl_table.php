<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnInGiftTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('gift_tbl', function (Blueprint $table) {
            $table->string('gift_campaign_id')->after('gift_get')->nullable();
            $table->string('is_virtual')->after('gift_get')->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('gift_tbl', function (Blueprint $table) {
            //
        });
    }
}
