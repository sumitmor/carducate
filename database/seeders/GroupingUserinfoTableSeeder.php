<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Userinfo;
use App\Models\Grouping;

class GroupingUserinfoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userinfos = Userinfo::all();
        $groupings = Grouping::all();

        foreach ($userinfos as $userinfo) {
            // Wähle zufällig 1 bis 3 groupings für userinfo
            $randomGrouping = $groupings->random(rand(1, 3))->pluck('id');
            
            // courses zuweisen
            $userinfo->groupings()->syncWithoutDetaching($randomGrouping);
        }
    }
}
