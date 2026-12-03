@extends('layouts.admin')

@section('title', 'Consultation Leads')
@section('page_title', 'Consultation Leads')

@section('content')
<div class="adm-card">
  <div class="adm-card-head">
    <div>
      <h2 class="adm-card-title">Client Inquiries Inbox ({{ $counts['all'] }})</h2>
      <p class="adm-card-sub">Call or WhatsApp leads directly from your phone and track follow-up status.</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <a href="{{ route('admin.consultations.index') }}" class="adm-btn adm-btn-sm {{ !$filterStatus ? 'adm-btn-primary' : 'adm-btn-soft' }}">All ({{ $counts['all'] }})</a>
      <a href="{{ route('admin.consultations.index', ['status' => 'new']) }}" class="adm-btn adm-btn-sm {{ $filterStatus === 'new' ? 'adm-btn-primary' : 'adm-btn-soft' }}">New ({{ $counts['new'] }})</a>
      <a href="{{ route('admin.consultations.index', ['status' => 'contacted']) }}" class="adm-btn adm-btn-sm {{ $filterStatus === 'contacted' ? 'adm-btn-primary' : 'adm-btn-soft' }}">Contacted ({{ $counts['contacted'] }})</a>
      <a href="{{ route('admin.consultations.index', ['status' => 'completed']) }}" class="adm-btn adm-btn-sm {{ $filterStatus === 'completed' ? 'adm-btn-primary' : 'adm-btn-soft' }}">Completed ({{ $counts['completed'] }})</a>
    </div>
  </div>

  @if($consultations->isEmpty())
    <p style="margin:0;color:var(--adm-muted);font-size:0.9rem;">No consultation requests in this folder yet.</p>
  @else
    <div class="adm-item-list">
      @foreach($consultations as $lead)
        <div class="adm-item-card">
          <div class="adm-item-header">
            <div>
              <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <strong style="font-size:1rem;">{{ $lead->full_name }}</strong>
                <span class="adm-pill {{ $lead->status === 'new' ? 'adm-pill-amber' : ($lead->status === 'completed' ? 'adm-pill-green' : 'adm-pill-slate') }}">
                  {{ ucfirst($lead->status) }}
                </span>
                <span style="font-size:0.75rem;color:var(--adm-muted);">{{ $lead->created_at->format('d M Y, h:i A') }}</span>
              </div>
              <div style="font-size:0.84rem;color:var(--adm-secondary);margin-top:5px;">
                <i class="fas fa-phone" style="color:var(--adm-accent);margin-right:5px;"></i>{{ $lead->phone }}
                @if($lead->location) • <i class="fas fa-location-dot" style="color:var(--adm-accent);margin-right:4px;"></i>{{ $lead->location }} @endif
                @if($lead->property_type) • {{ $lead->property_type }} @endif
                @if($lead->budget) • <strong>{{ $lead->budget }}</strong> @endif
              </div>
              @if($lead->message)
                <p style="margin:8px 0 0;font-size:0.85rem;color:var(--adm-ink);background:#FAF9F7;padding:10px 12px;border-radius:10px;">
                  {{ $lead->message }}
                </p>
              @endif
            </div>

            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <a href="tel:{{ preg_replace('/[^+\d]/', '', $lead->phone) }}" class="adm-btn adm-btn-soft adm-btn-sm"><i class="fas fa-phone"></i> Call</a>
              <a href="https://wa.me/{{ preg_replace('/\D/', '', $lead->phone) }}" target="_blank" rel="noopener" class="adm-btn adm-btn-primary adm-btn-sm"><i class="fab fa-whatsapp"></i> WhatsApp</a>
              <form action="{{ route('admin.consultations.destroy', $lead) }}" method="POST" class="js-confirm-delete" data-confirm="Delete this consultation lead?">
                @csrf
                @method('DELETE')
                <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </div>

          <form action="{{ route('admin.consultations.update', $lead) }}" method="POST" style="margin-top:14px;padding-top:14px;border-top:1px solid var(--adm-border);display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            @csrf
            @method('PUT')
            <select name="status" class="adm-select" style="width:auto;min-width:140px;padding:8px 12px;">
              <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>New</option>
              <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
              <option value="completed" {{ $lead->status === 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
            <input type="text" name="admin_notes" value="{{ $lead->admin_notes }}" class="adm-input" style="flex:1;min-width:180px;padding:8px 12px;" placeholder="Add internal follow-up note...">
            <button type="submit" class="adm-btn adm-btn-soft adm-btn-sm"><i class="fas fa-check"></i> Save</button>
          </form>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
