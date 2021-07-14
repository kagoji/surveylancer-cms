<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsInReportTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('report_tbl', function (Blueprint $table) {
            $table->string('valid_participant')->after('completaion_status')->nullable();
            $table->string('surveyer_participant')->after('individual_participant')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('report_tbl', function (Blueprint $table) {
            //
        });
    }
}
