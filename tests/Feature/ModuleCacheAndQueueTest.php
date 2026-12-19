<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ModuleCacheAndQueueTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role'     => 'admin',
        ]);
    }

    /**
     * Slide 7 & 17: Pengujian Cache Halaman Home (Featured & Skills)
     */
    public function test_home_page_caches_featured_projects_and_skills(): void
    {
        $category = Category::create(['name' => 'Web App', 'slug' => 'web-app']);

        Project::create([
            'name'              => 'Featured Web App',
            'slug'              => 'featured-web-app',
            'category_id'       => $category->id,
            'description'       => 'Full detailed description of featured web app',
            'status'            => 'published',
            'is_featured'       => true,
            'short_description' => 'A featured web application',
        ]);

        Skill::create(['name' => 'Laravel', 'level' => 95]);

        Cache::flush();
        $this->assertFalse(Cache::has('portfolio.featured'));
        $this->assertFalse(Cache::has('portfolio.skills'));

        // Muat pertama kali (MISS)
        $response1 = $this->get('/');
        $response1->assertStatus(200);

        $this->assertTrue(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.skills'));

        // Muat kedua kali (HIT - query berkurang/hilang)
        $queriesCount = 0;
        DB::listen(function () use (&$queriesCount) {
            $queriesCount++;
        });

        $response2 = $this->get('/');
        $response2->assertStatus(200);

        // Pada muatan kedua, query ke tabel projects & skills tidak dijalankan ulang
        $this->assertTrue(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.skills'));
    }

    /**
     * Slide 8: Pengujian Cache Kategori pada Halaman Projects
     */
    public function test_projects_page_caches_categories_dropdown(): void
    {
        Category::create(['name' => 'Mobile Development', 'slug' => 'mobile-dev']);

        Cache::flush();
        $this->assertFalse(Cache::has('portfolio.categories'));

        $response = $this->get('/projects');
        $response->assertStatus(200);

        $this->assertTrue(Cache::has('portfolio.categories'));
    }

    /**
     * Slide 13, 14, 16: Pengujian Cache Invalidation pada Project dan Category
     */
    public function test_cache_invalidation_when_project_and_category_are_updated(): void
    {
        $category = Category::create(['name' => 'Backend', 'slug' => 'backend']);
        $project = Project::create([
            'name'        => 'Old Project',
            'slug'        => 'old-project',
            'category_id' => $category->id,
            'description' => 'Original description',
            'status'      => 'published',
            'is_featured' => true,
        ]);

        // Isi cache
        $this->get('/');
        $this->get('/projects');
        $this->assertTrue(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.categories'));

        // Update Project via Admin -> portfolio.featured harus terhapus
        $this->actingAs($this->admin)->put(route('projects.update', $project), [
            'name'        => 'Updated Project',
            'category_id' => $category->id,
            'description' => 'Updated description',
            'status'      => 'published',
        ]);

        $this->assertFalse(Cache::has('portfolio.featured'));

        // Isi cache kembali
        $this->get('/');
        $this->get('/projects');
        $this->assertTrue(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.categories'));

        // Update Category -> DUA key harus terhapus: portfolio.categories & portfolio.featured
        $category->update(['name' => 'Backend API']);

        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertFalse(Cache::has('portfolio.featured'));
    }

    /**
     * Latihan Mandiri 1: Cache experiences dan educations lengkap dengan invalidation
     * Indikator: Query tabel itu hilang pada muatan kedua
     */
    public function test_latihan_1_cache_experiences_and_educations_with_invalidation(): void
    {
        Experience::create([
            'title'       => 'Software Engineer Intern',
            'company'     => 'Tech Corp',
            'period'      => '2025 - 2026',
            'description' => 'Backend development',
        ]);

        Education::create([
            'institution' => 'UGM',
            'degree'      => 'Sarjana Terapan TRPL',
            'period'      => '2025 - Sekarang',
            'description' => 'Rekayasa Perangkat Lunak',
        ]);

        Cache::flush();
        $this->assertFalse(Cache::has('portfolio.experiences'));
        $this->assertFalse(Cache::has('portfolio.educations'));

        // 1. Muatan pertama: query dieksekusi dan disimpan di cache
        $this->get('/experience')->assertStatus(200);
        $this->get('/education')->assertStatus(200);

        $this->assertTrue(Cache::has('portfolio.experiences'));
        $this->assertTrue(Cache::has('portfolio.educations'));

        // 2. Muatan kedua: query tabel experiences dan educations hilang
        $executedQueries = [];
        DB::listen(function ($query) use (&$executedQueries) {
            $executedQueries[] = $query->sql;
        });

        $this->get('/experience')->assertStatus(200);
        $this->get('/education')->assertStatus(200);

        $experienceQueries = array_filter($executedQueries, fn ($sql) => str_contains(strtolower($sql), 'experiences'));
        $educationQueries = array_filter($executedQueries, fn ($sql) => str_contains(strtolower($sql), 'educations'));

        $this->assertEmpty($experienceQueries, 'Query tabel experiences harus hilang pada muatan kedua.');
        $this->assertEmpty($educationQueries, 'Query tabel educations harus hilang pada muatan kedua.');

        // 3. Invalidation: Tambah/ubah experience atau education harus menghapus cache terkait
        Experience::create([
            'title'   => 'Freelance Developer',
            'company' => 'Self-Employed',
            'period'  => '2026',
        ]);
        $this->assertFalse(Cache::has('portfolio.experiences'), 'Cache portfolio.experiences harus dihapus saat data bertambah.');

        Education::create([
            'institution' => 'High School',
            'degree'      => 'MIPA',
            'period'      => '2022 - 2025',
        ]);
        $this->assertFalse(Cache::has('portfolio.educations'), 'Cache portfolio.educations harus dihapus saat data bertambah.');
    }

    /**
     * Latihan Mandiri 2: Widget Admin Status Cache (Cache::has) dan tombol bersihkan
     * Indikator: Status berubah setelah tombol ditekan
     */
    public function test_latihan_2_admin_cache_status_widget_and_clear_action(): void
    {
        // 1. Buat cache aktif
        Cache::put('portfolio.featured', 'dummy_data', 1800);
        Cache::put('portfolio.skills', 'dummy_data', 3600);
        $this->assertTrue(Cache::has('portfolio.featured'));

        // 2. Cek halaman dashboard memuat status CACHED
        $response = $this->actingAs($this->admin)->get(route('post.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Status Cache (Cache::has)');
        $response->assertSee('CACHED');

        // 3. Tekan tombol bersihkan cache via POST ke post.cache.clear
        $clearResponse = $this->actingAs($this->admin)->post(route('post.cache.clear'));
        $clearResponse->assertRedirect();

        // 4. Status berubah setelah tombol ditekan
        $this->assertFalse(Cache::has('portfolio.featured'));
        $this->assertFalse(Cache::has('portfolio.skills'));

        $refreshedDashboard = $this->actingAs($this->admin)->get(route('post.dashboard'));
        $refreshedDashboard->assertSee('MISS / KOSONG');
    }

    /**
     * Latihan Mandiri 3: Method failed() pada job yang menulis Log::error memuat ID pesan
     * Indikator: ERROR di laravel.log memuat ID pesan
     */
    public function test_latihan_3_job_failed_method_logs_error_with_contact_id(): void
    {
        $contact = Contact::create([
            'name'    => 'Budi Santoso',
            'email'   => 'budi@example.com',
            'subject' => 'Tanya Proyek',
            'message' => 'Halo, saya ingin bertanya tentang portofolio Anda.',
        ]);

        $job = new SendContactNotification($contact);

        // Setup spy untuk Log
        Log::spy();

        // Panggil method failed() secara manual seperti yang dipanggil oleh worker saat job gagal
        $exception = new \Exception('Koneksi SMTP Terputus');
        $job->failed($exception);

        // Verifikasi Log::error dipanggil dan memuat ID pesan kontak
        Log::shouldHaveReceived('error')
            ->once()
            ->withArgs(function ($message, $context) use ($contact) {
                return str_contains($message, (string)$contact->id)
                    && isset($context['contact_id'])
                    && $context['contact_id'] === $contact->id;
            });
    }

    /**
     * Latihan Mandiri 4: Widget Admin jumlah job pending dan failed
     * Indikator: Angka naik saat worker mati, turun saat jalan
     */
    public function test_latihan_4_admin_dashboard_displays_pending_and_failed_jobs(): void
    {
        config(['queue.default' => 'database']);

        // 1. Kondisi awal: tabel jobs kosong
        $this->assertEquals(0, DB::table('jobs')->count());

        $response = $this->actingAs($this->admin)->get(route('post.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Monitoring Antrean (Queue Database)');
        $response->assertSee('Pending Jobs');

        // 2. Kirim pesan contact saat worker tidak aktif -> angka di tabel jobs naik (+1)
        $this->post(route('contact.store'), [
            'name'    => 'Citra Kirana',
            'email'   => 'citra@example.com',
            'subject' => 'Kolaborasi Web',
            'message' => 'Bolehkah saya mengajak Anda berkolaborasi dalam proyek ini?',
        ]);

        $this->assertEquals(1, DB::table('jobs')->count(), 'Angka naik saat worker mati.');

        // Dashboard mencatat pending jobs = 1
        $dashboardWithJob = $this->actingAs($this->admin)->get(route('post.dashboard'));
        $dashboardWithJob->assertViewHas('pendingJobs', 1);

        // 3. Jalankan antrean (simulasi worker berjalan dan memproses job)
        $this->artisan('queue:work', ['--once' => true])->assertExitCode(0);

        // 4. Setelah worker jalan dan selesai, baris di tabel jobs dihapus (angka turun kembali)
        $this->assertEquals(0, DB::table('jobs')->count(), 'Angka turun saat worker jalan.');

        $dashboardAfterWork = $this->actingAs($this->admin)->get(route('post.dashboard'));
        $dashboardAfterWork->assertViewHas('pendingJobs', 0);
    }
}
