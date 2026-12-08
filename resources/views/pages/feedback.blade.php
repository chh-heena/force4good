@extends('layouts.app')

@section('title', 'Beta feedback — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/volunteer-join.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/nfp-join.css') }}">
@endpush

@section('content')
<div class="page-wrap">
  <div class="form-card" id="feedback-form">
    <div class="steps-header">
      <div class="volunteerjoin-i1">
        <span class="volunteerjoin-i2">💬</span>
        <span class="volunteerjoin-i3">BETA FEEDBACK</span>
      </div>
      <h1>Tell us what’s not working</h1>
      <p>Force4Good is in beta. Report a bug, a typo, or anything you’d like us to change — it only takes a minute.</p>
    </div>

    @if(session('status'))
      <div class="error-msg show nfpjoin-banner" style="color:#166534;background:transparent;">{{ session('status') }}</div>
    @elseif($errors->any())
      <div class="error-msg show nfpjoin-banner">{{ $errors->first() }}</div>
    @endif

    @unless(session('status'))
    <form method="POST" action="{{ route('contact.store') }}">
      @csrf
      <input type="hidden" name="type" value="feedback">
      <div class="form-body">
        <div class="step-title">Quick feedback</div>
        <div class="step-subtitle">Name and email help us follow up if we need more detail.</div>

        <div class="field-grid">
          <div class="form-group">
            <label class="form-label" for="fb-name">Your name <span class="req">*</span></label>
            <input type="text" class="form-input" id="fb-name" name="name" value="{{ old('name') }}" required placeholder="e.g. Priya Mehta">
          </div>
          <div class="form-group">
            <label class="form-label" for="fb-email">Email <span class="req">*</span></label>
            <input type="email" class="form-input" id="fb-email" name="email" value="{{ old('email') }}" required placeholder="you@company.com">
          </div>
          <div class="form-group field-span-full">
            <label class="form-label" for="fb-message">What should we fix or change? <span class="req">*</span></label>
            <textarea class="form-textarea" id="fb-message" name="message" required maxlength="5000" placeholder="e.g. The search box on The Force doesn’t reset the list when I clear it. Page: /volunteers">{{ old('message') }}</textarea>
            <div class="form-hint volunteerjoin-i6">Include the page URL if you can — it helps us find the issue faster.</div>
          </div>
        </div>
      </div>
      @if (config('services.turnstile.site_key'))
        <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
      @endif
      <div class="form-nav">
        <button type="submit" class="btn-next">Send feedback →</button>
      </div>
    </form>
    @endunless
  </div>

  <aside class="join-sidebar">
    <div class="sidebar-card volunteerjoin-i28">
      <div class="sidebar-card-header">
        <div class="sidebar-card-title volunteerjoin-i29">⭐ Why this helps</div>
      </div>
      <div class="sidebar-card-body">
        <div class="why-item">
          <div class="why-icon">🐛</div>
          <div>
            <div class="why-text-title">Catch bugs early</div>
            <div class="why-text-sub">We’re in beta — your report can fix something for the next person today.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-icon">✏️</div>
          <div>
            <div class="why-text-title">Improve the wording</div>
            <div class="why-text-sub">Spot a confusing label or typo? Tell us and we’ll tidy it up.</div>
          </div>
        </div>
      </div>
    </div>
  </aside>
</div>
@endsection

@push('page_js')
@if (config('services.turnstile.site_key'))
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endif
@endpush
