<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Userinfo;

class UserinfoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Userinfo::factory()->count(10)->create();

        Userinfo::factory()->create([
            'user_id' => '1',
        ]);
        Userinfo::factory()->create([
            'user_id' => '2',
        ]);
        Userinfo::factory()->create([
            'user_id' => '3',
        ]);
        Userinfo::factory()->create([
            'user_id' => '4',
        ]);
        Userinfo::factory()->create([
            'user_id' => '5',
        ]);
        Userinfo::factory()->create([
            'user_id' => '6',
        ]);
        Userinfo::factory()->create([
            'user_id' => '7',
        ]);
        Userinfo::factory()->create([
            'user_id' => '8',
        ]);
        Userinfo::factory()->create([
            'user_id' => '9',
        ]);
        Userinfo::factory()->create([
            'user_id' => '10',
        ]);
    }
}
