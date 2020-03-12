<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnInPushNotificationTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('push_notification_tbl', function (Blueprint $table) {
            $table->string('push_title')->after('push_service')->nullable();
            $table->string('push_campaign_id')->after('push_title')->nullable();
            $table->string('push_image')->after('push_campaign_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('push_notification_tbl', function (Blueprint $table) {
            //
        });
    }
}
