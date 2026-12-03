@extends('layouts.frontend')

@section('content')
@php
    $phone = $settings['phone'] ?? '+91 84799 96037';
    $phoneHref = 'tel:' . preg_replace('/[^+\d]/', '', $phone);
    $waLink = 'https://wa.me/' . preg_replace('/\D/', '', $settings['whatsapp_number'] ?? '918479996037');
@endphp

<!-- ==========================================
     1. Hero Section with Sliding Image Showcase
     ========================================== -->
<section class="hero-section">
  <div class="container-xl-custom">
    <div class="hero-grid">
      <div class="slide-reveal" data-slide="left">
        <div class="eyebrow-pill">
          <i class="fas fa-sparkles"></i> {{ $settings['hero_eyebrow'] ?? 'Bespoke Interiors & Custom Furniture Studio' }}
        </div>
        <h1 class="hero-title">
          {{ $settings['hero_title_line1'] ?? 'Timeless Living Spaces &' }}
          <span>{{ $settings['hero_title_highlight'] ?? 'Architectural Craftsmanship' }}</span>
        </h1>
        <p class="hero-subtitle">
          {{ $settings['hero_subtitle'] ?? '' }}
        </p>

        <div class="hero-cta-group">
          <a href="#consultation" class="btn-accent">
            <i class="fas fa-calendar-check"></i> {{ $settings['hero_primary_cta'] ?? 'Book Free Consultation' }}
          </a>
          <a href="#portfolio" class="btn-soft">
            <i class="fas fa-images"></i> {{ $settings['hero_secondary_cta'] ?? 'Explore Projects' }}
          </a>
          <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-wa">
            <i class="fab fa-whatsapp"></i> WhatsApp
          </a>
        </div>

        <div class="hero-stats">
          <div class="hero-stat-item">
            <div class="hero-stat-num">{{ $settings['hero_stat_1_num'] ?? '1,200+' }}</div>
            <div class="hero-stat-label">{{ $settings['hero_stat_1_label'] ?? 'Completed Spaces' }}</div>
          </div>
          <div class="hero-stat-item">
            <div class="hero-stat-num">{{ $settings['hero_stat_2_num'] ?? '15+ Yrs' }}</div>
            <div class="hero-stat-label">{{ $settings['hero_stat_2_label'] ?? 'Design Expertise' }}</div>
          </div>
          <div class="hero-stat-item">
            <div class="hero-stat-num">{{ $settings['hero_stat_3_num'] ?? '45 Days' }}</div>
            <div class="hero-stat-label">{{ $settings['hero_stat_3_label'] ?? 'Turnkey Delivery' }}</div>
          </div>
          <div class="hero-stat-item">
            <div class="hero-stat-num">{{ $settings['hero_stat_4_num'] ?? '4.9 / 5' }}</div>
            <div class="hero-stat-label">{{ $settings['hero_stat_4_label'] ?? 'Client Rating' }}</div>
          </div>
        </div>
      </div>

      <!-- Sliding Editorial Showcase -->
      <div class="slide-reveal delay-1" data-slide="right">
        <div class="hero-slider-frame">
          @if($heroSlides->count() > 1)
            <div class="hero-slider-nav">
              <button type="button" class="slider-circle-btn" id="heroPrev" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
              <button type="button" class="slider-circle-btn" id="heroNext" aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
            </div>
          @endif

          <div class="hero-slider-viewport">
            <div class="hero-slider-track" id="heroSliderTrack">
              @forelse($heroSlides as $slide)
                <div class="hero-slide {{ $loop->first ? 'active' : '' }}">
                  <img src="{{ asset($slide->image_path) }}" alt="{{ $slide->title }}">
                  <div class="hero-slide-caption">
                    @if($slide->tag)
                      <span class="hero-slide-tag">{{ $slide->tag }}</span>
                    @endif
                    <h2 class="hero-slide-title">{{ $slide->title }}</h2>
                    @if($slide->subtitle)
                      <p class="hero-slide-sub">{{ $slide->subtitle }}</p>
                    @endif
                  </div>
                </div>
              @empty
                <div class="hero-slide active">
                  <img src="{{ asset('images/hero-bg.jpg') }}" alt="Dream Imagine Interior">
                </div>
              @endforelse
            </div>
          </div>
        </div>

        @if($heroSlides->count() > 1)
          <div class="hero-slider-dots">
            @foreach($heroSlides as $idx => $slide)
              <button type="button" class="slider-dot hero-dot {{ $idx === 0 ? 'active' : '' }}" data-index="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"></button>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
