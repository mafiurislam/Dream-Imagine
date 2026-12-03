@extends('layouts.frontend')

@section('title', 'Interior Services | ' . ($settings['site_name'] ?? 'Dream Imagine'))

@section('content')
@php
    $waLink = 'https://wa.me/' . preg_replace('/\D/', '', $settings['whatsapp_number'] ?? '918479996037');
@endphp

<section class="page-banner">
  <div class="container-xl-custom slide-reveal" data-slide="up">
    <div class="eyebrow-pill">{{ $settings['services_label'] ?? 'Our Interior Services' }}</div>
    <h1>{{ $settings['services_title'] ?? 'Thoughtful Interior Solutions' }}</h1>
    <p class="section-desc" style="max-width:620px;">{{ $settings['services_description'] ?? '' }}</p>
    <div class="breadcrumb-clean">
      <a href="{{ route('home') }}">Home</a>
      <i class="fas fa-chevron-right" style="font-size:0.65rem;"></i>
      <span>Services</span>
    </div>
  </div>
</section>

<section class="section-pad bg-white-section">
  <div class="container-xl-custom">
    <div class="cards-grid-3">
      @foreach($services as $index => $service)
        <article class="service-card slide-reveal delay-{{ ($index % 3) + 1 }}" data-slide="up">
          <div class="service-media">
            <span class="media-pill">{{ $service->category_badge }}</span>
            <img src="{{ asset($service->image_path) }}" alt="{{ $service->title }}" loading="lazy">
          </div>
          <div class="service-body">
            <h2 class="service-title">{{ $service->title }}</h2>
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
              <a href="{{ route('projects') }}" class="btn-soft btn-sm-pill"><i class="fas fa-images"></i> Gallery</a>
              <a href="{{ route('contact') }}" class="btn-accent btn-sm-pill"><i class="fas fa-arrow-right"></i> Get Quote</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    @if($workflowSteps->count())
      <div style="margin-top:68px;">
        <div class="section-header slide-reveal" data-slide="up" style="margin-bottom:36px;">
          <div class="eyebrow-pill">Our Process</div>
          <h2 class="section-heading">4-Step Design to Handover</h2>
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
    @endif

    <div class="callout-banner slide-reveal" data-slide="up">
      <div>
        <div class="eyebrow-pill" style="margin-bottom:10px;">{{ $settings['banner_badge'] ?? 'Personal Design Consultation' }}</div>
        <h3 style="font-size:1.7rem;margin-bottom:8px;">{{ $settings['banner_title'] ?? '' }}</h3>
        <p style="margin:0;color:var(--ink-secondary);">{{ $settings['banner_text'] ?? '' }}</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;flex-shrink:0;">
        <a href="{{ route('contact') }}" class="btn-accent">{{ $settings['banner_cta_text'] ?? 'Schedule Design Call' }}</a>
        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
      </div>
    </div>
  </div>
</section>
@endsection
