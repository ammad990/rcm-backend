<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPayerTypeIdToWorkflowsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('workflows', function (Blueprint $table) {
            $table->unsignedBigInteger('payer_type_id')->nullable()->after('payer_id')->index('payer_type_id_index');
            $table->foreign('payer_type_id')->references('id')->on('payer_types');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('workflows', function (Blueprint $table) {
            $table->dropForeign(['payer_type_id']);
            $table->dropColumn('payer_type_id');
        });
    }
}
