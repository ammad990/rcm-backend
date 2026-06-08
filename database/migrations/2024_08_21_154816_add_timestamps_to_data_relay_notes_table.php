<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimestampsToDataRelayNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('data_relay_notes', function (Blueprint $table) {
            $table->timestamp('arp_updated_at')->nullable()->after('resident_id')->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('arp_created_at')->nullable()->after('resident_id')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('data_relay_notes', function (Blueprint $table) {
            $table->dropColumn('arp_updated_at');
            $table->dropColumn('arp_created_at');
        });
    }
}
