<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DeleteQaCompanyRecordFromTaksRulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $user = DB::table('users')->whereFirstName('Testing Company for QA')->first();
        if($user){
            $email = $user->email;
            Schema::enableForeignKeyConstraints();
            DB::statement(
                'UPDATE task_owner_rules SET rule = ?, current_rule = ? WHERE owner_id = ? AND company_id = ?', [
                    '{"if": {"rule": "AND", "then": {"emails": ["'.$email.'"]}, "conditions": []}}',
                    $email,
                    $user->id,
                    $user->company_id
                ]
            );
            Schema::disableForeignKeyConstraints();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $user = DB::table('users')->whereFirstName('Testing Company for QA')->first();
        if($user){
            $email = 'workflowsadmin+8@arproactive.com';
            Schema::enableForeignKeyConstraints();
            DB::statement(
                'UPDATE task_owner_rules SET rule = ?, current_rule = ? WHERE owner_id = ? AND company_id = ?', [
                    '{"if": {"rule": "AND", "then": {"emails": ["'.$email.'"]}, "conditions": []}}',
                    $email,
                    $user->id,
                    $user->company_id
                ]
            );
            Schema::disableForeignKeyConstraints();
        }
    }
}
