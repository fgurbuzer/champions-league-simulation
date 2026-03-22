<?php
use App\Entities\Company;
use Illuminate\Database\Seeder;

class CompanyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $company1 = new Company();
        $company1->name = 'Firat Gurbuzer';
        $company1->save();

    }
}
