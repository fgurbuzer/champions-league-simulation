<?php

namespace App\Http\Controllers;


use App\Fixture;
use App\Services\TournamentSimulationService;
use App\Tournament;
use App\TournamentClub;
use Illuminate\Http\Request;
use App\Club;



class TournamentController extends Controller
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
     * Show the generated last fixture.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index($id)
    {
        $page_title = 'Tournament';


        $fixture = Fixture::with([
            'games.homeTeam',
            'games.awayTeam'
        ])->where('tournament_id', $id)
            ->get();


        return view('tournament', compact('page_title', 'fixture'));

    }

    /**
     * Show the generated last fixture.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function simulate($id)
    {
        $page_title = 'Tournament Simulation';

        $fixture = Fixture::with([
            'games.homeTeam',
            'games.awayTeam'
        ])->where('tournament_id', $id)
            ->whereHas('games', function ($q) {
                $q->where('played', false);
            })
            ->with('tournament')
            ->first();


        $table = TournamentClub::with('club')
            ->select('*')
            ->where('tournament_id', $id)
            ->orderByDesc('points')
            ->get();


        $teams = $table->toArray();

        $weekleft = ($fixture) ? ($fixture->tournament->total_weeks - $fixture->tournament->current_week) : 0;

        $service = new TournamentSimulationService();
        $probabilities = $service->championshipProbabilities($teams, $weekleft);


        return view('simulate', compact('page_title', 'fixture', 'table', 'probabilities'));


    }




}
