<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Userinfo;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Userinfo>
 */
class UserinfoFactory extends Factory
{
    protected $model=Userinfo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => $this->faker->randomElement([1,2,3,4,5,6,7,8,9,10]),
        ];
    }
}
