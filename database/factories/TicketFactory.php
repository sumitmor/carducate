<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ticket;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sender_id' => $this->faker->randomElement([1,2,3,4,5,6,7,8,9,10]),
            'receiver_id' => $this->faker->randomElement([1,2,3,4,5,6,7,8,9,10]),
            'msg' => $this->faker->text()
        ];
    }
}
