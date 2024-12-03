<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Card;
use App\Models\Category;

class CardCategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cards = Card::all();
        $categories = Category::all();

        foreach ($cards as $card) {
            // Wähle zufällig 1 bis 3 Categories für card
            $randomCategory = $categories->random(rand(1, 3))->pluck('id');
            
            // categories zuweisen
            $card->categories()->syncWithoutDetaching($randomCategory);
        }
    }
}
