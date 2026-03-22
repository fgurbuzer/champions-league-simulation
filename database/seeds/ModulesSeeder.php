<?php
use App\Entities\Modules;
use Illuminate\Database\Seeder;

class ModulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $tables = ['Peers'];

        foreach ($tables as $table) {
            $tableitem = new Modules();
            $tableitem->name = $table;
            $tableitem->save();

        }
    }
}
