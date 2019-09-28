<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePushNotificationTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('push_notification_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('push_message_id',200)->nullable();
            $table->string('push_type',200);
            $table->string('push_service',200);
            $table->longText('push_content_detail')->nullable();
            $table->string('push_key',200)->nullable();
            $table->integer('push_status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('push_notification_tbl');
    }
}
