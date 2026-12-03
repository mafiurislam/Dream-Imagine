@extends('layouts.admin')

@section('title', 'Consultation Section Text')
@section('page_title', 'Consultation Form Text')

@section('content')
<form action="{{ route('admin.section.update', 'consultation_section') }}" method="POST">
  @csrf
  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title">Consultation & Inquiry Section</h2>
      </div>
      <a href="{{ route('admin.consultations.index') }}" class="adm-btn adm-btn-soft adm-btn-sm">
        <i class="fas fa-inbox"></i> View Submitted Leads
      </a>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Eyebrow Label</label>
        <input type="text" name="consultation_label" value="{{ $settings['consultation_label'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Main Section Title</label>
        <input type="text" name="consultation_title" value="{{ $settings['consultation_title'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-field">
      <label class="adm-label">Italic Accent Subtitle</label>
      <input type="text" name="consultation_accent" value="{{ $settings['consultation_accent'] ?? '' }}" class="adm-input">
    </div>

    <div class="adm-field">
      <label class="adm-label">Section Description</label>
      <textarea name="consultation_description" rows="2" class="adm-textarea">{{ $settings['consultation_description'] ?? '' }}</textarea>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Left Helpline Card Title</label>
        <input type="text" name="consultation_panel_title" value="{{ $settings['consultation_panel_title'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Form Card Title</label>
        <input type="text" name="consultation_form_title" value="{{ $settings['consultation_form_title'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Left Helpline Description</label>
        <textarea name="consultation_panel_text" rows="2" class="adm-textarea">{{ $settings['consultation_panel_text'] ?? '' }}</textarea>
      </div>
      <div class="adm-field">
        <label class="adm-label">Form Card Subtitle</label>
        <textarea name="consultation_form_subtitle" rows="2" class="adm-textarea">{{ $settings['consultation_form_subtitle'] ?? '' }}</textarea>
      </div>
    </div>

    <div class="adm-field">
      <label class="adm-label">Submit Button Text</label>
      <input type="text" name="consultation_form_button" value="{{ $settings['consultation_form_button'] ?? '' }}" class="adm-input">
    </div>

    <button type="submit" class="adm-btn adm-btn-primary">
      <i class="fas fa-save"></i> Save Consultation Text
    </button>
  </div>
</form>
@endsection
