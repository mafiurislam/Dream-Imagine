@extends('layouts.admin')

@section('title', 'Hero Section Content')
@section('page_title', 'Hero Text & Stats')

@section('content')
<form action="{{ route('admin.section.update', 'hero') }}" method="POST">
  @csrf
  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title">Hero Headline & Buttons</h2>
        <p class="adm-card-sub">Edit the main opening message shown at the top of the home page.</p>
      </div>
      <a href="{{ route('admin.hero-slides.index') }}" class="adm-btn adm-btn-soft adm-btn-sm">
        <i class="fas fa-images"></i> Manage Slider Photos
      </a>
    </div>

    <div class="adm-field">
      <label class="adm-label">Top Eyebrow Badge</label>
      <input type="text" name="hero_eyebrow" value="{{ $settings['hero_eyebrow'] ?? '' }}" class="adm-input">
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Main Headline (Part 1)</label>
        <input type="text" name="hero_title_line1" value="{{ $settings['hero_title_line1'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Highlighted Accent Phrase (Part 2)</label>
        <input type="text" name="hero_title_highlight" value="{{ $settings['hero_title_highlight'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-field">
      <label class="adm-label">Hero Subtitle Paragraph</label>
      <textarea name="hero_subtitle" rows="3" class="adm-textarea">{{ $settings['hero_subtitle'] ?? '' }}</textarea>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Primary Button Text</label>
        <input type="text" name="hero_primary_cta" value="{{ $settings['hero_primary_cta'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Secondary Button Text</label>
        <input type="text" name="hero_secondary_cta" value="{{ $settings['hero_secondary_cta'] ?? '' }}" class="adm-input">
      </div>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title">Hero Trust Stats (4 Counters)</h2>
      </div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Stat 1 Number</label>
        <input type="text" name="hero_stat_1_num" value="{{ $settings['hero_stat_1_num'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Stat 1 Label</label>
        <input type="text" name="hero_stat_1_label" value="{{ $settings['hero_stat_1_label'] ?? '' }}" class="adm-input">
      </div>

      <div class="adm-field">
        <label class="adm-label">Stat 2 Number</label>
        <input type="text" name="hero_stat_2_num" value="{{ $settings['hero_stat_2_num'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Stat 2 Label</label>
        <input type="text" name="hero_stat_2_label" value="{{ $settings['hero_stat_2_label'] ?? '' }}" class="adm-input">
      </div>

      <div class="adm-field">
        <label class="adm-label">Stat 3 Number</label>
        <input type="text" name="hero_stat_3_num" value="{{ $settings['hero_stat_3_num'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Stat 3 Label</label>
        <input type="text" name="hero_stat_3_label" value="{{ $settings['hero_stat_3_label'] ?? '' }}" class="adm-input">
      </div>

      <div class="adm-field">
        <label class="adm-label">Stat 4 Number</label>
        <input type="text" name="hero_stat_4_num" value="{{ $settings['hero_stat_4_num'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Stat 4 Label</label>
        <input type="text" name="hero_stat_4_label" value="{{ $settings['hero_stat_4_label'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <button type="submit" class="adm-btn adm-btn-primary">
      <i class="fas fa-save"></i> Save Hero Section
    </button>
  </div>
</form>
@endsection
