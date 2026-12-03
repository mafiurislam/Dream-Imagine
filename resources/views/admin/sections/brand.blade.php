@extends('layouts.admin')

@section('title', 'Logo, Theme & Footer')
@section('page_title', 'Logo, Theme & Footer')

@section('content')
<form action="{{ route('admin.section.update', 'brand') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title">Brand Identity & Logo</h2>
        <p class="adm-card-sub">Upload your custom logo, favicon, and adjust the accent palette.</p>
      </div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Website Logo</label>
        <div class="adm-upload-box">
          <img id="logoPreview" src="{{ asset($settings['logo_path'] ?? 'images/logo.png') }}" alt="Logo" class="adm-thumb adm-thumb-contain">
          <div style="flex:1;min-width:180px;">
            <input type="file" name="logo_file" accept="image/*" data-preview="logoPreview" class="adm-input" style="padding:8px;">
            <div class="adm-help">PNG/SVG/WebP recommended (transparent background).</div>
          </div>
        </div>
      </div>

      <div class="adm-field">
        <label class="adm-label">Browser Favicon</label>
        <div class="adm-upload-box">
          <img id="faviconPreview" src="{{ asset($settings['favicon_path'] ?? 'images/logo.png') }}" alt="Favicon" class="adm-thumb adm-thumb-contain" style="width:68px;height:68px;">
          <div style="flex:1;min-width:180px;">
            <input type="file" name="favicon_file" accept="image/*" data-preview="faviconPreview" class="adm-input" style="padding:8px;">
            <div class="adm-help">Square PNG icon shown in browser tabs.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Brand / Studio Name</label>
        <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="adm-input" required>
      </div>
      <div class="adm-field">
        <label class="adm-label">Brand Tagline</label>
        <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-field">
      <label class="adm-label">SEO Meta Description</label>
      <textarea name="meta_description" rows="2" class="adm-textarea">{{ $settings['meta_description'] ?? '' }}</textarea>
    </div>

    <div class="adm-field">
      <label class="adm-label">Primary Soft Accent Color</label>
      <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
        <input id="accentColorInput" type="color" name="accent_color" value="{{ $settings['accent_color'] ?? '#9A7B4F' }}" style="width:56px;height:42px;border:none;border-radius:10px;cursor:pointer;background:none;">
        <div class="color-swatches">
          <button type="button" class="color-swatch" data-color-swatch="#9A7B4F" style="background:#9A7B4F;" title="Warm Champagne Bronze"></button>
          <button type="button" class="color-swatch" data-color-swatch="#8C6D46" style="background:#8C6D46;" title="Antique Brass"></button>
          <button type="button" class="color-swatch" data-color-swatch="#4E6E5D" style="background:#4E6E5D;" title="Calm Sage"></button>
          <button type="button" class="color-swatch" data-color-swatch="#4A607A" style="background:#4A607A;" title="Soft Slate Blue"></button>
          <button type="button" class="color-swatch" data-color-swatch="#8E5D4F" style="background:#8E5D4F;" title="Warm Terracotta"></button>
        </div>
      </div>
      <div class="adm-help">Tap a curated calm tone or pick your own accent color.</div>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card-head">
      <div>
        <h2 class="adm-card-title">Footer & QR Code</h2>
        <p class="adm-card-sub">Edit footer studio bio, QR code image, and copyright line.</p>
      </div>
    </div>

    <div class="adm-field">
      <label class="adm-label">Footer About Text</label>
      <textarea name="footer_about" rows="3" class="adm-textarea">{{ $settings['footer_about'] ?? '' }}</textarea>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Copyright Line</label>
        <input type="text" name="copyright_text" value="{{ $settings['copyright_text'] ?? '' }}" class="adm-input">
      </div>
      <div class="adm-field">
        <label class="adm-label">Right-Side Footer Note</label>
        <input type="text" name="footer_credit" value="{{ $settings['footer_credit'] ?? '' }}" class="adm-input">
      </div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label">Website QR Code Image</label>
        <div class="adm-upload-box">
          <img id="qrPreview" src="{{ asset($settings['qr_image_path'] ?? 'images/qr-code.png') }}" alt="QR" class="adm-thumb adm-thumb-contain" style="width:74px;height:74px;">
          <div style="flex:1;min-width:170px;">
            <input type="file" name="qr_file" accept="image/*" data-preview="qrPreview" class="adm-input" style="padding:8px;">
          </div>
        </div>
      </div>
      <div>
        <div class="adm-field">
          <label class="adm-label">QR Label Text</label>
          <input type="text" name="qr_label" value="{{ $settings['qr_label'] ?? '' }}" class="adm-input">
        </div>
        <div class="adm-field">
          <label class="adm-label">Website URL under QR</label>
          <input type="text" name="qr_url" value="{{ $settings['qr_url'] ?? '' }}" class="adm-input">
        </div>
      </div>
    </div>

    <button type="submit" class="adm-btn adm-btn-primary">
      <i class="fas fa-save"></i> Save Brand & Footer Settings
    </button>
  </div>
</form>
@endsection
