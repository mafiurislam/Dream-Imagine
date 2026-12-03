<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $query = Consultation::latest();

        if (in_array($status, ['new', 'contacted', 'completed'], true)) {
            $query->where('status', $status);
        }

        return view('admin.consultations.index', [
            'consultations' => $query->get(),
            'filterStatus' => $status,
            'counts' => [
                'all' => Consultation::count(),
                'new' => Consultation::where('status', 'new')->count(),
                'contacted' => Consultation::where('status', 'contacted')->count(),
                'completed' => Consultation::where('status', 'completed')->count(),
            ],
            'settings' => SiteSetting::allKeyed(),
        ]);
    }

    public function update(Request $request, Consultation $consultation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,completed'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $consultation->update($validated);

        return redirect()->route('admin.consultations.index')
            ->with('success', 'Lead status updated!');
    }

    public function destroy(Consultation $consultation): RedirectResponse
    {
        $consultation->delete();

        return redirect()->route('admin.consultations.index')
            ->with('success', 'Consultation lead deleted.');
    }
}
