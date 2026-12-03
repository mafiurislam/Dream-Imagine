<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ConsultationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuaranteeController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\WorkflowStepController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

// Public Website Routes (zero closure routes for route:cache safety)
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/services', [FrontendController::class, 'services'])->name('services');
Route::get('/projects', [FrontendController::class, 'projects'])->name('projects');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/consultation', [FrontendController::class, 'submitConsultation'])->name('consultation.submit');

// Legacy HTML URL redirects (SEO-safe if old links are visited)
Route::redirect('/index.html', '/', 301);
Route::redirect('/services.html', '/services', 301);
Route::redirect('/projects.html', '/projects', 301);
Route::redirect('/contact.html', '/contact', 301);

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Protected Admin Dashboard Routes
    Route::middleware('admin.auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/section/{section}', [DashboardController::class, 'editSection'])->name('section.edit');
        Route::post('/section/{section}', [DashboardController::class, 'updateSection'])->name('section.update');

        Route::get('/account', [DashboardController::class, 'account'])->name('account');
        Route::post('/account', [DashboardController::class, 'updateAccount'])->name('account.update');

        // Hero Slides CRUD
        Route::get('/hero-slides', [HeroSlideController::class, 'index'])->name('hero-slides.index');
        Route::post('/hero-slides', [HeroSlideController::class, 'store'])->name('hero-slides.store');
        Route::put('/hero-slides/{heroSlide}', [HeroSlideController::class, 'update'])->name('hero-slides.update');
        Route::delete('/hero-slides/{heroSlide}', [HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');

        // Services CRUD
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

        // Portfolio Projects CRUD
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

        // Workflow Steps CRUD
        Route::get('/workflow', [WorkflowStepController::class, 'index'])->name('workflow.index');
        Route::post('/workflow', [WorkflowStepController::class, 'store'])->name('workflow.store');
        Route::put('/workflow/{workflowStep}', [WorkflowStepController::class, 'update'])->name('workflow.update');
        Route::delete('/workflow/{workflowStep}', [WorkflowStepController::class, 'destroy'])->name('workflow.destroy');

        // Guarantees / Why Us Items CRUD
        Route::get('/guarantees', [GuaranteeController::class, 'index'])->name('guarantees.index');
        Route::post('/guarantees', [GuaranteeController::class, 'store'])->name('guarantees.store');
        Route::put('/guarantees/{guarantee}', [GuaranteeController::class, 'update'])->name('guarantees.update');
        Route::delete('/guarantees/{guarantee}', [GuaranteeController::class, 'destroy'])->name('guarantees.destroy');

        // Testimonials CRUD
        Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
        Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
        Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
        Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');

        // Consultation Leads Inbox
        Route::get('/consultations', [ConsultationController::class, 'index'])->name('consultations.index');
        Route::put('/consultations/{consultation}', [ConsultationController::class, 'update'])->name('consultations.update');
        Route::delete('/consultations/{consultation}', [ConsultationController::class, 'destroy'])->name('consultations.destroy');
    });
});
