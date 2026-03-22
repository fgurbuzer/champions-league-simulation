<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\TournamentSimulationService;

use App\Tournament;
use App\Club;
use App\TournamentClub;
use App\Fixture;
use App\Game;

class FixtureTest extends TestCase
{

    use RefreshDatabase;

    /**
     * A basic unit test example.
     *
     * @return array
     */
    private function seed4Clubs()
    {
        $clubs = [];

        $clubs[] = Club::create([
            'name' => 'Club A',
            'main_power' => 100,
            'supporter_factor' => 80,
            'goalkeeper_factor' => 70,
            'talent_factor' => 60,
            'discipline_factor' => 50,
            'star_factor' => 40,
        ]);

        $clubs[] = Club::create([
            'name' => 'Club B',
            'main_power' => 60,
            'supporter_factor' => 50,
            'goalkeeper_factor' => 40,
            'talent_factor' => 30,
            'discipline_factor' => 20,
            'star_factor' => 10,
        ]);

        $clubs[] = Club::create([
            'name' => 'Club C',
            'main_power' => 40,
            'supporter_factor' => 30,
            'goalkeeper_factor' => 20,
            'talent_factor' => 10,
            'discipline_factor' => 10,
            'star_factor' => 10,
        ]);

        $clubs[] = Club::create([
            'name' => 'Club D',
            'main_power' => 10,
            'supporter_factor' => 10,
            'goalkeeper_factor' => 10,
            'talent_factor' => 10,
            'discipline_factor' => 10,
            'star_factor' => 10,
        ]);

        return $clubs;
    }

    /**
     * A basic unit test example.
     *
     * @return array
     */

    private function createTournamentWith4Clubs()
    {

        $clubIds = Club::pluck('id')->toArray();

        $tournament = Tournament::create([
            'name' => 'Test Tournament',
            'total_weeks' => (count($clubIds) - 1) * 2, // (4-1)*2
        ]);

        foreach ($clubIds as $clubId) {
            TournamentClub::create([
                'tournament_id' => $tournament->id,
                'club_id' => $clubId,
            ]);
        }

        return $tournament;
    }

    /** @test */
    public function it_generates_correct_number_of_fixtures_and_games_for_4_clubs()
    {
        // Arrange
        $this->seed4Clubs();
        $tournament = $this->createTournamentWith4Clubs();

        $service = new TournamentSimulationService();
        $clubIds = Club::pluck('id')->toArray();

        // Act
        $service->generateFixture($tournament,$clubIds);
        $expected = (count($clubIds) - 1) * 2;
        // Assert
        // 4 clubs => total weeks = (4-1)*2 = 6
        $this->assertEquals($expected, Fixture::where('tournament_id', $tournament->id)->count());

        // total games = (4 choose 2)*2 = 6*2 = 12
        $this->assertEquals(
            12,
            Game::query()
                ->join('fixture', 'fixture.id', '=', 'game.fixture_id')
                ->where('fixture.tournament_id', $tournament->id)
                ->count()
        );
    }

    /** @test */
    public function each_week_every_club_plays_exactly_once()
    {
        // Arrange
        $this->seed4Clubs();
        $tournament = $this->createTournamentWith4Clubs();

        $service = new TournamentSimulationService();

        // Act
        $service->generateFixture($tournament, Club::pluck('id')->toArray());

        // Assert
        $fixtures = Fixture::where('tournament_id', $tournament->id)
            ->with('games')
            ->orderBy('week')
            ->get();

        foreach ($fixtures as $fixture) {
            $playedClubIds = [];

            foreach ($fixture->games as $game) {
                $playedClubIds[] = $game->home_club_id;
                $playedClubIds[] = $game->away_club_id;
            }

            // 4 clubs => 2 games => 4 clubs appear once
            $this->assertCount(4, $playedClubIds, "Week {$fixture->week} does not contain 4 club IDs");
            $this->assertCount(4, array_unique($playedClubIds), "A club played twice in week {$fixture->week}");
        }
    }

    /** @test */
    public function no_game_has_same_home_and_away_club()
    {
        // Arrange
        $this->seed4Clubs();
        $tournament = $this->createTournamentWith4Clubs();

        $service = new TournamentSimulationService();

        // Act
        $service->generateFixture($tournament, Club::pluck('id')->toArray());

        // Assert
        $badGamesCount = Game::query()
            ->join('fixture', 'fixture.id', '=', 'game.fixture_id')
            ->where('fixture.tournament_id', $tournament->id)
            ->whereColumn('home_club_id', 'away_club_id')
            ->count();

        $this->assertEquals(0, $badGamesCount);
    }

    /** @test */
    public function every_pair_of_clubs_plays_exactly_two_times_home_and_away()
    {
        // Arrange
        $this->seed4Clubs();
        $tournament = $this->createTournamentWith4Clubs();

        $service = new TournamentSimulationService();

        // Act
        $service->generateFixture($tournament, Club::pluck('id')->toArray());

        // Assert
        $games = Game::query()
            ->join('fixture', 'fixture.id', '=', 'game.fixture_id')
            ->where('fixture.tournament_id', $tournament->id)
            ->select('game.home_club_id', 'game.away_club_id')
            ->get();

        $pairCounts = [];

        foreach ($games as $game) {
            // Normalize pair so A-B == B-A
            $pair = [$game->home_club_id, $game->away_club_id];
            sort($pair);

            $key = $pair[0] . '-' . $pair[1];
            $pairCounts[$key] = ($pairCounts[$key] ?? 0) + 1;
        }

        // 4 clubs => 6 unique pairs
        $this->assertCount(6, $pairCounts);

        // each pair should be played 2 times (home/away)
        foreach ($pairCounts as $pairKey => $count) {
            $this->assertEquals(2, $count, "Pair {$pairKey} played {$count} times, expected 2");
        }
    }

    /** @test */
    public function simulate_week_marks_games_played_and_increases_current_week()
    {
        // Arrange
        $this->seed4Clubs();

        $service = new TournamentSimulationService();

        // Use createTournament method (it also generates fixture)
        $tournament = $service->createTournament('Simulation Test');

        $this->assertEquals(0, $tournament->current_week);

        // Act
        $service->simulateWeek($tournament);
        $tournament->refresh();

        // Assert
        $this->assertEquals(1, $tournament->current_week);

        $fixture = $tournament->fixtures()
            ->where('week', 1)
            ->with('games')
            ->firstOrFail();

        foreach ($fixture->games as $game) {
            $this->assertEquals(1, $game->played);
            $this->assertNotNull($game->home_goals);
            $this->assertNotNull($game->away_goals);
        }
    }

}
