<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/post/projects')->assertRedirect('/login');
        $this->get('/post/items')->assertRedirect('/login');
        $this->get('/post/categories')->assertRedirect('/login');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password-uji')]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password-uji'])
            ->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'salah']);

        $this->assertGuest();
    }

    public function test_logged_in_user_can_open_admin_projects(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/post/projects')->assertOk();
    }

    public function test_admin_can_manage_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/post/categories')->assertOk();
    }

    public function test_admin_category_update_clears_public_category_cache(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Web Application', 'slug' => 'web-application']);
        Cache::put('portfolio.categories', 'stale category list', 3600);

        $this->actingAs($admin)
            ->put(route('post.categories.update', $category), [
                'name' => 'Web Application Demo',
                'slug' => 'web-application',
            ])
            ->assertRedirect(route('post.categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Web Application Demo']);
        $this->assertFalse(Cache::has('portfolio.categories'));
    }
}
