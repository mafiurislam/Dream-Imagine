<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Guarantee;
use App\Models\HeroSlide;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\WorkflowStep;
use App\Services\CmsBootstrapService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    protected function sharedData(): array
    {
        CmsBootstrapService::seedIfEmpty();

        return [
            'settings' => SiteSetting::allKeyed(),
            'servicesNav' => Service::where('is_active', true)->orderBy('sort_order')->orderBy('id')->take(6)->get(),
        ];
    }

    public function home(): View
    {
        $data = $this->sharedData();
        $data['heroSlides'] = HeroSlide::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $data['services'] = Service::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $data['projects'] = Project::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $data['categories'] = Project::categories();
        $data['workflowSteps'] = WorkflowStep::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $data['guarantees'] = Guarantee::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $data['testimonials'] = Testimonial::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        return view('frontend.home', $data);
    }

    public function services(): View
    {
        $data = $this->sharedData();
        $data['services'] = Service::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $data['workflowSteps'] = WorkflowStep::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        return view('frontend.services', $data);
    }

    public function projects(): View
    {
        $data = $this->sharedData();
        $data['projects'] = Project::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $data['categories'] = Project::categories();
        $data['testimonials'] = Testimonial::where('is_active', true)->orderBy('sort_order')->orderBy('id')->take(3)->get();

        return view('frontend.projects', $data);
    }

    public function contact(): View
    {
        $data = $this->sharedData();
        $data['guarantees'] = Guarantee::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        return view('frontend.contact', $data);
    }

    public function submitConsultation(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'location' => ['nullable', 'string', 'max:140'],
            'property_type' => ['nullable', 'string', 'max:80'],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:2000'],
            'source' => ['nullable', 'string', 'max:40'],
        ]);

        Consultation::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'location' => $validated['location'] ?? null,
            'property_type' => $validated['property_type'] ?? null,
            'budget' => $validated['budget'] ?? null,
            'message' => $validated['message'] ?? null,
            'source' => $validated['source'] ?? 'website',
            'status' => 'new',
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Thank you! Your consultation request has been saved. Our design team will reach out within 24 hours.',
            ]);
        }

        return back()->with('consultation_success', 'Thank you! Your consultation request has been received. Our team will reach out within 24 hours.');
    }
}
