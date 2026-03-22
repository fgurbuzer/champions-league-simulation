<?php

namespace App\Http\Controllers\Api;


use App\Fixture;
use App\Game;
use App\TournamentClub;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


class GameController extends Controller
{

    public function editGame(Request $request)
    {

        $gameDatas = $request['game'];
        $goals = $request['goals'];
        $gameId = $gameDatas['id'];

        $newHomeGoals = (int)$goals['homeScore'];
        $newAwayGoals = (int)$goals['awayScore'];


        DB::transaction(function () use ($gameId, $newHomeGoals, $newAwayGoals) {

            $game = Game::with('fixture')->findOrFail($gameId);

            $fixture = $game->fixture;
            $tournamentId = $fixture->tournament_id;


            if ($game->played) {
                $this->rollbackStandings(
                    $tournamentId,
                    $game->home_club_id,
                    $game->away_club_id,
                    $game->home_goals,
                    $game->away_goals
                );
            }


            $game->update([
                'home_goals' => $newHomeGoals,
                'away_goals' => $newAwayGoals,
                'played' => 1,
            ]);


            $this->applyStandings(
                $tournamentId,
                $game->home_club_id,
                $game->away_club_id,
                $newHomeGoals,
                $newAwayGoals
            );
        });




        $data['data'] = $gameDatas;
        $data['success'] = true;
        $data['msg'] = 'Game has been changed!';


        return $data;
    }

    protected function applyStandings($tournamentId, $homeId, $awayId, $hg, $ag)
    {
        $home = TournamentClub::where('tournament_id', $tournamentId)
            ->where('club_id', $homeId)
            ->firstOrFail();

        $away = TournamentClub::where('tournament_id', $tournamentId)
            ->where('club_id', $awayId)
            ->firstOrFail();

        $home->played += 1;
        $away->played += 1;

        $home->scored += $hg;
        $home->conceded += $ag;

        $away->scored += $ag;
        $away->conceded += $hg;

        if ($hg > $ag) {
            $home->won += 1;
            $home->points += 3;
            $away->lost += 1;
        } elseif ($hg < $ag) {
            $away->won += 1;
            $away->points += 3;
            $home->lost += 1;
        } else {
            $home->draw += 1;
            $away->draw += 1;
            $home->points += 1;
            $away->points += 1;
        }

        $home->save();
        $away->save();
    }

    protected function rollbackStandings($tournamentId, $homeId, $awayId, $hg, $ag)
    {
        $home = TournamentClub::where('tournament_id', $tournamentId)
            ->where('club_id', $homeId)
            ->firstOrFail();

        $away = TournamentClub::where('tournament_id', $tournamentId)
            ->where('club_id', $awayId)
            ->firstOrFail();

        $home->played -= 1;
        $away->played -= 1;

        $home->scored -= $hg;
        $home->conceded -= $ag;

        $away->scored -= $ag;
        $away->conceded -= $hg;

        if ($hg > $ag) {
            $home->won -= 1;
            $home->points -= 3;
            $away->lost -= 1;
        } elseif ($hg < $ag) {
            $away->won -= 1;
            $away->points -= 3;
            $home->lost -= 1;
        } else {
            $home->draw -= 1;
            $away->draw -= 1;
            $home->points -= 1;
            $away->points -= 1;
        }


        foreach (['points','played','won','draw','lost','scored','conceded'] as $col) {
            $home->$col = max(0, $home->$col);
            $away->$col = max(0, $away->$col);
        }

        $home->save();
        $away->save();
    }





}
