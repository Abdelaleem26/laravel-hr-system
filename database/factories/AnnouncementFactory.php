<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnnouncementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'body' => $this->faker->paragraph(3),
            'audience' => 'all',
            'created_by' => User::factory(),
            'published_at' => now(),
            'is_pinned' => false,
        ];
    }
}
