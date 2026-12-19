<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostRandomTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $descriptions = [
            'Contoh konten ini digunakan untuk menguji daftar, pencarian, dan pagination pada aplikasi.',
            'Data demo membantu menampilkan beberapa halaman post tanpa perlu memasukkan data secara manual.',
            'Seeder ini membuat konten contoh yang konsisten untuk kebutuhan pengembangan dan demonstrasi.',
            'Setiap post contoh berisi ringkasan singkat agar tampilan daftar tetap mudah dibaca.',
            'Konten ini merupakan data ilustrasi untuk menunjukkan fitur aplikasi.',
        ];

        for ($i = 1; $i <= 25; $i++) {
            Post::updateOrCreate(
                ['title' => "Post Acak Contoh {$i}"],
                [
                    'description' => $descriptions[($i - 1) % count($descriptions)] . " (Contoh {$i}).",
                    'status' => 'published',
                ]
            );
        }
    }
}
