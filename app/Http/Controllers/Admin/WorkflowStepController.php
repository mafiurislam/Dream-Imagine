<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\WorkflowStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkflowStepController extends Controller
{
    public function index(): View
    {
        return view('admin.workflow.index', [
            'steps' => WorkflowStep::orderBy('sort_order')->orderBy('id')->get(),
            'settings' => SiteSetting::allKeyed(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'step_number' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        WorkflowStep::create([
            'step_number' => $validated['step_number'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'icon' => $validated['icon'] ?: 'fa-compass-drafting',
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.workflow.index')
            ->with('success', 'Workflow step added!');
    }

    public function update(Request $request, WorkflowStep $workflowStep): RedirectResponse
    {
        $validated = $request->validate([
            'step_number' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $workflowStep->update([
            'step_number' => $validated['step_number'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'icon' => $validated['icon'] ?: 'fa-compass-drafting',
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.workflow.index')
            ->with('success', 'Workflow step updated!');
    }

    public function destroy(WorkflowStep $workflowStep): RedirectResponse
    {
        $workflowStep->delete();

        return redirect()->route('admin.workflow.index')
            ->with('success', 'Workflow step deleted.');
    }
}
