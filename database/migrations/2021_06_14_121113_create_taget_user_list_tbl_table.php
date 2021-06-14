<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTagetUserListTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('taget_user_list_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('target_mobile');
            $table->string('target_email')->nullable();
            $table->string('target_district')->nullable();
            $table->string('target_upazila')->nullable();
            $table->string('target_postcode')->nullable();
            $table->string('target_root_user')->nullable();
            $table->string('target_occupation')->nullable();
            $table->string('target_age')->nullable();
            $table->string('target_blood')->nullable();
            $table->string('target_religion')->nullable();
            $table->string('target_gender')->nullable();
            $table->string('target_school')->nullable();
            $table->string('target_collage')->nullable();
            $table->string('target_university')->nullable();
            $table->string('target_user_company')->nullable();
            $table->string('target_user_designation')->nullable();
            $table->string('target_user_salary')->nullable();
            $table->string('target_marital_status')->nullable();
            $table->string('target_user_has_child')->nullable();
            $table->string('target_status')->default(0);
            $table->string('target_user_created_by')->nullable();
            $table->string('target_user_updated_by')->nullable();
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
        Schema::dropIfExists('taget_user_list_tbl');
    }
}
