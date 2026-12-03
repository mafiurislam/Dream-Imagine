@extends('layouts.admin')

@section('title', 'Manage Testimonials')
@section('page_title', 'Testimonials (CRUD)')

@section('content')
<div class="adm-card">
  <div class="adm-card-head">
    <div>
      <h2 class="adm-card-title">Client Testimonials ({{ $testimonials->count() }})</h2>
      <p class="adm-card-sub">Add, edit, or hide reviews shown in the sliding testimonials carousel.</p>
    </div>
    <button type="button" class="adm-btn adm-btn-primary adm-btn-sm" data-toggle-target="addTestiPanel">
      <i class="fas fa-plus"></i> Add Review
    </button>
  </div>

  <div id="addTestiPanel" class="adm-toggle-panel" style="margin-top:0;padding-top:0;border-top:none;margin-bottom:20px;">
    <form action="{{ route('admin.testimonials.store') }}" method="POST" style="background:#FAF9F7;padding:18px;border-radius:14px;border:1px solid var(--adm-border);">
      @csrf
      <div class="adm-grid-2">
        <div class="adm-field">
          <label class="adm-label">Client Name *</label>
          <input type="text" name="client_name" class="adm-input" placeholder="e.g. Moumita D." required>
        </div>
        <div class="adm-field">
          <label class="adm-label">Project / Location Role</label>
          <input type="text" name="client_role" class="adm-input" placeholder="e.g. 3BHK Residence, New Town Kolkata">
        </div>
      </div>
      <div class="adm-field">
        <label class="adm-label">Review Quote *</label>
        <textarea name="quote" rows="3" class="adm-textarea" required></textarea>
      </div>
      <div class="adm-grid-3">
        <div class="adm-field">
          <label class="adm-label">Star Rating (1-5)</label>
          <select name="rating" class="adm-select">
            <option value="5" selected>5 Stars</option>
            <option value="4">4 Stars</option>
            <option value="3">3 Stars</option>
          </select>
        </div>
        <div class="adm-field">
          <label class="adm-label">Source Badge</label>
          <input type="text" name="source_label" value="Google Verified" class="adm-input">
        </div>
        <div class="adm-field">
          <label class="adm-label">Sort Order</label>
          <input type="number" name="sort_order" value="{{ $testimonials->count() + 1 }}" class="adm-input">
        </div>
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;">
        <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;">
          <input type="checkbox" name="is_active" value="1" checked> Active on website
        </label>
        <button type="submit" class="adm-btn adm-btn-primary"><i class="fas fa-plus"></i> Save Review</button>
      </div>
    </form>
  </div>

  <div class="adm-item-list">
    @foreach($testimonials as $t)
      <div class="adm-item-card">
        <div class="adm-item-header">
          <div style="min-width:0;flex:1;">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              <strong>{{ $t->client_name }}</strong>
              <span style="color:#D49B35;font-size:0.8rem;">{{ str_repeat('★', $t->rating) }}</span>
              <span class="adm-pill {{ $t->is_active ? 'adm-pill-green' : 'adm-pill-slate' }}">{{ $t->is_active ? 'Active' : 'Hidden' }}</span>
            </div>
            <div style="font-size:0.78rem;color:var(--adm-muted);">{{ $t->client_role }}</div>
            <div style="font-size:0.84rem;color:var(--adm-secondary);margin-top:5px;">"{{ \Illuminate\Support\Str::limit($t->quote, 120) }}"</div>
          </div>
          <div style="display:flex;gap:8px;">
            <button type="button" class="adm-btn adm-btn-soft adm-btn-sm" data-toggle-target="editTesti{{ $t->id }}"><i class="fas fa-pen"></i> Edit</button>
            <form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST" class="js-confirm-delete" data-confirm="Delete this testimonial?">
              @csrf
              @method('DELETE')
              <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm"><i class="fas fa-trash"></i></button>
            </form>
          </div>
        </div>

        <div id="editTesti{{ $t->id }}" class="adm-toggle-panel">
          <form action="{{ route('admin.testimonials.update', $t) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="adm-grid-2">
              <div class="adm-field">
                <label class="adm-label">Client Name *</label>
                <input type="text" name="client_name" value="{{ $t->client_name }}" class="adm-input" required>
              </div>
              <div class="adm-field">
                <label class="adm-label">Role / Location</label>
                <input type="text" name="client_role" value="{{ $t->client_role }}" class="adm-input">
              </div>
            </div>
            <div class="adm-field">
              <label class="adm-label">Quote *</label>
              <textarea name="quote" rows="3" class="adm-textarea" required>{{ $t->quote }}</textarea>
            </div>
            <div class="adm-grid-3">
              <div class="adm-field">
                <label class="adm-label">Rating</label>
                <select name="rating" class="adm-select">
                  @for($r = 5; $r >= 1; $r--)
                    <option value="{{ $r }}" {{ $t->rating === $r ? 'selected' : '' }}>{{ $r }} Stars</option>
                  @endfor
                </select>
              </div>
              <div class="adm-field">
                <label class="adm-label">Source Label</label>
                <input type="text" name="source_label" value="{{ $t->source_label }}" class="adm-input">
              </div>
              <div class="adm-field">
                <label class="adm-label">Sort Order</label>
                <input type="number" name="sort_order" value="{{ $t->sort_order }}" class="adm-input">
              </div>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;">
              <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;">
                <input type="checkbox" name="is_active" value="1" {{ $t->is_active ? 'checked' : '' }}> Active
              </label>
              <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm"><i class="fas fa-save"></i> Update Review</button>
            </div>
          </form>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
