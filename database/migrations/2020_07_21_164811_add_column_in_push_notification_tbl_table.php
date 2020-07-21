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
            $table->string('district')->after('push_content_detail')->default('all')->nullable();
            $table->string('gender')->after('push_content_detail')->default('all')->nullable();
            $table->string('age')->after('push_content_detail')->default('all')->nullable();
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
