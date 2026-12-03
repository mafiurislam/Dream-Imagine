@extends('layouts.admin')

@section('title', 'Admin Username & Password')
@section('page_title', 'Admin Login Credentials')

@section('content')
<div class="adm-card" style="max-width:640px;">
  <div class="adm-card-head">
    <div>
      <h2 class="adm-card-title">Update Admin Username & Password</h2>
      <p class="adm-card-sub">When you save new credentials here, the old username and password are completely removed and replaced immediately.</p>
    </div>
  </div>

  <form action="{{ route('admin.account.update') }}" method="POST">
    @csrf

    <div class="adm-field">
      <label class="adm-label" for="adminName">Display Name</label>
      <input id="adminName" type="text" name="name" value="{{ old('name', $admin->name) }}" class="adm-input" required>
    </div>

    <div class="adm-field">
      <label class="adm-label" for="adminUsername">Admin Username *</label>
      <input id="adminUsername" type="text" name="username" value="{{ old('username', $admin->username) }}" class="adm-input" required>
      <div class="adm-help">Current active username: <strong>{{ $admin->username }}</strong>. Changing this immediately replaces the old username.</div>
    </div>

    <div class="adm-grid-2">
      <div class="adm-field">
        <label class="adm-label" for="newPassword">New Password</label>
        <input id="newPassword" type="password" name="new_password" class="adm-input" placeholder="Enter new password" autocomplete="new-password">
        <div class="adm-help">Leave blank if you only want to change username.</div>
      </div>

      <div class="adm-field">
        <label class="adm-label" for="confirmPassword">Confirm New Password</label>
        <input id="confirmPassword" type="password" name="new_password_confirmation" class="adm-input" placeholder="Re-enter new password" autocomplete="new-password">
      </div>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:8px;">
      <button type="submit" class="adm-btn adm-btn-primary">
        <i class="fas fa-save"></i> Save New Login Credentials
      </button>
    </div>
  </form>
</div>
@endsection
