@php
    $siteName = $settings['site_name'] ?? 'Dream Imagine';
    $siteTagline = $settings['site_tagline'] ?? 'Luxury Interior Design & Custom Furniture';
    $metaDesc = $settings['meta_description'] ?? '';
    $logoPath = $settings['logo_path'] ?? 'images/logo.png';
    $faviconPath = $settings['favicon_path'] ?? $logoPath;
    $accentColor = $settings['accent_color'] ?? '#9A7B4F';
    $phone = $settings['phone'] ?? '+91 84799 96037';
    $phoneHref = 'tel:' . preg_replace('/[^+\d]/', '', $phone);
    $waNum = preg_replace('/\D/', '', $settings['whatsapp_number'] ?? '918479996037');
    $waLink = 'https://wa.me/' . $waNum;
    $email = $settings['email'] ?? 'info@dreamimagine.in';
    $locationShort = $settings['location_short'] ?? 'Kolkata & West Bengal';
    $topBarText = $settings['top_bar_text'] ?? 'Bespoke Architectural Interiors & Turnkey Execution';
    $qrPath = $settings['qr_image_path'] ?? 'images/qr-code.png';
    $qrUrl = $settings['qr_url'] ?? url('/');
    $qrLabel = $settings['qr_label'] ?? 'Scan to Visit Website';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', $siteName . ' | ' . $siteTagline)</title>
  <meta name="description" content="{{ $metaDesc }}">
  <link rel="icon" type="image/png" href="{{ asset($faviconPath) }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  @php
    $frontendCssPath = public_path('css/frontend.css');
    $frontendCssVer = is_file($frontendCssPath) ? (@filemtime($frontendCssPath) ?: '2') : '2';
  @endphp
  <link rel="stylesheet" href="{{ asset('css/frontend.css') }}?v={{ $frontendCssVer }}">

  <style>
    :root {
      --accent: {{ $accentColor }};
    }
  </style>
