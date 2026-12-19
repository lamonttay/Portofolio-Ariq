<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::with(['category', 'technologies'])
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")
                    ->orWhere('title', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")))
            ->when($request->status, fn ($q, $status) =>
                $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $categories = Category::all();
        $technologies = Technology::all();
        return view('projects.create', compact('categories', 'technologies'));
    }

    public function store(Request $request)
    {
        // Mendukung input 'name' maupun 'title'
        if (!$request->has('name') && $request->has('title')) {
            $request->merge(['name' => $request->input('title')]);
        }

        $validated = $request->validate([
            'name'              => 'required|max:255|unique:projects,name',
            'category_id'       => 'required|exists:categories,id',
            'short_description' => 'nullable|max:255',
            'description'       => 'nullable',
            'status'            => 'required|in:draft,published',
            'project_date'      => 'nullable|date',
            'is_featured'       => 'nullable|boolean',
            'project_url'       => 'nullable|url|max:255',
            'repository_url'    => 'nullable|url|max:255',
            'technologies'      => 'nullable|array',
            'technologies.*'    => 'exists:technologies,id',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
        ]);

        $validated['title'] = $validated['name'];
        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);

        $project = Project::create($validated);
        $project->technologies()->attach($technologyIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $project->load(['category', 'technologies', 'images']);
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $categories = Category::all();
        $technologies = Technology::all();
        $project->load('technologies');
        return view('projects.edit', compact('project', 'categories', 'technologies'));
    }

    public function update(Request $request, Project $project)
    {
        if (!$request->has('name') && $request->has('title')) {
            $request->merge(['name' => $request->input('title')]);
        }

        $validated = $request->validate([
            'name'              => 'required|max:255|unique:projects,name,' . $project->id,
            'category_id'       => 'required|exists:categories,id',
            'short_description' => 'nullable|max:255',
            'description'       => 'nullable',
            'status'            => 'required|in:draft,published',
            'project_date'      => 'nullable|date',
            'is_featured'       => 'nullable|boolean',
            'project_url'       => 'nullable|url|max:255',
            'repository_url'    => 'nullable|url|max:255',
            'technologies'      => 'nullable|array',
            'technologies.*'    => 'exists:technologies,id',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
        ]);

        $validated['title'] = $validated['name'];
        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            $oldThumbnail = $project->thumbnail;
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        } else {
            $oldThumbnail = null;
        }

        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);

        $project->update($validated);
        $project->technologies()->sync($technologyIds);

        if ($oldThumbnail) {
            Storage::disk('public')->delete($oldThumbnail);
        }

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $files = collect([$project->thumbnail])
            ->merge($project->images->pluck('image'))
            ->filter()
            ->all();

        $project->delete();

        Storage::disk('public')->delete($files);

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')->with('success', 'Project and all associated images deleted successfully.');
    }
}
