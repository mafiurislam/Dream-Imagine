@extends('layouts.admin')

@section('title', 'Portfolio Section Text')
@section('page_title', 'Portfolio Section Text')

@section('content')
<form action="{{ route('admin.section.update', 'portfolio_section') }}" method="POST">
  @csrf
  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title">Delivered Portfolio Headings & Callout</h2>
      </div>
      <a href="{{ route('admin.projects.index') }}" class="adm-btn adm-btn-soft adm-btn-sm">
        <i class="fas fa-camera-retro"></i> Manage Project Photos
      </a>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Eyebrow Label</label>
        <input type="text" name="portfolio_label" value="{{ $settings['portfolio_label'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Main Section Title</label>
        <input type="text" name="portfolio_title" value="{{ $settings['portfolio_title'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-field">
      <label class="adm-label">Italic Accent Subtitle</label>
      <input type="text" name="portfolio_accent" value="{{ $settings['portfolio_accent'] ?? '' }}" class="adm-input">
    </div>

    <div class="adm-field">
      <label class="adm-label">Section Description</label>
      <textarea name="portfolio_description" rows="3" class="adm-textarea">{{ $settings['portfolio_description'] ?? '' }}</textarea>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Bottom Quote Strip Title</label>
        <input type="text" name="callout_title" value="{{ $settings['callout_title'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Bottom Quote Strip Subtitle</label>
        <input type="text" name="callout_text" value="{{ $settings['callout_text'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <button type="submit" class="adm-btn adm-btn-primary">
      <i class="fas fa-save"></i> Save Portfolio Section Text
    </button>
  </div>
</form>
@endsection
