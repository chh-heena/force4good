@extends('layouts.dashboard')

@section('title', 'Company Dashboard — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/company-dashboard.css') }}">
@endpush

@section('content')
@php
  $coParts = preg_split('/\s+/', trim($company->name)) ?: [];
  $coInitials = '';
  foreach (array_slice($coParts, 0, 2) as $part) {
      $coInitials .= mb_strtoupper(mb_substr($part, 0, 1));
  }
  $coInitials = $coInitials !== '' ? $coInitials : 'CO';
@endphp
<nav class="nav">
  <div class="nav-inner">
    <!-- <div class="brand-icon"><svg class="companydashboard-i1" viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg" font-family="Arial,sans-serif"><path d="M12.0,12.5 L18,6.5 L24.0,12.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.0,15.5 L18,9.5 L24.0,15.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.0,18.5 L18,12.5 L24.0,18.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><text x="18" y="30" font-size="11" font-weight="900" fill="#fff" text-anchor="middle">F4G</text></svg></div> -->
    <div class="company-branding">
      <img src="{{ asset('Force4Good.png') }}" alt="Force4Good" class="brand-name" style="width: 140px; height: auto;">
      <div class="brand-tagline">Inspiring Employee Giving</div>
    </div>
    <div class="nav-role">🏢 Company Account</div>
    <div class="nav-right">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="nav-switch">Switch account</button>
      </form>
      <div class="co-avatar">{{ $coInitials }}</div>
    </div>
  </div>
</nav>

<div class="dash-header">
  <div class="dash-header-inner">
    <div class="co-logo">🏢</div>
    <div class="dash-header-text">
      <div class="dash-header-label">Company Dashboard</div>
      <div class="dash-header-name">{{ $company->name }}</div>
      <div class="dash-header-meta">{{ $company->industry ?: 'Company' }}{{ $company->region ? ' · '. ucfirst($company->region) : '' }}</div>
    </div>
    <button class="export-btn" onclick="exportPDF()">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      Export PDF report
    </button>
  </div>
</div>

<div class="main">
  <div class="print-only companydashboard-i2">
    <div class="companydashboard-i3">Force4Good — Corporate Volunteering Impact Report</div>
    <div class="companydashboard-i4">{{ $company->name }} · Volunteering &amp; recognition summary · Report period: {{ now()->year }}</div>
  </div>

  <!-- Dashboard vs profile distinction -->
  <div class="companydashboard-i5">
    <div class="companydashboard-i6">
      🔒 <strong class="companydashboard-i7">This is your private dashboard</strong> — internal analytics and volunteering reporting, visible only to your company. To control what other companies, NFPs and employees can see, edit your <strong>public profile</strong>.
    </div>
    <div class="companydashboard-i8"><a href="{{ route('company-profile', $company) }}" style="background:#1a3568;color:#fff;border-radius:8px;padding:9px 16px;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap;">View public profile →</a></div>
  </div>

  <div class="stats-row">
    <div class="stat-card">
      <div class="stat-card-icon companydashboard-i9">👥</div>
      <div class="stat-card-num">{{ $stats['employees'] }}</div>
      <div class="stat-card-label">Employees Joined</div>
    </div>
    <div class="stat-card">
      <div class="stat-card-icon companydashboard-i10">⏱</div>
      <div class="stat-card-num">{{ rtrim(rtrim(number_format($stats['hours'], 1), '0'), '.') }}</div>
      <div class="stat-card-label">Total hours given</div>
    </div>
    <div class="stat-card">
      <div class="stat-card-icon companydashboard-i11">🎖️</div>
      <div class="stat-card-num">{{ $stats['activities'] }}</div>
      <div class="stat-card-label">Recognitions earned</div>
    </div>
    <div class="stat-card">
      <div class="stat-card-icon companydashboard-i12">🤝</div>
      <div class="stat-card-num">{{ $stats['nfps'] }}</div>
      <div class="stat-card-label">NFPs supported</div>
    </div>
  </div>

  <div class="dash-section">
    <div class="dash-section-head">
      <div class="dash-section-title">👥 Employee volunteering activity</div>
      <div class="dash-section-sub">Hours marked "Verified" have a confirmation letter on file</div>
    </div>
    <div class="dash-table-wrap">
    <table class="dash-table">
      <thead>
        <tr><th>Employee</th><th>NFPs supported</th><th>Activities</th><th>Share profile</th><th class="companydashboard-i13">Hours</th></tr>
      </thead>
      <tbody>
        @forelse($volunteers as $volunteer)
          @php
            $nfpNames = $volunteer->activities->pluck('nfp.name')->filter()->unique()->values();
            $share = app(\App\Services\ShareMessage::class)->forVolunteer($volunteer);
          @endphp
          <tr>
            <td>
              <div class="vol-cell">
                <div class="vol-av companydashboard-i14">{{ $volunteer->initials() }}</div>
                <div>
                  <div class="vol-nm">{{ $volunteer->name }}</div>
                  <div class="vol-co">{{ $volunteer->job_title ?: ($volunteer->rank?->name ?? 'Volunteer') }}</div>
                </div>
              </div>
            </td>
            <td>
              @forelse($nfpNames as $nfpName)
                <span class="nfp-tag">{{ $nfpName }}</span>
              @empty
                <span class="nfp-tag">—</span>
              @endforelse
            </td>
            <td>{{ $volunteer->activities->count() }}</td>
            <td>
              <div class="companydashboard-i15">
                <button type="button" class="companydashboard-i16 js-share-emp" data-share-platform="feed" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}" data-share-id="{{ $volunteer->id }}" title="Open profile on Force4Good">📣 Feed</button>
                <button type="button" class="companydashboard-i17 js-share-emp" data-share-platform="linkedin" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}" data-share-id="{{ $volunteer->id }}" title="Share to LinkedIn">in</button>
                <button type="button" class="companydashboard-i18 js-share-emp" data-share-platform="instagram" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}" data-share-id="{{ $volunteer->id }}" title="Share to Instagram">◉</button>
                <button type="button" class="companydashboard-i19 js-share-emp" data-share-platform="facebook" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}" data-share-id="{{ $volunteer->id }}" title="Share to Facebook">f</button>
                <button type="button" class="companydashboard-share-x js-share-emp" data-share-platform="x" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}" data-share-id="{{ $volunteer->id }}" title="Share to X">𝕏</button>
                <button type="button" class="companydashboard-share-wa js-share-emp" data-share-platform="whatsapp" data-share-url="{{ $share['url'] }}" data-share-text="{{ $share['text'] }}" data-share-id="{{ $volunteer->id }}" title="Share to WhatsApp">W</button>
              </div>
            </td>
            <td class="companydashboard-i13"><span class="hrs-badge">{{ rtrim(rtrim(number_format((float) $volunteer->total_hours, 1), '0'), '.') }} hrs</span></td>
          </tr>
        @empty
          <tr>
            <td colspan="5">No employees have joined yet.</td>
          </tr>
        @endforelse
      </tbody>
      <tfoot>
        <tr class="companydashboard-i23">
          <td class="companydashboard-i24" colspan="4">Total verified hours given by {{ $company->name }} employees</td>
          <td class="companydashboard-i25"><span class="hrs-badge companydashboard-i26">{{ rtrim(rtrim(number_format($stats['hours'], 1), '0'), '.') }} hrs</span></td>
        </tr>
      </tfoot>
    </table>
    </div>
  </div>

  <div class="print-only companydashboard-i27">
    Generated by Force4Good · A Humanity in Business initiative, in partnership with The Hans Foundation
  </div>
