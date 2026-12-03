@extends('layouts.admin')

@section('title', 'Services Section & Banner')
@section('page_title', 'Services Header & Banner')

@section('content')
<form action="{{ route('admin.section.update', 'services_section') }}" method="POST">
  @csrf
  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title">Services Section Heading</h2>
        <p class="adm-card-sub">Customize the title and intro shown above your interior service cards.</p>
      </div>
      <a href="{{ route('admin.services.index') }}" class="adm-btn adm-btn-soft adm-btn-sm">
        <i class="fas fa-layer-group"></i> Edit Service Cards
      </a>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Eyebrow Label</label>
        <input type="text" name="services_label" value="{{ $settings['services_label'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Main Section Title</label>
        <input type="text" name="services_title" value="{{ $settings['services_title'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-field">
      <label class="adm-label">Italic Accent Subtitle</label>
      <input type="text" name="services_accent" value="{{ $settings['services_accent'] ?? '' }}" class="adm-input">
    </div>

    <div class="adm-field">
      <label class="adm-label">Description Paragraph</label>
      <textarea name="services_description" rows="3" class="adm-textarea">{{ $settings['services_description'] ?? '' }}</textarea>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title">Mid-Page Consultation Callout Banner</h2>
      </div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Banner Badge</label>
        <input type="text" name="banner_badge" value="{{ $settings['banner_badge'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Banner Button Label</label>
        <input type="text" name="banner_cta_text" value="{{ $settings['banner_cta_text'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-field">
      <label class="adm-label">Banner Heading</label>
      <input type="text" name="banner_title" value="{{ $settings['banner_title'] ?? '' }}" class="adm-input">
    </div>

    <div class="adm-field">
      <label class="adm-label">Banner Text</label>
      <textarea name="banner_text" rows="2" class="adm-textarea">{{ $settings['banner_text'] ?? '' }}</textarea>
    </div>

    <button type="submit" class="adm-btn adm-btn-primary">
      <i class="fas fa-save"></i> Save Services Section Text
    </button>
  </div>
</form>
@endsection
