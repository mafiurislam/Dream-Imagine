@extends('layouts.admin')

@section('title', 'Testimonials Header & Score')
@section('page_title', 'Reviews Header & Score')

@section('content')
<form action="{{ route('admin.section.update', 'testimonials_section') }}" method="POST">
  @csrf
  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title">Testimonials Section Header & Rating Bar</h2>
      </div>
      <a href="{{ route('admin.testimonials.index') }}" class="adm-btn adm-btn-soft adm-btn-sm">
        <i class="fas fa-comments"></i> Manage Reviews
      </a>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Eyebrow Label</label>
        <input type="text" name="testimonials_label" value="{{ $settings['testimonials_label'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Main Title</label>
        <input type="text" name="testimonials_title" value="{{ $settings['testimonials_title'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-field">
      <label class="adm-label">Italic Accent Subtitle</label>
      <input type="text" name="testimonials_accent" value="{{ $settings['testimonials_accent'] ?? '' }}" class="adm-input">
    </div>

    <div class="adm-field">
      <label class="adm-label">Section Description</label>
      <textarea name="testimonials_description" rows="2" class="adm-textarea">{{ $settings['testimonials_description'] ?? '' }}</textarea>
    </div>

    <div class="adm-grid-3">
      <div class="adm-field">
        <label class="adm-label">Rating Score (e.g. 4.9)</label>
        <input type="text" name="rating_score" value="{{ $settings['rating_score'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Clients Counter Label</label>
        <input type="text" name="happy_clients_text" value="{{ $settings['happy_clients_text'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Reviews Badge Label</label>
        <input type="text" name="reviews_badge_text" value="{{ $settings['reviews_badge_text'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <button type="submit" class="adm-btn adm-btn-primary">
      <i class="fas fa-save"></i> Save Testimonials Header
    </button>
  </div>
</form>
@endsection
