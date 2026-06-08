<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataRelayNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    { 
      Schema::create('data_relay_notes', function (Blueprint $table) {
            $table->id();            
            $table->string('facility_name');
            $table->string('facility_code');
            $table->string('activity_id')->index('data_relay_notes_activity_id_index');
            $table->string('resident_code');
            $table->string('payer_id')->nullable();
            $table->string('payer_code')->nullable();
            $table->string('payer_code2')->nullable();
            $table->string('payer_type')->nullable();         
            $table->string('payer_name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('balance');            
            $table->string('activity_type')->nullable();
            $table->string('template_name')->nullable();
            $table->string('activity_created_by')->nullable();
            $table->string('created_by')->nullable();
            $table->string('revision_by')->nullable();
            $table->text('notes')->nullable();
            $table->string('deleted')->nullable();
            $table->string('deleted_by')->nullable();
            $table->dateTime('activity_date')->nullable();
            $table->dateTime('activity_created_date')->nullable();
            $table->dateTime('revision_date')->nullable();
            $table->dateTime('deleted_date')->nullable();
            $table->dateTime('created_date')->nullable();
            $table->integer('company_id')->nullable()->index('data_relay_notes_company_id_index');
            $table->integer('balance_id')->nullable()->index('data_relay_notes_balance_id_index');
            $table->integer('resident_id')->nullable()->index('data_relay_notes_resident_id_index');
            $table->unique('activity_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('data_relay_notes');
    }
}
