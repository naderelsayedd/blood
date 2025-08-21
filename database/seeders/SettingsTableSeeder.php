<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('settings')->insert([
            'name' => 'My Website',
            'description' => 'This is the default website description.',
            'phone' => '1234567890',
            'email' => 'admin@example.com',
            'logo' => 1,  // assuming these are IDs referencing a media/files table
            'default_image' => 2,
            'icon' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
