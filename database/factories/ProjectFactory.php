<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory {
    public function definition(): array {
        return [
            'title_id' => $this->faker->sentence(3),
            'title_en' => $this->faker->sentence(3),
            'client' => $this->faker->company(),
            'category' => 'civil',
            'description_id' => $this->faker->paragraph(),
            'location' => $this->faker->city(),
            'featured' => false,
            'images' => [],
        ];
    }
}
