<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Grouping;

class GroupingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $count = 5;
        for ($i = 0; $i < $count; $i++) {
            $dummyString = $faker->lexify('???');
            Grouping::factory()->create([
                'grouping_name' => 'TestGrouping ' . $dummyString,
                'password' => 'join_' . $dummyString
            ]);
        }
    }
}
