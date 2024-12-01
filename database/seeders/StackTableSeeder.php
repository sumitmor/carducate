<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Stack;
use App\Models\Course;

class StackTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Stack::factory()->count(10)->create();

        $faker = Faker::create();
        $course_ids = collect(Course::all()->pluck('id'));

        $count = 10;
        for ($i = 0; $i < $count; $i++) {
            Stack::factory()->create([
                'stack_name' => $faker->lexify('TestStack ???'),
                'course_id' => $faker->randomElement($course_ids)
            ]);
        }
    }
}
