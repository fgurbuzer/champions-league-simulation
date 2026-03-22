<?php
namespace App\Services;

use App\Tournament;
use App\Club;
use App\TournamentClub;


class TournamentSimulationService
{
    public function createTournament($name)
    {

        $clubIds = Club::pluck('id')->toArray();
        $tournament = Tournament::create([
            'name' => $name,
            'total_weeks' => (count($clubIds) - 1) * 2,
        ]);


        foreach ($clubIds as $clubId) {
            TournamentClub::create([
                'tournament_id' => $tournament->id,
                'club_id' => $clubId,
            ]);
        }

        $this->generateFixture($tournament, $clubIds);

        return $tournament;
    }

    public function generateFixture( $tournament,  $teamIds)
    {
        shuffle($teamIds);

        $rounds = count($teamIds) - 1;
        $half = count($teamIds) / 2;
        $teams = $teamIds;

        $weeks = [];

        for ($round = 1; $round <= $rounds; $round++) {
            $weeks[$round] = [];

            for ($i = 0; $i < $half; $i++) {
                $home = $teams[$i];
                $away = $teams[count($teams) - 1 - $i];

                if (rand(0, 1)) {
                    [$home, $away] = [$away, $home];
                }

                $weeks[$round][] = compact('home', 'away');
            }


            $fixed = array_shift($teams);
            $rotated = array_splice($teams, -1, 1);
            array_splice($teams, 0, 0, $rotated);
            array_unshift($teams, $fixed);
        }


        $offset = count($weeks);
        foreach ($weeks as $week => $matches) {
            foreach ($matches as $match) {
                $weeks[$week + $offset][] = [
                    'home' => $match['away'],
                    'away' => $match['home'],
                ];
            }
        }



        foreach ($weeks as $week => $matches) {
            $fixture = $tournament->fixtures()->create([
                'week' => $week
            ]);

            foreach ($matches as $match) {
                $fixture->games()->create([
                    'home_club_id' => $match['home'],
                    'away_club_id' => $match['away'],
                ]);
            }
        }
    }

    public function simulateWeek($tournament)
    {

        $week = $tournament->current_week + 1;

        $fixtures = $tournament->fixtures()
            ->where('week', $week)
            ->with('games')
            ->firstOrFail();

        foreach ($fixtures->games as $game) {
            $this->playGame($tournament, $game);
        }
        if($week == 6){
            $tournament->update([
                'current_week' => $week,
                'status' => 2
            ]);
        }else{
            $tournament->update(['current_week' => $week]);
        }

        return $tournament;

    }

    public function simulateAllTournament($tournament)
    {

        $weekleft = $tournament->total_weeks - $tournament->current_week;

        for ($i = 0; $i < $weekleft; $i++) {

            $this->simulateWeek($tournament);
        }
    }

    protected function playGame($tournament, $game)
    {
        $home = Club::find($game->home_club_id);
        $away = Club::find($game->away_club_id);

        $homeStrength = $this->strength($home, true);
        $awayStrength = $this->strength($away, false);

        $goals = $this->goals($homeStrength, $awayStrength);

        $game->update([
            'home_goals' => $goals['hg'],
            'away_goals' => $goals['ag'],
            'played' => 1,
        ]);

        $this->updateStandings($tournament, $home->id, $away->id, $goals['hg'], $goals['ag']);
    }

    protected function strength($team, $home)
    {
        return $team->main_power * 0.5
            + $team->supporter_factor * ($home ? 0.1 : 0)
            + $team->goalkeeper_factor * 0.1
            + $team->talent_factor * 0.1
            + $team->discipline_factor * 0.1
            + $team->star_factor * 0.1
            + ($home ? 10 : 0);
    }

    protected function goals($a, $b)
    {
        $diff = abs($a - $b);

        $upset = (mt_rand(1, 100) / 100) < $this->upsetChance($diff);

        if ($a > $b && !$upset) {
            return Array('hg' => rand(1, 3 + $diff / 40), 'ag' => rand(0, 1));
        }

        if ($b > $a && !$upset) {
            return  Array('hg' => rand(0, 1), 'ag' => rand(1, 3 + $diff / 40));
        }

        return Array('hg' => rand(0, 2), 'ag' => rand(0, 2));
    }

    function upsetChance($diff)
    {
        if ($diff > 60) return 0.05;
        if ($diff > 40) return 0.08;
        if ($diff > 20) return 0.12;
        return 0.20;
    }

    protected function updateStandings($tournament, $homeId, $awayId, $hg, $ag)
    {
        $home = TournamentClub::where('tournament_id', $tournament->id)->where('club_id', $homeId)->first();
        $away = TournamentClub::where('tournament_id', $tournament->id)->where('club_id', $awayId)->first();

        $home->played++;
        $away->played++;

        $home->scored += $hg;
        $home->conceded += $ag;
        $away->scored += $ag;
        $away->conceded += $hg;

        if ($hg > $ag) {
            $home->won++;
            $home->points += 3;
            $away->lost++;
        } elseif ($hg < $ag) {
            $away->won++;
            $away->points += 3;
            $home->lost++;
        } else {
            $home->draw++;
            $away->draw++;
            $home->points++;
            $away->points++;
        }

        $home->save();
        $away->save();
    }

    public function championshipProbabilities($teams, $weeksLeft)
    {

        if ($weeksLeft <= 0) {
            $maxPoints = max(array_column($teams, 'points'));

            $probabilities = [];
            foreach ($teams as $team) {
                $probabilities[$team['club']['name']] = ($team['points'] === $maxPoints) ? 100 : 0;
            }

            return $probabilities;
        }

        $maxPossiblePoints = $weeksLeft * 3;

        $maxPointsNow = max(array_column($teams, 'points'));

        $weights = [];
        foreach ($teams as $team) {
            $name = $team['club']['name'];

            $gap = $maxPointsNow - $team['points'];

            if ($gap > $maxPossiblePoints) {
                $weights[$name] = 0.0001;
                continue;
            }


            $weights[$name] = pow(0.7, $gap);
        }

        $total = array_sum($weights);

        $probabilities = [];
        foreach ($weights as $name => $w) {
            $probabilities[$name] = $total > 0 ? round(($w / $total) * 100, 0) : 0;
        }

        return $probabilities;
    }


}
