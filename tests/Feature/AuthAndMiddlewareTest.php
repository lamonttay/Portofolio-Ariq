<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_post_projects(): void
    {
        $response = $this->get('/post/projects');
        $response->assertRedirect('/login');
    }

    public function test_guest_is_redirected_to_login_when_accessing_profile_saya(): void
    {
        $response = $this->get('/post/profile-saya');
        $response->assertRedirect('/login');
    }

    public function test_register_route_is_disabled_and_returns_404(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(404);
    }

    public function test_admin_can_access_post_projects(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/post/projects');
        $response->assertStatus(200);
    }

    public function test_non_admin_user_gets_403_forbidden_on_post_projects(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/post/projects');
        $response->assertStatus(403);
    }

    public function test_non_admin_user_can_access_profile_saya(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/post/profile-saya');
        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertSee('budi@example.com');
    }

    public function test_login_redirects_to_post_projects(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/post/projects');
    }

    public function test_login_with_wrong_password_shows_error(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_user_can_logout_and_redirected_to_home(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_guest_can_view_posts_but_cannot_modify_them(): void
    {
        $post = \App\Models\Post::create([
            'title' => 'Artikel Publik',
            'description' => 'Isi artikel publik untuk pengujian.',
            'status' => 'published',
        ]);

        $this->get('/posts')
            ->assertOk()
            ->assertSee('Artikel Publik')
            ->assertDontSee('+ Add New Post');

        $this->get('/posts/' . $post->id)
            ->assertOk()
            ->assertSee('Artikel Publik');

        $this->get('/posts/create')->assertRedirect('/login');
        $this->post('/posts', ['title' => 'Test', 'description' => 'Desc'])->assertRedirect('/login');
        $this->get('/posts/' . $post->id . '/edit')->assertRedirect('/login');
        $this->put('/posts/' . $post->id, ['title' => 'Test', 'description' => 'Desc'])->assertRedirect('/login');
        $this->delete('/posts/' . $post->id)->assertRedirect('/login');
    }

    public function test_only_admin_can_create_and_edit_posts(): void
    {
        $post = \App\Models\Post::create([
            'title' => 'Artikel Admin',
            'description' => 'Isi artikel admin.',
            'status' => 'published',
        ]);

        $regularUser = User::factory()->create(['role' => 'user']);
        $adminUser = User::factory()->create(['role' => 'admin']);

        $this->actingAs($regularUser)->get('/posts/create')->assertStatus(403);
        $this->actingAs($regularUser)->get('/posts/' . $post->id . '/edit')->assertStatus(403);

        $this->actingAs($adminUser)->get('/posts/create')->assertOk();
        $this->actingAs($adminUser)->get('/posts/' . $post->id . '/edit')->assertOk();
    }
}
