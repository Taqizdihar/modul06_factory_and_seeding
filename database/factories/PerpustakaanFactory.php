<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PerpustakaanFactory extends Factory {
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'nama' => $this->faker->company . ' Library',
            'alamat' => $this->faker->address,
            'kota' => $this->faker->city,
        ];
    }
}
