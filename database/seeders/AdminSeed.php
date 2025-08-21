<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Admin::create([
            'name'=>'Admin',
            'user_name'=>'admin',
            'phone'=>'055123456',
            'email'=>'admin@admin.com',
            'password'=>bcrypt('12345678'),
          'role_id'=>1,
            'image'=>0
        ] )   ;
    }
}
