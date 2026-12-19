<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleRestApiAndRateLimitingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup kategori dan proyek uji
        $catWeb = Category::create(['name' => 'Web App', 'slug' => 'web-app']);
        $catMobile = Category::create(['name' => 'Mobile App', 'slug' => 'mobile-app']);

        Project::create([
            'name'              => 'Laravel API Platform',
            'title'             => 'Laravel API Platform',
            'slug'              => 'laravel-api-platform',
            'category_id'       => $catWeb->id,
            'short_description' => 'A backend REST API built with Laravel 12',
            'description'       => 'Full documentation of the REST API platform',
            'status'            => 'published',
        ]);

        Project::create([
            'name'              => 'Flutter Attendance App',
            'title'             => 'Flutter Attendance App',
            'slug'              => 'flutter-attendance-app',
            'category_id'       => $catMobile->id,
            'short_description' => 'Cross-platform mobile application',
            'description'       => 'Attendance system mobile client',
            'status'            => 'published',
        ]);

        Project::create([
            'name'              => 'Secret Draft Project',
            'title'             => 'Secret Draft Project',
            'slug'              => 'secret-draft-project',
            'category_id'       => $catWeb->id,
            'short_description' => 'Draft unreleased project',
            'description'       => 'Not published yet',
            'status'            => 'draft',
        ]);
    }

    /**
     * Latihan 1: Test endpoint /api/projects dengan search dan filter category
     */
    public function test_api_projects_returns_json_and_supports_search_and_category_filter(): void
    {
        // 1. Ambil semua published
        $response = $this->getJson('/api/projects');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['title', 'slug', 'summary', 'thumbnail', 'category', 'technologies']
                ],
                'links',
                'meta'
            ]);

        $this->assertEquals(2, count($response->json('data')));

        // 2. Filter search=laravel
        $searchResponse = $this->getJson('/api/projects?search=laravel');
        $searchResponse->assertStatus(200);
        $this->assertEquals(1, count($searchResponse->json('data')));
        $this->assertEquals('Laravel API Platform', $searchResponse->json('data.0.title'));

        // 3. Filter category=mobile-app
        $catResponse = $this->getJson('/api/projects?category=mobile-app');
        $catResponse->assertStatus(200);
        $this->assertEquals(1, count($catResponse->json('data')));
        $this->assertEquals('Flutter Attendance App', $catResponse->json('data.0.title'));

        // 4. Filter tanpa hasil mengembalikan data [] (bukan 404)
        $emptyResponse = $this->getJson('/api/projects?search=tidak-ada-kecocokan-sama-sekali');
        $emptyResponse->assertStatus(200);
        $this->assertEmpty($emptyResponse->json('data'));
    }

    /**
     * Latihan 2: Test endpoint /api/categories dengan projects_count
     */
    public function test_api_categories_returns_projects_count(): void
    {
        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'slug', 'projects_count']
                ]
            ]);

        // Kategori web-app punya 2 project (1 published + 1 draft)
        $webApp = collect($response->json('data'))->firstWhere('slug', 'web-app');
        $this->assertNotNull($webApp);
        $this->assertEquals(2, $webApp['projects_count']);

        // Kategori mobile-app punya 1 project
        $mobileApp = collect($response->json('data'))->firstWhere('slug', 'mobile-app');
        $this->assertNotNull($mobileApp);
        $this->assertEquals(1, $mobileApp['projects_count']);
    }

    /**
     * Latihan 3: Test admin contacts list dan detail pesan
     */
    public function test_admin_can_view_contacts_and_marking_as_read(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        // Buat kontak belum dibaca
        $contact = Contact::create([
            'name'    => 'Budi Santoso',
            'email'   => 'budi@example.com',
            'subject' => 'Tanya Proyek',
            'message' => 'Halo, apakah API ini terbuka untuk umum?',
            'is_read' => false,
        ]);

        // Tamu tanpa login ditolak ke /login
        $guestResponse = $this->get('/post/contacts');
        $guestResponse->assertRedirect('/login');

        // Admin login dapat melihat daftar
        $response = $this->actingAs($user)->get('/post/contacts');
        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertSee('Belum Dibaca');

        // Saat pesan dibuka di show, is_read berubah menjadi true
        $showResponse = $this->actingAs($user)->get('/post/contacts/' . $contact->id);
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Halo, apakah API ini terbuka untuk umum?');

        $this->assertTrue($contact->fresh()->is_read);
    }

    /**
     * Latihan 4: Test card messages di dashboard
     */
    public function test_dashboard_displays_total_and_unread_messages(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        Contact::create([
            'name'    => 'User 1',
            'email'   => 'user1@example.com',
            'subject' => 'Pesan 1',
            'message' => 'Pesan satu dengan minimal sepuluh karakter.',
            'is_read' => true,
        ]);

        Contact::create([
            'name'    => 'User 2',
            'email'   => 'user2@example.com',
            'subject' => 'Pesan 2',
            'message' => 'Pesan dua dengan minimal sepuluh karakter.',
            'is_read' => false,
        ]);

        $response = $this->actingAs($user)->get('/post/dashboard');
        $response->assertStatus(200);
        $response->assertViewHas('totalMessages', 2);
        $response->assertViewHas('unreadMessages', 1);
    }
}
