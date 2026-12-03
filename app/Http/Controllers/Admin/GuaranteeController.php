<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guarantee;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuaranteeController extends Controller
{
    public function index(): View
    {
        return view('admin.guarantees.index', [
            'guarantees' => Guarantee::orderBy('sort_order')->orderBy('id')->get(),
            'settings' => SiteSetting::allKeyed(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Guarantee::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'icon' => $validated['icon'] ?: 'fa-shield-halved',
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.guarantees.index')
            ->with('success', 'Guarantee highlight added!');
    }

    public function update(Request $request, Guarantee $guarantee): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $guarantee->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'icon' => $validated['icon'] ?: 'fa-shield-halved',
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.guarantees.index')
            ->with('success', 'Guarantee highlight updated!');
    }

    public function destroy(Guarantee $guarantee): RedirectResponse
    {
        $guarantee->delete();

        return redirect()->route('admin.guarantees.index')
            ->with('success', 'Guarantee highlight removed.');
    }
}
