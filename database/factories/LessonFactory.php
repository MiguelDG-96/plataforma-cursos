<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence,
            'platform' => $this->faker->sentence,
            'video_path' => 's1tIygvQOOk',
            'video_original_name' => 'https://youtu.be/s1tIygvQOOk?si=dhE34WgfGTQfyWyW',
            'image_path' => 'https://img.youtube.com/vi/s1tIygvQOOk/0.jpg',
            'description' => $this->faker->paragraph,
            'duration' => 759,
            'is_processed' => 1,
            
        ];
    }
}
