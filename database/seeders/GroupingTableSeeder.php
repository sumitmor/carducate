<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Grouping;
use App\Models\Userinfo;

class GroupingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $creator_ids = collect(Userinfo::all()->pluck('id'));

        $count = 5;
        for ($i = 0; $i < $count; $i++) {
            $dummyString = $faker->lexify('???');
            Grouping::factory()->create([
                'grouping_name' => 'TestGrouping ' . $dummyString,
                'password' => 'join_' . $dummyString,
                'creator_id' => $faker->randomElement($creator_ids)
            ]);
        }
    }
}
