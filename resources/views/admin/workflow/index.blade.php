@extends('layouts.admin')

@section('title', '4-Step Process')
@section('page_title', '4-Step Process (CRUD)')

@section('content')
<div class="adm-card">
  <div class="adm-card-head">
    <div>
      <h2 class="adm-card-title">Design to Execution Steps ({{ $steps->count() }})</h2>
      <p class="adm-card-sub">Customize your workflow timeline displayed on Home and Services pages.</p>
    </div>
    <button type="button" class="adm-btn adm-btn-primary adm-btn-sm" data-toggle-target="addStepPanel">
      <i class="fas fa-plus"></i> Add Step
    </button>
  </div>

  <div id="addStepPanel" class="adm-toggle-panel" style="margin-top:0;padding-top:0;border-top:none;margin-bottom:20px;">
    <form action="{{ route('admin.workflow.store') }}" method="POST" style="background:#FAF9F7;padding:18px;border-radius:14px;border:1px solid var(--adm-border);">
      @csrf
      <div class="adm-grid-3">
        <div class="adm-field">
          <label class="adm-label">Step Number *</label>
          <input type="text" name="step_number" value="0{{ $steps->count() + 1 }}" class="adm-input" required>
        </div>
        <div class="adm-field">
          <label class="adm-label">Title *</label>
          <input type="text" name="title" class="adm-input" placeholder="e.g. 3D Concept Layout" required>
        </div>
        <div class="adm-field">
          <label class="adm-label">FontAwesome Icon</label>
          <input type="text" name="icon" value="fa-compass-drafting" class="adm-input" placeholder="fa-compass-drafting">
        </div>
      </div>
      <div class="adm-field">
        <label class="adm-label">Description *</label>
        <textarea name="description" rows="2" class="adm-textarea" required></textarea>
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;">
          <input type="checkbox" name="is_active" value="1" checked> Active
        </label>
        <button type="submit" class="adm-btn adm-btn-primary"><i class="fas fa-plus"></i> Save Step</button>
      </div>
    </form>
  </div>

  <div class="adm-item-list">
    @foreach($steps as $step)
      <div class="adm-item-card">
        <div class="adm-item-header">
          <div style="display:flex;align-items:center;gap:12px;">
            <div class="adm-stat-icon" style="width:40px;height:40px;"><i class="fas {{ $step->icon }}"></i></div>
            <div>
              <strong>{{ $step->step_number }} — {{ $step->title }}</strong>
              <div style="font-size:0.8rem;color:var(--adm-muted);">{{ \Illuminate\Support\Str::limit($step->description, 90) }}</div>
            </div>
          </div>
          <div style="display:flex;gap:8px;">
            <button type="button" class="adm-btn adm-btn-soft adm-btn-sm" data-toggle-target="editStep{{ $step->id }}"><i class="fas fa-pen"></i> Edit</button>
            <form action="{{ route('admin.workflow.destroy', $step) }}" method="POST" class="js-confirm-delete" data-confirm="Delete this workflow step?">
              @csrf
              @method('DELETE')
              <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </div>

        <div id="editStep{{ $step->id }}" class="adm-toggle-panel">
          <form action="{{ route('admin.workflow.update', $step) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="adm-grid-3">
              <div class="adm-field">
                <label class="adm-label">Step Number *</label>
                <input type="text" name="step_number" value="{{ $step->step_number }}" class="adm-input" required>
              </div>
              <div class="adm-field">
                <label class="adm-label">Title *</label>
                <input type="text" name="title" value="{{ $step->title }}" class="adm-input" required>
              </div>
              <div class="adm-field">
                <label class="adm-label">Icon Class</label>
                <input type="text" name="icon" value="{{ $step->icon }}" class="adm-input">
              </div>
            </div>
            <div class="adm-field">
              <label class="adm-label">Description *</label>
              <textarea name="description" rows="2" class="adm-textarea" required>{{ $step->description }}</textarea>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
              <div style="display:flex;align-items:center;gap:16px;">
                <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;">
                  <input type="checkbox" name="is_active" value="1" {{ $step->is_active ? 'checked' : '' }}> Active
                </label>
                <input type="number" name="sort_order" value="{{ $step->sort_order }}" class="adm-input" style="width:90px;padding:7px 10px;" title="Sort Order">
              </div>
              <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm"><i class="fas fa-save"></i> Update</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
