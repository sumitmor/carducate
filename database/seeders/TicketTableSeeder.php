<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Ticket;
use App\Models\Userinfo;

class TicketTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Ticket::factory()->count(10)->create();

        $faker = Faker::create();
        $user_ids = collect(Userinfo::all()->pluck('id'));

        $count = 10;
        for ($i = 0; $i < $count; $i++) {
            //verhindert sender_id==receiver_id
            $ids = $faker->randomElements($user_ids, 2);
            Ticket::factory()->create([
                'sender_id' => $ids[0],
                'receiver_id' => $ids[1],
                'conversation_id' => 1,
                'status' => 'open',
                'msg' => $faker->text(),
            ]);
        }
    }
}