</section>

<!-- ==========================================
     2. Interior Services Section
     ========================================== -->
<section class="section-pad bg-white-section" id="services">
  <div class="container-xl-custom">
    <div class="section-header slide-reveal" data-slide="up">
      <div class="eyebrow-pill">{{ $settings['services_label'] ?? 'Our Interior Services' }}</div>
      <h2 class="section-heading">{{ $settings['services_title'] ?? 'Thoughtful Interior Solutions' }}</h2>
      @if(!empty($settings['services_accent']))
        <div class="section-accent-line">{{ $settings['services_accent'] }}</div>
      @endif
      <p class="section-desc">{{ $settings['services_description'] ?? '' }}</p>
    </div>

    <div class="cards-grid-3">
      @foreach($services as $index => $service)
        <article class="service-card slide-reveal delay-{{ ($index % 3) + 1 }}" data-slide="up">
          <div class="service-media">
            <span class="media-pill">{{ $service->category_badge }}</span>
            <img src="{{ asset($service->image_path) }}" alt="{{ $service->title }}" loading="lazy">
          </div>
          <div class="service-body">
            <h3 class="service-title">{{ $service->title }}</h3>
            @if($service->short_description)
              <p class="service-desc">{{ $service->short_description }}</p>
            @endif
            @if(count($service->features_list))
              <ul class="service-features">
                @foreach($service->features_list as $feat)
                  <li><i class="fas fa-check"></i><span>{{ $feat }}</span></li>
                @endforeach
              </ul>
            @endif
            <div class="service-footer">
              <a href="#portfolio" class="btn-soft btn-sm-pill"><i class="fas fa-images"></i> Designs</a>
              <a href="#consultation" class="btn-accent btn-sm-pill"><i class="fas fa-arrow-right"></i> Get Quote</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    <!-- Mid Callout Banner -->
    <div class="callout-banner slide-reveal" data-slide="up">
      <div>
        <div class="eyebrow-pill" style="margin-bottom:10px;">
          <i class="fas fa-compass"></i> {{ $settings['banner_badge'] ?? 'Personal Design Consultation' }}
        </div>
        <h3 style="font-size:clamp(1.5rem, 2.5vw, 2.05rem);margin-bottom:8px;">
          {{ $settings['banner_title'] ?? 'Planning a Home Renovation or New Apartment Interior?' }}
        </h3>
        <p style="margin:0;color:var(--ink-secondary);max-width:600px;font-size:0.93rem;">
          {{ $settings['banner_text'] ?? '' }}
        </p>
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:10px;flex-shrink:0;">
        <a href="#consultation" class="btn-accent"><i class="fas fa-phone"></i> {{ $settings['banner_cta_text'] ?? 'Schedule Design Call' }}</a>
        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================
     3. 4-Step Process Workflow
     ========================================== -->
