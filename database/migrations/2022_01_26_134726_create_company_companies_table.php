<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_companies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_company_id');
            $table->unsignedBigInteger('child_company_id');
            $table->timestamps();

            $table->foreign('parent_company_id')
                ->references('id')
                ->on('companies')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('child_company_id')
                ->references('id')
                ->on('companies')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('company_companies');
    }
}

//INSERT INTO company_companies (parent_company_id, child_company_id, created_at, updated_at) VALUES  (8, 11, NOW(), NOW()), (8, 13, NOW(), NOW()), (8, 15, NOW(), NOW()), (8, 16, NOW(), NOW()), (8, 20, NOW(), NOW()), (8, 21, NOW(), NOW()), (8, 18, NOW(), NOW()), (8, 25, NOW(), NOW()), (8, 22, NOW(), NOW()), (8, 23, NOW(), NOW()), (8, 20, NOW(), NOW()), (8, 24, NOW(), NOW());
