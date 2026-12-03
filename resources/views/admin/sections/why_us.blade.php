@extends('layouts.admin')

@section('title', 'Why Choose Us Section')
@section('page_title', 'Why Choose Us Section')

@section('content')
<form action="{{ route('admin.section.update', 'why_us') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title">Why Choose Us & Feature Image</h2>
        <p class="adm-card-sub">Edit the promise section heading and upload the showcase photo.</p>
      </div>
      <a href="{{ route('admin.guarantees.index') }}" class="adm-btn adm-btn-soft adm-btn-sm">
        <i class="fas fa-shield-halved"></i> Manage Guarantees
      </a>
    </div>

    <div class="adm-field">
      <label class="adm-label">Showcase Feature Image</label>
      <div class="adm-upload-box">
        <img id="whyUsPreview" src="{{ asset($settings['why_us_image_path'] ?? 'images/portfolio-living-1.jpg') }}" alt="Showcase" class="adm-thumb" style="width:130px;height:94px;">
        <div style="flex:1;min-width:190px;">
          <input type="file" name="why_us_image_file" accept="image/*" data-preview="whyUsPreview" class="adm-input" style="padding:8px;">
          <div class="adm-help">Recommended landscape interior photo (JPG/PNG/WebP).</div>
        </div>
      </div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Eyebrow Label</label>
        <input type="text" name="why_us_label" value="{{ $settings['why_us_label'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Main Section Title</label>
        <input type="text" name="why_us_title" value="{{ $settings['why_us_title'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-field">
      <label class="adm-label">Accent Subtitle</label>
      <input type="text" name="why_us_accent" value="{{ $settings['why_us_accent'] ?? '' }}" class="adm-input">
    </div>

    <div class="adm-field">
      <label class="adm-label">Description</label>
      <textarea name="why_us_description" rows="3" class="adm-textarea">{{ $settings['why_us_description'] ?? '' }}</textarea>
    </div>

    <button type="submit" class="adm-btn adm-btn-primary">
      <i class="fas fa-save"></i> Save Why Choose Us Section
    </button>
  </div>
</form>
@endsection
