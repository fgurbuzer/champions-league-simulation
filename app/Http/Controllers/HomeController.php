<?php

namespace App\Http\Controllers;


use App\Tournament;
use Illuminate\Http\Request;
use App\Club;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {

        $this->middleware(['auth', 'verified']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $page_title = 'Dashboard';

        $teams = Club::select('*')->get();


        $tournamentadd = true;
        $tournament = Tournament::select('*')->latest()->first();
        if($tournament && $tournament->status){
            $tournamentadd = false;
        }

        return view('home', compact('page_title', 'teams', 'tournamentadd', 'tournament'));
    }



}