</head>
<body>

  <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

  <!-- Top Info Strip -->
  <div class="top-strip">
    <div class="container-xl-custom" style="display:flex;justify-content:space-between;align-items:center;gap:16px;">
      <div style="display:flex;align-items:center;gap:20px;">
        <span><i class="fas fa-compass-drafting" style="margin-right:6px;"></i>{{ $topBarText }}</span>
        <span><i class="fas fa-location-dot" style="margin-right:6px;"></i>{{ $locationShort }}</span>
      </div>
      <div style="display:flex;align-items:center;gap:16px;">
        <a href="{{ $phoneHref }}"><i class="fas fa-phone" style="margin-right:6px;"></i>{{ $phone }}</a>
        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="top-strip-wa">
          <i class="fab fa-whatsapp" style="margin-right:5px;"></i>WhatsApp Chat
        </a>
      </div>
    </div>
  </div>

  <!-- Sticky Light Header -->
  <header class="site-header" id="siteHeader">
    <div class="container-xl-custom nav-wrap">
      <a href="{{ route('home') }}" class="brand-link">
        <img src="{{ asset($logoPath) }}" alt="{{ $siteName }}" class="brand-logo">
        <div class="brand-text-wrap">
          <span class="brand-name">{{ $siteName }}</span>
          <span class="brand-tagline">{{ \Illuminate\Support\Str::limit($siteTagline, 34) }}</span>
        </div>
      </a>

      <ul class="nav-menu">
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a></li>
        <li><a href="{{ route('projects') }}" class="{{ request()->routeIs('projects') ? 'active' : '' }}">Projects</a></li>
        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
      </ul>

      <div class="nav-actions">
        <a href="{{ route('contact') }}" class="btn-accent btn-sm-pill">
          <i class="fas fa-calendar-check"></i> Book Consultation
        </a>
      </div>

      <button type="button" class="mobile-toggle" id="mobileMenuOpen" aria-label="Open menu">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </header>

  <!-- Mobile Left Slide Drawer -->
  <div class="mobile-drawer-overlay" id="mobileDrawerOverlay"></div>
  <aside class="mobile-drawer" id="mobileDrawer" aria-label="Mobile Navigation">
    <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:14px;border-bottom:1px solid var(--border-light);">
      <div style="display:flex;align-items:center;gap:10px;">
        <img src="{{ asset($logoPath) }}" alt="{{ $siteName }}" style="height:36px;width:auto;">
        <strong style="font-family:var(--font-display);font-size:1.3rem;">{{ $siteName }}</strong>
      </div>
      <button type="button" class="slider-circle-btn" id="mobileMenuClose" aria-label="Close menu">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <ul class="mobile-drawer-links">
      <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><i class="fas fa-home" style="color:var(--accent);width:18px;"></i> Home</a></li>
      <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}"><i class="fas fa-layer-group" style="color:var(--accent);width:18px;"></i> Interior Services</a></li>
      <li><a href="{{ route('projects') }}" class="{{ request()->routeIs('projects') ? 'active' : '' }}"><i class="fas fa-images" style="color:var(--accent);width:18px;"></i> Our Projects</a></li>
      <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}"><i class="fas fa-envelope" style="color:var(--accent);width:18px;"></i> Contact & Consultation</a></li>
    </ul>

    <div style="margin-top:auto;display:flex;flex-direction:column;gap:10px;padding-top:16px;border-top:1px solid var(--border-light);">
      <a href="{{ $phoneHref }}" class="btn-accent"><i class="fas fa-phone"></i> {{ $phone }}</a>
      <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp Studio</a>
    </div>
  </aside>

  <!-- Main Content -->
  <main>
    @if(session('consultation_success'))
      <div class="container-xl-custom" style="padding-top:18px;">
        <div style="background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;padding:14px 18px;border-radius:14px;font-size:0.9rem;display:flex;align-items:center;gap:10px;">
          <i class="fas fa-check-circle"></i>
          <span>{{ session('consultation_success') }}</span>
        </div>
      </div>
    @endif

    @yield('content')
  </main>

  <!-- Refined Warm Light Footer -->
  <footer class="site-footer">
    <div class="container-xl-custom">
      <div class="footer-grid">
        <div>
          <a href="{{ route('home') }}" class="brand-link" style="margin-bottom:14px;">
            <img src="{{ asset($logoPath) }}" alt="{{ $siteName }}" class="brand-logo" style="height:44px;">
            <span class="brand-name">{{ $siteName }}</span>
          </a>
          <p style="font-size:0.88rem;margin:0 0 18px;">{{ $settings['footer_about'] ?? '' }}</p>
          <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <a href="{{ $phoneHref }}" class="btn-accent btn-sm-pill"><i class="fas fa-phone"></i> Call Studio</a>
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-wa btn-sm-pill"><i class="fab fa-whatsapp"></i> WhatsApp</a>
          </div>
        </div>

        <div>
          <div class="footer-heading">Quick Links</div>
          <ul class="footer-links">
            <li><a href="{{ route('home') }}">Home Overview</a></li>
            <li><a href="{{ route('services') }}">Interior Services</a></li>
            <li><a href="{{ route('projects') }}">Delivered Projects</a></li>
            <li><a href="{{ route('contact') }}">Book Consultation</a></li>
          </ul>
        </div>

        <div>
          <div class="footer-heading">Our Services</div>
          <ul class="footer-links">
            @foreach($servicesNav as $navService)
              <li><a href="{{ route('services') }}">{{ $navService->title }}</a></li>
            @endforeach
          </ul>
        </div>

        <div>
          <div class="footer-heading">Studio Contact</div>
          <ul class="footer-links">
            <li><a href="{{ $phoneHref }}"><i class="fas fa-phone" style="color:var(--accent);width:18px;"></i> {{ $phone }}</a></li>
            <li><a href="mailto:{{ $email }}"><i class="fas fa-envelope" style="color:var(--accent);width:18px;"></i> {{ $email }}</a></li>
            <li><i class="fas fa-location-dot" style="color:var(--accent);width:18px;"></i> {{ $settings['studio_address'] ?? $locationShort }}</li>
            <li><i class="fas fa-clock" style="color:var(--accent);width:18px;"></i> {{ $settings['studio_hours'] ?? 'Mon – Sat: 10 AM – 8 PM' }}</li>
          </ul>
          @if(!empty($settings['facebook_url']) || !empty($settings['instagram_url']) || !empty($settings['youtube_url']))
            <div style="display:flex;gap:8px;margin-top:14px;">
              @if(!empty($settings['facebook_url']))
                <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener" class="slider-circle-btn" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
              @endif
              @if(!empty($settings['instagram_url']))
                <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener" class="slider-circle-btn" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
              @endif
              @if(!empty($settings['youtube_url']))
                <a href="{{ $settings['youtube_url'] }}" target="_blank" rel="noopener" class="slider-circle-btn" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
              @endif
            </div>
          @endif
        </div>

        <div>
          <div class="footer-heading">Website QR</div>
          <div class="qr-card" id="footerQrTrigger" data-img="{{ asset($qrPath) }}" data-title="{{ $qrLabel }}" data-location="{{ $qrUrl }}">
            <img src="{{ asset($qrPath) }}" alt="{{ $qrLabel }}">
            <div style="font-size:0.75rem;font-weight:600;color:var(--ink-primary);">{{ $qrLabel }}</div>
            <div style="font-size:0.72rem;color:var(--accent-dark);margin-top:2px;">Tap to Enlarge</div>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <div>{{ $settings['copyright_text'] ?? '© 2026 ' . $siteName . '. All Rights Reserved.' }}</div>
        <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
          <span>{{ $settings['footer_credit'] ?? '' }}</span>
          <a href="{{ route('admin.login') }}" style="color:var(--accent-dark);font-weight:600;">
            <i class="fas fa-lock" style="font-size:0.72rem;margin-right:4px;"></i>Admin
          </a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Floating Quick Actions -->
  <div class="floating-stack">
    <button type="button" class="float-btn float-top" id="backToTop" aria-label="Back to top">
      <i class="fas fa-chevron-up"></i>
    </button>
    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="float-btn float-wa" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
      <i class="fab fa-whatsapp"></i>
    </a>
  </div>

  <!-- Sliding Lightbox Image Viewer -->
  <div class="lightbox-backdrop" id="imageLightbox" role="dialog" aria-modal="true" aria-label="Image Preview">
    <div class="lightbox-dialog">
      <div class="lightbox-header">
        <div>
          <h4 id="lightboxTitle" style="margin:0;font-size:1.3rem;"></h4>
          <div id="lightboxSub" style="font-size:0.8rem;color:var(--ink-muted);"></div>
        </div>
        <button type="button" class="slider-circle-btn" id="lightboxClose" aria-label="Close preview">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="lightbox-body">
        <button type="button" class="lightbox-nav prev" id="lightboxPrev" aria-label="Previous image"><i class="fas fa-chevron-left"></i></button>
        <img id="lightboxImg" src="" alt="Project Preview">
        <button type="button" class="lightbox-nav next" id="lightboxNext" aria-label="Next image"><i class="fas fa-chevron-right"></i></button>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/frontend.js') }}"></script>
</body>
</html>
