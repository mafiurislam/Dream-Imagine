@extends('layouts.admin')

@section('title', 'Dashboard Overview')
@section('page_title', 'Dashboard Overview')

@section('content')
<div class="adm-stats-grid">
  <a href="{{ route('admin.consultations.index') }}" class="adm-stat-card">
    <div class="adm-stat-icon"><i class="fas fa-inbox"></i></div>
    <div>
      <div class="adm-stat-val">{{ $stats['leads_total'] }}</div>
      <div class="adm-stat-lbl">Leads ({{ $stats['leads_new'] }} New)</div>
    </div>
  </a>

  <a href="{{ route('admin.services.index') }}" class="adm-stat-card">
    <div class="adm-stat-icon"><i class="fas fa-layer-group"></i></div>
    <div>
      <div class="adm-stat-val">{{ $stats['services'] }}</div>
      <div class="adm-stat-lbl">Interior Services</div>
    </div>
  </a>

  <a href="{{ route('admin.projects.index') }}" class="adm-stat-card">
    <div class="adm-stat-icon"><i class="fas fa-camera-retro"></i></div>
    <div>
      <div class="adm-stat-val">{{ $stats['projects'] }}</div>
      <div class="adm-stat-lbl">Portfolio Projects</div>
    </div>
  </a>

  <a href="{{ route('admin.testimonials.index') }}" class="adm-stat-card">
    <div class="adm-stat-icon"><i class="fas fa-star"></i></div>
    <div>
      <div class="adm-stat-val">{{ $stats['testimonials'] }}</div>
      <div class="adm-stat-lbl">Client Reviews</div>
    </div>
  </a>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <div>
      <h2 class="adm-card-title">Edit Website Section by Section</h2>
      <p class="adm-card-sub">Tap any section below or use the left menu to customize text, images, and items.</p>
    </div>
  </div>

  <div class="adm-quick-grid">
    <a href="{{ route('admin.section.edit', 'brand') }}" class="adm-quick-link">
      <i class="fas fa-palette"></i>
      <div>
        <strong style="display:block;font-size:0.9rem;">Logo & Theme</strong>
        <span style="font-size:0.76rem;color:var(--adm-muted);">Logo, accent color, QR, footer</span>
      </div>
    </a>

    <a href="{{ route('admin.section.edit', 'contact') }}" class="adm-quick-link">
      <i class="fas fa-phone-volume"></i>
      <div>
        <strong style="display:block;font-size:0.9rem;">Contact & WhatsApp</strong>
        <span style="font-size:0.76rem;color:var(--adm-muted);">Phone, WhatsApp, hours, links</span>
      </div>
    </a>

    <a href="{{ route('admin.hero-slides.index') }}" class="adm-quick-link">
      <i class="fas fa-images"></i>
      <div>
        <strong style="display:block;font-size:0.9rem;">Hero Image Slider</strong>
        <span style="font-size:0.76rem;color:var(--adm-muted);">{{ $stats['hero_slides'] }} slides active</span>
      </div>
    </a>

    <a href="{{ route('admin.services.index') }}" class="adm-quick-link">
      <i class="fas fa-layer-group"></i>
      <div>
        <strong style="display:block;font-size:0.9rem;">Interior Services</strong>
        <span style="font-size:0.76rem;color:var(--adm-muted);">Add, edit & upload photos</span>
      </div>
    </a>

    <a href="{{ route('admin.projects.index') }}" class="adm-quick-link">
      <i class="fas fa-camera-retro"></i>
      <div>
        <strong style="display:block;font-size:0.9rem;">Projects Gallery</strong>
        <span style="font-size:0.76rem;color:var(--adm-muted);">Manage portfolio showcase</span>
      </div>
    </a>

    <a href="{{ route('admin.account') }}" class="adm-quick-link">
      <i class="fas fa-user-shield"></i>
      <div>
        <strong style="display:block;font-size:0.9rem;">Admin Login Details</strong>
        <span style="font-size:0.76rem;color:var(--adm-muted);">Change username & password</span>
      </div>
    </a>
  </div>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <div>
      <h2 class="adm-card-title">Recent Consultation Leads</h2>
      <p class="adm-card-sub">Requests submitted by visitors on your website.</p>
    </div>
    <a href="{{ route('admin.consultations.index') }}" class="adm-btn adm-btn-soft adm-btn-sm">View All</a>
  </div>

  @if($recentLeads->isEmpty())
    <p style="margin:0;color:var(--adm-muted);font-size:0.9rem;">No consultation requests yet. When visitors submit the consultation form, their details will appear here immediately.</p>
  @else
    <div class="adm-item-list">
      @foreach($recentLeads as $lead)
        <div class="adm-item-card" style="padding:14px 16px;">
          <div class="adm-item-header">
            <div>
              <strong style="font-size:0.95rem;">{{ $lead->full_name }}</strong>
              <span class="adm-pill {{ $lead->status === 'new' ? 'adm-pill-amber' : ($lead->status === 'completed' ? 'adm-pill-green' : 'adm-pill-slate') }}" style="margin-left:8px;">
                {{ ucfirst($lead->status) }}
              </span>
              <div style="font-size:0.8rem;color:var(--adm-muted);margin-top:3px;">
                {{ $lead->phone }} @if($lead->location) • {{ $lead->location }} @endif @if($lead->property_type) • {{ $lead->property_type }} @endif
              </div>
            </div>
            <div style="display:flex;gap:8px;">
              <a href="tel:{{ preg_replace('/[^+\d]/', '', $lead->phone) }}" class="adm-btn adm-btn-soft adm-btn-sm"><i class="fas fa-phone"></i> Call</a>
              <a href="https://wa.me/{{ preg_replace('/\D/', '', $lead->phone) }}" target="_blank" rel="noopener" class="adm-btn adm-btn-primary adm-btn-sm"><i class="fab fa-whatsapp"></i></a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
