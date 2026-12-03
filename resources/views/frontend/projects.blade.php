@extends('layouts.frontend')

@section('title', 'Delivered Projects | ' . ($settings['site_name'] ?? 'Dream Imagine'))

@section('content')
@php
    $phone = $settings['phone'] ?? '+91 84799 96037';
    $phoneHref = 'tel:' . preg_replace('/[^+\d]/', '', $phone);
    $waLink = 'https://wa.me/' . preg_replace('/\D/', '', $settings['whatsapp_number'] ?? '918479996037');
@endphp

<section class="page-banner">
  <div class="container-xl-custom slide-reveal" data-slide="up">
    <div class="eyebrow-pill">{{ $settings['portfolio_label'] ?? 'Delivered Portfolio' }}</div>
    <h1>{{ $settings['portfolio_title'] ?? 'Selected Interior Projects' }}</h1>
    <p class="section-desc" style="max-width:640px;">{{ $settings['portfolio_description'] ?? '' }}</p>
    <div class="breadcrumb-clean">
      <a href="{{ route('home') }}">Home</a>
      <i class="fas fa-chevron-right" style="font-size:0.65rem;"></i>
      <span>Projects</span>
    </div>
  </div>
</section>

<section class="section-pad">
  <div class="container-xl-custom">
    <div class="filter-bar slide-reveal" data-slide="fade">
      <button type="button" class="filter-pill active" data-filter="all">All Projects</button>
      @foreach($categories as $slug => $label)
        <button type="button" class="filter-pill" data-filter="{{ $slug }}">{{ $label }}</button>
      @endforeach
    </div>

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
            <h2 class="project-title">{{ $project->title }}</h2>
            @if($project->location)
              <div class="project-loc"><i class="fas fa-location-dot"></i> {{ $project->location }}</div>
            @endif
            @if($project->description)
              <p class="project-desc">{{ $project->description }}</p>
            @endif
            <div class="project-actions">
              <a href="{{ route('contact') }}" class="btn-accent btn-sm-pill">Request Similar</a>
              <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-soft btn-sm-pill"><i class="fab fa-whatsapp"></i> Inquire</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    <div class="callout-banner slide-reveal" data-slide="up">
      <div>
        <h3 style="font-size:1.55rem;margin-bottom:6px;">{{ $settings['callout_title'] ?? 'Inspired by a Design in Our Gallery?' }}</h3>
        <p style="margin:0;color:var(--ink-secondary);">{{ $settings['callout_text'] ?? '' }}</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;flex-shrink:0;">
        <a href="{{ $phoneHref }}" class="btn-soft"><i class="fas fa-phone"></i> {{ $phone }}</a>
        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
      </div>
    </div>
  </div>
</section>
@endsection
