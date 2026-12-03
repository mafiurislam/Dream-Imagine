<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::orderBy('sort_order')->orderBy('id')->get(),
            'settings' => SiteSetting::allKeyed(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_badge' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:160'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'features' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = ImageUploadService::upload($request->file('image_file'), 'services');

        Service::create([
            'category_badge' => $validated['category_badge'],
            'title' => $validated['title'],
            'short_description' => $validated['short_description'] ?? null,
            'features' => $validated['features'] ?? null,
            'image_path' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'New interior service created!');
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'category_badge' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:160'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'features' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $service->image_path;
        if ($request->hasFile('image_file')) {
            $imagePath = ImageUploadService::upload($request->file('image_file'), 'services', $service->image_path);
        }

        $service->update([
            'category_badge' => $validated['category_badge'],
            'title' => $validated['title'],
            'short_description' => $validated['short_description'] ?? null,
            'features' => $validated['features'] ?? null,
            'image_path' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully!');
    }

    public function destroy(Service $service): RedirectResponse
    {
        ImageUploadService::deleteIfUploaded($service->image_path);
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service removed.');
    }
}
