# README #

This README would normally document whatever steps are necessary to get your application up and running.

# Champions League Simulation

In this simulation, there will be a group of football teams, and the simulation will show match results and the league table.

### Prerequisites
- Docker Desktop
- Git
- Node (node-v16.20.2 min required)
- npm
- Composer

### Features
- User authentication (login, logout)
- Team creation and management
- Simulate Champions League matches
- Draw and winner detection
- Reset and replay games
- Interactive UI using Vue.js

### Tech Stack
- Backend: Laravel 8.7.5
- Frontend: Vue.js 2
- Database: MySQL
- Containerization: Docker + Sail
- Testing: PHPUnit

### How do I get set up? ###

* Summary of set up
* Configuration
* Dependencies
* Database configuration
* How to run tests
* Deployment instructions

### Setup

1. **Clone the repository**
    
```bash
git clone https://github.com/fgurbuzer/champions-league-simulation.git
cd champions-league-simulation
```
2. **Create environment file**
   
```bash
cp .env.example .env
```
   
3. **Build Docker environment**
   
```bash
./vendor/bin/sail up
```

4. **Install PHP & Node dependencies**

```bash
./vendor/bin/sail composer install
./vendor/bin/sail npm install
```

5. **Generate application key**

```bash
./vendor/bin/sail artisan key:generate
```

6. **Create migrations for database**

```bash
./vendor/bin/sail artisan migrate --seed
```

7. **Install frontend dependencies**
   
```bash
./vendor/bin/sail npm run dev
```

8. **Application login credentials**
    

   - http://localhost:8105/
   - username: firat_gurbuzer@yahoo.com
   - password: 12qw

9. **Run Unit test**
   
```bash
php artisan test --filter=FixtureTest
```


11. **Application flow and some basic information**
   
    - 4 Club created by using seeds
    - there are 7 factors that effects team's win possibilities
        * main_power        (0.5)
        * supporter_factor  (($home ? 0.1 : 0))
        * goalkeeper_factor (0.1)
        * talent_factor     (0.1)
        * discipline_factor (0.1)
        * star_factor       (0.1) 
        * home_factor        (10)
        
    - mainpage tournament list shows all tournament created. there is no reset. You can create
      new tournament when old one ended. And you can check fixtures when you go inside the old tournaments.
      When you edit the match scores, it automatically re-calculates the standings.
    
    - There are 5 Unit Tests that checks:
        * it_generates_correct_number_of_fixtures_and_games_for_4_clubs
        * each_week_every_club_plays_exactly_once (// 4 clubs => 2 games => 4 clubs appear once)
        * no_game_has_same_home_and_away_club
        * every_pair_of_clubs_plays_exactly_two_times_home_and_away  ( // each pair should be played 2 times (home/away))
        * simulate_week_marks_games_played_and_increases_current_week
    
   


### Contribution guidelines ###

* Writing tests
* Code review
* Other guidelines

### Who do I talk to? ###

* Repo owner or admin
* Other community or team contact
