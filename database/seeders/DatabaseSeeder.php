<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin dan User Biasa (Modul Pertemuan 9)
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User Biasa',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        // 2. Kategori Proyek
        $catWeb = Category::updateOrCreate(['slug' => 'web-development'], ['name' => 'Web Development']);
        $catMobile = Category::updateOrCreate(['slug' => 'mobile-apps'], ['name' => 'Mobile Apps']);
        $catCloud = Category::updateOrCreate(['slug' => 'cloud-devops'], ['name' => 'Cloud & DevOps']);

        // 3. Skill & Tingkat Kemampuan (Latihan Mandiri: Skill Teratas)
        Skill::updateOrCreate(['name' => 'Laravel / PHP'], ['level' => 95]);
        Skill::updateOrCreate(['name' => 'PostgreSQL & SQLite'], ['level' => 90]);
        Skill::updateOrCreate(['name' => 'Tailwind CSS & Blade'], ['level' => 88]);
        Skill::updateOrCreate(['name' => 'RESTful API & Sanctum'], ['level' => 85]);
        Skill::updateOrCreate(['name' => 'Git & Docker'], ['level' => 80]);

        // 4. Teknologi
        Technology::updateOrCreate(['name' => 'Laravel 12'], ['slug' => 'laravel-12']);
        Technology::updateOrCreate(['name' => 'PHP 8.3'], ['slug' => 'php-8-3']);
        Technology::updateOrCreate(['name' => 'Tailwind CSS'], ['slug' => 'tailwind-css']);
        Technology::updateOrCreate(['name' => 'SQLite'], ['slug' => 'sqlite']);

        // 5. Sample Projects (Published & Draft) - Memenuhi Published + Draft = Total Projects
        Project::updateOrCreate(
            ['title' => 'Personal Portfolio Web'],
            [
                'slug' => 'personal-portfolio-web',
                'description' => 'Aplikasi web portofolio modern menggunakan Laravel 12, Tailwind CSS, otentikasi Breeze, relasi galeri gambar, dan dynamic dashboard.',
                'status' => 'published',
                'is_featured' => true,
                'category_id' => $catWeb->id,
            ]
        );

        Project::updateOrCreate(
            ['title' => 'Smart Campus Mobile Assistant'],
            [
                'slug' => 'smart-campus-mobile-assistant',
                'description' => 'Aplikasi mobile penunjang perkuliahan dan presensi digital berbasis integrasi REST API Laravel dan Flutter.',
                'status' => 'published',
                'is_featured' => true,
                'category_id' => $catMobile->id,
            ]
        );

        Project::updateOrCreate(
            ['title' => 'Automated Server Backup Bot'],
            [
                'slug' => 'automated-server-backup-bot',
                'description' => 'Sistem backup database berkala terautomasi ke cloud storage dengan notifikasi webhook Telegram.',
                'status' => 'draft',
                'is_featured' => false,
                'category_id' => $catCloud->id,
            ]
        );

        // 6. Experience & Education (Latihan Mandiri 1)
        Experience::updateOrCreate(
            ['title' => 'Junior Web Developer (Praktikum Pemrograman Web)'],
            [
                'company' => 'Departemen Teknik Elektro dan Informatika • Sekolah Vokasi UGM',
                'period' => '2026 — Sekarang',
                'description' => 'Membangun modul praktikum web, mengelola implementasi sistem Laravel, integrasi database MySQL/SQLite, dan implementasi fitur galeri upload file serta otentikasi peran.',
            ]
        );

        Experience::updateOrCreate(
            ['title' => 'Pengembang Portofolio Web Personal'],
            [
                'company' => 'Proyek Mandiri & Praktikum',
                'period' => '2025 — 2026',
                'description' => 'Mengembangkan portofolio digital personal dengan arsitektur MVC Laravel, autentikasi sesi, middleware role-based access control, dan relasi galeri file Eloquent.',
            ]
        );

        Education::updateOrCreate(
            ['institution' => 'Universitas Gadjah Mada'],
            [
                'degree' => 'Sarjana Terapan • Teknologi Rekayasa Perangkat Lunak',
                'period' => '2025 — Sekarang',
                'description' => 'Fokus studi: Pemrograman Berorientasi Objek, Basis Data Relasional, Pemrograman Web II (Laravel), Rekayasa Perangkat Lunak.',
            ]
        );

        Education::updateOrCreate(
            ['institution' => 'SMA Muhammadiyah 3 Jakarta'],
            [
                'degree' => 'Jurusan MIPA (Matematika dan Ilmu Pengetahuan Alam)',
                'period' => '2022 — 2025',
                'description' => 'Pendidikan menengah atas jurusan MIPA.',
            ]
        );

        // Data demonstrasi modul project untuk search, filter, sorting, dan pagination.
        $this->call(ProjectModuleSeeder::class);

        // Seeder posts bawaan pertemuan sebelumnya
        if (class_exists(PostTableSeeder::class)) {
            $this->call([
                PostTableSeeder::class,
                PostRandomTableSeeder::class,
            ]);
        }
    }
}
