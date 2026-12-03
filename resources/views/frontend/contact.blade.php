@extends('layouts.frontend')

@section('title', 'Contact & Consultation | ' . ($settings['site_name'] ?? 'Dream Imagine'))

@section('content')
@php
    $phone = $settings['phone'] ?? '+91 84799 96037';
    $phoneHref = 'tel:' . preg_replace('/[^+\d]/', '', $phone);
    $waLink = 'https://wa.me/' . preg_replace('/\D/', '', $settings['whatsapp_number'] ?? '918479996037');
@endphp

<section class="page-banner">
  <div class="container-xl-custom slide-reveal" data-slide="up">
    <div class="eyebrow-pill">{{ $settings['consultation_label'] ?? 'Start Your Project' }}</div>
    <h1>{{ $settings['consultation_title'] ?? 'Bring Your Vision to Life' }}</h1>
    <p class="section-desc" style="max-width:620px;">{{ $settings['consultation_description'] ?? '' }}</p>
    <div class="breadcrumb-clean">
      <a href="{{ route('home') }}">Home</a>
      <i class="fas fa-chevron-right" style="font-size:0.65rem;"></i>
      <span>Contact</span>
    </div>
  </div>
</section>

<section class="section-pad bg-white-section">
  <div class="container-xl-custom">
    <div class="consult-grid">
      <div class="consult-info-card slide-reveal" data-slide="left">
        <div>
          <h2 style="font-size:1.75rem;margin-bottom:10px;">{{ $settings['consultation_panel_title'] ?? 'Direct Studio Helpline' }}</h2>
          <p style="font-size:0.92rem;color:var(--ink-secondary);margin-bottom:24px;">{{ $settings['consultation_panel_text'] ?? '' }}</p>

          <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:26px;">
            <a href="{{ $phoneHref }}" class="btn-accent"><i class="fas fa-phone"></i> Call {{ $phone }}</a>
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp Instant Chat</a>
          </div>

          <div style="display:flex;flex-direction:column;gap:12px;padding:18px 0;border-top:1px solid var(--border-light);border-bottom:1px solid var(--border-light);font-size:0.88rem;color:var(--ink-secondary);margin-bottom:22px;">
            <div><i class="fas fa-envelope" style="color:var(--accent);width:20px;"></i> {{ $settings['email'] ?? 'info@dreamimagine.in' }}</div>
            <div><i class="fas fa-location-dot" style="color:var(--accent);width:20px;"></i> {{ $settings['studio_address'] ?? 'Kolkata, West Bengal' }}</div>
            <div><i class="fas fa-clock" style="color:var(--accent);width:20px;"></i> {{ $settings['studio_hours'] ?? 'Mon – Sat: 10:00 AM – 8:00 PM' }}</div>
          </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:12px;">
          @foreach($guarantees->take(2) as $g)
            <div class="guarantee-card" style="padding:14px 16px;">
              <div class="guarantee-icon" style="width:36px;height:36px;"><i class="fas {{ $g->icon }}"></i></div>
              <div>
                <h4>{{ $g->title }}</h4>
                <p>{{ $g->description }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="consult-form-card slide-reveal delay-1" data-slide="right">
        <h2 style="font-size:1.75rem;margin-bottom:6px;">{{ $settings['consultation_form_title'] ?? 'Schedule Your Free 3D Consultation' }}</h2>
        <p style="font-size:0.88rem;color:var(--ink-muted);margin-bottom:24px;">{{ $settings['consultation_form_subtitle'] ?? '' }}</p>

        <form action="{{ route('consultation.submit') }}" method="POST" class="js-consultation-form">
          @csrf
          <input type="hidden" name="source" value="contact">
          <div class="form-grid-2" style="margin-bottom:16px;">
            <div>
              <label class="field-label" for="cName">Full Name *</label>
              <input id="cName" type="text" name="full_name" class="field-input" placeholder="Your Full Name" required>
            </div>
            <div>
              <label class="field-label" for="cPhone">Phone Number *</label>
              <input id="cPhone" type="tel" name="phone" class="field-input" placeholder="+91 98XXX XXXXX" required>
            </div>
            <div>
              <label class="field-label" for="cLoc">City / Location</label>
              <input id="cLoc" type="text" name="location" class="field-input" placeholder="e.g. Salt Lake, Kolkata">
            </div>
            <div>
              <label class="field-label" for="cProp">Property Type</label>
              <select id="cProp" name="property_type" class="field-input">
                <option value="">Select Property Type</option>
                <option value="2 BHK Apartment">2 BHK Apartment</option>
                <option value="3 BHK Apartment">3 BHK Apartment</option>
                <option value="4 BHK / Duplex">4 BHK / Duplex</option>
                <option value="Villa / Bungalow">Luxury Villa / Bungalow</option>
                <option value="Commercial Space">Commercial Office / Showroom</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom:16px;">
            <label class="field-label" for="cBudget">Estimated Budget</label>
            <select id="cBudget" name="budget" class="field-input">
              <option value="">Select Budget Range</option>
              <option value="₹5L - ₹10L">₹5 Lakhs – ₹10 Lakhs</option>
              <option value="₹10L - ₹20L">₹10 Lakhs – ₹20 Lakhs</option>
              <option value="₹20L - ₹35L">₹20 Lakhs – ₹35 Lakhs</option>
              <option value="₹35L+">₹35 Lakhs +</option>
            </select>
          </div>

          <div style="margin-bottom:20px;">
            <label class="field-label" for="cMsg">Tell Us About Your Project</label>
            <textarea id="cMsg" name="message" rows="4" class="field-input" placeholder="Describe preferred styles, rooms (Modular Kitchen, Master Bedroom, Living Room), or handover timeline..."></textarea>
          </div>

          <button type="submit" class="btn-accent" style="width:100%;padding:14px 24px;">
            <i class="fas fa-paper-plane"></i> {{ $settings['consultation_form_button'] ?? 'Submit Consultation Request' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection
