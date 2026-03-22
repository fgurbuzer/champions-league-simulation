<?php

use Illuminate\Database\Seeder;

use App\Entities\ModulePermissions;
class ModulePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $tables = [1];

        foreach ($tables as $table) {
            $tableitem = new ModulePermissions();
            $tableitem->company_id = 1;
            $tableitem->module_id = $table;
            $tableitem->save();

        }
    }
}
