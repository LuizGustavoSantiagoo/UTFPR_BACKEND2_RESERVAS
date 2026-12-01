<?php

namespace Database\Factories;

use App\Models\Block;
use App\Models\Place;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Place>
 */
class PlaceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'block_id' => Block::factory(),
            'parent_id' => null,
            'name' => 'Sala '.fake()->unique()->numberBetween(1, 999),
            'type' => fake()->randomElement(['sala', 'laboratório', 'auditório', 'quadra']),
            'description' => fake()->sentence(),
            'capacity' => fake()->numberBetween(10, 60),
            'created_by' => User::factory(),
        ];
    }

    public function childOf(Place $parent): static
    {
        return $this->state(fn (array $attributes) => [
            'block_id' => $parent->block_id,
            'parent_id' => $parent->id,
        ]);
    }
}
