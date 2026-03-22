<?php

use App\Entities\Project;
use Illuminate\Database\Seeder;

class ProjectTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $projectBuild = new Project([
            'name' => 'Test Project',
            'lang' => 'en-GB',
            'is_sub_folder' => true,
            'version' => '1.0.0',
            'app_name' => 'Test App',
            'app_dir' => 'test-app',
            'app_url' => 'http://test.test/test-app',
            'mail_host' => 'smtp.mailtrap.io',
            'mail_port' => '2525',
            'mail_username' => 'null',
            'mail_password' => 'null',
            'mail_encryption' => 'null',
            'mix_app_dir' => '/test-app',
            'created_by' => 'Firat Gurbuzer',
        ]);

        $projectBuild->save();
    }
}
