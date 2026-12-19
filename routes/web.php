<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\PostController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

// Halaman utama portofolio & rute publik
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/education', [PortfolioController::class, 'education'])->name('education');
Route::get('/experience', [PortfolioController::class, 'experience'])->name('experience');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// Katalog & Detail Project Publik Sesuai Modul (Slide 20 & 22)
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])->name('projects.show');
Route::get('/projects-detail/{project}', [PortfolioController::class, 'show'])->name('projects.public.show');

// Route Posts: Publik hanya bisa melihat (index & show)
Route::get('posts', [PostController::class, 'index'])->name('posts.index');

// Route Posts Admin: Create, Edit, Delete, Trash (Wajib Login & Admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('posts/trash', [PostController::class, 'trash'])->name('posts.trash');
    Route::patch('posts/{id}/restore', [PostController::class, 'restore'])->name('posts.restore');
    Route::delete('posts/{id}/force-delete', [PostController::class, 'forceDelete'])->name('posts.forceDelete');
    Route::get('posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::match(['put', 'patch'], 'posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});

Route::get('posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Route Panel /post (Dilindungi Auth)
Route::prefix('post')->middleware('auth')->group(function () {
    // Dashboard dengan data agregat (Slide 3 & 6 & 27)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('post.dashboard');
    Route::post('/cache/clear', [DashboardController::class, 'clearCache'])->name('post.cache.clear');

    // Admin Contacts (Latihan Modul Pertemuan 12 - Slide 35)
    Route::get('/contacts', [ContactAdminController::class, 'index'])->name('post.contacts.index');
    Route::get('/contacts/{contact}', [ContactAdminController::class, 'show'])->name('post.contacts.show');
    Route::delete('/contacts/{contact}', [ContactAdminController::class, 'destroy'])->name('post.contacts.destroy');

    // Halaman khusus user login (Latihan Modul Pertemuan 9)
    Route::get('/profile-saya', function () {
        return view('profile-saya');
    })->name('profile.saya');

    // Route projects dilindungi auth dan middleware admin (Latihan Modul Pertemuan 9 & 10)
    Route::middleware('admin')->group(function () {
        Route::get('/items', fn () => redirect()->route('projects.index'))->name('items.index');
        Route::get('/categories', [CategoryController::class, 'index'])->name('post.categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('post.categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('post.categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('post.categories.destroy');
        Route::resource('projects', ProjectController::class);

        // Gallery routes (Slide 20, 21 & 27)
        Route::post('projects/{project}/gallery', [ProjectGalleryController::class, 'store'])->name('projects.gallery.store');
        Route::put('projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'update'])->name('projects.gallery.update');
        Route::delete('projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'destroy'])->name('projects.gallery.destroy');
    });
});

// Alias dashboard untuk kemudahan navigasi
Route::get('/dashboard', fn() => redirect()->route('post.dashboard'))->middleware('auth')->name('dashboard');

// Profil Pengguna (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
