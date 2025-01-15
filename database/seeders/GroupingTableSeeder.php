<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Grouping;
use Illuminate\Support\Facades\DB;

class GroupingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $creator_ids = DB::table('role_userinfo')
            ->join('roles', 'role_userinfo.role_id', '=', 'roles.id')
            ->whereIn('roles.name', ['Admin', 'Lehrer'])
            ->pluck('role_userinfo.userinfo_id');

        if ($creator_ids->isEmpty()) {
            $this->command->warn('No Lehrer or Admin users found. Skipping GroupingTableSeeder.');
            return;
        }

        $count = 5; // Anzahl der zu erstellenden Gruppen
        for ($i = 0; $i < $count; $i++) {
            $dummyString = $faker->lexify('???');
            Grouping::factory()->create([
                'grouping_name' => 'TestGrouping ' . $dummyString,
                'password' => 'join_' . $dummyString,
                'creator_id' => $faker->randomElement($creator_ids), // Verknüpfte IDs nutzen
            ]);
        }
    }
}
