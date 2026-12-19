<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Http\Resources\ProjectResource;
use Illuminate\Support\Facades\Schema;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $hasTitle = Schema::hasColumn('projects', 'title');

        $projects = Project::with(['category', 'technologies'])
            ->where('status', 'published')
            ->when($request->search, function ($q, $s) use ($hasTitle) {
                $q->where(function ($w) use ($s, $hasTitle) {
                    $w->where('name', 'like', "%{$s}%")
                      ->orWhere('short_description', 'like', "%{$s}%")
                      ->orWhere('description', 'like', "%{$s}%");
                    if ($hasTitle) {
                        $w->orWhere('title', 'like', "%{$s}%");
                    }
                });
            })
            ->when($request->category, function ($q, $c) {
                $q->whereHas('category', fn ($w) => $w->where('slug', $c));
            })
            ->when($request->technology, function ($q, $t) {
                $q->whereHas('technologies', fn ($w) => $w->where('slug', $t));
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return ProjectResource::collection($projects);
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);

        return new ProjectResource($project->load(['category', 'technologies']));
    }
}
