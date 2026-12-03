@extends('layouts.admin')

@section('title', 'Header & Contact Info')
@section('page_title', 'Header & Contact Info')

@section('content')
<form action="{{ route('admin.section.update', 'contact') }}" method="POST">
  @csrf
  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title">Top Header & Studio Contact Details</h2>
        <p class="adm-card-sub">Changes here update the top bar, WhatsApp buttons, contact page, and footer simultaneously.</p>
      </div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Top Header Announcement</label>
        <input type="text" name="top_bar_text" value="{{ $settings['top_bar_text'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Short Location (Top Bar)</label>
        <input type="text" name="location_short" value="{{ $settings['location_short'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Display Phone Number</label>
        <input type="text" name="phone" value="{{ $settings['phone'] ?? '' }}" class="adm-input" placeholder="+91 84799 96037">
      </div>
      <div class="adm-field">
        <label class="adm-label">WhatsApp Number (digits with country code)</label>
        <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" class="adm-input" placeholder="918479996037">
        <div class="adm-help">No + sign or spaces (e.g. 918479996037).</div>
      </div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Studio Email</label>
        <input type="email" name="email" value="{{ $settings['email'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Studio Working Hours</label>
        <input type="text" name="studio_hours" value="{{ $settings['studio_hours'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-field">
      <label class="adm-label">Full Studio Address</label>
      <input type="text" name="studio_address" value="{{ $settings['studio_address'] ?? '' }}" class="adm-input">
    </div>

    <div class="adm-grid-3">
      <div class="adm-field">
        <label class="adm-label">Facebook URL (optional)</label>
        <input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" class="adm-input" placeholder="https://facebook.com/...">
      </div>
      <div class="adm-field">
        <label class="adm-label">Instagram URL (optional)</label>
        <input type="url" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" class="adm-input" placeholder="https://instagram.com/...">
      </div>
      <div class="adm-field">
        <label class="adm-label">YouTube URL (optional)</label>
        <input type="url" name="youtube_url" value="{{ $settings['youtube_url'] ?? '' }}" class="adm-input" placeholder="https://youtube.com/...">
      </div>
    </div>

    <button type="submit" class="adm-btn adm-btn-primary">
      <i class="fas fa-save"></i> Save Contact Settings
    </button>
  </div>
</form>
@endsection
