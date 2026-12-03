@extends('layouts.admin')

@section('title', 'Manage Services')
@section('page_title', 'Services Cards (CRUD)')

@section('content')
<div class="adm-card">
  <div class="adm-card-head">
    <div>
      <h2 class="adm-card-title">Interior Services ({{ $services->count() }})</h2>
      <p class="adm-card-sub">Add, edit, replace photos, or remove services shown on the Home & Services pages.</p>
    </div>
    <button type="button" class="adm-btn adm-btn-primary adm-btn-sm" data-toggle-target="addServicePanel">
      <i class="fas fa-plus"></i> Add Service
    </button>
  </div>

  <div id="addServicePanel" class="adm-toggle-panel" style="margin-top:0;padding-top:0;border-top:none;margin-bottom:20px;">
    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" style="background:#FAF9F7;padding:18px;border-radius:14px;border:1px solid var(--adm-border);">
      @csrf
      <h3 style="margin:0 0 14px;font-size:0.98rem;">Create New Service</h3>
      <div class="adm-grid-2">
        <div class="adm-field">
          <label class="adm-label">Category Badge *</label>
          <input type="text" name="category_badge" class="adm-input" placeholder="e.g. Modular Kitchen" required>
        </div>
        <div class="adm-field">
          <label class="adm-label">Service Title *</label>
          <input type="text" name="title" class="adm-input" placeholder="e.g. Gourmet Open Modular Kitchens" required>
        </div>
      </div>
      <div class="adm-field">
        <label class="adm-label">Short Description</label>
        <textarea name="short_description" rows="2" class="adm-textarea" placeholder="One-sentence summary of this service"></textarea>
      </div>
      <div class="adm-field">
        <label class="adm-label">Checklist Features (one feature per line)</label>
        <textarea name="features" rows="4" class="adm-textarea" placeholder="Custom Storage Solutions&#10;Quartz Countertop Finishes&#10;Soft-Close Blum Hardware"></textarea>
      </div>
      <div class="adm-grid-2">
        <div class="adm-field">
          <label class="adm-label">Service Image *</label>
          <input type="file" name="image_file" accept="image/*" class="adm-input" style="padding:8px;" required>
        </div>
        <div class="adm-field">
          <label class="adm-label">Sort Order</label>
          <input type="number" name="sort_order" value="{{ $services->count() + 1 }}" class="adm-input">
        </div>
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;cursor:pointer;">
          <input type="checkbox" name="is_active" value="1" checked> Active on website
        </label>
        <button type="submit" class="adm-btn adm-btn-primary"><i class="fas fa-plus"></i> Save Service</button>
      </div>
    </form>
  </div>

  <div class="adm-item-list">
    @foreach($services as $service)
      <div class="adm-item-card">
        <div class="adm-item-header">
          <div style="display:flex;align-items:center;gap:14px;min-width:0;flex:1;">
            <img src="{{ asset($service->image_path) }}" alt="{{ $service->title }}" class="adm-thumb">
            <div style="min-width:0;">
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <strong style="font-size:0.95rem;">{{ $service->title }}</strong>
                <span class="adm-pill {{ $service->is_active ? 'adm-pill-green' : 'adm-pill-slate' }}">
                  {{ $service->is_active ? 'Active' : 'Hidden' }}
                </span>
              </div>
              <div style="font-size:0.8rem;color:var(--adm-muted);margin-top:3px;">
                {{ $service->category_badge }} • {{ count($service->features_list) }} highlights • Order #{{ $service->sort_order }}
              </div>
            </div>
          </div>

          <div style="display:flex;gap:8px;">
            <button type="button" class="adm-btn adm-btn-soft adm-btn-sm" data-toggle-target="editService{{ $service->id }}">
              <i class="fas fa-pen"></i> Edit
            </button>
            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="js-confirm-delete" data-confirm="Delete '{{ $service->title }}'?">
              @csrf
              @method('DELETE')
              <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </div>

        <div id="editService{{ $service->id }}" class="adm-toggle-panel">
          <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="adm-grid-2">
              <div class="adm-field">
                <label class="adm-label">Category Badge *</label>
                <input type="text" name="category_badge" value="{{ $service->category_badge }}" class="adm-input" required>
              </div>
              <div class="adm-field">
                <label class="adm-label">Service Title *</label>
                <input type="text" name="title" value="{{ $service->title }}" class="adm-input" required>
              </div>
            </div>
            <div class="adm-field">
              <label class="adm-label">Short Description</label>
              <textarea name="short_description" rows="2" class="adm-textarea">{{ $service->short_description }}</textarea>
            </div>
            <div class="adm-field">
              <label class="adm-label">Checklist Features (one per line)</label>
              <textarea name="features" rows="4" class="adm-textarea">{{ $service->features }}</textarea>
            </div>
            <div class="adm-grid-2">
              <div class="adm-field">
                <label class="adm-label">Replace Photo (optional)</label>
                <input type="file" name="image_file" accept="image/*" class="adm-input" style="padding:8px;">
              </div>
              <div class="adm-field">
                <label class="adm-label">Sort Order</label>
                <input type="number" name="sort_order" value="{{ $service->sort_order }}" class="adm-input">
              </div>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
              <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }}> Active on website
              </label>
              <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm"><i class="fas fa-save"></i> Update Service</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
