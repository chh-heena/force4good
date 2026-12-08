@extends('layouts.app')

@section('title', 'Sign In — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/login.css') }}">
@endpush

@php
    $role = in_array($loginRole, ['volunteer', 'nfp', 'company'], true) ? $loginRole : null;
@endphp

@section('content')
<div class="login-wrap">
  <div class="login-head">
    <h1 class="login-title">Force4Good is Free to Join</h1>
    <p class="login-sub">{{ $role ? 'Use the email and password for this account type.' : 'Help Us Promote More Volunteering' }}</p>
  </div>

  @if($role)
    <div class="login-form-card">
      <a href="{{ route('login') }}" class="login-back">← All account types</a>
      <h2 class="login-form-title">
        @if($role === 'nfp') Sign in as an NFP
        @elseif($role === 'company') Sign in as a company
        @else Sign in as a volunteer
        @endif
      </h2>
      <p class="login-form-sub">After you sign in you’ll go straight to your dashboard.</p>

      @if(session('status'))
        <div class="login-status">{{ session('status') }}</div>
      @endif

      @if($errors->any())
        <div class="login-error">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <input type="hidden" name="role" value="{{ $role }}">
        <div class="login-field">
          <label for="login-email">Email address</label>
          <input id="login-email" name="email" type="email" value="{{ old('email') }}" placeholder="you@yourcompany.com" required autofocus>
        </div>
        <div class="login-field">
          <label for="login-password">Password</label>
          <input id="login-password" name="password" type="password" placeholder="••••••••" required>
        </div>
        <div class="login-option-row">
          <a href="{{ route('password.request') }}" class="login-form-link">Forgot password?</a>
        </div>
        <button type="submit" class="role-btn {{ $role === 'nfp' ? 'nfp' : ($role === 'company' ? 'co' : 'vol') }}">Sign in →</button>
      </form>

      @if($role === 'nfp')
        <a href="{{ route('nfp-join') }}" class="role-signin">New here? Join as an NFP</a>
      @elseif($role === 'company')
        <a href="{{ route('company-join') }}" class="role-signin">New here? Join as a company</a>
      @else
        <a href="{{ route('volunteer-join') }}" class="role-signin">New here? Join as a volunteer</a>
      @endif
    </div>
  @else
  <div class="role-grid">

    <!-- VOLUNTEER -->
    <div class="role-card vol">
      <div class="role-top">
        <div class="role-icon vol">🙋</div>
        <div><div class="role-name">Volunteer</div><div class="role-for">For employees who want to give back</div></div>
      </div>
      <div class="why-head">Why join — what we fix for you</div>
      <ul class="why-list vol">
        <li>Your volunteering vanishes into an HR black hole → <b>a lasting, verified impact record</b> that's yours for life.</li>
        <li>Good work goes unseen → <b>get recognised for every hour</b> and inspire peers to give their time too.</li>
        <li>Small NFPs struggle to be recognised → <b>share the great work they do</b> through social media.</li>
        <li>Get more supporters for your cause — <b>share their story to inspire others</b>.</li>
      </ul>
      <a href="{{ route('login', ['role' => 'volunteer']) }}" class="role-btn vol">Sign in →</a>
      <a href="{{ route('volunteer-join') }}" class="role-signin">New here? Join as a volunteer</a>
    </div>

    <!-- NFP -->
    <div class="role-card nfp">
      <div class="role-top">
        <div class="role-icon nfp">🏠</div>
        <div><div class="role-name">Not for Profit</div><div class="role-for">For charities &amp; non-profits seeking support</div></div>
      </div>
      <div class="why-head">Why join — what we fix for you</div>
      <ul class="why-list nfp">
        <li>Recognise your volunteers → <b>promote the great work your volunteers are doing</b> and inspire more to support your cause.</li>
        <li>You're invisible to companies → <b>get discovered</b> by companies whose employees want to volunteer with you.</li>
        <li>Volunteer hours go unrecorded → <b>verify every hour</b> and report your volunteer impact.</li>
      </ul>
      <a href="{{ route('login', ['role' => 'nfp']) }}" class="role-btn nfp">Sign in →</a>
      <a href="{{ route('nfp-join') }}" class="role-signin">New here? Join as an NFP</a>
    </div>

    <!-- COMPANY -->
    <div class="role-card co">
      <div class="role-top">
        <div class="role-icon co">🏢</div>
        <div><div class="role-name">Company</div><div class="role-for">For employers driving engagement &amp; impact</div></div>
      </div>
      <div class="why-head">Why join — what we fix for you</div>
      <ul class="why-list co">
        <li>Increase number of volunteers → <b>recognise volunteer contribution</b> to inspire more employees to get involved in your program.</li>
        <li>Volunteering reporting is limited → <b>access verified, outcome-tracked and impact reports</b>.</li>
        <li>Attract values-aligned employees → <b>build your employer brand</b> by promoting volunteer stories to attract employees who align with your company values.</li>
      </ul>
      <a href="{{ route('login', ['role' => 'company']) }}" class="role-btn co">Sign in →</a>
      <a href="{{ route('company-join') }}" class="role-signin">New here? Join as a company</a>
    </div>

    <!-- NEVER VOLUNTEERED -->
    <div class="role-card new">
      <div class="role-top">
        <div class="role-icon new">🌱</div>
        <div><div class="role-name">Never volunteered?</div><div class="role-for">For anyone not sure where to start</div></div>
      </div>
      <div class="why-head">Why start here — what we fix for you</div>
      <ul class="why-list new">
        <li>Don't know where to look → <b>browse trusted platforms</b> across Australia and India that match you to a role.</li>
        <li>Not ready to commit → <b>find a one-off or ongoing opportunity</b> at your own pace, no pressure.</li>
        <li>Once you've found something → <b>come back and join as a volunteer</b> to get recognised for it.</li>
      </ul>
      <a href="{{ route('opportunities') }}" class="role-btn new">Find opportunities →</a>
      <a href="{{ route('volunteer-join') }}" class="role-signin">Already found something? Join as a volunteer</a>
    </div>

  </div>
  @endif

  <div class="login-foot">
    Always free for volunteers &amp; Not for Profits — companies power the platform.
  </div>
</div>
@endsection
