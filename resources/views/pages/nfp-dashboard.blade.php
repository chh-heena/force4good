@extends('layouts.dashboard')

@section('title', 'NFP Dashboard — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/nfp-dashboard.css') }}">
@endpush

@section('content')
@php
  $nfpParts = preg_split('/\s+/', trim($nfp->name)) ?: [];
  $nfpInitials = '';
  foreach (array_slice($nfpParts, 0, 2) as $part) {
      $nfpInitials .= mb_strtoupper(mb_substr($part, 0, 1));
  }
  $nfpInitials = $nfpInitials !== '' ? $nfpInitials : 'NFP';
  $totalVerifiedHours = (float) $activities->where('verified', true)->sum('hours');
@endphp
<nav class="nav">
  <div class="nav-inner">
    <!-- <div class="brand-icon"><svg class="nfpdashboard-i1" viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg" font-family="Arial,sans-serif"><path d="M12.0,12.5 L18,6.5 L24.0,12.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.0,15.5 L18,9.5 L24.0,15.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.0,18.5 L18,12.5 L24.0,18.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><text x="18" y="30" font-size="11" font-weight="900" fill="#fff" text-anchor="middle">F4G</text></svg></div> -->
    <div class="nfp-branding">
      <img src="{{ asset('Force4Good.png') }}" alt="Force4Good" class="brand-name" style="width: 140px; height: auto;">
      <div class="brand-tagline">Inspiring Employee Giving</div>
    </div>
    <div class="nav-role">🏠 NFP Account</div>
    <div class="nav-right">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="nav-switch">Switch account</button>
      </form>
      <div class="nfp-avatar">{{ $nfpInitials }}</div>
    </div>
  </div>
</nav>

