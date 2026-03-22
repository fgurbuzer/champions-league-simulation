<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Auth::routes(['verify' => true]);

Route::group(['middleware' => 'approved_user'], function () {

    Route::get('/dashboard', 'HomeController@index')->name('dashboard');
    Route::get('/tournament/{tournament}', 'TournamentController@index')->name('tournament');
    Route::get('/tournament/simulate/{tournament}', 'TournamentController@simulate')->name('simulate');

});


Route::get('/secure/signin', 'Auth\LoginController@index')->name('signin');
Route::post('/secure/signin', 'Auth\LoginController@login')->name('signinpost');
Route::get('/', 'HomeController@index')->name('home');
