<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;

use App\Services\TournamentSimulationService;
use App\Tournament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;




class TournamentController extends Controller
{

    public function createTournament(Request $request)
    {

        $fixture = new TournamentSimulationService();
        $tournament = $fixture->createTournament('Champions League');


        $data['data'] = $tournament;
        $data['success'] = true;
        $data['msg'] = 'Tournament has been created!';


        return $data;
    }

    public function simulateWeek(Request $request)
    {
        $service = new TournamentSimulationService();

        $tournamentData = $request['tournament'];

        $tournament = Tournament::where('id', $tournamentData['id'])->first();


        $service->simulateWeek($tournament);

        $data['data'] = $tournament;
        $data['success'] = true;
        $data['msg'] = 'Week simulated!';

        return $data;
    }

    public function simulateAllTournament(Request $request)
    {
        $service = new TournamentSimulationService();

        $tournamentData = $request['tournament'];

        $tournament = Tournament::where('id', $tournamentData['id'])->first();


        $service->simulateAllTournament($tournament);

        $data['data'] = $tournament;
        $data['success'] = true;
        $data['msg'] = 'Tournament simulated!';

        return $data;
    }

    public function listTournaments(Request $request){

        $user_id = Auth::user()->id;
        $allrequest = $request->all();
        $query = Tournament::where(function($q) use ($allrequest){
                if(count($allrequest) > 0){
                    foreach($allrequest as $key => $field){
                        if($field != '' && !empty($field) && $key != 'page' && $key != 'pagesize'){

                            if($key === 'name'){
                                $q->orWhere('name','LIKE', '%'.$field.'%');

                            }

                        }

                    }
                }

            });



        $pagesize = $request['pagesize'];
        $sortby = $request['sortBy'];

        $table_data = $query->select('tournament.*')->orderBy('created_at','desc')
            ->paginate($pagesize);


        return json_encode($table_data);
    }

}
