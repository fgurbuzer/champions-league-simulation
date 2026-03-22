<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('tournament/create', 'Api\\TournamentController@createTournament')->middleware('auth:api');
Route::post('tournament/list', 'Api\\TournamentController@listTournaments')->middleware('auth:api');
Route::post('game/simulate/week', 'Api\\TournamentController@simulateWeek')->middleware('auth:api');
Route::post('game/simulate/allweeks', 'Api\\TournamentController@simulateAllTournament')->middleware('auth:api');
Route::post('game/edit', 'Api\\GameController@editGame')->middleware('auth:api');

