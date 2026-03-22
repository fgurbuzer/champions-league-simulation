<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserinfoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('userinfo', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned()->index();
            $table->string('profession')->nullable();
            $table->string('speciality')->nullable();
            $table->string('subspeciality')->nullable();
            $table->string('channel_preference')->nullable();
            $table->text('address')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('twitter')->nullable();
            $table->string('preferred_name')->nullable();
            $table->string('secondary_email')->nullable();
            $table->string('reg_number', 128)->nullable();
            $table->string('postalcode')->nullable();
            $table->string('reg_type')->nullable();
            $table->string('place_of_work', 128)->nullable();
            $table->string('country', 128)->nullable();
            $table->text('biography')->nullable();
            $table->string('interest')->nullable();
            $table->string('title', 128)->nullable();
            $table->string('profile', 128)->nullable();
            $table->string('expertise', 128)->nullable();

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('userinfo');
    }
}
