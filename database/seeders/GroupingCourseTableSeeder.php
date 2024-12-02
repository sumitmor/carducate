<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Grouping;

class GroupingCourseTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = Course::all();
        $groupings = Grouping::all();

        foreach ($groupings as $grouping) {
            // Wähle zufällig 1 bis 3 Courses für grouping
            $randomCourse = $courses->random(rand(1, 3))->pluck('id');
            
            // courses zuweisen
            $grouping->courses()->syncWithoutDetaching($randomCourse);
        }
    }
}
