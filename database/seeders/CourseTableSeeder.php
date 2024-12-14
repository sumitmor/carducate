<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Course;
use App\Models\Userinfo;

class CourseTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Course::factory()->count(5)->create();

        $faker = Faker::create();
        $creator_ids = collect(Userinfo::all()->pluck('id'));

        $count = 5;
        for ($i = 0; $i < $count; $i++) {
            $dummyString = $faker->lexify('???');
            Course::factory()->create([
                'course_name' => 'TestCourse ' . $dummyString,
                'visible' => false,
                'creator_id' => $faker->randomElement($creator_ids)
            ]);
        }
    }
}
