@php
    $accountUrl = auth()->check() ? auth()->user()->dashboardUrl() : route('login');
    $logUrl = auth()->check() && auth()->user()->isVolunteer() ? route('profile') : $accountUrl;
@endphp
<nav id="f4g-bottom-nav">
  <a href="{{ route('home') }}" class="f4g-bnav-item @if(request()->routeIs('home', 'feed')) is-active @endif">
    <span class="f4g-bnav-icon">🏠</span>
    Feed
  </a>
  <a href="{{ route('volunteers') }}" class="f4g-bnav-item @if(request()->routeIs('volunteers', 'the-force')) is-active @endif">
    <span class="f4g-bnav-icon">💪</span>
    Force
  </a>
  @if(request()->routeIs('profile'))
    <a href="#" class="f4g-bnav-log" onclick="openModal();return false;">
      <div class="f4g-bnav-plus">
        <span>+</span>
      </div>
      <span class="f4g-bnav-log-label">Log</span>
    </a>
  @else
    <a href="{{ $logUrl }}" class="f4g-bnav-log">
      <div class="f4g-bnav-plus">
        <span>+</span>
      </div>
      <span class="f4g-bnav-log-label">Log</span>
    </a>
  @endif
  <a href="{{ route('leaderboard') }}" class="f4g-bnav-item @if(request()->routeIs('leaderboard')) is-active @endif">
    <span class="f4g-bnav-icon">🏆</span>
    Board
  </a>
  <a href="{{ $accountUrl }}" class="f4g-bnav-item @if(request()->routeIs('profile', 'nfp-dashboard', 'company-dashboard')) is-active @endif">
    <span class="f4g-bnav-icon">👤</span>
    Profile
  </a>
</nav>
