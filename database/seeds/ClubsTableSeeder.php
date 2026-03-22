<?php

use App\Club;

use Illuminate\Database\Seeder;


class ClubsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $club1 = new Club();
        $club1->name = 'Galatasaray';
        $club1->description = '';
        $club1->main_power = 55;
        $club1->supporter_factor = 20;
        $club1->goalkeeper_factor = 10;
        $club1->talent_factor = 10;
        $club1->discipline_factor = 0;
        $club1->star_factor = 20;
        $club1->flag = 'images/clubs/galatasaray_logo.png';
        $club1->save();

        $club2 = new Club();
        $club2->name = 'Liverpool';
        $club2->description = '';
        $club2->main_power = 70;
        $club2->supporter_factor = 5;
        $club2->goalkeeper_factor = 0;
        $club2->talent_factor = 20;
        $club2->discipline_factor = 10;
        $club2->star_factor = 20;
        $club2->flag = 'images/clubs/liverpool-logo.png';
        $club2->save();

        $club3 = new Club();
        $club3->name = 'Athletico Madrid';
        $club3->description = '';
        $club3->main_power = 60;
        $club3->supporter_factor = 0;
        $club3->goalkeeper_factor = 0;
        $club3->talent_factor = 10;
        $club3->discipline_factor = 20;
        $club3->star_factor = 0;
        $club3->flag = 'images/clubs/atletico-madrid-logo.png';
        $club3->save();


        $club4 = new Club();
        $club4->name = 'Bodo Glimt';
        $club4->description = '';
        $club4->main_power = 45;
        $club4->supporter_factor = 0;
        $club4->goalkeeper_factor = 0;
        $club4->talent_factor = 0;
        $club4->discipline_factor = 20;
        $club4->star_factor = 0;
        $club4->flag = 'images/clubs/bodo_glimt-logo.png';
        $club4->save();




    }
}
