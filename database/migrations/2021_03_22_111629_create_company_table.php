<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->unsignedBigInteger('company_id')->unsigned()->index()->nullable();
            $table->unsignedBigInteger('category')->unsigned()->index()->nullable();
            $table->string('level',255)->nullable();
            $table->string('project_type',255)->nullable();
            $table->string('product',255)->nullable();
            $table->string('country',255)->nullable();
            $table->string('project_code',255)->nullable();
            $table->string('job_code',255)->nullable();
            $table->string('contact_name',255)->nullable();
            $table->string('email',255)->nullable();
            $table->string('phone',255)->nullable();
            $table->string('contact_name2',255)->nullable();
            $table->string('email2',255)->nullable();
            $table->string('phone2',255)->nullable();
            $table->string('contacted',255)->nullable();
            $table->string('invoiced',255)->nullable();
            $table->string('potential',255)->nullable();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companynames');
            $table->foreign('category')->references('id')->on('companycategories');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('companies');
    }
}
