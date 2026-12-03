@extends('layouts.admin')

@section('title', 'Manage Projects Gallery')
@section('page_title', 'Projects Gallery (CRUD)')

@section('content')
<div class="adm-card">
  <div class="adm-card-head">
    <div>
      <h2 class="adm-card-title">Portfolio Projects ({{ $projects->count() }})</h2>
      <p class="adm-card-sub">Upload finished home & commercial project photos, organize by category, and manage descriptions.</p>
    </div>
    <button type="button" class="adm-btn adm-btn-primary adm-btn-sm" data-toggle-target="addProjectPanel">
      <i class="fas fa-plus"></i> Add Project
    </button>
  </div>

  <div id="addProjectPanel" class="adm-toggle-panel" style="margin-top:0;padding-top:0;border-top:none;margin-bottom:20px;">
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" style="background:#FAF9F7;padding:18px;border-radius:14px;border:1px solid var(--adm-border);">
      @csrf
      <h3 style="margin:0 0 14px;font-size:0.98rem;">Add Portfolio Project</h3>
      <div class="adm-grid-2">
        <div class="adm-field">
          <label class="adm-label">Project Title *</label>
          <input type="text" name="title" class="adm-input" placeholder="e.g. Grand Italian Living Room" required>
        </div>
        <div class="adm-field">
          <label class="adm-label">Category *</label>
          <select name="category" class="adm-select" required>
            @foreach($categories as $slug => $label)
              <option value="{{ $slug }}">{{ $label }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="adm-grid-2">
        <div class="adm-field">
          <label class="adm-label">Location</label>
          <input type="text" name="location" class="adm-input" placeholder="e.g. 3BHK Apartment, New Town Kolkata">
        </div>
        <div class="adm-field">
          <label class="adm-label">Sort Order</label>
          <input type="number" name="sort_order" value="{{ $projects->count() + 1 }}" class="adm-input">
        </div>
      </div>
      <div class="adm-field">
        <label class="adm-label">Project Description</label>
        <textarea name="description" rows="2" class="adm-textarea" placeholder="Brief note about materials, finish, and layout"></textarea>
      </div>
      <div class="adm-field">
        <label class="adm-label">Project Image *</label>
        <input type="file" name="image_file" accept="image/*" class="adm-input" style="padding:8px;" required>
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div style="display:flex;gap:16px;flex-wrap:wrap;">
          <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;cursor:pointer;">
            <input type="checkbox" name="is_active" value="1" checked> Active
          </label>
          <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;cursor:pointer;">
            <input type="checkbox" name="is_featured" value="1" checked> Featured
          </label>
        </div>
        <button type="submit" class="adm-btn adm-btn-primary"><i class="fas fa-plus"></i> Save Project</button>
      </div>
    </form>
  </div>

  <div class="adm-item-list">
    @foreach($projects as $project)
      <div class="adm-item-card">
        <div class="adm-item-header">
          <div style="display:flex;align-items:center;gap:14px;min-width:0;flex:1;">
            <img src="{{ asset($project->image_path) }}" alt="{{ $project->title }}" class="adm-thumb">
            <div style="min-width:0;">
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <strong style="font-size:0.95rem;">{{ $project->title }}</strong>
                <span class="adm-pill adm-pill-amber">{{ $project->category_label }}</span>
                <span class="adm-pill {{ $project->is_active ? 'adm-pill-green' : 'adm-pill-slate' }}">
                  {{ $project->is_active ? 'Active' : 'Hidden' }}
                </span>
              </div>
              <div style="font-size:0.8rem;color:var(--adm-muted);margin-top:3px;">
                {{ $project->location ?: 'Kolkata' }} • Order #{{ $project->sort_order }}
              </div>
            </div>
          </div>

          <div style="display:flex;gap:8px;">
            <button type="button" class="adm-btn adm-btn-soft adm-btn-sm" data-toggle-target="editProject{{ $project->id }}">
              <i class="fas fa-pen"></i> Edit
            </button>
            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="js-confirm-delete" data-confirm="Delete '{{ $project->title }}'?">
              @csrf
              @method('DELETE')
              <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </div>

        <div id="editProject{{ $project->id }}" class="adm-toggle-panel">
          <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="adm-grid-2">
              <div class="adm-field">
                <label class="adm-label">Project Title *</label>
                <input type="text" name="title" value="{{ $project->title }}" class="adm-input" required>
              </div>
              <div class="adm-field">
                <label class="adm-label">Category *</label>
                <select name="category" class="adm-select" required>
                  @foreach($categories as $slug => $label)
                    <option value="{{ $slug }}" {{ $project->category === $slug ? 'selected' : '' }}>{{ $label }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="adm-grid-2">
              <div class="adm-field">
                <label class="adm-label">Location</label>
                <input type="text" name="location" value="{{ $project->location }}" class="adm-input">
              </div>
              <div class="adm-field">
                <label class="adm-label">Sort Order</label>
                <input type="number" name="sort_order" value="{{ $project->sort_order }}" class="adm-input">
              </div>
            </div>
            <div class="adm-field">
              <label class="adm-label">Description</label>
              <textarea name="description" rows="2" class="adm-textarea">{{ $project->description }}</textarea>
            </div>
            <div class="adm-field">
              <label class="adm-label">Replace Photo (optional)</label>
              <input type="file" name="image_file" accept="image/*" class="adm-input" style="padding:8px;">
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
              <div style="display:flex;gap:16px;">
                <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;cursor:pointer;">
                  <input type="checkbox" name="is_active" value="1" {{ $project->is_active ? 'checked' : '' }}> Active
                </label>
                <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;cursor:pointer;">
                  <input type="checkbox" name="is_featured" value="1" {{ $project->is_featured ? 'checked' : '' }}> Featured
                </label>
              </div>
              <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm"><i class="fas fa-save"></i> Update Project</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
