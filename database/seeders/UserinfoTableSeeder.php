<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Userinfo;

class UserinfoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Userinfo::factory()->count(10)->create();
        
        $users = collect(User::all());

        for ($i = 0; $i < sizeof($users); $i++) {
            Userinfo::factory()->create([
                'created_at' => $users[$i]->created_at,
                'updated_at' => $users[$i]->updated_at,
                'user_id' => $users[$i]->id,
            ]);
        }
    }
}