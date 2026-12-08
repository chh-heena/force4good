@extends('layouts.app')

@section('title', 'The Force — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/volunteers.css') }}?v={{time()}}">
@endpush

@section('content')
@php
  $avatarColors = ['volunteers-i4', 'volunteers-i7', 'volunteers-i8', 'volunteers-i10', 'volunteers-i13'];
  $companyColors = ['', 'volunteers-i9', 'volunteers-i11', 'volunteers-i12'];
  $nfpLogoColors = ['volunteers-i18', 'volunteers-i21', 'volunteers-i24', 'volunteers-i27'];
  $nfpBoxColors = [
    ['volunteers-i19', 'volunteers-i20'],
    ['volunteers-i22', 'volunteers-i23'],
    ['volunteers-i25', 'volunteers-i26'],
    ['volunteers-i28', 'volunteers-i29'],
  ];
  $companyInitials = function ($name) {
    $parts = preg_split('/\s+/', trim((string) $name)) ?: [];
    $initials = '';
    foreach (array_slice($parts, 0, 3) as $part) {
      $initials .= mb_strtoupper(mb_substr($part, 0, 1));
    }

    return $initials !== '' ? $initials : 'CO';
  };
@endphp
<!-- ── PAGE HEADER ── -->
<div class="page-header">
  <div class="page-header-inner">
    <div class="page-header-text">
      <div class="volunteers-i1">
        <span class="volunteers-i2">⭐</span>
        <span class="volunteers-i3">OUR FOUNDING MEMBERS</span>
      </div>
      <h1>The Force</h1>
    </div>
  </div>
</div>

<!-- ── CONTROLS ── -->
<div class="controls">
  <div class="controls-inner">
    <span class="view-label">View by:</span>
    <div class="view-toggle">
      <a href="{{ route('volunteers', array_filter(['view' => 'companies', 'q' => $search ?? null])) }}" class="view-btn {{ $view === 'companies' ? 'active' : '' }}" style="text-decoration:none;">
        <svg class="icon-sm" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
        By Company
      </a>
      <a href="{{ route('volunteers', array_filter(['view' => 'nfps', 'q' => $search ?? null])) }}" class="view-btn {{ $view === 'nfps' ? 'active' : '' }}" style="text-decoration:none;">
        <svg class="icon-sm" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
        By NFP
      </a>
      <a href="{{ route('volunteers', array_filter(['view' => 'volunteers', 'q' => $search ?? null])) }}" class="view-btn {{ $view === 'volunteers' ? 'active' : '' }}" style="text-decoration:none;">
        <svg class="icon-sm" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
        By Volunteer
      </a>
    </div>
    <div class="ctrl-spacer"></div>
    <form class="search-box" method="GET" action="{{ route('volunteers') }}" style="width:280px;" id="force-search-form">
      <input type="hidden" name="view" value="{{ $view }}">
      <svg class="icon-sm" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" name="q" id="force-search-q" value="{{ $search ?? '' }}" placeholder="Search volunteers, companies, NFPs..." style="border:0;outline:0;background:transparent;width:100%;font:inherit;color:#333;">
    </form>
  </div>
</div>

