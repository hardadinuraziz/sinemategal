<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Movie;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'tagline' => fake()->sentence(5),
            'synopsis' => fake()->paragraph(),
            'director' => fake()->name(),
            'cast' => fake()->name().', '.fake()->name(),
            'release_year' => fake()->numberBetween(2020, 2026),
            'duration_minutes' => fake()->numberBetween(45, 130),
            'access_type' => 'free',
            'ticket_price' => 0,
            'video_url' => '/videos/trailer-sintren.mp4',
            'trailer_url' => '/videos/trailer-sintren.mp4',
            'poster_url' => '/images/poster-sintren.jpg',
            'banner_url' => '/images/banner-vip.jpg',
            'location_tag' => 'Kota Tegal',
            'views_count' => fake()->numberBetween(10, 5000),
            'rating' => 4.8,
            'featured' => false,
        ];
    }

    public function vip(): static
    {
        return $this->state(fn (array $attributes): array => [
            'access_type' => 'vip',
            'ticket_price' => 0,
        ]);
    }

    public function ticket(int $price = 25000): static
    {
        return $this->state(fn (array $attributes): array => [
            'access_type' => 'ticket',
            'ticket_price' => $price,
        ]);
    }
}
