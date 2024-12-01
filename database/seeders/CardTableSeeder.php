<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Card;
use App\Models\Stack;

class CardTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Card::factory()->count(25)->create();

        $faker = Faker::create();
        $stack_ids = collect(Stack::all()->pluck('id'));

        $count = 25;
        for ($i = 0; $i < $count; $i++) {
            $dummyString = $faker->lexify('???');
            Card::factory()->create([
                'question' => 'TestQuestion ' . $dummyString,
                'answer' => 'TestAnswer ' . $dummyString,
                'stack_id' => $faker->randomElement($stack_ids)
            ]);
        }
    }
}