<!-- ── MAIN ── -->
<div class="main">


  <!-- ═══════════════ VIEW: BY COMPANY ═══════════════ -->
  <div class="view-panel {{ $view === 'companies' ? 'active' : '' }}" id="view-company">

    @forelse($companies as $company)
      @php
        $logoClass = $nfpLogoColors[$loop->index % count($nfpLogoColors)];
        [$boxClass, $numClass] = $nfpBoxColors[$loop->index % count($nfpBoxColors)];
        $companyVols = $company->volunteers
          ->sortByDesc('total_hours')
          ->values();
      @endphp
      <div class="nfp-section">
        <div class="nfp-header">
          <div class="nfp-logo-lg {{ $logoClass }}">
            <span style="font-size:18px;font-weight:800;color:#fff;">{{ $companyInitials($company->name) }}</span>
          </div>
          <div class="nfp-header-info">
            <div class="nfp-header-name">
              <a href="{{ route('company-profile', $company) }}" class="volunteers-i5">{{ $company->name }}</a>
            </div>
            <div class="nfp-header-cause">
              {{ $company->industry ?: 'Company' }}
              · {{ number_format($company->volunteers_count) }}
              {{ $company->volunteers_count === 1 ? 'volunteer' : 'volunteers' }}
              from this community
            </div>
          </div>
          <div class="nfp-total-box {{ $boxClass }}">
            <div class="nfp-total-num {{ $numClass }}">{{ number_format((float) $company->total_hours) }}</div>
            <div class="nfp-total-label {{ $numClass }}">hours given</div>
          </div>
        </div>
        <div class="nfp-vol-list">
          @forelse($companyVols as $volunteer)
            <div class="nfp-vol-row">
              <div class="nfp-vol-avatar {{ $avatarColors[$loop->index % count($avatarColors)] }}">{{ $volunteer->initials() }}</div>
              <div class="nfp-vol-info">
                <div class="nfp-vol-name-row">
                  <a href="{{ route('volunteers.show', $volunteer) }}" class="nfp-vol-name volunteers-i5">{{ $volunteer->name }}</a>
                  @if($volunteer->linkedin)
                    <a href="{{ $volunteer->linkedin }}" class="li-icon-link" title="LinkedIn" target="_blank" rel="noopener">in</a>
                  @endif
                </div>
                <div class="nfp-vol-meta">{{ $volunteer->job_title ?: 'Volunteer' }}@if($volunteer->rank) · {{ $volunteer->rank->name }}@endif</div>
              </div>
              <div class="nfp-vol-hrs">{{ number_format((float) $volunteer->total_hours, 1) }} hrs</div>
            </div>
          @empty
            <p>No volunteers yet.</p>
          @endforelse
        </div>
      </div>
    @empty
      <p>No companies yet.</p>
    @endforelse

  </div><!-- /view-company -->

  <!-- ═══════════════ VIEW: BY NFP ═══════════════ -->
  <div class="view-panel {{ $view === 'nfps' ? 'active' : '' }}" id="view-nfp">

    @forelse($nfps as $nfp)
      @php
        $logoClass = $nfpLogoColors[$loop->index % count($nfpLogoColors)];
        [$boxClass, $numClass] = $nfpBoxColors[$loop->index % count($nfpBoxColors)];
        $nfpVols = $volunteerRows
          ->map(function ($volunteer) use ($nfp) {
              $hours = (float) $volunteer->activities->where('nfp_id', $nfp->id)->sum('hours');

              return $hours > 0 ? ['volunteer' => $volunteer, 'hours' => $hours] : null;
          })
          ->filter()
          ->sortByDesc('hours')
          ->values();
      @endphp
      <div class="nfp-section">
        <div class="nfp-header">
          <div class="nfp-logo-lg {{ $logoClass }}">
            <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/><path d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>
          </div>
          <div class="nfp-header-info">
            <div class="nfp-header-name">{{ $nfp->name }}</div>
            <div class="nfp-header-cause">{{ $nfp->cause ?: 'Cause' }} · {{ number_format($nfp->activities_count) }} {{ $nfp->activities_count === 1 ? 'activity' : 'activities' }} from this community</div>
          </div>
          <div class="nfp-total-box {{ $boxClass }}">
            <div class="nfp-total-num {{ $numClass }}">{{ number_format((float) $nfp->total_hours, 1) }}</div>
            <div class="nfp-total-label {{ $numClass }}">hours received</div>
          </div>
        </div>
        <div class="nfp-vol-list">
          @forelse($nfpVols as $row)
            @php $volunteer = $row['volunteer']; @endphp
            <div class="nfp-vol-row">
              <div class="nfp-vol-avatar {{ $avatarColors[$loop->index % count($avatarColors)] }}">{{ $volunteer->initials() }}</div>
              <div class="nfp-vol-info">
                <div class="nfp-vol-name-row">
                  <a href="{{ route('volunteers.show', $volunteer) }}" class="nfp-vol-name volunteers-i5">{{ $volunteer->name }}</a>
                  @if($volunteer->linkedin)
                    <a href="{{ $volunteer->linkedin }}" class="li-icon-link" title="LinkedIn" target="_blank" rel="noopener">in</a>
                  @endif
                </div>
                <div class="nfp-vol-meta">{{ $volunteer->job_title ?: 'Volunteer' }}@if($volunteer->company) · {{ $volunteer->company->name }}@endif</div>
              </div>
              <div class="nfp-vol-hrs">{{ number_format($row['hours'], 1) }} hrs</div>
            </div>
          @empty
            <p>No volunteers yet.</p>
          @endforelse
        </div>
      </div>
    @empty
      <p>No NFPs yet.</p>
    @endforelse

  </div><!-- /view-nfp -->

  <!-- ═══════════════ VIEW: BY HOURS ═══════════════ -->
  <div class="view-panel {{ $view === 'volunteers' ? 'active' : '' }}" id="view-hours">
    <div class="hours-table">
      <div class="hours-table-head">
        <div style="display: none;">Rank.</div>
        <div>Volunteer</div>
        <div>Company</div>
        <div>NFPs supported</div>
        <div class="volunteers-i30">Total hours</div>
      </div>

      @forelse($volunteerRows as $volunteer)
        @php
          $rank = $loop->iteration;
          $rankClass = match ($rank) {
              1 => 'rank-1',
              2 => 'rank-2',
              3 => 'rank-3',
              default => 'rank-n',
          };
          $nfpNames = $volunteer->activities
              ->map(fn ($a) => $a->nfp?->name)
              ->filter()
              ->unique()
              ->values();
        @endphp
        <div class="hours-table-row {{ $rank === 1 ? 'gold-row' : '' }}">
          <div class="rank-cell" style="display: none;"><div class="rank-badge {{ $rankClass }}">{{ $rank }}</div></div>
          <div class="vol-cell">
            <div class="tbl-avatar {{ $avatarColors[$loop->index % count($avatarColors)] }}">{{ $volunteer->initials() }}</div>
            <div>
              <div class="tbl-vol-name">
                <a href="{{ route('volunteers.show', $volunteer) }}" class="volunteers-i5">{{ $volunteer->name }}</a>
                @if($volunteer->linkedin)
                  <a href="{{ $volunteer->linkedin }}" class="li-icon-link volunteers-i31" title="LinkedIn" target="_blank" rel="noopener">in</a>
                @endif
              </div>
              <div class="tbl-vol-title">{{ $volunteer->job_title ?: 'Volunteer' }}</div>
            </div>
          </div>
          <div class="company-cell">
            @if($volunteer->company)
              <a href="{{ route('company-profile', $volunteer->company) }}" class="volunteers-i5">{{ $volunteer->company->name }}</a>
            @else
              —
            @endif
          </div>
          <div class="nfps-cell">
            @forelse($nfpNames->take(3) as $nfpName)
              <div class="nfp-mini">{{ $nfpName }}</div>
            @empty
              <div class="nfp-mini">—</div>
            @endforelse
          </div>
          <div class="hours-cell">
            <div class="{{ $rank === 1 ? 'hours-badge' : 'hours-badge-sm' }}">{{ number_format((float) $volunteer->total_hours, 1) }} hrs</div>
          </div>
        </div>
      @empty
        <p style="padding:16px;">No volunteers yet.</p>
      @endforelse

    </div>
  </div><!-- /view-hours -->

</div><!-- /main -->
@endsection

@push('page_js')
<script>
(function () {
  var form = document.getElementById('force-search-form');
  var input = document.getElementById('force-search-q');
  if (!form || !input) {
    return;
  }

  function resetSearchResults() {
    if (input.value.trim() !== '') {
      return;
    }
    var params = new URLSearchParams(window.location.search);
    if (!params.has('q')) {
      return;
    }
    params.delete('q');
    var view = form.querySelector('input[name="view"]');
    if (view && view.value) {
      params.set('view', view.value);
    }
    var query = params.toString();
    window.location = form.getAttribute('action') + (query ? '?' + query : '');
  }

  input.addEventListener('search', resetSearchResults);
  input.addEventListener('input', resetSearchResults);
})();
</script>
@endpush