</div>

<div class="dash-foot no-print">
  This dashboard shows your company's collective volunteering impact. Click <strong>Export PDF report</strong> to generate a board-ready volunteering summary for stakeholders.
</div>

<script>
function exportPDF() { window.print(); }
</script>

<div class="companydashboard-i28" id="f4g-toast">✓ <span id="f4g-toast-msg"></span></div>
<script>
(function () {
  var toast = document.getElementById('f4g-toast');
  var toastMsg = document.getElementById('f4g-toast-msg');
  var shareStoreUrl = @json(route('shares.store'));
  var csrf = document.querySelector('meta[name="csrf-token"]');

  function f4gToast(msg) {
    if (!toast || !toastMsg) return;
    toastMsg.textContent = msg;
    toast.style.opacity = '1';
    toast.style.transform = 'translateX(-50%) translateY(0)';
    clearTimeout(window._ft);
    window._ft = setTimeout(function () {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(-50%) translateY(120px)';
    }, 2800);
  }

  function buildShareUrl(platform, text, url) {
    if (window.Force4GoodShare) {
      return window.Force4GoodShare.platformUrl(platform, text, url);
    }

    return url;
  }

  function recordShare(platform, volunteerId) {
    if (!csrf || platform === 'feed') return;
    fetch(shareStoreUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrf.content
      },
      body: JSON.stringify({
        platform: platform === 'feed' ? 'copy' : platform,
        shareable_type: 'volunteer',
        shareable_id: Number(volunteerId)
      })
    }).catch(function () {});
  }

  document.querySelectorAll('.js-share-emp').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var platform = btn.getAttribute('data-share-platform');
      var shareUrl = btn.getAttribute('data-share-url');
      var text = btn.getAttribute('data-share-text') || shareUrl;

      if (platform === 'instagram') {
        if (window.Force4GoodShare) {
          window.Force4GoodShare.copyText(text);
        }
        f4gToast('Share text copied — paste it on Instagram');
      } else if (platform === 'feed') {
        f4gToast('Opening Force4Good profile');
      }

      recordShare(platform, btn.getAttribute('data-share-id'));
      window.open(platform === 'feed' ? shareUrl : buildShareUrl(platform, text, shareUrl), '_blank', 'noopener,noreferrer,width=700,height=600');
    });
  });
})();
</script>

@endsection
