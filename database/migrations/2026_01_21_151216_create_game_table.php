<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGameTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('game', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fixture_id')->constrained('fixture')->cascadeOnDelete();
            $table->foreignId('home_club_id')->constrained('club');
            $table->foreignId('away_club_id')->constrained('club');

            $table->integer('home_goals')->nullable();
            $table->integer('away_goals')->nullable();

            $table->boolean('played')->default(false);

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
        Schema::dropIfExists('game');
    }
}
