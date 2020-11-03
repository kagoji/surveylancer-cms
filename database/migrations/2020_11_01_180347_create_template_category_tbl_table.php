<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTemplateCategoryTblTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('template_category_tbl', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('template_category_name')->index();
            $table->string('template_category_name_slug');
            $table->string('template_category_status')->default(0);
            $table->string('template_created_by')->nullable();
            $table->string('template_updated_by')->nullable();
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
        Schema::dropIfExists('template_category_tbl');
    }
}
