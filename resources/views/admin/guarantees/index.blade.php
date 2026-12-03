@extends('layouts.admin')

@section('title', 'Guarantees & Promises')
@section('page_title', 'Guarantees (CRUD)')

@section('content')
<div class="adm-card">
  <div class="adm-card-head">
    <div>
      <h2 class="adm-card-title">Why Choose Us Guarantees ({{ $guarantees->count() }})</h2>
      <p class="adm-card-sub">Edit trust highlights such as 10-Year Warranty and 45-Day Handover.</p>
    </div>
    <button type="button" class="adm-btn adm-btn-primary adm-btn-sm" data-toggle-target="addGuaranteePanel">
      <i class="fas fa-plus"></i> Add Guarantee
    </button>
  </div>

  <div id="addGuaranteePanel" class="adm-toggle-panel" style="margin-top:0;padding-top:0;border-top:none;margin-bottom:20px;">
    <form action="{{ route('admin.guarantees.store') }}" method="POST" style="background:#FAF9F7;padding:18px;border-radius:14px;border:1px solid var(--adm-border);">
      @csrf
      <div class="adm-grid-2">
        <div class="adm-field">
          <label class="adm-label">Title *</label>
          <input type="text" name="title" class="adm-input" placeholder="e.g. 10-Year Material Warranty" required>
        </div>
        <div class="adm-field">
          <label class="adm-label">Icon Class</label>
          <input type="text" name="icon" value="fa-shield-halved" class="adm-input">
        </div>
      </div>
      <div class="adm-field">
        <label class="adm-label">Description *</label>
        <textarea name="description" rows="2" class="adm-textarea" required></textarea>
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;">
        <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;">
          <input type="checkbox" name="is_active" value="1" checked> Active
        </label>
        <button type="submit" class="adm-btn adm-btn-primary"><i class="fas fa-plus"></i> Save Guarantee</button>
      </div>
    </form>
  </div>

  <div class="adm-item-list">
    @foreach($guarantees as $g)
      <div class="adm-item-card">
        <div class="adm-item-header">
          <div style="display:flex;align-items:center;gap:12px;">
            <div class="adm-stat-icon" style="width:40px;height:40px;"><i class="fas {{ $g->icon }}"></i></div>
            <div>
              <strong>{{ $g->title }}</strong>
              <div style="font-size:0.8rem;color:var(--adm-muted);">{{ $g->description }}</div>
            </div>
          </div>
          <div style="display:flex;gap:8px;">
            <button type="button" class="adm-btn adm-btn-soft adm-btn-sm" data-toggle-target="editGuarantee{{ $g->id }}"><i class="fas fa-pen"></i> Edit</button>
            <form action="{{ route('admin.guarantees.destroy', $g) }}" method="POST" class="js-confirm-delete" data-confirm="Delete this guarantee?">
              @csrf
              @method('DELETE')
              <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </div>

        <div id="editGuarantee{{ $g->id }}" class="adm-toggle-panel">
          <form action="{{ route('admin.guarantees.update', $g) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="adm-grid-2">
              <div class="adm-field">
                <label class="adm-label">Title *</label>
                <input type="text" name="title" value="{{ $g->title }}" class="adm-input" required>
              </div>
              <div class="adm-field">
                <label class="adm-label">Icon Class</label>
                <input type="text" name="icon" value="{{ $g->icon }}" class="adm-input">
              </div>
            </div>
            <div class="adm-field">
              <label class="adm-label">Description *</label>
              <textarea name="description" rows="2" class="adm-textarea" required>{{ $g->description }}</textarea>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
              <div style="display:flex;align-items:center;gap:14px;">
                <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;">
                  <input type="checkbox" name="is_active" value="1" {{ $g->is_active ? 'checked' : '' }}> Active
                </label>
                <input type="number" name="sort_order" value="{{ $g->sort_order }}" class="adm-input" style="width:90px;padding:7px 10px;">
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
