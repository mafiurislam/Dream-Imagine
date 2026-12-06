<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Guarantee;
use App\Models\HeroSlide;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\WorkflowStep;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class CmsBootstrapService
{
    public static function seedIfEmpty(): void
    {
        if (! Schema::hasTable('admins') || ! Schema::hasTable('site_settings')) {
            try {
                Artisan::call('migrate', ['--force' => true]);
            } catch (\Throwable $e) {
                Log::error('CMS auto-migration failed: ' . $e->getMessage());

                return;
            }

            if (! Schema::hasTable('admins') || ! Schema::hasTable('site_settings')) {
                return;
            }
        }

        if (SiteSetting::count() === 0) {
            self::seedSettings();
        }

        $resetMarkerKey = 'admin_reset_2026_12_06_done';

        try {
            if (Admin::count() === 0) {
                Admin::create([
                    'username' => 'admin12345',
                    'name' => 'Dream Imagine Admin',
                    'password' => Hash::make('admin123'),
                ]);
                SiteSetting::setMany('system', [$resetMarkerKey => '1']);
            } elseif (! SiteSetting::where('key', $resetMarkerKey)->exists()) {
                $admin = Admin::where('username', 'admin12345')->first() ?? Admin::orderBy('id')->first();
                if ($admin) {
                    Admin::where('id', '!=', $admin->id)->delete();
                    $admin->update([
                        'username' => 'admin12345',
                        'password' => Hash::make('admin123'),
                    ]);
                } else {
                    Admin::create([
                        'username' => 'admin12345',
                        'name' => 'Dream Imagine Admin',
                        'password' => Hash::make('admin123'),
                    ]);
                }
                SiteSetting::setMany('system', [$resetMarkerKey => '1']);
            }
        } catch (\Throwable $e) {
            Log::error('CMS admin bootstrap failed: ' . $e->getMessage());
        }

        if (HeroSlide::count() === 0) {
            self::seedHeroSlides();
        }

        if (Service::count() === 0) {
            self::seedServices();
        }

        if (Project::count() === 0) {
            self::seedProjects();
        }

        if (WorkflowStep::count() === 0) {
            self::seedWorkflowSteps();
        }

        if (Guarantee::count() === 0) {
            self::seedGuarantees();
        }

        if (Testimonial::count() === 0) {
            self::seedTestimonials();
        }
    }

    public static function defaultSettings(): array
    {
        return [
            'brand' => [
                'site_name' => 'Dream Imagine',
                'site_tagline' => 'Luxury Interior Design & Custom Furniture',
                'meta_description' => 'Dream Imagine is Kolkata\'s premier interior design and custom furniture studio. Explore bespoke modular kitchens, living rooms, bedrooms, and turnkey commercial interiors.',
                'logo_path' => 'images/logo.png',
                'favicon_path' => 'images/logo.png',
                'accent_color' => '#9A7B4F',
                'footer_about' => 'Dream Imagine is Kolkata\'s trusted architectural interior design and turnkey execution studio, crafting serene residential spaces, bespoke furniture, and modern commercial environments.',
                'copyright_text' => '© 2026 Dream Imagine Interior & Furniture. All Rights Reserved.',
                'footer_credit' => 'Crafted for Timeless Interiors • Kolkata & West Bengal',
                'qr_image_path' => 'images/qr-code.png',
                'qr_url' => 'https://dreamimagine.in/',
                'qr_label' => 'Scan to Visit Website',
            ],
            'contact' => [
                'top_bar_text' => 'Bespoke Architectural Interiors & Turnkey Execution',
                'location_short' => 'Kolkata & West Bengal',
                'phone' => '+91 84799 96037',
                'whatsapp_number' => '918479996037',
                'email' => 'info@dreamimagine.in',
                'studio_address' => 'Kolkata, West Bengal, India',
                'studio_hours' => 'Mon – Sat: 10:00 AM – 8:00 PM',
                'facebook_url' => '',
                'instagram_url' => '',
                'youtube_url' => '',
            ],
            'hero' => [
                'hero_eyebrow' => 'Bespoke Interiors & Custom Furniture Studio',
                'hero_title_line1' => 'Timeless Living Spaces &',
                'hero_title_highlight' => 'Architectural Craftsmanship',
                'hero_subtitle' => 'Transforming homes and workspaces across Kolkata & West Bengal with serene interior architecture, tailored modular furniture, and dependable turnkey execution.',
                'hero_primary_cta' => 'Book Free Consultation',
                'hero_secondary_cta' => 'Explore Projects',
                'hero_stat_1_num' => '1,200+',
                'hero_stat_1_label' => 'Completed Spaces',
                'hero_stat_2_num' => '15+ Yrs',
                'hero_stat_2_label' => 'Design Expertise',
                'hero_stat_3_num' => '45 Days',
                'hero_stat_3_label' => 'Turnkey Delivery',
                'hero_stat_4_num' => '4.9 / 5',
                'hero_stat_4_label' => 'Client Rating',
            ],
            'services_section' => [
                'services_label' => 'Our Interior Services',
                'services_title' => 'Thoughtful Interior Solutions',
                'services_accent' => 'Engineered for Comfort & Lasting Beauty',
                'services_description' => 'From 3D spatial planning and curated materials to factory-finished modular furniture and site execution, every detail is handled under one roof.',
                'banner_badge' => 'Personal Design Consultation',
                'banner_title' => 'Planning a Home Renovation or New Apartment Interior?',
                'banner_text' => 'Speak directly with our senior interior architects to receive a tailored floor plan review, material palette, and transparent cost estimate.',
                'banner_cta_text' => 'Schedule Design Call',
            ],
            'portfolio_section' => [
                'portfolio_label' => 'Delivered Portfolio',
                'portfolio_title' => 'Selected Interior Projects',
                'portfolio_accent' => 'Real Homes & Curated 3D Visuals',
                'portfolio_description' => 'Browse our completed residential and commercial transformations across New Town, Alipore, Salt Lake, Ballygunge, and EM Bypass.',
                'callout_title' => 'Inspired by a Design in Our Gallery?',
                'callout_text' => 'Share your floor plan with our design studio for a customized quotation tailored to your home.',
            ],
            'why_us' => [
                'why_us_label' => 'The Dream Imagine Promise',
                'why_us_title' => 'Calm Process, Precision Execution',
                'why_us_accent' => 'Built to Stand the Test of Time',
                'why_us_description' => 'We combine architectural clarity with precision German factory finishes so your interior journey feels effortless, transparent, and on schedule.',
                'why_us_image_path' => 'images/portfolio-living-1.jpg',
            ],
            'testimonials_section' => [
                'testimonials_label' => 'Client Stories',
                'testimonials_title' => 'Words From Our Homeowners',
                'testimonials_accent' => 'Real Spaces. Genuine Relationships.',
                'testimonials_description' => 'Discover why hundreds of families and business leaders across Kolkata trust Dream Imagine with their interiors.',
                'rating_score' => '4.9',
                'happy_clients_text' => '1,200+ Happy Clients',
                'reviews_badge_text' => 'Verified Google Reviews',
            ],
            'consultation_section' => [
                'consultation_label' => 'Start Your Project',
                'consultation_title' => 'Bring Your Vision to Life',
                'consultation_accent' => 'Book Your Complimentary 3D Consultation',
                'consultation_description' => 'Tell us about your apartment, villa, or workspace. Our design lead will respond within 24 hours with next steps.',
                'consultation_panel_title' => 'Direct Studio Helpline',
                'consultation_panel_text' => 'Have an upcoming handover or want to discuss material samples at our Kolkata studio? Call or message us directly.',
                'consultation_form_title' => 'Schedule Your Free 3D Consultation',
                'consultation_form_subtitle' => 'Fill in your details below and our architect will reach out within 24 hours.',
                'consultation_form_button' => 'Submit Consultation Request',
            ],
        ];
    }

    public static function seedSettings(): void
    {
        foreach (self::defaultSettings() as $group => $items) {
            SiteSetting::setMany($group, $items);
        }
    }

    public static function seedHeroSlides(): void
    {
        $slides = [
            [
                'tag' => 'Living & Dining',
                'title' => 'Grand Italian Living & Dining Suites',
                'subtitle' => 'Warm marble textures, fluted wood panelling, and serene natural lighting.',
                'image_path' => 'images/hero-bg.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'tag' => 'Modular Kitchen',
                'title' => 'Gourmet Open Modular Kitchens',
                'subtitle' => 'Ergonomic storage, quartz countertops, and soft-close German hardware.',
                'image_path' => 'images/service-kitchen.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'tag' => 'Master Bedroom',
                'title' => 'Serene Master Bedrooms & Walk-In Wardrobes',
                'subtitle' => 'Tailored upholstered headboards, warm ambient lighting, and custom cabinetry.',
                'image_path' => 'images/service-bedroom.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'tag' => 'Dining & Bar',
                'title' => 'Statement Dining & Backlit Bar Consoles',
                'subtitle' => 'Bespoke stone dining tables and curated entertainment corners.',
                'image_path' => 'images/service-dining-bar.jpg',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::create($slide);
        }
    }

    public static function seedServices(): void
    {
        $services = [
            [
                'category_badge' => 'Modular Kitchen',
                'title' => 'Gourmet Open Modular Kitchens',
                'short_description' => 'Ergonomic, clutter-free kitchens engineered with moisture-resistant materials and European fittings.',
                'features' => "Custom Storage Solutions & Tall Units\nQuartz & Granite Countertop Finishes\nPremium Soft-Close Blum Hardware\nBuilt-in Appliance Integration",
                'image_path' => 'images/service-kitchen.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'category_badge' => 'Bedroom Interiors',
                'title' => 'Modern Bedroom & Walk-in Wardrobes',
                'short_description' => 'Restful private suites combining plush textures, smart storage, and warm concealed lighting.',
                'features' => "Custom Headboard & Upholstered Panels\nWalk-in Wardrobe Systems & Glass Shutters\nAmbient Concealed LED Lighting\nIntegrated Study & Dressing Units",
                'image_path' => 'images/service-bedroom.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'category_badge' => 'Living Room',
                'title' => 'Grand Italian Living & Media Walls',
                'short_description' => 'Inviting family spaces designed with natural stone accents, bespoke sofas, and architectural proportions.',
                'features' => "Italian Marble & Fluted Wall Panels\nCustomized Sofa & Lounge Seating\nAccent Ceiling & Wooden Louvers\nIntegrated Floating Media Consoles",
                'image_path' => 'images/service-living.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'category_badge' => 'Dining & Bar',
                'title' => 'Bespoke Dining & Entertainment Bars',
                'short_description' => 'Refined entertaining corners crafted with natural stone, warm lighting, and bespoke cabinetry.',
                'features' => "Onyx Backlit Crystal Bar Consoles\nCustom 6 to 8-Seater Marble Dining Tables\nBuilt-in Wine Racks & Bar Seating\nDimmable Warm Mood Lighting",
                'image_path' => 'images/service-dining-bar.jpg',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'category_badge' => 'False Ceiling',
                'title' => 'Architectural Ceiling & Lighting Design',
                'short_description' => 'Layered illumination plans and clean gypsum profiles that elevate every room.',
                'features' => "COB & Magnetic Track Lighting\nMinimal Gypsum & Cove Profiles\nWooden Baffle Ceiling Accents\nSmart Scene Lighting Controls",
                'image_path' => 'images/service-ceiling.jpg',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'category_badge' => 'Commercial Interiors',
                'title' => 'Commercial & Corporate Turnkey',
                'short_description' => 'Productive, brand-aligned offices, executive cabins, and reception lounges delivered on schedule.',
                'features' => "Executive Cabin Interiors & Lounges\nModern Workstations & Receptions\nAcoustic Wall Panel Treatments\nEnd-to-End Turnkey Execution",
                'image_path' => 'images/service-commercial.jpg',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }

    public static function seedProjects(): void
    {
        $projects = [
            [
                'title' => 'Grand Italian Living Room',
                'category' => 'living',
                'category_label' => 'Living Room',
                'location' => '3BHK Apartment, New Town Kolkata',
                'description' => 'Open-plan living room featuring book-matched marble TV panelling, custom warm-tone sofa seating, and layered cove lighting.',
                'image_path' => 'images/portfolio-living-1.jpg',
                'is_featured' => true,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Premium Gourmet Modular Kitchen',
                'category' => 'kitchen',
                'category_label' => 'Modular Kitchen',
                'location' => 'Villa Project, Alipore Kolkata',
                'description' => 'Spacious island modular kitchen with anti-fingerprint matte shutters, quartz island counter, and soft-close pantry units.',
                'image_path' => 'images/portfolio-kitchen-1.jpg',
                'is_featured' => true,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Royal Master Bedroom Suite',
                'category' => 'bedroom',
                'category_label' => 'Bedrooms',
                'location' => 'Penthouse, Ballygunge Kolkata',
                'description' => 'Calm master suite with floor-to-ceiling panelled headboard, warm oak flooring, and bespoke bedside pendants.',
                'image_path' => 'images/portfolio-bedroom-1.jpg',
                'is_featured' => true,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Bespoke Onyx & Crystal Bar',
                'category' => 'dining',
                'category_label' => 'Dining & Bar',
                'location' => 'Luxury Flat, Salt Lake City',
                'description' => 'Backlit natural onyx bar console paired with custom glassware shelving and brass trim accents.',
                'image_path' => 'images/portfolio-bar-1.jpg',
                'is_featured' => true,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Minimalist Executive Office',
                'category' => 'commercial',
                'category_label' => 'Commercial',
                'location' => 'Commercial Hub, Park Street',
                'description' => 'Acoustic timber panelling, custom executive desk, and crisp architectural lighting for a focused leadership suite.',
                'image_path' => 'images/portfolio-office-1.jpg',
                'is_featured' => true,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Executive Corporate Reception',
                'category' => 'commercial',
                'category_label' => 'Commercial',
                'location' => 'Tech Park, Sector V Salt Lake',
                'description' => 'Welcoming marble reception desk and sculptural ceiling louvers designed for strong first impressions.',
                'image_path' => 'images/portfolio-reception-1.jpg',
                'is_featured' => true,
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'title' => 'Master Wardrobe Suite',
                'category' => 'bedroom',
                'category_label' => 'Bedrooms',
                'location' => '4BHK Apartment, Rajarhat',
                'description' => 'Tinted fluted-glass wardrobe doors with sensor-activated warm strip lights and organized accessories drawers.',
                'image_path' => 'images/portfolio-wardrobe-1.jpg',
                'is_featured' => true,
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'title' => 'Champagne & Slate Kitchen',
                'category' => 'kitchen',
                'category_label' => 'Modular Kitchen',
                'location' => 'Duplex Villa, EM Bypass',
                'description' => 'Balanced two-tone cabinetry with integrated chimney, built-in oven tower, and under-cabinet task illumination.',
                'image_path' => 'images/portfolio-kitchen-2.jpg',
                'is_featured' => true,
                'sort_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }

    public static function seedWorkflowSteps(): void
    {
        $steps = [
            [
                'step_number' => '01',
                'title' => '3D Concept & Layout',
                'description' => 'Detailed space planning and photorealistic 3D renders tailored to your exact floor plan and lifestyle.',
                'icon' => 'fa-compass-drafting',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'step_number' => '02',
                'title' => 'Curated Materials',
                'description' => 'Hand-select veneers, Italian marble, quartz, fabrics, and Blum hardware at our design studio.',
                'icon' => 'fa-swatchbook',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'step_number' => '03',
                'title' => 'Factory Precision',
                'description' => 'Modular woodwork crafted in our controlled facility using precision CNC edge-banding machinery.',
                'icon' => 'fa-cubes',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'step_number' => '04',
                'title' => '45-Day Handover',
                'description' => 'Supervised installation, thorough quality checks, deep cleaning, and 10-year warranty handover.',
                'icon' => 'fa-key',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($steps as $step) {
            WorkflowStep::create($step);
        }
    }

    public static function seedGuarantees(): void
    {
        $guarantees = [
            [
                'title' => '10-Year Material Warranty',
                'description' => 'Comprehensive warranty covering all custom modular woodwork, boards, and branded hardware.',
                'icon' => 'fa-shield-halved',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => '45-Day Guaranteed Handover',
                'description' => 'Clear milestone schedules and on-time delivery backed by dedicated site supervision.',
                'icon' => 'fa-clock',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Transparent Fixed Pricing',
                'description' => 'Itemized BOQ estimates upfront with zero hidden costs or last-minute surprises.',
                'icon' => 'fa-file-invoice',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'In-House Design & Craft Team',
                'description' => 'Single point of contact from initial 3D visuals through final styling and handover.',
                'icon' => 'fa-award',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($guarantees as $item) {
            Guarantee::create($item);
        }
    }

    public static function seedTestimonials(): void
    {
        $testimonials = [
            [
                'client_name' => 'Moumita D.',
                'client_role' => '3BHK Residence, New Town Kolkata',
                'quote' => 'Will definitely choose Dream Imagine again! The craftsmanship and attention to detail in our modular kitchen exceeded our expectations. Every single finish feels refined and effortless.',
                'rating' => 5,
                'source_label' => 'Google Verified',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'client_name' => 'Arnab S.',
                'client_role' => 'Villa Project, Alipore Kolkata',
                'quote' => 'Thoughtful planning and clear communication made the entire renovation stress-free for our family. The architects listened carefully and delivered a serene, practical home.',
                'rating' => 5,
                'source_label' => 'Google Verified',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'client_name' => 'Susmita R.',
                'client_role' => 'Penthouse, Ballygunge Kolkata',
                'quote' => 'From the first 3D walkthrough to final handover, the Dream Imagine team was remarkable. Our living room and master suite look straight out of an architecture magazine.',
                'rating' => 5,
                'source_label' => 'Google Verified',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'client_name' => 'Rahul G.',
                'client_role' => 'Luxury Flat, Salt Lake City',
                'quote' => 'The Italian marble detailing and custom bar console in our dining space is an absolute centerpiece. Delivered right on schedule with spotless finishing.',
                'rating' => 5,
                'source_label' => 'Google Verified',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'client_name' => 'Priya M.',
                'client_role' => 'Corporate Office, Sector V Salt Lake',
                'quote' => 'We entrusted Dream Imagine with our turnkey corporate office interior. They delivered on time, within budget, and our team loves working in the new space.',
                'rating' => 5,
                'source_label' => 'Google Verified',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
