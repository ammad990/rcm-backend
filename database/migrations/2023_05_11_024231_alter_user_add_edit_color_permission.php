<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUserAddEditColorPermission extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->tinyInteger('can_edit_color')->nullable()->default(0);
        });

        $disabledCompanies = [26,27];
        User::join('companies', 'users.company_id', '=', 'companies.id')->whereNotIn('companies.external_id', $disabledCompanies)->update(['can_edit_color'=>true]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropColumn('can_edit_color');
        });
    }
}