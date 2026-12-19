<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->sentence(3);

        return [
            'category_id'       => Category::factory(),
            'name'              => $name,
            'slug'              => Str::slug($name),
            'short_description' => fake()->sentence(),
            'description'       => fake()->paragraphs(3, true),
            'status'            => 'published',
            'is_featured'       => false,
        ];
    }
}
