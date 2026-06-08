<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExternalReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('external_reports')) {
            Schema::create('external_reports', function (Blueprint $table) {
                $table->id();
                $table->text('name');
                $table->text('group_id');
                $table->text('report_id');
                $table->bigInteger('company_id')->nullable();
                $table->bigInteger('user_id')->nullable();
                $table->boolean('only_admins');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('external_reports');
    }
}
