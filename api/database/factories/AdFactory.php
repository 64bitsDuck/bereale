<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AdFactory extends Factory
{
    public function definition(): array
    {
        // Random coordinates around Nice/Côte d'Azur
        $cities = [
            ['city' => 'Nice', 'lat' => 43.7102, 'lng' => 7.2620],
            ['city' => 'Cannes', 'lat' => 43.5528, 'lng' => 7.0174],
            ['city' => 'Antibes', 'lat' => 43.5804, 'lng' => 7.1283],
            ['city' => 'Menton', 'lat' => 43.7773, 'lng' => 7.5007],
            ['city' => 'Grasse', 'lat' => 43.6588, 'lng' => 6.9230],
            ['city' => 'Vence', 'lat' => 43.7227, 'lng' => 7.1121],
        ];

        $location = $this->faker->randomElement($cities);

        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(),
            'image' => null,
            'city' => $location['city'],
            'lat' => $location['lat'] + $this->faker->randomFloat(4, -0.05, 0.05),
            'lng' => $location['lng'] + $this->faker->randomFloat(4, -0.05, 0.05),
            'user_id' => \App\Models\User::inRandomOrder()->first()->id,
        ];
    }
}