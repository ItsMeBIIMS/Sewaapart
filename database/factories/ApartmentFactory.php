<?php

namespace Database\Factories;

use App\Models\Apartment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Apartment>
 */
class ApartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Apartemen '.$this->faker->word().' '.$this->faker->numberBetween(1, 99),
            'description' => $this->faker->paragraphs(3, true),
            'price' => $this->faker->numberBetween(2, 15) * 500000,
            'type' => $this->faker->randomElement(['studio', '1BR', '2BR', '3BR']),
            'status' => $this->faker->randomElement(['available', 'rented', 'maintenance', 'observation']),
            'floor' => $this->faker->numberBetween(1, 30),
            'area_sqm' => $this->faker->randomFloat(2, 20, 120),
            'address' => $this->faker->address(),
            'facilities' => $this->faker->randomElements(
                ['AC', 'WiFi', 'Parkir', 'Kolam Renang', 'Gym', 'Laundry', 'Keamanan 24 Jam', 'Lift', 'CCTV'],
                $this->faker->numberBetween(2, 6)
            ),
        ];
    }

    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'available',
        ]);
    }

    public function rented(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rented',
        ]);
    }

    public function observation(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'observation',
        ]);
    }
}
