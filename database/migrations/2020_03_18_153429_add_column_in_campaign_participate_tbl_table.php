<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnInCampaignParticipateTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('campaign_participate_tbl', function (Blueprint $table) {
            $table->string('campaign_participate_longitude')->after('campaign_participate_address')->nullable();
            $table->string('campaign_participate_latitude')->after('campaign_participate_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('campaign_participate_tbl', function (Blueprint $table) {
            //
        });
    }
}