@if($workflowSteps->count())
<section class="section-pad-sm bg-warm-section" id="process">
  <div class="container-xl-custom">
    <div class="section-header slide-reveal" data-slide="up" style="margin-bottom:40px;">
      <div class="eyebrow-pill">Simple 4-Step Journey</div>
      <h2 class="section-heading">How We Bring Your Space Together</h2>
      <p class="section-desc">Clear milestones from initial 3D layout to final quality-checked handover.</p>
    </div>

    <div class="workflow-grid">
      @foreach($workflowSteps as $idx => $step)
        <div class="workflow-card slide-reveal delay-{{ ($idx % 4) + 1 }}" data-slide="up">
          <div class="workflow-top">
            <div class="workflow-icon"><i class="fas {{ $step->icon }}"></i></div>
            <span class="workflow-num">{{ $step->step_number }}</span>
          </div>
          <h3>{{ $step->title }}</h3>
          <p>{{ $step->description }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- ==========================================
     4. Delivered Portfolio Showcase + Filter + Lightbox
     ========================================== -->
<section class="section-pad" id="portfolio">
  <div class="container-xl-custom">
    <div class="section-header slide-reveal" data-slide="up">
      <div class="eyebrow-pill">{{ $settings['portfolio_label'] ?? 'Delivered Portfolio' }}</div>
      <h2 class="section-heading">{{ $settings['portfolio_title'] ?? 'Selected Interior Projects' }}</h2>
      @if(!empty($settings['portfolio_accent']))
        <div class="section-accent-line">{{ $settings['portfolio_accent'] }}</div>
      @endif
      <p class="section-desc">{{ $settings['portfolio_description'] ?? '' }}</p>
    </div>

    <!-- Category Filter Pills -->
    <div class="filter-bar slide-reveal" data-slide="fade">
      <button type="button" class="filter-pill active" data-filter="all">All Projects</button>
      @foreach($categories as $slug => $label)
        <button type="button" class="filter-pill" data-filter="{{ $slug }}">{{ $label }}</button>
      @endforeach
    </div>

    <!-- Projects Grid -->
    <div class="cards-grid-3">
      @foreach($projects as $idx => $project)
        <article class="project-card portfolio-item slide-reveal delay-{{ ($idx % 3) + 1 }}" data-category="{{ $project->category }}" data-slide="up">
          <div class="project-media"
               data-img="{{ asset($project->image_path) }}"
               data-title="{{ $project->title }}"
               data-location="{{ $project->location }}">
            <span class="media-pill">{{ $project->category_label }}</span>
            <img src="{{ asset($project->image_path) }}" alt="{{ $project->title }}" loading="lazy">
            <button type="button" class="project-zoom-btn" aria-label="View full photo">
              <i class="fas fa-expand"></i>
            </button>
          </div>
          <div class="project-body">
            <h3 class="project-title">{{ $project->title }}</h3>
            @if($project->location)
              <div class="project-loc"><i class="fas fa-location-dot"></i> {{ $project->location }}</div>
            @endif
            @if($project->description)
              <p class="project-desc">{{ \Illuminate\Support\Str::limit($project->description, 110) }}</p>
            @endif
            <div class="project-actions">
              <a href="#consultation" class="btn-accent btn-sm-pill">Request Similar</a>
              <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-soft btn-sm-pill"><i class="fab fa-whatsapp"></i> Inquire</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    <!-- Instant Quote Strip -->
    <div class="callout-banner slide-reveal" data-slide="up" style="padding:26px 32px;margin-top:42px;">
      <div>
        <div style="font-size:0.78rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:var(--accent-dark);margin-bottom:4px;">
          {{ $settings['callout_title'] ?? 'Inspired by a Design in Our Gallery?' }}
        </div>
        <div style="font-size:0.95rem;color:var(--ink-secondary);">{{ $settings['callout_text'] ?? '' }}</div>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;flex-shrink:0;">
        <a href="{{ $phoneHref }}" class="btn-soft btn-sm-pill"><i class="fas fa-phone"></i> {{ $phone }}</a>
        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-wa btn-sm-pill"><i class="fab fa-whatsapp"></i> WhatsApp Now</a>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================
     5. Why Choose Us / Craftsmanship Showcase
     ========================================== -->
<section class="section-pad bg-white-section" id="why-us">
  <div class="container-xl-custom">
    <div class="why-grid">
      <div class="why-image-frame slide-reveal" data-slide="left">
        <img src="{{ asset($settings['why_us_image_path'] ?? 'images/portfolio-living-1.jpg') }}" alt="{{ $settings['why_us_title'] ?? 'Dream Imagine Craftsmanship' }}" loading="lazy">
      </div>

      <div class="slide-reveal delay-1" data-slide="right">
        <div class="eyebrow-pill">{{ $settings['why_us_label'] ?? 'The Dream Imagine Promise' }}</div>
        <h2 class="section-heading" style="margin-bottom:8px;">{{ $settings['why_us_title'] ?? 'Calm Process, Precision Execution' }}</h2>
        @if(!empty($settings['why_us_accent']))
          <div class="section-accent-line">{{ $settings['why_us_accent'] }}</div>
        @endif
        <p style="color:var(--ink-secondary);margin-bottom:0;">{{ $settings['why_us_description'] ?? '' }}</p>

        <div class="guarantee-grid">
          @foreach($guarantees as $g)
            <div class="guarantee-card">
              <div class="guarantee-icon"><i class="fas {{ $g->icon }}"></i></div>
              <div>
                <h4>{{ $g->title }}</h4>
                <p>{{ $g->description }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================
     6. Client Testimonials Sliding Carousel
     ========================================== -->
@if($testimonials->count())
<section class="section-pad bg-warm-section" id="testimonials">
  <div class="container-xl-custom">
    <div class="section-header slide-reveal" data-slide="up">
      <div class="eyebrow-pill">{{ $settings['testimonials_label'] ?? 'Client Stories' }}</div>
      <h2 class="section-heading">{{ $settings['testimonials_title'] ?? 'Words From Our Homeowners' }}</h2>
      @if(!empty($settings['testimonials_accent']))
        <div class="section-accent-line">{{ $settings['testimonials_accent'] }}</div>
      @endif
      <p class="section-desc">{{ $settings['testimonials_description'] ?? '' }}</p>
    </div>

    <div class="rating-summary slide-reveal" data-slide="fade">
      <div style="display:flex;align-items:center;gap:14px;">
        <span class="rating-big">{{ $settings['rating_score'] ?? '4.9' }}</span>
        <div>
          <div class="rating-stars">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
          </div>
          <div style="font-size:0.78rem;color:var(--ink-muted);">Overall Client Rating</div>
        </div>
      </div>
      <div class="rating-pills">
        <span><i class="fas fa-users"></i>{{ $settings['happy_clients_text'] ?? '1,200+ Happy Clients' }}</span>
        <span><i class="fab fa-google"></i>{{ $settings['reviews_badge_text'] ?? 'Verified Google Reviews' }}</span>
      </div>
    </div>

    <div class="testi-viewport slide-reveal" data-slide="up">
      <div class="testi-track" id="testiSliderTrack">
        @foreach($testimonials as $testi)
          <div class="testi-slide">
            <div class="testi-card">
              <div class="testi-quote-mark"><i class="fas fa-quote-left"></i></div>
              <div class="rating-stars" style="margin-bottom:14px;">
                @for($i = 1; $i <= 5; $i++)
                  <i class="fas fa-star" style="opacity:{{ $i <= $testi->rating ? '1' : '0.25' }};"></i>
                @endfor
              </div>
              <p class="testi-quote">"{{ $testi->quote }}"</p>
              <div class="testi-author">
                <div class="testi-avatar">{{ $testi->initial }}</div>
                <div>
                  <div class="testi-name">{{ $testi->client_name }}</div>
                  @if($testi->client_role)
                    <div class="testi-role">{{ $testi->client_role }}</div>
                  @endif
                </div>
                <span class="testi-badge"><i class="fas fa-check-circle" style="margin-right:4px;"></i>{{ $testi->source_label }}</span>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    @if($testimonials->count() > 1)
      <div class="testi-controls">
        <button type="button" class="slider-circle-btn" id="testiPrev" aria-label="Previous testimonial"><i class="fas fa-chevron-left"></i></button>
        <div style="display:flex;gap:7px;">
          @foreach($testimonials as $idx => $t)
            <button type="button" class="slider-dot testi-dot {{ $idx === 0 ? 'active' : '' }}" data-index="{{ $idx }}" aria-label="Review {{ $idx + 1 }}"></button>
          @endforeach
        </div>
        <button type="button" class="slider-circle-btn" id="testiNext" aria-label="Next testimonial"><i class="fas fa-chevron-right"></i></button>
      </div>
    @endif
  </div>
</section>
@endif

<!-- ==========================================
     7. Consultation & Lead Capture Section
     ========================================== -->
<section class="section-pad bg-white-section" id="consultation">
  <div class="container-xl-custom">
    <div class="section-header slide-reveal" data-slide="up">
      <div class="eyebrow-pill">{{ $settings['consultation_label'] ?? 'Start Your Project' }}</div>
      <h2 class="section-heading">{{ $settings['consultation_title'] ?? 'Bring Your Vision to Life' }}</h2>
      @if(!empty($settings['consultation_accent']))
        <div class="section-accent-line">{{ $settings['consultation_accent'] }}</div>
      @endif
      <p class="section-desc">{{ $settings['consultation_description'] ?? '' }}</p>
    </div>

    <div class="consult-grid">
      <div class="consult-info-card slide-reveal" data-slide="left">
        <div>
          <h3 style="font-size:1.75rem;margin-bottom:10px;">{{ $settings['consultation_panel_title'] ?? 'Direct Studio Helpline' }}</h3>
          <p style="font-size:0.92rem;color:var(--ink-secondary);margin-bottom:24px;">{{ $settings['consultation_panel_text'] ?? '' }}</p>

          <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:26px;">
            <a href="{{ $phoneHref }}" class="btn-accent"><i class="fas fa-phone"></i> Call {{ $phone }}</a>
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-wa"><i class="fab fa-whatsapp"></i> Chat on WhatsApp</a>
          </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:12px;padding-top:20px;border-top:1px solid var(--border-light);font-size:0.88rem;color:var(--ink-secondary);">
          <div><i class="fas fa-envelope" style="color:var(--accent);width:20px;"></i> {{ $settings['email'] ?? 'info@dreamimagine.in' }}</div>
          <div><i class="fas fa-location-dot" style="color:var(--accent);width:20px;"></i> {{ $settings['studio_address'] ?? 'Kolkata, West Bengal' }}</div>
          <div><i class="fas fa-clock" style="color:var(--accent);width:20px;"></i> {{ $settings['studio_hours'] ?? 'Mon – Sat: 10:00 AM – 8:00 PM' }}</div>
        </div>
      </div>

      <div class="consult-form-card slide-reveal delay-1" data-slide="right">
        <h3 style="font-size:1.7rem;margin-bottom:6px;">{{ $settings['consultation_form_title'] ?? 'Schedule Your Free 3D Consultation' }}</h3>
        <p style="font-size:0.88rem;color:var(--ink-muted);margin-bottom:24px;">{{ $settings['consultation_form_subtitle'] ?? '' }}</p>

        <form action="{{ route('consultation.submit') }}" method="POST" class="js-consultation-form">
          @csrf
          <input type="hidden" name="source" value="home">
          <div class="form-grid-2" style="margin-bottom:16px;">
            <div>
              <label class="field-label" for="homeName">Full Name *</label>
              <input id="homeName" type="text" name="full_name" class="field-input" placeholder="e.g. Ananya Sen" required>
            </div>
            <div>
              <label class="field-label" for="homePhone">Phone Number *</label>
              <input id="homePhone" type="tel" name="phone" class="field-input" placeholder="+91 98XXX XXXXX" required>
            </div>
            <div>
              <label class="field-label" for="homeLocation">City / Location</label>
              <input id="homeLocation" type="text" name="location" class="field-input" placeholder="e.g. New Town, Kolkata">
            </div>
            <div>
              <label class="field-label" for="homeProperty">Property Type</label>
              <select id="homeProperty" name="property_type" class="field-input">
                <option value="">Select Property Type</option>
                <option value="2 BHK Apartment">2 BHK Apartment</option>
                <option value="3 BHK Apartment">3 BHK Apartment</option>
                <option value="4 BHK / Duplex">4 BHK / Duplex</option>
                <option value="Villa / Bungalow">Luxury Villa / Bungalow</option>
                <option value="Commercial Space">Commercial Office / Showroom</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom:16px;">
            <label class="field-label" for="homeBudget">Estimated Budget</label>
            <select id="homeBudget" name="budget" class="field-input">
              <option value="">Select Budget Range</option>
              <option value="₹5L - ₹10L">₹5 Lakhs – ₹10 Lakhs</option>
              <option value="₹10L - ₹20L">₹10 Lakhs – ₹20 Lakhs</option>
              <option value="₹20L - ₹35L">₹20 Lakhs – ₹35 Lakhs</option>
              <option value="₹35L+">₹35 Lakhs +</option>
            </select>
          </div>

          <div style="margin-bottom:20px;">
            <label class="field-label" for="homeMessage">Project Requirements</label>
            <textarea id="homeMessage" name="message" rows="3" class="field-input" placeholder="Share preferred design style, rooms (e.g. Modular Kitchen + Living Room), or timeline..."></textarea>
          </div>

          <button type="submit" class="btn-accent" style="width:100%;padding:14px 24px;">
            <i class="fas fa-paper-plane"></i> {{ $settings['consultation_form_button'] ?? 'Submit Consultation Request' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection
