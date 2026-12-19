<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_endpoint_returns_json_list(): void
    {
        Project::factory()->count(2)->create();

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['title', 'slug']]]);
    }

    public function test_project_detail_endpoint_finds_by_slug(): void
    {
        $project = Project::factory()->create();

        $this->getJson('/api/projects/' . $project->slug)
            ->assertOk()
            ->assertJsonPath('data.slug', $project->slug);
    }

    public function test_categories_endpoint_returns_json(): void
    {
        Category::factory()->count(2)->create();

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['id', 'slug']]]);
    }

    public function test_generic_item_and_tag_aliases_return_portfolio_resources(): void
    {
        $project = Project::factory()->create();
        Technology::create(['name' => 'Laravel', 'slug' => 'laravel']);

        $this->getJson('/api/items')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['title', 'slug']]]);

        $this->getJson('/api/items/' . $project->slug)
            ->assertOk()
            ->assertJsonPath('data.slug', $project->slug);

        $this->getJson('/api/tags')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['id', 'name', 'slug']]]);
    }
}
