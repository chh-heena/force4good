@extends('layouts.app')

@section('title', 'Forgot Password — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/login.css') }}">
@endpush

@section('content')
<div class="login-wrap">
  <div class="login-form-card">
    <a href="{{ route('login') }}" class="login-back">← Back to sign in</a>
    <h2 class="login-form-title">Forgot password?</h2>
    <p class="login-form-sub">Enter the email address linked to your account and we’ll send a reset link.</p>

    @if(session('status'))
      <div class="login-status">{{ session('status') }}</div>
    @endif

    @if($errors->any())
      <div class="login-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <div class="login-field">
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@yourcompany.com" required autofocus>
      </div>
      <button type="submit" class="role-btn vol">Send reset link →</button>
    </form>
  </div>
</div>
@endsection
