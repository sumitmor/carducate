<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Userinfo;
use App\Models\Grouping;
use Illuminate\Support\Facades\DB;

class GroupingUserinfoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Benutzer mit der Rolle "Schüler" finden
        $students = DB::table('role_userinfo')
            ->join('roles', 'role_userinfo.role_id', '=', 'roles.id')
            ->where('roles.name', 'Schüler') // Nur Schüler
            ->pluck('role_userinfo.userinfo_id'); // Hole die userinfo_id der Schüler

        $groupings = Grouping::all();

        if ($students->isEmpty() || $groupings->isEmpty()) {
            $this->command->warn('No students or groupings found. Skipping GroupingUserinfoTableSeeder.');
            return;
        }

        foreach ($students as $studentId) {
            // Filtere Gruppen, bei denen der Schüler nicht der Creator ist
            $eligibleGroupings = $groupings->filter(function ($grouping) use ($studentId) {
                return $grouping->creator_id !== $studentId;
            });

            if ($eligibleGroupings->isEmpty()) {
                continue; // Keine geeigneten Gruppen für diesen Schüler
            }

            // Zufällige Gruppen auswählen
            $randomGroupings = $eligibleGroupings->random(rand(1, min(3, $eligibleGroupings->count())))->pluck('id');

            // Benutzer den Gruppen zuweisen
            Userinfo::find($studentId)->groupings()->syncWithoutDetaching($randomGroupings);
        }
    }
}
