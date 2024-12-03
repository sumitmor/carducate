<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Category;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $count = 10;
        for ($i = 0; $i < $count; $i++) {
            $dummyString = $faker->lexify('???');
            Category::factory()->create([
                'category_name' => 'TestCategory ' . $dummyString
            ]);
        }
    }
}
