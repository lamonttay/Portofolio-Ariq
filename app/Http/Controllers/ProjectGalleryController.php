<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectGalleryController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'images'   => 'required|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096|dimensions:min_width=800',
        ]);

        if ($project->images()->count() + count($request->file('images')) > 10) {
            return back()->withErrors([
                'images' => 'Maximum 10 images allowed per project.'
            ]);
        }

        foreach ($request->file('images') as $file) {
            $project->images()->create([
                'image'      => $file->store('projects/gallery', 'public'),
                'caption'    => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'sort_order' => $project->images()->count() + 1,
            ]);
        }

        return back()->with('success', 'Gallery images uploaded successfully.');
    }

    public function update(Request $request, Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        $image->update([
            'caption' => $request->input('caption'),
        ]);

        return back()->with('success', 'Image caption updated successfully.');
    }

    public function destroy(Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Gallery image deleted successfully.');
    }
}
