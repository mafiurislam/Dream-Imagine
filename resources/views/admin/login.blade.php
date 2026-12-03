@php
    $siteName = $settings['site_name'] ?? 'Dream Imagine';
    $logoPath = $settings['logo_path'] ?? 'images/logo.png';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | {{ $siteName }}</title>
  <link rel="icon" type="image/png" href="{{ asset($logoPath) }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
  <div class="adm-login-page">
    <div class="adm-login-card">
      <div style="text-align:center;margin-bottom:26px;">
        <img src="{{ asset($logoPath) }}" alt="{{ $siteName }}" style="height:56px;margin:0 auto 12px;object-fit:contain;">
        <h1 style="font-family:var(--font-display);font-size:2rem;margin:0 0 4px;">{{ $siteName }}</h1>
        <p style="margin:0;font-size:0.86rem;color:var(--adm-muted);">Sign in to manage website content</p>
      </div>

      @if(session('error'))
        <div class="adm-alert adm-alert-error">
          <i class="fas fa-exclamation-circle"></i>
          <div>{{ session('error') }}</div>
        </div>
      @endif

      @if(session('success'))
        <div class="adm-alert adm-alert-success">
          <i class="fas fa-check-circle"></i>
          <div>{{ session('success') }}</div>
        </div>
      @endif

      <form action="{{ route('admin.login.submit') }}" method="POST">
        @csrf
        <div class="adm-field">
          <label class="adm-label" for="loginUsername">Admin Username</label>
          <input id="loginUsername" type="text" name="username" value="{{ old('username') }}" class="adm-input" placeholder="Enter username" autocomplete="username" required autofocus>
        </div>

        <div class="adm-field">
          <label class="adm-label" for="loginPassword">Password</label>
          <input id="loginPassword" type="password" name="password" class="adm-input" placeholder="Enter password" autocomplete="current-password" required>
        </div>

        <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;padding:13px;">
          <i class="fas fa-lock-open"></i> Sign In to Dashboard
        </button>
      </form>

      <div style="text-align:center;margin-top:20px;">
        <a href="{{ route('home') }}" style="font-size:0.84rem;color:var(--adm-muted);">
          <i class="fas fa-arrow-left" style="margin-right:4px;"></i> Back to Website
        </a>
      </div>
    </div>
  </div>
</body>
</html>
