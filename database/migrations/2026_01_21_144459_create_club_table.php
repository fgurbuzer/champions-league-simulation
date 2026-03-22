<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClubTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('club', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('main_power')->nullable();
            $table->integer('supporter_factor')->nullable();
            $table->integer('goalkeeper_factor')->nullable();
            $table->integer('talent_factor')->nullable();
            $table->integer('discipline_factor')->nullable();
            $table->integer('star_factor')->nullable();

            $table->string('nation')->nullable();
            $table->string('flag')->nullable();

            $table->timestamps();


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('club');
    }
}
