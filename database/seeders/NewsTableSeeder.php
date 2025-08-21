<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('news')->insert([
            [
                'title' => 'Website Launch',
                'description' => 'We are excited to announce the launch of our new website!',
                'image' => 1, // assuming this references an image ID
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'New Blood Donation Camp',
                'description' => 'Join us at the upcoming blood donation camp in your city.',
                'image' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Partnership Announcement',
                'description' => 'We have partnered with local hospitals to improve donor reach.',
                'image' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
