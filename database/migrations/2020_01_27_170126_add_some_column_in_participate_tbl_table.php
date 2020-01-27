<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSomeColumnInParticipateTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('participate_tbl', function (Blueprint $table) {
            $table->string('participate_date_of_birth')->after('participate_mobile')->nullable();
            $table->string('participate_school')->after('participate_district')->nullable();
            $table->string('participate_collage')->after('participate_school')->nullable();
            $table->string('participate_university')->after('participate_collage')->nullable();
            $table->string('participate_designation')->after('participate_university')->nullable();
            $table->string('participate_company')->after('participate_designation')->nullable();
            $table->string('participate_family_member')->after('participate_company')->nullable();
            $table->string('participate_family_details')->after('participate_family_member')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('participate_tbl', function (Blueprint $table) {
            //
        });
    }
}
