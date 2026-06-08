<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnBucketShiftInImportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('imports', function (Blueprint $table) {
            $table->float('non_zero_rows')->nullable()->after('event');
            $table->float('row_shift')->nullable()->after('non_zero_rows');
            $table->boolean('color_shift')->default(false)->after('row_shift');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('imports', function (Blueprint $table) {
            $table->dropColumn('non_zero_rows');
            $table->dropColumn('row_shift');
            $table->dropColumn('color_shift');
        });
    }
}
