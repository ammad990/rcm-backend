<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateGeneralNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('general_notes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('lastName')->nullable();
            $table->string('firstName')->nullable();
            $table->string('code', 50)->nullable();
            $table->string('effectiveDate', 40)->nullable();
            $table->string('noteType', 255)->nullable();
            $table->text('noteText')->nullable();
            $table->string('revisedBy', 255)->nullable();
            $table->string('revisedDate', 40)->nullable();
            $table->integer('company_id');
            $table->string('facility_code', 50); // Updated column name and type.
            $table->string('file_created_at', 40);
            // Timestamps with default values
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            $table->timestamp('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('general_notes');
    }
}
