<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnInSurveyerAssignTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('surveyer_assign_tbl', function (Blueprint $table) {
            $table->string('surveyer_non_verified_amount')->after('surveyer_prize_amount')->nullable()->default(0);
            $table->string('surveyer_partial_amount')->after('surveyer_prize_amount')->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('surveyer_assign_tbl', function (Blueprint $table) {
            //
        });
    }
}
