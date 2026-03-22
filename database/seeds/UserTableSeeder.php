<?php

use App\Entities\User;
use App\UserInfo;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user1 = new User();
        $user1->name = 'Fırat';
        $user1->surname = 'Gürbüzer';
        $user1->email = 'firat_gurbuzer@yahoo.com';
        $user1->password = '12qw';
        $user1->company_id = 1;
        $user1->email_verified_at = now();
        $user1->validated_at = now();
        $user1->save();

        $userinfo1 = new UserInfo();
        $userinfo1->user_id = $user1->id ;
        $userinfo1->save();

        $user2 = new User();
        $user2->name = 'John';
        $user2->surname = 'Doe';
        $user2->email = 'john@chl.com';
        $user2->password = '12qw';
        $user2->company_id = 1;
        $user2->email_verified_at = now();
        $user2->validated_at = now();
        $user2->save();

        $userinfo2 = new UserInfo();
        $userinfo2->user_id = $user2->id ;
        $userinfo2->save();

        $user3 = new User();
        $user3->name = 'Mary';
        $user3->surname = 'Jane';
        $user3->email = 'mary@chl.com';
        $user3->password = '12qw';
        $user3->company_id = 1;
        $user3->email_verified_at = now();
        $user3->validated_at = now();
        $user3->save();

        $userinfo3 = new UserInfo();
        $userinfo3->user_id = $user3->id ;
        $userinfo3->save();




        // Load Role to get API one
        $role = Role::where('name', 'super-admin')->first();
        $role2 = Role::where('name', 'normal-user')->first();

        // Adding permissions via a role

        $user1->assignRole($role);
        $user2->assignRole($role);
        $user3->assignRole($role);



        // Load Role to get API one
        //$role = Role::where('name', 'super-admin')->where('guard_name', 'api')->first();

        // Adding permissions via a role
        //$user->assignRole($role);
    }
}
