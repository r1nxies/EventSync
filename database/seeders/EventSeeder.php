<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('events')->insert([
            [
                'title' => 'Laravel Conference',
                'description' => 'A conference for Laravel developers.',
                'venue' => 'Convention Center',
                'start_at' => Carbon::now()->addDays(10),
                'end_at' => Carbon::now()->addDays(11),
                'capacity' => 200,
                'price' => 49.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Music Festival',
                'description' => 'Outdoor music festival.',
                'venue' => 'City Park',
                'start_at' => Carbon::now()->addDays(20),
                'end_at' => Carbon::now()->addDays(21),
                'capacity' => 1000,
                'price' => 19.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tech Meetup',
                'description' => 'Local tech community meetup.',
                'venue' => 'Startup Hub',
                'start_at' => Carbon::now()->addDays(5),
                'end_at' => Carbon::now()->addDays(5),
                'capacity' => 50,
                'price' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
