<?php

namespace Database\Factories;

use App\Models\Habit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Habit>
 */
class HabitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $habits = [
            'Falar',
            'Perturbar',
            'Jogar Brawl Stars',
            'Falar sobre Brawl Stars',
            'Rir',
        ];

        return [
            'user_id' => 1,
            'name' => $this->faker->unique()->randomElement($habits),       
        ];
    }
}
