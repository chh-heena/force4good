@extends('layouts.app')

@section('title', 'Reset Password — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/login.css') }}">
@endpush

@section('content')
<div class="login-wrap">
  <div class="login-form-card">
    <a href="{{ route('login') }}" class="login-back">← Back to sign in</a>
    <h2 class="login-form-title">Reset your password</h2>
    <p class="login-form-sub">Choose a new password for your Force4Good account.</p>

    @if($errors->any())
      <div class="login-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <div class="login-field">
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" value="{{ old('email', $email) }}" placeholder="you@yourcompany.com" required>
      </div>
      <div class="login-field">
        <label for="password">New password</label>
        <input id="password" name="password" type="password" placeholder="••••••••" required>
      </div>
      <div class="login-field">
        <label for="password_confirmation">Confirm new password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="role-btn vol">Update password →</button>
    </form>
  </div>
</div>
@endsection
