@php
    $siteName = $settings['site_name'] ?? 'Dream Imagine';
    $logoPath = $settings['logo_path'] ?? 'images/logo.png';
    $currentRoute = request()->route()?->getName() ?? '';
    $sectionParam = request()->route('section');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Dashboard') | {{ $siteName }}</title>
  <link rel="icon" type="image/png" href="{{ asset($logoPath) }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="adm-shell">
  <!-- Mobile Backdrop -->
  <div class="adm-overlay" id="admOverlay"></div>

  <!-- Left Slide Sidebar Menu -->
  <aside class="adm-sidebar" id="admSidebar" aria-label="Admin Navigation">
    <div class="adm-sidebar-head">
      <a href="{{ route('admin.dashboard') }}" class="adm-brand">
        <img src="{{ asset($logoPath) }}" alt="{{ $siteName }}">
        <div>
          <div class="adm-brand-title">{{ $siteName }}</div>
          <div class="adm-brand-sub">Studio CMS</div>
        </div>
      </a>
      <button type="button" class="adm-close-sidebar" id="admMenuClose" aria-label="Close menu">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <nav class="adm-nav-scroll">
      <div class="adm-nav-group">Main</div>
      <a href="{{ route('admin.dashboard') }}" class="adm-nav-link {{ $currentRoute === 'admin.dashboard' ? 'active' : '' }}">
        <i class="fas fa-grid-2"></i><span>Dashboard Overview</span>
      </a>
      <a href="{{ route('admin.consultations.index') }}" class="adm-nav-link {{ str_starts_with($currentRoute, 'admin.consultations') ? 'active' : '' }}">
        <i class="fas fa-inbox"></i><span>Consultation Leads</span>
        @if(($newLeadsCount ?? 0) > 0)
          <span class="adm-badge-count">{{ $newLeadsCount }}</span>
        @endif
      </a>

      <div class="adm-nav-group">Global & Branding</div>
      <a href="{{ route('admin.section.edit', 'brand') }}" class="adm-nav-link {{ $sectionParam === 'brand' ? 'active' : '' }}">
        <i class="fas fa-palette"></i><span>Logo, Theme & Footer</span>
      </a>
      <a href="{{ route('admin.section.edit', 'contact') }}" class="adm-nav-link {{ $sectionParam === 'contact' ? 'active' : '' }}">
        <i class="fas fa-phone-volume"></i><span>Header & Contact Info</span>
      </a>

      <div class="adm-nav-group">Hero Section</div>
      <a href="{{ route('admin.section.edit', 'hero') }}" class="adm-nav-link {{ $sectionParam === 'hero' ? 'active' : '' }}">
        <i class="fas fa-heading"></i><span>Hero Text & Stats</span>
      </a>
      <a href="{{ route('admin.hero-slides.index') }}" class="adm-nav-link {{ str_starts_with($currentRoute, 'admin.hero-slides') ? 'active' : '' }}">
        <i class="fas fa-images"></i><span>Hero Image Slider</span>
      </a>

      <div class="adm-nav-group">Services & Process</div>
      <a href="{{ route('admin.section.edit', 'services_section') }}" class="adm-nav-link {{ $sectionParam === 'services_section' ? 'active' : '' }}">
        <i class="fas fa-align-left"></i><span>Services Header & Banner</span>
      </a>
      <a href="{{ route('admin.services.index') }}" class="adm-nav-link {{ str_starts_with($currentRoute, 'admin.services') ? 'active' : '' }}">
        <i class="fas fa-layer-group"></i><span>Services Cards (CRUD)</span>
      </a>
      <a href="{{ route('admin.workflow.index') }}" class="adm-nav-link {{ str_starts_with($currentRoute, 'admin.workflow') ? 'active' : '' }}">
        <i class="fas fa-list-ol"></i><span>4-Step Process (CRUD)</span>
      </a>

      <div class="adm-nav-group">Projects & Trust</div>
      <a href="{{ route('admin.section.edit', 'portfolio_section') }}" class="adm-nav-link {{ $sectionParam === 'portfolio_section' ? 'active' : '' }}">
        <i class="fas fa-folder-open"></i><span>Portfolio Section Text</span>
      </a>
      <a href="{{ route('admin.projects.index') }}" class="adm-nav-link {{ str_starts_with($currentRoute, 'admin.projects') ? 'active' : '' }}">
        <i class="fas fa-camera-retro"></i><span>Projects Gallery (CRUD)</span>
      </a>
      <a href="{{ route('admin.section.edit', 'why_us') }}" class="adm-nav-link {{ $sectionParam === 'why_us' ? 'active' : '' }}">
        <i class="fas fa-award"></i><span>Why Choose Us Section</span>
      </a>
      <a href="{{ route('admin.guarantees.index') }}" class="adm-nav-link {{ str_starts_with($currentRoute, 'admin.guarantees') ? 'active' : '' }}">
        <i class="fas fa-shield-halved"></i><span>Guarantees (CRUD)</span>
      </a>

      <div class="adm-nav-group">Reviews & Form</div>
      <a href="{{ route('admin.section.edit', 'testimonials_section') }}" class="adm-nav-link {{ $sectionParam === 'testimonials_section' ? 'active' : '' }}">
        <i class="fas fa-star"></i><span>Reviews Header & Score</span>
      </a>
      <a href="{{ route('admin.testimonials.index') }}" class="adm-nav-link {{ str_starts_with($currentRoute, 'admin.testimonials') ? 'active' : '' }}">
        <i class="fas fa-comments"></i><span>Testimonials (CRUD)</span>
      </a>
      <a href="{{ route('admin.section.edit', 'consultation_section') }}" class="adm-nav-link {{ $sectionParam === 'consultation_section' ? 'active' : '' }}">
        <i class="fas fa-calendar-check"></i><span>Consultation Form Text</span>
      </a>

      <div class="adm-nav-group">Admin Security</div>
      <a href="{{ route('admin.account') }}" class="adm-nav-link {{ $currentRoute === 'admin.account' ? 'active' : '' }}">
        <i class="fas fa-user-shield"></i><span>Username & Password</span>
      </a>
    </nav>

    <div class="adm-sidebar-foot">
      <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-soft adm-btn-sm" style="width:100%;">
        <i class="fas fa-external-link-alt"></i> View Live Website
      </a>
      <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm" style="width:100%;">
          <i class="fas fa-sign-out-alt"></i> Sign Out
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Workspace -->
  <div class="adm-main">
    <header class="adm-topbar">
      <div class="adm-topbar-left">
        <button type="button" class="adm-menu-btn" id="admMenuOpen" aria-label="Open menu">
          <i class="fas fa-bars"></i>
        </button>
        <h1 class="adm-page-title">@yield('page_title', 'Dashboard')</h1>
      </div>

      <div style="display:flex;align-items:center;gap:10px;">
        <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-soft adm-btn-sm">
          <i class="fas fa-globe"></i> <span style="display:inline;">Live Site</span>
        </a>
        <a href="{{ route('admin.account') }}" class="adm-btn adm-btn-soft adm-btn-sm" title="Admin Account">
          <i class="fas fa-user-circle"></i>
        </a>
      </div>
    </header>

    <div class="adm-content">
      @if(session('success'))
        <div class="adm-alert adm-alert-success">
          <i class="fas fa-check-circle" style="margin-top:2px;"></i>
          <div>{{ session('success') }}</div>
        </div>
      @endif

      @if(session('error'))
        <div class="adm-alert adm-alert-error">
          <i class="fas fa-exclamation-circle" style="margin-top:2px;"></i>
          <div>{{ session('error') }}</div>
        </div>
      @endif

      @if($errors->any())
        <div class="adm-alert adm-alert-error">
          <i class="fas fa-exclamation-triangle" style="margin-top:2px;"></i>
          <div>
            <strong>Please check the form:</strong>
            <ul style="margin:6px 0 0 18px;padding:0;">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      @yield('content')
    </div>
  </div>
</div>

<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
