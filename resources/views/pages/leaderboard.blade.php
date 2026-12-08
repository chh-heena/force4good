@extends('layouts.app')

@section('title', 'Leaderboard — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/leaderboard.css') }}?v={{time()}}">
@endpush

@section('content')
@php
  $avatarColors = ['leaderboard-i2', 'leaderboard-i3', 'leaderboard-i6', 'leaderboard-i7', 'leaderboard-i8'];
  $companyLogoColors = ['leaderboard-i11', 'leaderboard-i16', 'leaderboard-i19', 'leaderboard-i22'];
  $barFillColors = ['leaderboard-i12', 'leaderboard-i17', 'leaderboard-i20', 'leaderboard-i23'];
  $periodLabels = ['all' => 'all time', 'month' => 'this month', 'year' => 'this year'];
  $periodLabel = $periodLabels[$period] ?? 'all time';
  $hoursFor = fn ($volunteer) => (float) ($period === 'all' ? $volunteer->total_hours : ($volunteer->period_hours ?? 0));
  $companyInitials = function ($name) {
    $parts = preg_split('/\s+/', trim((string) $name)) ?: [];
    $initials = '';
    foreach (array_slice($parts, 0, 3) as $part) {
      $initials .= mb_strtoupper(mb_substr($part, 0, 1));
    }

    return $initials !== '' ? $initials : 'CO';
  };
  $first = $volunteers->get(0);
  $second = $volunteers->get(1);
  $third = $volunteers->get(2);
@endphp
<!-- PAGE HEADER -->
<div class="page-header">
  <div class="page-header-inner">
    <div class="page-header-text">
      <div class="page-header-eyebrow">Impact rankings</div>
      <h1>Leaderboard</h1>
    </div>
  </div>
</div>

