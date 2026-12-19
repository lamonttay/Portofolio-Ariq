# Portfolio Ariq

Aplikasi portofolio berbasis Laravel 12 dengan halaman publik, dashboard admin, pengelolaan project dan gallery, autentikasi, REST API, cache, dan antrean notifikasi kontak.

## Kebutuhan

- PHP 8.2 atau lebih baru dengan ekstensi PDO yang sesuai database
- Composer
- Node.js dan npm
- SQLite untuk pengembangan lokal (default), atau MariaDB/MySQL untuk deployment

## Setup lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
php artisan migrate --seed
php artisan storage:link
npm run build
```

Di Windows PowerShell, ganti `cp .env.example .env` dengan `Copy-Item .env.example .env`. File `database/database.sqlite` sudah disediakan; jika belum ada, buat file tersebut dan pastikan `DB_CONNECTION=sqlite` di `.env`.

Untuk menjalankan aplikasi dan worker queue selama pengembangan:

```bash
composer run dev
```

Atau jalankan proses terpisah dengan `php artisan serve`, `php artisan queue:work`, dan `npm run dev`.

Seeder membuat akun demo:

- Admin: `admin@example.com` / `password123`
- User: `user@example.com` / `password123`

Ganti kredensial demo sebelum aplikasi dipakai di server yang dapat diakses publik. Jangan commit `.env` atau rahasia deployment.

## Fitur utama

- Halaman project publik dengan pencarian, kategori, teknologi, sorting, dan pagination.
- Dashboard dan CRUD admin yang dibatasi middleware `auth` dan `admin`.
- Upload thumbnail dan beberapa gambar gallery ke disk `public`.
- REST API project, kategori, dan teknologi dengan rate limiting.
- Cache untuk data halaman publik dan job antrean untuk notifikasi kontak.

## Endpoint API

Semua endpoint katalog publik memakai rate limit `portfolio-api`.

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| `GET` | `/api/projects` | Daftar project yang dipublikasikan dalam format resource JSON |
| `GET` | `/api/projects/{slug}` | Detail project berdasarkan slug |
| `GET` | `/api/items` | Alias daftar project |
| `GET` | `/api/items/{slug}` | Alias detail project |
| `GET` | `/api/categories` | Daftar kategori beserta jumlah project |
| `GET` | `/api/technologies` | Daftar teknologi beserta jumlah project |
| `GET` | `/api/tags` | Alias teknologi sebagai tag project |
| `GET` | `/api/user` | Data user terautentikasi; membutuhkan token Sanctum |

Di project ini, project berperan sebagai item katalog portofolio dan teknologi sebagai tag. Endpoint domain-spesifik dan alias generik sama-sama tersedia.

## ERD

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string role
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug UK
    }
    PROJECTS {
        bigint id PK
        bigint category_id FK
        string title
        string slug UK
        string status
        date project_date
        string thumbnail
    }
    TECHNOLOGIES {
        bigint id PK
        string name
        string slug UK
    }
    PROJECT_TECHNOLOGY {
        bigint project_id PK, FK
        bigint technology_id PK, FK
    }
    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
    }
    POSTS {
        bigint id PK
        string title
        string status
        datetime deleted_at
    }
    CONTACTS {
        bigint id PK
        string name
        string email
        boolean is_read
    }
    SKILLS {
        bigint id PK
        string name
        int level
    }
    CATEGORIES ||--o{ PROJECTS : categorizes
    PROJECTS ||--o{ PROJECT_IMAGES : contains
    PROJECTS ||--o{ PROJECT_TECHNOLOGY : tagged_with
    TECHNOLOGIES ||--o{ PROJECT_TECHNOLOGY : labels
```

## Queue dan storage

Queue lokal memakai database. Pastikan migrasi sudah dijalankan dan worker berjalan agar job kontak diproses:

```bash
php artisan queue:work
```

Upload disimpan pada `storage/app/public`; `php artisan storage:link` membuat file dapat diakses melalui `public/storage`. Pada deployment, simpan direktori `storage` secara persisten dan pastikan pengguna web dapat menulis ke `storage` serta `bootstrap/cache`.

## Deployment dengan Docker Compose

1. Salin `.env.docker.example` menjadi `.env.docker`, lalu isi `APP_KEY` dan ganti password database bawaan.
2. Bangun dan jalankan layanan: `docker compose --env-file .env.docker up -d --build`.
3. Jalankan migrasi pada container aplikasi: `docker compose --env-file .env.docker exec app php artisan migrate --force`.
4. Seed hanya data demo bila memang dibutuhkan: `docker compose --env-file .env.docker exec app php artisan db:seed --force`.
5. Buka `http://localhost:8012`.

Compose memakai `.env.docker` tersendiri agar konfigurasi SQLite untuk pengembangan lokal tidak tertimpa. File tersebut tidak masuk Git. Layanan menjalankan worker queue terpisah dan mempertahankan database serta storage dalam named volumes. Perintah migrasi dan seeder tidak dijalankan otomatis saat container mulai, agar deployment tidak mengubah database tanpa tindakan operator.

## Test

Jalankan test suite dengan:

```bash
php artisan test
```