<!-- HEADER -->
<div class="dash-header">
  <div class="dash-header-inner">
    <div class="nfp-logo">📚</div>
    <div class="dash-header-text">
      <div class="dash-header-label">NFP Dashboard</div>
      <div class="dash-header-name">{{ $nfp->name }}</div>
      <div class="dash-header-meta">{{ $nfp->cause ?: 'Cause partner' }}{{ $nfp->region ? ' · '.$nfp->region : '' }} · Registered NFP partner</div>
    </div>
    <div class="nfpdashboard-i2">
      <button class="export-btn" onclick="exportPDF()">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Export PDF report
      </button>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="main">

  <!-- Print-only report header -->
  <div class="print-only nfpdashboard-i3">
    <div class="nfpdashboard-i4">Force4Good — Volunteer Impact Report</div>
    <div class="nfpdashboard-i5">{{ $nfp->name }} · Generated for stakeholders · Report period: {{ now()->year }}</div>
  </div>

  <!-- SUMMARY STATS -->
  <div class="stats-row">
    <div class="stat-card">
      <div class="stat-card-icon nfpdashboard-i6">🙋</div>
      <div class="stat-card-num">{{ $stats['volunteers'] }}</div>
      <div class="stat-card-label">Volunteers supporting us</div>
    </div>
    <div class="stat-card">
      <div class="stat-card-icon nfpdashboard-i7">⏱</div>
      <div class="stat-card-num">{{ rtrim(rtrim(number_format($stats['hours'], 1), '0'), '.') }}</div>
      <div class="stat-card-label">Hours given to us</div>
    </div>
    <div class="stat-card">
      <div class="stat-card-icon nfpdashboard-i8">📋</div>
      <div class="stat-card-num">{{ $stats['activities'] }}</div>
      <div class="stat-card-label">Activities logged</div>
    </div>
    <div class="stat-card">
      <div class="stat-card-icon nfpdashboard-i9">📢</div>
      <div class="stat-card-num">{{ $stats['shares'] }}</div>
      <div class="stat-card-label">Social shares of our cause</div>
    </div>
  </div>

  <!-- VOLUNTEER ACTIVITY TABLE -->
  <div class="dash-section">
    <div class="dash-section-head">
      <div class="dash-section-title">⏱ Volunteer activity &amp; time given</div>
      <div class="dash-section-sub">Hours marked "Verified" have a confirmation letter on file</div>
    </div>
    <div class="dash-table-wrap">
    <table class="dash-table">
      <thead>
        <tr>
          <th>Volunteer</th>
          <th>Activity</th>
          <th>Date</th>
          <th>Status</th>
          <th class="nfpdashboard-i10">Hours</th>
        </tr>
      </thead>
      <tbody>
        @forelse($activities as $activity)
          @php $vol = $activity->volunteer; @endphp
          <tr>
            <td>
              <div class="vol-cell">
                <div class="vol-av nfpdashboard-i11">{{ $vol?->initials() ?? 'V' }}</div>
                <div>
                  <div class="vol-nm">{{ $vol?->name ?? 'Volunteer' }}</div>
                  <div class="vol-co">{{ $vol?->company?->name ?? '—' }}</div>
                </div>
              </div>
            </td>
            <td>{{ $activity->description ?: 'Activity' }}</td>
            <td>{{ $activity->activity_date?->format('j M Y') ?? '—' }}</td>
            <td>
              @if($activity->verified)
                <span class="verified-chip">✓ Verified</span>
              @else
                <span class="verified-chip">Pending</span>
              @endif
            </td>
            <td class="nfpdashboard-i10"><span class="hrs-badge">{{ rtrim(rtrim(number_format((float) $activity->hours, 1), '0'), '.') }} hrs</span></td>
          </tr>
        @empty
          <tr>
            <td colspan="5">No volunteer activity logged yet.</td>
          </tr>
        @endforelse
      </tbody>
      <tfoot>
        <tr class="nfpdashboard-i17">
          <td class="nfpdashboard-i18" colspan="4">Total verified hours given to {{ $nfp->name }}</td>
          <td class="nfpdashboard-i19"><span class="hrs-badge nfpdashboard-i20">{{ rtrim(rtrim(number_format($totalVerifiedHours, 1), '0'), '.') }} hrs</span></td>
        </tr>
      </tfoot>
    </table>
    </div>
  </div>

  <!-- SOCIAL SHARING TABLE -->
  <div class="dash-section">
    <div class="dash-section-head">
      <div class="dash-section-title">📢 Volunteers amplifying our cause</div>
      <div class="dash-section-sub">Volunteers who shared {{ $nfp->name }} content to social media</div>
    </div>
    <div class="dash-table-wrap">
    <table class="dash-table dash-share-table">
      <thead>
        <tr>
          <th>Volunteer</th>
          <th class="nfpdashboard-i10">Total shares</th>
        </tr>
      </thead>
      <tbody>
        @forelse($amplifiers as $row)
          @php $vol = $row['volunteer']; @endphp
          <tr>
            <td>
              <div class="vol-cell">
                <div class="vol-av nfpdashboard-i11">{{ $vol->initials() }}</div>
                <div>
                  <div class="vol-nm">{{ $vol->name }}</div>
                  <div class="vol-co">{{ $vol->company?->name ?? '—' }}</div>
                </div>
              </div>
            </td>
            <td class="nfpdashboard-i21">{{ $row['shares'] }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="2">No shares yet.</td>
          </tr>
        @endforelse
      </tbody>
      <tfoot>
        <tr class="nfpdashboard-i17">
          <td class="nfpdashboard-i18" colspan="1">Total social shares amplifying our cause</td>
          <td class="nfpdashboard-i22">{{ $stats['shares'] }}</td>
        </tr>
      </tfoot>
    </table>
    </div>
  </div>

  <!-- Print-only footer -->
  <div class="print-only nfpdashboard-i23">
    Generated by Force4Good · A Humanity in Business initiative, in partnership with The Hans Foundation · forcefor4good.org
  </div>

</div>

<div class="dash-foot no-print">
  This dashboard shows live volunteer activity for your organisation. Click <strong>Export PDF report</strong> to generate a shareable document for your board or stakeholders.
</div>

<script>
function exportPDF() {
  // Triggers the browser print dialog — users choose "Save as PDF" as the destination.
  window.print();
}
</script>


@endsection
