<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Consultation;
use App\Models\Guarantee;
use App\Models\HeroSlide;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\WorkflowStep;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'hero_slides' => HeroSlide::count(),
                'services' => Service::count(),
                'projects' => Project::count(),
                'testimonials' => Testimonial::count(),
                'leads_total' => Consultation::count(),
                'leads_new' => Consultation::where('status', 'new')->count(),
                'workflow_steps' => WorkflowStep::count(),
                'guarantees' => Guarantee::count(),
            ],
            'recentLeads' => Consultation::latest()->take(6)->get(),
            'settings' => SiteSetting::allKeyed(),
        ]);
    }

    public function editSection(string $section): View
    {
        $allowed = ['brand', 'contact', 'hero', 'services_section', 'portfolio_section', 'why_us', 'testimonials_section', 'consultation_section'];
        abort_unless(in_array($section, $allowed, true), 404);

        return view('admin.sections.' . $section, [
            'settings' => SiteSetting::allKeyed(),
            'activeSection' => $section,
        ]);
    }

    public function updateSection(Request $request, string $section): RedirectResponse
    {
        $allowed = ['brand', 'contact', 'hero', 'services_section', 'portfolio_section', 'why_us', 'testimonials_section', 'consultation_section'];
        abort_unless(in_array($section, $allowed, true), 404);

        $current = SiteSetting::allKeyed();

        $fieldMap = [
            'brand' => [
                'site_name', 'site_tagline', 'meta_description', 'accent_color',
                'footer_about', 'copyright_text', 'footer_credit', 'qr_url', 'qr_label',
            ],
            'contact' => [
                'top_bar_text', 'location_short', 'phone', 'whatsapp_number',
                'email', 'studio_address', 'studio_hours', 'facebook_url', 'instagram_url', 'youtube_url',
            ],
            'hero' => [
                'hero_eyebrow', 'hero_title_line1', 'hero_title_highlight', 'hero_subtitle',
                'hero_primary_cta', 'hero_secondary_cta',
                'hero_stat_1_num', 'hero_stat_1_label', 'hero_stat_2_num', 'hero_stat_2_label',
                'hero_stat_3_num', 'hero_stat_3_label', 'hero_stat_4_num', 'hero_stat_4_label',
            ],
            'services_section' => [
                'services_label', 'services_title', 'services_accent', 'services_description',
                'banner_badge', 'banner_title', 'banner_text', 'banner_cta_text',
            ],
            'portfolio_section' => [
                'portfolio_label', 'portfolio_title', 'portfolio_accent', 'portfolio_description',
                'callout_title', 'callout_text',
            ],
            'why_us' => [
                'why_us_label', 'why_us_title', 'why_us_accent', 'why_us_description',
            ],
            'testimonials_section' => [
                'testimonials_label', 'testimonials_title', 'testimonials_accent', 'testimonials_description',
                'rating_score', 'happy_clients_text', 'reviews_badge_text',
            ],
            'consultation_section' => [
                'consultation_label', 'consultation_title', 'consultation_accent', 'consultation_description',
                'consultation_panel_title', 'consultation_panel_text',
                'consultation_form_title', 'consultation_form_subtitle', 'consultation_form_button',
            ],
        ];

        $request->validate([
            'logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'favicon_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,ico', 'max:2048'],
            'qr_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'why_us_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $updates = [];
        foreach ($fieldMap[$section] as $field) {
            if ($request->has($field)) {
                $updates[$field] = $request->input($field);
            }
        }

        if ($section === 'brand') {
            if ($request->hasFile('logo_file')) {
                $updates['logo_path'] = ImageUploadService::upload(
                    $request->file('logo_file'),
                    'brand',
                    $current['logo_path'] ?? null
                );
            }
            if ($request->hasFile('favicon_file')) {
                $updates['favicon_path'] = ImageUploadService::upload(
                    $request->file('favicon_file'),
                    'brand',
                    $current['favicon_path'] ?? null
                );
            }
            if ($request->hasFile('qr_file')) {
                $updates['qr_image_path'] = ImageUploadService::upload(
                    $request->file('qr_file'),
                    'brand',
                    $current['qr_image_path'] ?? null
                );
            }
        }

        if ($section === 'why_us' && $request->hasFile('why_us_image_file')) {
            $updates['why_us_image_path'] = ImageUploadService::upload(
                $request->file('why_us_image_file'),
                'sections',
                $current['why_us_image_path'] ?? null
            );
        }

        if (! empty($updates)) {
            SiteSetting::setMany($section, $updates);
        }

        return redirect()->route('admin.section.edit', $section)
            ->with('success', 'Changes saved and published to the live website!');
    }

    public function account(Request $request): View
    {
        /** @var Admin $admin */
        $admin = $request->attributes->get('adminUser');

        return view('admin.account', [
            'admin' => $admin,
            'settings' => SiteSetting::allKeyed(),
        ]);
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = $request->attributes->get('adminUser');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'username' => ['required', 'string', 'min:3', 'max:60', 'regex:/^[A-Za-z0-9._@-]+$/'],
            'new_password' => ['nullable', 'string', 'min:4', 'max:100', 'confirmed'],
        ], [
            'username.regex' => 'Username may only contain letters, numbers, dots, underscores, @ or hyphens (no spaces).',
        ]);

        // Completely replace existing credentials with the newly saved credentials
        $admin->name = trim($validated['name']);
        $admin->username = trim($validated['username']);

        if (! empty($validated['new_password'])) {
            $admin->password = Hash::make($validated['new_password']);
        }

        $admin->save();

        // Remove any stray/old admin rows so only the newly saved credentials exist
        Admin::where('id', '!=', $admin->id)->delete();

        $request->session()->put('dream_admin_id', $admin->id);

        return redirect()->route('admin.account')
            ->with('success', 'Admin login credentials updated! Old username/password has been replaced and your new credentials are saved.');
    }
}
