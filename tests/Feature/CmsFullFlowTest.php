<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Consultation;
use App\Models\Service;
use App\Services\CmsBootstrapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsFullFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_auto_seed_and_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Dream Imagine')->assertSee('Gourmet Open Modular Kitchens');
        $this->get('/services')->assertOk()->assertSee('Thoughtful Interior Solutions');
        $this->get('/projects')->assertOk()->assertSee('Grand Italian Living Room');
        $this->get('/contact')->assertOk()->assertSee('Bring Your Vision to Life');
    }

    public function test_consultation_form_saves_to_sqlite(): void
    {
        $response = $this->postJson('/consultation', [
            'full_name' => 'Rohan Banerjee',
            'phone' => '+91 98300 11223',
            'location' => 'Salt Lake, Kolkata',
            'property_type' => '3 BHK Apartment',
            'budget' => '₹10L - ₹20L',
            'message' => 'Need modular kitchen and living room design.',
            'source' => 'home',
        ]);

        $response->assertOk()->assertJson(['ok' => true]);
        $this->assertDatabaseHas('consultations', [
            'full_name' => 'Rohan Banerjee',
            'phone' => '+91 98300 11223',
            'status' => 'new',
        ]);
    }

    public function test_admin_auth_dashboard_sections_and_credential_replacement(): void
    {
        // Unauthenticated redirect
        $this->get('/admin')->assertRedirect('/admin/login');

        // Login with default credentials (admin12345 / admin123)
        $this->post('/admin/login', [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertRedirect('/admin');

        // Dashboard + all sections + all CRUD indexes load 200
        $routes = [
            '/admin',
            '/admin/section/brand',
            '/admin/section/contact',
            '/admin/section/hero',
            '/admin/section/services_section',
            '/admin/section/portfolio_section',
            '/admin/section/why_us',
            '/admin/section/testimonials_section',
            '/admin/section/consultation_section',
            '/admin/hero-slides',
            '/admin/services',
            '/admin/projects',
            '/admin/workflow',
            '/admin/guarantees',
            '/admin/testimonials',
            '/admin/consultations',
            '/admin/account',
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }

        // Update hero title and confirm live frontend reflects it
        $this->post('/admin/section/hero', [
            'hero_title_line1' => 'Bespoke Kolkata Homes &',
            'hero_title_highlight' => 'Serene Craftsmanship',
        ])->assertRedirect('/admin/section/hero');

        $this->get('/')->assertOk()->assertSee('Bespoke Kolkata Homes &');

        // Replace admin username & password completely
        $this->post('/admin/account', [
            'name' => 'Studio Owner',
            'username' => 'owner_dream',
            'new_password' => 'NewSecret99',
            'new_password_confirmation' => 'NewSecret99',
        ])->assertRedirect('/admin/account');

        // Logout
        $this->post('/admin/logout')->assertRedirect('/admin/login');

        // Old default credentials must no longer work
        $this->post('/admin/login', [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertSessionHas('error');

        // New credentials must work
        $this->post('/admin/login', [
            'username' => 'owner_dream',
            'password' => 'NewSecret99',
        ])->assertRedirect('/admin');

        $this->assertEquals(1, Admin::count());
        $this->assertDatabaseMissing('admins', ['username' => 'admin12345']);
        $this->assertDatabaseHas('admins', ['username' => 'owner_dream']);
    }

    public function test_existing_admin_is_reset_once_and_preserves_future_changes(): void
    {
        Admin::create([
            'username' => 'old_admin',
            'name' => 'Dream Imagine Admin',
            'password' => bcrypt('old_password'),
        ]);

        // First visit resets existing admin once to admin12345 / admin123
        $this->post('/admin/login', [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertRedirect('/admin');

        // Admin changes credentials from dashboard
        $this->post('/admin/account', [
            'name' => 'Studio Owner',
            'username' => 'custom_owner',
            'new_password' => 'CustomPass99',
            'new_password_confirmation' => 'CustomPass99',
        ])->assertRedirect('/admin/account');

        $this->post('/admin/logout')->assertRedirect('/admin/login');

        // Subsequent bootstrap calls must NOT overwrite the newly saved credentials
        CmsBootstrapService::seedIfEmpty();

        $this->post('/admin/login', [
            'username' => 'admin12345',
            'password' => 'admin123',
        ])->assertSessionHas('error');

        $this->post('/admin/login', [
            'username' => 'custom_owner',
            'password' => 'CustomPass99',
        ])->assertRedirect('/admin');
    }
}
