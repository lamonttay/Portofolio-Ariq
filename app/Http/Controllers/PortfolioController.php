<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PortfolioController extends Controller
{
    public function home()
    {
        $featured = Cache::remember('portfolio.featured', 1800, fn () =>
            Project::with('category')
                ->where('status', 'published')
                ->where('is_featured', true)
                ->latest()->take(6)->get());

        $skills = Cache::remember('portfolio.skills', 3600, fn () =>
            Skill::orderBy('name')->get());

        $view = view()->exists('portofolio.home') ? 'portofolio.home' : 'home';
        return view($view, compact('featured', 'skills'));
    }

    public function projects(Request $request)
    {
        $query = Project::with('category', 'technologies')
            ->where('status', 'published')
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) =>
                $q->whereHas('category', fn ($w) => $w->where('slug', $c)))
            ->when($request->technology, fn ($q, $t) =>
                $q->whereHas('technologies', fn ($w) => $w->where('slug', $t)));

        switch ($request->query('sort')) {
            case 'terlama':
                $query->oldest();
                break;
            case 'az':
                $query->orderBy('name');
                break;
            case 'tanggal':
                $query->orderBy('project_date', 'desc');
                break;
            default:
                $query->latest();
        }

        $projects = $query->paginate(9)->withQueryString(); // 9 item / halaman

        $categories = Cache::remember('portfolio.categories', 3600, fn () =>
            Category::orderBy('name')->get());
        $technologies = Technology::orderBy('name')->get();

        return view('projects', compact('projects', 'categories', 'technologies'));
    }

    public function experience()
    {
        $experiences = Cache::remember('portfolio.experiences', 3600, fn () =>
            Experience::orderBy('id', 'asc')->get());

        return view('experience', compact('experiences'));
    }

    public function education()
    {
        $educations = Cache::remember('portfolio.educations', 3600, fn () =>
            Education::orderBy('id', 'asc')->get());

        return view('education', compact('educations'));
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);
        $project->load('category', 'technologies', 'images');
        return view('portofolio.project', compact('project'));
    }
}
