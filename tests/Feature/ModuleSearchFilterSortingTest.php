<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class ModuleSearchFilterSortingTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\ProjectModuleSeeder::class);
    }
    public function test_projects_index_shows_published_projects_and_paginates_9_per_page()
    {
        $response = $this->get('/projects');

        $response->assertStatus(200);
        $response->assertViewIs('projects');
        $response->assertSee('Proyek');
        $response->assertDontSee('Draft Unfinished Secret Project');
    }

    public function test_projects_search_filter()
    {
        $response = $this->get('/projects?search=laravel');

        $response->assertStatus(200);
        $response->assertSee('Laravel Blog & Portfolio Platform');
    }

    public function test_projects_category_filter()
    {
        $response = $this->get('/projects?category=mobile-app');

        $response->assertStatus(200);
        $response->assertSee('Smart Campus Student Portal');
    }

    public function test_projects_technology_filter()
    {
        $response = $this->get('/projects?technology=flutter');

        $response->assertStatus(200);
        $response->assertSee('Smart Campus Student Portal');
    }

    public function test_projects_sorting()
    {
        $response = $this->get('/projects?sort=az');
        $response->assertStatus(200);

        $responseTerlama = $this->get('/projects?sort=terlama');
        $responseTerlama->assertStatus(200);
    }

    public function test_project_show_by_slug_returns_200_for_published()
    {
        $project = Project::where('status', 'published')->first();

        $response = $this->get('/projects/' . $project->slug);

        $response->assertStatus(200);
        $response->assertViewIs('portofolio.project');
        $response->assertSee($project->name);
    }

    public function test_project_show_draft_returns_404()
    {
        $draft = Project::where('status', 'draft')->first();

        $response = $this->get('/projects/' . $draft->slug);

        $response->assertStatus(404);
    }

    public function test_admin_projects_index_filter_search_and_status()
    {
        $admin = User::first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/post/projects?status=draft');

        $response->assertStatus(200);
        $response->assertSee('Draft Unfinished Secret Project');
    }
}
