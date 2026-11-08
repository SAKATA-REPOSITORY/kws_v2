<?php

namespace Database\Factories;

use App\Models\GalleryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryItem>
 */
class GalleryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'category' => fake()->randomElement(['situs', 'naskah', 'silaturahmi', 'pusaka', 'foto_lawas']),
            'category_label' => 'Situs & Kabuyutan',
            'period' => '1632 - 1674',
            'location' => fake()->city(),
            'badge' => 'Cagar Budaya',
            'summary' => fake()->paragraph(1),
            'description' => fake()->paragraph(3),
            'figure' => fake()->name(),
            'image_url' => '/images/logo-kws.png',
            'likes_count' => fake()->numberBetween(10, 200),
            'is_featured' => true,
        ];
    }
}
