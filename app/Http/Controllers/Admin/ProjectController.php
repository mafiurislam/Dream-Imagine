<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::orderBy('sort_order')->orderBy('id')->get(),
            'categories' => Project::categories(),
            'settings' => SiteSetting::allKeyed(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $categories = Project::categories();
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'in:' . implode(',', array_keys($categories))],
            'location' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = ImageUploadService::upload($request->file('image_file'), 'projects');

        Project::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'category_label' => $categories[$validated['category']],
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'is_featured' => $request->boolean('is_featured', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Portfolio project added!');
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $categories = Project::categories();
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'in:' . implode(',', array_keys($categories))],
            'location' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $project->image_path;
        if ($request->hasFile('image_file')) {
            $imagePath = ImageUploadService::upload($request->file('image_file'), 'projects', $project->image_path);
        }

        $project->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'category_label' => $categories[$validated['category']],
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Portfolio project updated!');
    }

    public function destroy(Project $project): RedirectResponse
    {
        ImageUploadService::deleteIfUploaded($project->image_path);
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Portfolio project deleted.');
    }
}
