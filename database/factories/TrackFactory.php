<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Track;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Track>
 */
class TrackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'title' => ucwords($title),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'artist' => fake()->name(),
            'album' => 'Tembang Pantura',
            'release_year' => fake()->numberBetween(2015, 2026),
            'duration_seconds' => fake()->numberBetween(150, 320),
            'access_type' => 'free',
            'audio_url' => '/audio/demo-track.mp3',
            'cover_url' => '/images/covers/track-default.jpg',
            'genre' => 'Pop Jawa',
            'lyrics' => null,
            'description' => fake()->sentence(),
            'plays_count' => fake()->numberBetween(0, 10000),
            'featured' => false,
        ];
    }

    public function vip(): static
    {
        return $this->state(fn (array $attributes): array => [
            'access_type' => 'vip',
        ]);
    }
}
