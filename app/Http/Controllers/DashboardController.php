<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProjects = Project::count();
        $totalPublished = Project::where('status', 'published')->count();
        $totalDraft = Project::where('status', 'draft')->count();
        $totalCategories = Category::count();
        $totalTechnologies = Technology::count();
        $totalSkills = Skill::count();

        // Kontak
        $totalMessages = Contact::count();
        $unreadMessages = Contact::where('is_read', false)->count();

        // Latihan Mandiri 4: Queue Monitoring (Pending & Failed Jobs)
        $pendingJobs = DB::table('jobs')->count();
        $failedJobs = DB::table('failed_jobs')->count();

        // Latihan Mandiri 2: Status Cache (Cache::has)
        $cacheKeys = [
            'portfolio.featured' => 'Project Unggulan (Home)',
            'portfolio.skills' => 'Daftar Skills (Home)',
            'portfolio.categories' => 'Daftar Kategori (Projects)',
            'portfolio.experiences' => 'Riwayat Pengalaman',
            'portfolio.educations' => 'Riwayat Pendidikan',
        ];

        $cacheStatus = [];
        foreach ($cacheKeys as $key => $label) {
            $cacheStatus[$key] = [
                'label' => $label,
                'is_cached' => Cache::has($key),
            ];
        }

        $topSkills = Skill::orderBy('level', 'desc')->take(5)->get();
        $categories = Category::withCount('projects')->get();
        $latestProjects = Project::with('category')->latest()->take(5)->get();

        return view('post.dashboard', compact(
            'totalProjects',
            'totalPublished',
            'totalDraft',
            'totalCategories',
            'totalTechnologies',
            'totalSkills',
            'totalMessages',
            'unreadMessages',
            'pendingJobs',
            'failedJobs',
            'cacheStatus',
            'topSkills',
            'categories',
            'latestProjects'
        ));
    }

    public function clearCache(Request $request)
    {
        $key = $request->input('key');
        if ($key && in_array($key, [
            'portfolio.featured',
            'portfolio.skills',
            'portfolio.categories',
            'portfolio.experiences',
            'portfolio.educations',
        ])) {
            Cache::forget($key);
            return back()->with('success', "Cache [{$key}] berhasil dibersihkan!");
        }

        Cache::forget('portfolio.featured');
        Cache::forget('portfolio.skills');
        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.experiences');
        Cache::forget('portfolio.educations');

        return back()->with('success', 'Semua cache portofolio berhasil dibersihkan.');
    }
}
