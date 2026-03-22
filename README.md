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
   git clone https://firatgurbuzerleo@bitbucket.org/firatgurbuzerleo/champions_league_simulation.git
   cd champions_league_simulation
   ```
2. **Create environment file**
   
   ```bash
   cp .env.example .env
   ```
3. **Create database docker container (optional) you can use different approach and change .env file database settings**
   
   application and (mysql,redis) are different two independent docker containers 
   comminicate via network. .env.example file is ready to use.
   
   inside champions_league_simulation folder
   ```bash
   cd database_docker
   docker-compose up -d
   
   inside this container create database name 'chl_db'
   ```  
   
4. **Create storage folder**
   
   ```bash
   mkdir -p storage/{app/public,framework/{cache,sessions,testing,views},logs}
   chmod -R 775 storage
   
   php artisan storage:link
   
   ```
   
5. **Install Composer**
   
   ```bash
   php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
   php -r "if (hash_file('sha384', 'composer-setup.php') === 'c8b085408188070d5f52bcfe4ecfbee5f727afa458b2573b8eaaf77b3419b0bf2768dc67c86944da1544f06fa544fd47') { echo 'Installer verified'.PHP_EOL; } else { echo 'Installer corrupt'.PHP_EOL; unlink('composer-setup.php'); exit(1); }"
   php composer-setup.php
   php -r "unlink('composer-setup.php');"
   
   Run composer install or php composer.phar install
   Run php artisan key:generate
   ```
   
6. **Run Laravel Sail to up application docker container**
   
   ```bash
   ./vendor/bin/sail up
   ```
7. **Create migrations for database**
    
    after creating 'chl_db' it will migrate (step 3)
    <container_name> = champions_league_simulation-chl_sim-1

   ```bash
   docker exec -it champions_league_simulation-chl_sim-1 php artisan migrate --seed
   ```

8. **Install frontend dependencies**
   
   ```bash
   npm install
   docker exec -it champions_league_simulation-chl_sim-1 yarn install
   
   yarn watch (if you want to edit frontend files)
   ```
9. **Run Unit test**
   
   ```bash
   php artisan test --filter=FixtureTest
   ```

10. **Application login credentials**
    

   - http://localhost:8105/
   - username: firat_gurbuzer@yahoo.com
   - password: 12qw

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
