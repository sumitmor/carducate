<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Userinfo;

class CourseUserinfoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = Course::all();
        $userinfos = Userinfo::all();

        foreach ($userinfos as $userinfo) {
            // Wähle zufällig 1 bis 3 Courses für user
            $randomCourse = $courses->random(rand(1, 3))->pluck('id');
            
            // courses zuweisen
            $userinfo->courses()->syncWithoutDetaching($randomCourse);
        }
    }
}
