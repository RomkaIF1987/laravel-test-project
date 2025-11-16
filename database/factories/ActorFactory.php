<?php

namespace Database\Factories;

use App\Models\Actor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Actor>
 */
class ActorFactory extends Factory
{
    protected $model = Actor::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'email' => $this->faker->unique()->safeEmail,
            'description' => $this->faker->sentence(10),
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'address' => $this->faker->address,
            'gender' => $this->faker->randomElement(['male','female', null]),
            'height' => $this->faker->randomElement(['170cm','180cm', null]),
            'weight' => $this->faker->randomElement(['60kg','75kg', null]),
            'age' => $this->faker->numberBetween(18, 80),
        ];
    }
}
