<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DropForeignKeyZoneColumnInSurveyerTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('surveyer_tbl', function (Blueprint $table) {
            $table->dropForeign('surveyer_tbl_surveyer_zone_foreign');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('surveyer_tbl', function (Blueprint $table) {
            //
        });
    }
}
