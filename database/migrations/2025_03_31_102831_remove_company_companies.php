<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveCompanyCompanies extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('company_companies');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('company_companies')) {
            Schema::create('company_companies', function (Blueprint $table) {
                $table->id(); // bigIncrements equivalent
                $table->unsignedBigInteger('parent_company_id');
                $table->unsignedBigInteger('child_company_id');
                $table->timestamps();

                $table->foreign('parent_company_id')
                    ->references('id')->on('companies')
                    ->onDelete('cascade');

                $table->foreign('child_company_id')
                    ->references('id')->on('companies')
                    ->onDelete('cascade');

                $table->index('parent_company_id', 'company_companies_parent_company_id_foreign');
                $table->index('child_company_id', 'company_companies_child_company_id_foreign');
            });
        }

        DB::table('company_companies')->insert([
            ['id' => 1, 'parent_company_id' => 8, 'child_company_id' => 11, 'created_at' => '2022-02-08 14:43:43', 'updated_at' => '2022-02-08 14:43:43'],
            ['id' => 2, 'parent_company_id' => 8, 'child_company_id' => 13, 'created_at' => '2022-02-08 14:43:43', 'updated_at' => '2022-02-08 14:43:43'],
            ['id' => 3, 'parent_company_id' => 8, 'child_company_id' => 15, 'created_at' => '2022-02-08 14:43:43', 'updated_at' => '2022-02-08 14:43:43'],
            ['id' => 4, 'parent_company_id' => 8, 'child_company_id' => 16, 'created_at' => '2022-02-08 14:43:43', 'updated_at' => '2022-02-08 14:43:43'],
            ['id' => 5, 'parent_company_id' => 8, 'child_company_id' => 18, 'created_at' => '2022-02-08 14:43:43', 'updated_at' => '2022-02-08 14:43:43'],
            ['id' => 6, 'parent_company_id' => 8, 'child_company_id' => 20, 'created_at' => '2022-02-08 14:43:43', 'updated_at' => '2022-02-08 14:43:43'],
            ['id' => 7, 'parent_company_id' => 8, 'child_company_id' => 21, 'created_at' => '2022-02-08 14:43:43', 'updated_at' => '2022-02-08 14:43:43'],
            ['id' => 8, 'parent_company_id' => 8, 'child_company_id' => 25, 'created_at' => '2022-02-08 14:43:43', 'updated_at' => '2022-02-08 14:43:43'],
            ['id' => 9, 'parent_company_id' => 22, 'child_company_id' => 23, 'created_at' => '2022-02-08 14:43:43', 'updated_at' => '2022-02-08 14:43:43'],
            ['id' => 10, 'parent_company_id' => 22, 'child_company_id' => 24, 'created_at' => '2022-02-08 14:43:43', 'updated_at' => '2022-02-08 14:43:43'],
            ['id' => 11, 'parent_company_id' => 8, 'child_company_id' => 26, 'created_at' => '2022-02-08 14:43:43', 'updated_at' => '2022-02-08 14:43:43'],
            ['id' => 12, 'parent_company_id' => 8, 'child_company_id' => 37, 'created_at' => '2022-05-25 18:50:28', 'updated_at' => '2022-05-25 18:50:30'],
            ['id' => 13, 'parent_company_id' => 38, 'child_company_id' => 41, 'created_at' => '2022-06-07 17:55:03', 'updated_at' => '2022-06-07 17:55:05'],
            ['id' => 14, 'parent_company_id' => 28, 'child_company_id' => 37, 'created_at' => '2022-07-29 09:28:03', 'updated_at' => '2022-07-29 09:28:03'],
            ['id' => 15, 'parent_company_id' => 8, 'child_company_id' => 42,  'created_at' => '2022-07-29 13:08:03', 'updated_at' => '2022-07-29 13:08:03'],
            ['id' => 16, 'parent_company_id' => 8, 'child_company_id' => 43,  'created_at' => '2022-07-29 13:08:03', 'updated_at' => '2022-07-29 13:08:03'],
        ]);
    }
}
