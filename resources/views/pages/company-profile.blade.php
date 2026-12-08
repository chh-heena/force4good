@extends('layouts.app')

@section('title', 'Company Profile — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/company-profile.css') }}">
@endpush

@section('content')
@php
  $coParts = preg_split('/\s+/', trim($company->name)) ?: [];
  $coInitials = '';
  foreach (array_slice($coParts, 0, 2) as $part) {
      $coInitials .= mb_strtoupper(mb_substr($part, 0, 1));
  }
  $coInitials = $coInitials !== '' ? $coInitials : 'CO';
  $causeLabels = $causeHours->pluck('cause')->filter()->unique()->values();
@endphp

<div class="wrap">

  @if($isOwner)
  <!-- public vs private distinction -->
  <div class="pub-banner">
    <div class="t">🌐 <strong>This is your company profile.</strong> Your impact stats and the causes you support are visible to other companies, NFPs and employees. Your donation amounts below are never part of that public view — they're shown only here, to you, for your own records.</div>
    <a href="{{ route('company-dashboard') }}">Go to private dashboard →</a>
  </div>
  @endif

  <!-- header -->
  <div class="profile-head">
    <div class="logo-badge">{{ $coInitials }}</div>
    <div class="ph-info">
      <div class="ph-name">{{ $company->name }}</div>
      <div class="ph-meta">{{ $company->industry ?: 'Company' }}{{ $company->region ? ' · '.$company->region : '' }} · Member since {{ $company->created_at?->format('Y') ?? now()->year }}</div>
      <div class="ph-badges">
        @if($causeLabels->isNotEmpty())
          <span class="ph-chip">📚 Supports: {{ $causeLabels->take(3)->implode(', ') }}</span>
        @elseif($company->description)
          <span class="ph-chip">{{ \Illuminate\Support\Str::limit($company->description, 80) }}</span>
        @endif
      </div>
    </div>
    @if($isOwner)
      <button class="edit-btn" onclick="alert('In the full product this opens profile editing. You can update your number of employees and your donations here — your number of employees joined is tracked automatically by Force4Good and cannot be edited.')">✎ Edit profile</button>
    @endif
  </div>

  <!-- impact stats (company-entered + platform) -->
  <div class="section-label">Our impact</div>
  <div class="section-sub">These figures appear on your public profile to inspire peers and recognise your team's impact.</div>
  <div class="stats">
    <div class="stat"><div class="n companyprofile-i2" id="emp-total">{{ number_format((int) ($company->employee_count ?: 0)) }}</div><div class="l">Employees in company</div></div>
    <div class="stat"><div class="n">{{ $stats['employees'] }}</div><div class="l">Employees joined</div><div class="v companyprofile-i4">🔒 Tracked by Force4Good</div></div>
    <div class="stat"><div class="n">{{ $stats['causes'] }}</div><div class="l">Causes supported</div><div class="v companyprofile-i4">🔒 Amounts kept private</div></div>
  </div>

  @if($isOwner)
  <!-- corporate donations to NFPs -->
  <div class="section-label companyprofile-i5">Our donations to NFPs <span class="companyprofile-i6">🔒 Private</span></div>
  <div class="section-sub">Your donation amounts are kept <strong>private</strong> — never shown on your public profile or to anyone else. Force4Good records them only to understand which causes are receiving funding.</div>

  <div class="companyprofile-i7"><span>🔒</span><span><strong>Not shown publicly.</strong> Visitors to your profile never see these figures — only the causes you support. We collect amounts privately so we can see which causes are getting funding, and which are not.</span></div>
  <div id="don-list">
    @forelse($donations as $donation)
      <div class="don-card">
        <div class="don-amt">₹{{ number_format((float) $donation->amount, 0) }}</div>
        <div class="don-info">
          <div class="don-nfp">{{ $donation->nfp?->name ?? 'NFP' }}</div>
          <div class="don-meta">{{ $donation->nfp?->cause ? $donation->nfp->cause.' · ' : '' }}{{ $donation->donated_at?->format('M Y') ?? '' }}</div>
        </div>
        @if($donation->receipt)
          <span class="verified">✓ Receipt verified</span>
        @endif
      </div>
    @empty
      <div class="don-card">
        <div class="don-info">
          <div class="don-nfp">No donations recorded yet</div>
          <div class="don-meta">Add a corporate donation with a receipt to track private giving.</div>
        </div>
      </div>
    @endforelse
  </div>
  <button class="add-btn" onclick="openDon()">＋ Add a corporate donation (upload receipt)</button>
  <div class="note">🛡️ Force4Good never processes payments and never takes a cut of giving. Companies donate directly to the NFP; we aggregate verified receipts only.</div>
  @endif

</div>

@if($isOwner)
<!-- corporate donation modal -->
<div class="overlay" id="don-overlay" onclick="if(event.target===this)closeDon()">
  <div class="modal">
    <div class="modal-h"><span>💰 Add a corporate donation</span><span class="companyprofile-i2" onclick="closeDon()">✕</span></div>
    <div class="modal-b">
      <label>Amount donated (₹)</label>
      <input type="number" id="d-amt" placeholder="e.g. 400000" min="1">
      <label>Not for Profit</label>
      <input type="text" id="d-nfp" placeholder="e.g. Teach For India">
      <label>Cause / project</label>
      <input type="text" id="d-cause" placeholder="e.g. Education · impact measurement project">
      <label>Upload receipt / 80G certificate</label>
      <div class="dropz" onclick="document.getElementById('d-file').click()">
        <div class="companyprofile-i8">🧾</div>
        <div class="companyprofile-i9" id="d-file-label">Upload receipt (PDF/JPG/PNG)</div>
        <div class="companyprofile-i10">The NFP confirms it to earn the ✓ Verified badge</div>
      </div>
      <input class="companyprofile-i11" type="file" id="d-file" accept="image/*,application/pdf" onchange="fileChosen(this)">
    </div>
    <div class="modal-f">
      <button class="mc" onclick="closeDon()">Cancel</button>
      <button class="mp" onclick="addDon()">Add donation</button>
    </div>
  </div>
</div>
<script>
function openDon(){document.getElementById('don-overlay').style.display='flex';}
function closeDon(){document.getElementById('don-overlay').style.display='none';}
function fileChosen(input){var label=document.getElementById('d-file-label');if(input.files&&input.files[0]){label.textContent='✓ '+input.files[0].name;}}
function addDon(){alert('Donation upload will be available in a later release.');closeDon();}
</script>
@endif
@endsection
