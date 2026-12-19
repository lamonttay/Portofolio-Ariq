<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Technology;

class TechnologyController extends Controller
{
    public function index()
    {
        $technologies = Technology::withCount('projects')
            ->orderBy('name')
            ->get()
            ->map(fn ($tech) => [
                'id'             => $tech->id,
                'name'           => $tech->name,
                'slug'           => $tech->slug,
                'projects_count' => $tech->projects_count,
            ]);

        return response()->json(['data' => $technologies]);
    }
}
