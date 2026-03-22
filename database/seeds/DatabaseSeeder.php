<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

         $this->call(CompanyTableSeeder::class);
         $this->call(RolesAndPermissionsSeeder::class);
         $this->call(UserTableSeeder::class);
         $this->call(ModulesSeeder::class);
         $this->call(ModulePermissionsSeeder::class);
         $this->call(ClubsTableSeeder::class);

    }
}
