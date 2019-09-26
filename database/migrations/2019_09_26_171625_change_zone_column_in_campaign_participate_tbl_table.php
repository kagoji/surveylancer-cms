<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeZoneColumnInCampaignParticipateTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('campaign_participate_tbl', function (Blueprint $table) {
            $table->dropForeign('campaign_participate_tbl_campaign_participate_zone_foreign');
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
