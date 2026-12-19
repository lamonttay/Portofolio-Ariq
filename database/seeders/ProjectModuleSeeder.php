<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectModuleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori
        $catWeb = Category::updateOrCreate(['name' => 'Web Application'], ['slug' => 'web-application']);
        $catMobile = Category::updateOrCreate(['name' => 'Mobile App'], ['slug' => 'mobile-app']);
        $catDevops = Category::updateOrCreate(['name' => 'DevOps & Tooling'], ['slug' => 'devops']);

        // 2. Teknologi
        $techLaravel = Technology::updateOrCreate(['name' => 'Laravel'], ['slug' => 'laravel']);
        $techTailwind = Technology::updateOrCreate(['name' => 'Tailwind CSS'], ['slug' => 'tailwind-css']);
        $techVue = Technology::updateOrCreate(['name' => 'Vue.js'], ['slug' => 'vue-js']);
        $techFlutter = Technology::updateOrCreate(['name' => 'Flutter'], ['slug' => 'flutter']);
        $techDocker = Technology::updateOrCreate(['name' => 'Docker'], ['slug' => 'docker']);

        // Data contoh cukup untuk demo katalog dan pagination (termasuk 20 project total dari DatabaseSeeder).
        $sampleProjects = [
            [
                'name' => 'Laravel Blog & Portfolio Platform',
                'category_id' => $catWeb->id,
                'short_description' => 'Platform blogging dan showcase portofolio modern dengan Laravel dan Tailwind.',
                'description' => 'Aplikasi web portofolio lengkap dengan otentikasi, manajemen postingan, dynamic search, galeri foto, dan dashboard analytics.',
                'status' => 'published',
                'project_date' => '2026-03-10',
                'project_url' => 'https://example.com/laravel-blog',
                'repository_url' => 'https://github.com/ariq/laravel-blog',
                'technologies' => [$techLaravel->id, $techTailwind->id]
            ],
            [
                'name' => 'Laravel RESTful E-Commerce API',
                'category_id' => $catWeb->id,
                'short_description' => 'Backend API service untuk toko online berbasis Laravel dan Sanctum.',
                'description' => 'RESTful API untuk e-commerce yang mencakup manajemen produk, keranjang belanja, checkout, serta integrasi payment gateway.',
                'status' => 'published',
                'project_date' => '2026-04-15',
                'project_url' => 'https://example.com/ecommerce-api',
                'repository_url' => 'https://github.com/ariq/laravel-ecommerce-api',
                'technologies' => [$techLaravel->id, $techDocker->id]
            ],
            [
                'name' => 'Smart Campus Student Portal',
                'category_id' => $catMobile->id,
                'short_description' => 'Aplikasi portal akademik mobile terintegrasi dengan backend Laravel.',
                'description' => 'Aplikasi mobile untuk mahasiswa melihat jadwal kuliah, nilai semester, presensi QR code, dan pengumuman kampus.',
                'status' => 'published',
                'project_date' => '2026-05-01',
                'project_url' => null,
                'repository_url' => 'https://github.com/ariq/smart-campus',
                'technologies' => [$techFlutter->id, $techLaravel->id]
            ],
            [
                'name' => 'Vue Laravel Realtime Chat Application',
                'category_id' => $catWeb->id,
                'short_description' => 'Aplikasi perpesanan instan real-time dengan WebSockets dan Vue.js.',
                'description' => 'Aplikasi chat room dan private messaging yang dibangun menggunakan Laravel Reverb / Pusher dan front-end Vue 3.',
                'status' => 'published',
                'project_date' => '2026-06-20',
                'project_url' => 'https://example.com/realtime-chat',
                'repository_url' => 'https://github.com/ariq/realtime-chat',
                'technologies' => [$techLaravel->id, $techVue->id, $techTailwind->id]
            ],
            [
                'name' => 'Automated Server Health Monitoring Agent',
                'category_id' => $catDevops->id,
                'short_description' => 'Monitoring daemon dan CLI untuk memantau load server dan pengiriman alert.',
                'description' => 'Daemon server monitoring yang mengirimkan metrik CPU, memory, disk, serta notifikasi via Telegram bot saat terjadi spike.',
                'status' => 'published',
                'project_date' => '2026-07-12',
                'project_url' => null,
                'repository_url' => 'https://github.com/ariq/server-monitor',
                'technologies' => [$techDocker->id]
            ],
            [
                'name' => 'Laravel Inventory & POS Management System',
                'category_id' => $catWeb->id,
                'short_description' => 'Sistem kasir dan stok pergudangan untuk UMKM terintegrasi barcode scanner.',
                'description' => 'Sistem informasi manajemen stok barang, pencatatan transaksi penjualan kasir (Point of Sale), dan laporan laba rugi otomatis.',
                'status' => 'published',
                'project_date' => '2026-08-05',
                'project_url' => 'https://example.com/inventory-pos',
                'repository_url' => 'https://github.com/ariq/inventory-pos',
                'technologies' => [$techLaravel->id, $techTailwind->id]
            ],
            [
                'name' => 'Campus Event Attendance Mobile App',
                'category_id' => $catMobile->id,
                'short_description' => 'Aplikasi presensi event kampus dengan validasi geolocation dan scan QR code.',
                'description' => 'Memudahkan panitia seminar dan workshop kampus merekap kehadiran peserta secara cepat dan akurat.',
                'status' => 'published',
                'project_date' => '2026-09-18',
                'project_url' => null,
                'repository_url' => 'https://github.com/ariq/event-attendance',
                'technologies' => [$techFlutter->id]
            ],
            [
                'name' => 'Microservice Docker Deployment Pipeline',
                'category_id' => $catDevops->id,
                'short_description' => 'CI/CD pipeline otomatis dengan Docker Compose dan GitHub Actions.',
                'description' => 'Konfigurasi otomatis build container, testing suite, dan deployment ke server cloud berbasis Linux Ubuntu.',
                'status' => 'published',
                'project_date' => '2026-10-02',
                'project_url' => null,
                'repository_url' => 'https://github.com/ariq/ci-cd-docker',
                'technologies' => [$techDocker->id]
            ],
            [
                'name' => 'Personal Finance & Expense Tracker',
                'category_id' => $catWeb->id,
                'short_description' => 'Pencatatan keuangan pribadi dan visualisasi pengeluaran bulanan.',
                'description' => 'Web app untuk budgeting keuangan, pencatatan transaksi harian, dan grafik ringkasan menggunakan Chart.js.',
                'status' => 'published',
                'project_date' => '2026-10-25',
                'project_url' => 'https://example.com/finance-tracker',
                'repository_url' => 'https://github.com/ariq/finance-tracker',
                'technologies' => [$techLaravel->id, $techVue->id]
            ],
            [
                'name' => 'Interactive Learning LMS Prototype',
                'category_id' => $catWeb->id,
                'short_description' => 'Prototipe platform pembelajaran daring interaktif dengan kuis online.',
                'description' => 'Platform course online lengkap dengan fitur kuis berbatas waktu, materi video terstruktur, dan sertifikat otomatis.',
                'status' => 'published',
                'project_date' => '2026-11-01',
                'project_url' => 'https://example.com/lms-proto',
                'repository_url' => 'https://github.com/ariq/lms-proto',
                'technologies' => [$techLaravel->id, $techTailwind->id]
            ],
            [
                'name' => 'Draft Unfinished Secret Project',
                'category_id' => $catWeb->id,
                'short_description' => 'Project rahasia yang masih dalam tahap draft (tidak boleh muncul di publik).',
                'description' => 'Hanya admin yang bisa melihat project berstatus draft ini di dashboard admin.',
                'status' => 'draft',
                'project_date' => '2026-11-12',
                'project_url' => null,
                'repository_url' => null,
                'technologies' => [$techLaravel->id]
            ],
            [
                'name' => 'Community Library Management Portal',
                'category_id' => $catWeb->id,
                'short_description' => 'Katalog buku dan peminjaman untuk perpustakaan komunitas.',
                'description' => 'Portal untuk menelusuri koleksi, mengelola peminjaman, dan melihat ketersediaan buku.',
                'status' => 'published',
                'project_date' => '2026-11-15',
                'project_url' => 'https://example.com/community-library',
                'repository_url' => 'https://github.com/ariq/community-library',
                'technologies' => [$techLaravel->id, $techTailwind->id]
            ],
            [
                'name' => 'Campus Room Booking System',
                'category_id' => $catWeb->id,
                'short_description' => 'Sistem reservasi ruang kelas dan fasilitas kampus.',
                'description' => 'Aplikasi untuk melihat ketersediaan ruang, mengajukan reservasi, dan mengelola persetujuan.',
                'status' => 'published',
                'project_date' => '2026-11-18',
                'project_url' => 'https://example.com/room-booking',
                'repository_url' => 'https://github.com/ari/room-booking',
                'technologies' => [$techLaravel->id, $techVue->id]
            ],
            [
                'name' => 'Local Food Delivery Mobile App',
                'category_id' => $catMobile->id,
                'short_description' => 'Aplikasi pemesanan makanan dari usaha lokal.',
                'description' => 'Aplikasi mobile untuk menjelajahi menu, membuat pesanan, dan memantau status pengantaran.',
                'status' => 'published',
                'project_date' => '2026-11-21',
                'project_url' => null,
                'repository_url' => 'https://github.com/ari/local-food-app',
                'technologies' => [$techFlutter->id, $techLaravel->id]
            ],
            [
                'name' => 'Student Organization Event Catalog',
                'category_id' => $catMobile->id,
                'short_description' => 'Katalog acara dan kegiatan organisasi mahasiswa.',
                'description' => 'Membantu mahasiswa mencari acara, menyimpan agenda, dan mendaftar kegiatan kampus.',
                'status' => 'published',
                'project_date' => '2026-11-24',
                'project_url' => null,
                'repository_url' => 'https://github.com/ari/student-event-catalog',
                'technologies' => [$techFlutter->id, $techVue->id]
            ],
            [
                'name' => 'Container Log Insights Dashboard',
                'category_id' => $catDevops->id,
                'short_description' => 'Dashboard ringkas untuk menelusuri log container.',
                'description' => 'Mengumpulkan log layanan Docker dan menyediakan pencarian serta ringkasan error.',
                'status' => 'published',
                'project_date' => '2026-11-27',
                'project_url' => null,
                'repository_url' => 'https://github.com/ari/container-log-insights',
                'technologies' => [$techDocker->id, $techLaravel->id]
            ],
            [
                'name' => 'Personal Knowledge Base',
                'category_id' => $catWeb->id,
                'short_description' => 'Aplikasi untuk menyimpan dan mengelompokkan catatan belajar.',
                'description' => 'Knowledge base dengan pencarian, kategori, dan editor catatan yang sederhana.',
                'status' => 'published',
                'project_date' => '2026-11-30',
                'project_url' => 'https://example.com/knowledge-base',
                'repository_url' => 'https://github.com/ari/knowledge-base',
                'technologies' => [$techLaravel->id, $techTailwind->id, $techVue->id]
            ]
        ];

        foreach ($sampleProjects as $data) {
            $techs = $data['technologies'];
            unset($data['technologies']);
            $data['title'] = $data['name'];
            $data['slug'] = Str::slug($data['name']);

            $project = Project::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            $project->technologies()->sync($techs);
        }
    }
}
