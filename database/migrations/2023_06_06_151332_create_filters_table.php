<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFiltersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('filters', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->string('title')->nullable();
            $table->jsonb('data');
            $table->string('type')
                ->comment('ar-aging for ar aging page, task-inbox for task inbox page');
            $table->foreignId('user_id');
            $table->foreignId('company_id');
            $table->boolean('default')->default(false)
                ->comment('Only one filter should be default for the user, company and type');
            $table->enum('availability', ['private', 'public'])
                ->default('private')->comment('private or public');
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
        Schema::dropIfExists('filters');
    }
}
