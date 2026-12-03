@extends('layouts.admin')

@section('title', 'Hero Image Slider')
@section('page_title', 'Hero Image Slider')

@section('content')
<div class="adm-card">
  <div class="adm-card-head">
    <div>
      <h2 class="adm-card-title">Hero Showcase Slides ({{ $slides->count() }})</h2>
      <p class="adm-card-sub">Manage the sliding interior showcase images shown in the Home Hero section.</p>
    </div>
    <button type="button" class="adm-btn adm-btn-primary adm-btn-sm" data-toggle-target="addHeroSlidePanel">
      <i class="fas fa-plus"></i> Add New Slide
    </button>
  </div>

  <div id="addHeroSlidePanel" class="adm-toggle-panel" style="margin-top:0;padding-top:0;border-top:none;margin-bottom:20px;">
    <form action="{{ route('admin.hero-slides.store') }}" method="POST" enctype="multipart/form-data" style="background:#FAF9F7;padding:18px;border-radius:14px;border:1px solid var(--adm-border);">
      @csrf
      <h3 style="margin:0 0 14px;font-size:0.98rem;">Add New Hero Slide</h3>
      <div class="adm-grid-2">
        <div class="adm-field">
          <label class="adm-label">Tag Pill (e.g. Living Room)</label>
          <input type="text" name="tag" class="adm-input" placeholder="e.g. Modular Kitchen">
        </div>
        <div class="adm-field">
          <label class="adm-label">Slide Title *</label>
          <input type="text" name="title" class="adm-input" placeholder="e.g. Gourmet Open Modular Kitchens" required>
        </div>
      </div>
      <div class="adm-field">
        <label class="adm-label">Short Caption</label>
        <input type="text" name="subtitle" class="adm-input" placeholder="Short description under the slide title">
      </div>
      <div class="adm-grid-2">
        <div class="adm-field">
          <label class="adm-label">Slide Image *</label>
          <input type="file" name="image_file" accept="image/*" class="adm-input" style="padding:8px;" required>
        </div>
        <div class="adm-field">
          <label class="adm-label">Sort Order</label>
          <input type="number" name="sort_order" value="{{ $slides->count() + 1 }}" class="adm-input">
        </div>
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;cursor:pointer;">
          <input type="checkbox" name="is_active" value="1" checked> Show on website
        </label>
        <button type="submit" class="adm-btn adm-btn-primary"><i class="fas fa-plus"></i> Save Slide</button>
      </div>
    </form>
  </div>

  <div class="adm-item-list">
    @foreach($slides as $slide)
      <div class="adm-item-card">
        <div class="adm-item-header">
          <div style="display:flex;align-items:center;gap:14px;min-width:0;flex:1;">
            <img src="{{ asset($slide->image_path) }}" alt="{{ $slide->title }}" class="adm-thumb">
            <div style="min-width:0;">
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <strong style="font-size:0.95rem;">{{ $slide->title }}</strong>
                <span class="adm-pill {{ $slide->is_active ? 'adm-pill-green' : 'adm-pill-slate' }}">
                  {{ $slide->is_active ? 'Active' : 'Hidden' }}
                </span>
              </div>
              <div style="font-size:0.8rem;color:var(--adm-muted);margin-top:3px;">
                {{ $slide->tag ?: 'Slide' }} • Order #{{ $slide->sort_order }}
              </div>
            </div>
          </div>

          <div style="display:flex;gap:8px;">
            <button type="button" class="adm-btn adm-btn-soft adm-btn-sm" data-toggle-target="editSlide{{ $slide->id }}">
              <i class="fas fa-pen"></i> Edit
            </button>
            <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" class="js-confirm-delete" data-confirm="Delete this hero slide?">
              @csrf
              @method('DELETE')
              <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </div>

        <div id="editSlide{{ $slide->id }}" class="adm-toggle-panel">
          <form action="{{ route('admin.hero-slides.update', $slide) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="adm-grid-2">
              <div class="adm-field">
                <label class="adm-label">Tag Pill</label>
                <input type="text" name="tag" value="{{ $slide->tag }}" class="adm-input">
              </div>
              <div class="adm-field">
                <label class="adm-label">Slide Title *</label>
                <input type="text" name="title" value="{{ $slide->title }}" class="adm-input" required>
              </div>
            </div>
            <div class="adm-field">
              <label class="adm-label">Short Caption</label>
              <input type="text" name="subtitle" value="{{ $slide->subtitle }}" class="adm-input">
            </div>
            <div class="adm-grid-2">
              <div class="adm-field">
                <label class="adm-label">Replace Photo (optional)</label>
                <input type="file" name="image_file" accept="image/*" class="adm-input" style="padding:8px;">
              </div>
              <div class="adm-field">
                <label class="adm-label">Sort Order</label>
                <input type="number" name="sort_order" value="{{ $slide->sort_order }}" class="adm-input">
              </div>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
              <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" {{ $slide->is_active ? 'checked' : '' }}> Active on website
              </label>
              <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm"><i class="fas fa-save"></i> Update Slide</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