<!-- CONTROLS -->
<div class="controls">
  <div class="controls-inner">
    <!-- NOTE: Company participation view is hidden until we have enough employee-count data to make the rankings meaningful.
         To re-enable: remove the two style="display:none" attributes below (and the company panel #view-companies is still in the markup, ready to show). -->
    <span class="view-label leaderboard-i1">View by:</span>
    <div class="view-toggle leaderboard-i1">
      <button class="view-btn active" onclick="switchView('volunteers', this)">
        <svg class="icon-sm" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        Most Hours — Volunteers
      </button>
      <button class="view-btn" onclick="switchView('companies', this)">
        <svg class="icon-sm" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
        Top Participation — Companies
      </button>
    </div>
    <div class="ctrl-spacer"></div>
    <div class="time-filter">
      <a href="{{ route('leaderboard', ['period' => 'all']) }}" class="time-btn {{ $period === 'all' ? 'active' : '' }}" style="text-decoration:none;">All time</a>
      <a href="{{ route('leaderboard', ['period' => 'month']) }}" class="time-btn {{ $period === 'month' ? 'active' : '' }}" style="text-decoration:none;">This month</a>
      <a href="{{ route('leaderboard', ['period' => 'year']) }}" class="time-btn {{ $period === 'year' ? 'active' : '' }}" style="text-decoration:none;">This year</a>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="main">


  <!-- ═══════════════ VIEW: VOLUNTEERS ═══════════════ -->
  <div class="view-panel active" id="view-volunteers">

    <!-- TOP 3 PODIUM -->
    <div class="podium-section" style="display:none;">
      @if($volunteers->isEmpty())
        <p>No leaderboard data yet.</p>
      @else
      <div class="podium-row">

        <!-- 2nd place -->
        <div class="podium-card second">
          @if($second)
            <div class="podium-trophy">🥈</div>
            <div class="podium-rank rank-silver" style="display:none;">2nd place</div>
            <div class="podium-avatar leaderboard-i2">{{ $second->initials() }}</div>
            <div class="podium-name">
              <a href="{{ route('volunteers.show', $second) }}" style="color:inherit;text-decoration:none;">{{ $second->name }}</a>
              @if($second->linkedin)
                <a href="{{ $second->linkedin }}" class="li-icon-link" title="LinkedIn" target="_blank" rel="noopener">in</a>
              @endif
            </div>
            <div class="podium-title">{{ $second->job_title ?: 'Volunteer' }}</div>
            <div class="podium-company">
              @if($second->company)
                <a href="{{ route('company-profile', $second->company) }}" style="color:inherit;text-decoration:none;">{{ $second->company->name }}</a>
              @endif
            </div>
            <div class="podium-hrs">{{ number_format($hoursFor($second), 1) }}</div>
            <div class="podium-hrs-label">hours volunteered</div>
            <div class="podium-nfps"></div>
          @endif
        </div>

        <!-- 1st place -->
        <div class="podium-card first">
          @if($first)
            <div class="podium-trophy">🏆</div>
            <div class="podium-rank rank-gold" style="display:none;">1st place {{ $periodLabel }}</div>
            <div class="podium-avatar leaderboard-i3">{{ $first->initials() }}</div>
            <div class="podium-name">
              <a href="{{ route('volunteers.show', $first) }}" style="color:inherit;text-decoration:none;">{{ $first->name }}</a>
              @if($first->linkedin)
                <a href="{{ $first->linkedin }}" class="li-icon-link" title="LinkedIn" target="_blank" rel="noopener">in</a>
              @endif
            </div>
            <div class="podium-title">{{ $first->job_title ?: 'Volunteer' }}</div>
            <div class="podium-company">
              @if($first->company)
                <a href="{{ route('company-profile', $first->company) }}" style="color:inherit;text-decoration:none;">{{ $first->company->name }}</a>
              @endif
            </div>
            <div class="podium-hrs">{{ number_format($hoursFor($first), 1) }}</div>
            <div class="podium-hrs-label">hours volunteered</div>
            <div class="podium-nfps"></div>
          @endif
        </div>

        <!-- 3rd place -->
        <div class="podium-card third">
          @if($third)
            <div class="podium-trophy">🥉</div>
            <div class="podium-rank rank-bronze" style="display:none;">3rd place</div>
            <div class="podium-avatar leaderboard-i3">{{ $third->initials() }}</div>
            <div class="podium-name">
              <a href="{{ route('volunteers.show', $third) }}" style="color:inherit;text-decoration:none;">{{ $third->name }}</a>
              @if($third->linkedin)
                <a href="{{ $third->linkedin }}" class="li-icon-link" title="LinkedIn" target="_blank" rel="noopener">in</a>
              @endif
            </div>
            <div class="podium-title">{{ $third->job_title ?: 'Volunteer' }}</div>
            <div class="podium-company">
              @if($third->company)
                <a href="{{ route('company-profile', $third->company) }}" style="color:inherit;text-decoration:none;">{{ $third->company->name }}</a>
              @endif
            </div>
            <div class="podium-hrs">{{ number_format($hoursFor($third), 1) }}</div>
            <div class="podium-hrs-label">hours volunteered</div>
            <div class="podium-nfps"></div>
          @endif
        </div>

      </div>
      @endif
    </div>

    <!-- FULL RANKINGS TABLE -->
    <div class="section-title">Full rankings</div>
    <div class="rankings-table">
      <div class="tbl-head">
        <div><span style="display:none;">Rank</span></div>
        <div>Volunteer</div>
        <div>Company</div>
        <div>NFPs supported</div>
        <div class="leaderboard-i4">Hours</div>
      </div>

      @forelse($volunteers as $volunteer)
        @php
          $rank = $loop->iteration;
          $rankClass = match ($rank) {
              1 => 'rb-1',
              2 => 'rb-2',
              3 => 'rb-3',
              default => 'rb-n',
          };
          $hours = $hoursFor($volunteer);
          $supportedNfps = $volunteer->activities->pluck('nfp.name')->filter()->unique()->values();
        @endphp
        <div class="tbl-row {{ $rank === 1 ? 'highlight' : '' }}">
          <div class="rank-cell"><div class="rank-badge {{ $rankClass }}" style="display:none;">{{ $rank }}</div></div>
          <div class="vol-cell">
            <div class="tbl-avatar {{ $avatarColors[$loop->index % count($avatarColors)] }}">{{ $volunteer->initials() }}</div>
            <div class="vol-name-wrap">
              <div class="vol-name">
                <a href="{{ route('volunteers.show', $volunteer) }}" style="color:inherit;text-decoration:none;">{{ $volunteer->name }}</a>
                @if($volunteer->linkedin)
                  <a href="{{ $volunteer->linkedin }}" class="li-icon-link leaderboard-i5" title="LinkedIn" target="_blank" rel="noopener">in</a>
                @endif
              </div>
              <div class="vol-title">{{ $volunteer->job_title ?: 'Volunteer' }}</div>
            </div>
          </div>
          <div class="company-cell">
            @if($volunteer->company)
              <a href="{{ route('company-profile', $volunteer->company) }}" style="color:inherit;text-decoration:none;">{{ $volunteer->company->name }}</a>
            @else
              —
            @endif
          </div>
          <div class="nfps-cell">
            @foreach($supportedNfps as $nfpName)
              <div class="nfp-mini">{{ $nfpName }}</div>
            @endforeach
          </div>
          <div class="hrs-cell"><div class="{{ $rank === 1 ? 'hrs-pill-lg' : 'hrs-pill-sm' }}">{{ number_format($hours, 1) }} hrs</div></div>
        </div>
      @empty
        <p style="padding:16px;">No leaderboard data yet.</p>
      @endforelse

    </div>
  </div><!-- /view-volunteers -->

  <!-- ═══════════════ VIEW: COMPANIES ═══════════════ -->
  <div class="view-panel" id="view-companies">

    <div class="section-title">Companies ranked by employee participation rate</div>
    <div class="leaderboard-i9">Ranked by the share of each company's employees who volunteer — not raw hours — so company size doesn't decide the winner. Employee numbers are entered by members on their profile. Figures are illustrative.</div>
    <div class="company-rankings">

      @forelse($companies as $company)
        @php
          $volCount = (int) $company->volunteers_count;
          $empCount = (int) ($company->employee_count ?: 0);
          $pct = $empCount > 0 ? (int) round(($volCount / $empCount) * 100) : 0;
          $barPct = min(100, max(0, $pct));
          $rank = $loop->iteration;
          $rankBadgeClass = match ($rank) {
              1 => 'rb-1 leaderboard-i10',
              2 => 'leaderboard-i15',
              3 => 'leaderboard-i18',
              default => 'leaderboard-i21',
          };
          $companyVols = $volunteers->where('company_id', $company->id)->values();
        @endphp
        <div class="company-rank-card {{ $rank === 1 ? 'top-company' : '' }}">
          <div class="company-rank-header" onclick="toggleVols(this)">
            <div class="co-rank-badge {{ $rankBadgeClass }}" style="display:none;">{{ $rank }}</div>
            <div class="co-logo {{ $companyLogoColors[$loop->index % count($companyLogoColors)] }}">{{ $companyInitials($company->name) }}</div>
            <div class="co-info">
              <div class="co-name"><a href="{{ route('company-profile', $company) }}" style="color:inherit;text-decoration:none;">{{ $company->name }}</a></div>
              <div class="co-meta">{{ number_format($volCount) }} {{ $volCount === 1 ? 'volunteer' : 'volunteers' }}@if($empCount) of {{ number_format($empCount) }} employees@endif@if($company->industry) · {{ $company->industry }}@endif</div>
            </div>
            <div class="co-bar-wrap">
              <div class="co-bar-label"><span class="co-bar-txt">Employee participation</span><span class="co-bar-hrs">{{ $volCount }}@if($empCount) of {{ $empCount }}@endif</span></div>
              <div class="co-bar"><div class="co-bar-fill {{ $barFillColors[$loop->index % count($barFillColors)] }}" style="width:{{ $barPct }}%;"></div></div>
            </div>
            <div class="co-total-hrs">
              <div class="co-total-num">{{ $empCount > 0 ? $pct.'%' : number_format((float) $company->total_hours, 1).' hrs' }}</div>
              <div class="co-total-label">{{ $empCount > 0 ? 'participating' : 'total hours' }}</div>
            </div>
            <div class="chevron leaderboard-i13">▾</div>
          </div>
          <button class="expand-btn" onclick="toggleVols(this.previousElementSibling)">
            <span class="chevron">▾</span>&nbsp; Show {{ $companyVols->count() }} {{ $companyVols->count() === 1 ? 'volunteer' : 'volunteers' }}
          </button>
          <div class="company-vols">
            @forelse($companyVols as $volunteer)
              <div class="co-vol-row">
                <div class="co-vol-avatar {{ $avatarColors[$loop->index % count($avatarColors)] }}">{{ $volunteer->initials() }}</div>
                <div class="co-vol-info">
                  <div class="co-vol-name">
                    <a href="{{ route('volunteers.show', $volunteer) }}" style="color:inherit;text-decoration:none;">{{ $volunteer->name }}</a>
                    @if($volunteer->linkedin)
                      <a href="{{ $volunteer->linkedin }}" class="li-icon-link leaderboard-i14" title="LinkedIn" target="_blank" rel="noopener">in</a>
                    @endif
                  </div>
                  <div class="co-vol-title">{{ $volunteer->job_title ?: 'Volunteer' }}</div>
                </div>
                <div class="co-vol-hrs">{{ number_format($hoursFor($volunteer), 1) }} hrs</div>
              </div>
            @empty
              <p style="padding:12px;">No volunteers listed.</p>
            @endforelse
          </div>
        </div>
      @empty
        <p>No companies yet.</p>
      @endforelse

    </div>
  </div><!-- /view-companies -->

</div><!-- /main -->

@push('page_js')
<script>
function switchView(view, btn) {
  document.querySelectorAll('.view-btn').forEach(function (b) { b.classList.remove('active'); });
  btn.classList.add('active');
  document.querySelectorAll('.view-panel').forEach(function (p) { p.classList.remove('active'); });
  var panel = document.getElementById('view-' + view);
  if (panel) panel.classList.add('active');
}

function toggleVols(header) {
  var card = header.closest('.company-rank-card');
  if (!card) return;
  var vols = card.querySelector('.company-vols');
  var chevrons = card.querySelectorAll('.chevron');
  var expandBtn = card.querySelector('.expand-btn');
  var isOpen = vols.classList.toggle('open');
  chevrons.forEach(function (c) { c.classList.toggle('open', isOpen); });
  if (expandBtn) {
    var count = vols.querySelectorAll('.co-vol-row').length;
    expandBtn.innerHTML = '<span class="chevron ' + (isOpen ? 'open' : '') + '">▾</span>&nbsp; ' + (isOpen ? 'Hide' : 'Show') + ' ' + count + ' volunteer' + (count > 1 ? 's' : '');
  }
}
</script>
@endpush
@endsection
