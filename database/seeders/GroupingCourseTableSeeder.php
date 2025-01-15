<?php

namespace Database\Seeders;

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

        if ($courses->isEmpty() || $groupings->isEmpty()) {
            $this->command->warn('No courses or groupings found. Skipping GroupingCourseTableSeeder.');
            return;
        }

        foreach ($groupings as $grouping) {
            // Weisen wir jeder Gruppe zufällig 1 bis 3 Kurse zu
            $randomCourses = $courses->random(rand(1, 3))->pluck('id');

            // Kurse der Gruppe zuweisen
            $grouping->courses()->syncWithoutDetaching($randomCourses);
        }
    }
}
