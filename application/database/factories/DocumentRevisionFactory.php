<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentRevisionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'content' => '# ' . $this->faker->sentence() . "\n\n" . $this->faker->paragraphs(5, true),
            'version_name' => 'Revision at ' . now()->toDateTimeString(),
        ];
    }
}