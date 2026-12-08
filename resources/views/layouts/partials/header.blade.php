<nav class="nav">
  <div class="nav-inner">
    <a href="{{ route('home') }}" class="brand-block">
      <!-- <img src="{{ asset('F4G_TextLogo_page-0002.png') }}" alt="F4G Logo" style="width: 50px; height: auto;"> -->
      <div>
        <div class="brand-name">
          <img src="{{ asset('Force4Good.png') }}" alt="Force4Good" class="brand-logo" style="width: 170px; height: auto;">
        </div>
      </div>
    </a>

    <!-- <div class="partner-logos">
      <div class="partner-block">
        <div class="hib-logo">
          <a href="https://www.humanityinbusiness.com.au/" target="_blank" rel="noopener">
            <img src="{{ asset('HiB_logo_new_small.jpg') }}" alt="Humanity in Business">
          </a>
        </div>
      </div>

      <div class="thf-block">
        <div class="thf-logo">
          <a href="https://thehansfoundation.org/" target="_blank" rel="noopener">
            <img src="{{ asset('THF-Logo.png') }}" alt="The Hans Foundation">
          </a>
        </div>
      </div>
    </div> -->

    <div class="nav-links">
      <a href="{{ route('volunteers') }}" class="nav-link @if(request()->routeIs('volunteers')) active @endif">The Force</a>
      <a href="{{ route('leaderboard') }}" class="nav-link @if(request()->routeIs('leaderboard')) active @endif">Leaderboard</a>
      <details class="nav-dropdown partner-dropdown">
        <summary class="nav-link @if(request()->routeIs('about', 'partner.*')) active @endif">Partner with Us <span aria-hidden="true">⌄</span></summary>
        <ul class="nav-dropdown-menu">
          <li><a href="{{ route('partner.employee') }}" class="nav-dropdown-link @if(request()->routeIs('partner.employee')) active @endif">Employee Engagement</a></li>
          <li><a href="{{ route('partner.brand') }}" class="nav-dropdown-link @if(request()->routeIs('partner.brand')) active @endif">Brand Engagement</a></li>
        </ul>
      </details>

      <a href="{{ route('problems') }}" class="nav-link @if(request()->routeIs('problems')) active @endif">Problems</a>
      <details class="nav-dropdown">
        <summary class="nav-link @if(request()->routeIs('rewards', 'awards')) active @endif">Rewards <span aria-hidden="true">⌄</span></summary>
        <ul class="nav-dropdown-menu">
          <li><a href="{{ route('rewards') }}" class="nav-dropdown-link @if(request()->routeIs('rewards')) active @endif">Rewards</a></li>
          <li><a href="{{ route('awards') }}" class="nav-dropdown-link @if(request()->routeIs('awards')) active @endif">Awards</a></li>
        </ul>
      </details>

    </div>

    <div class="nav-actions">
      @auth
      <div class="notif-wrap">
        <div class="notif-bell" onclick="toggleNotifs()" title="Notifications">
          🔔
          <div class="notif-badge" id="notif-count" style="{{ (auth()->user()->unreadNotifications()->count() ?? 0) > 0 ? '' : 'display:none;' }}">{{ auth()->user()->unreadNotifications()->count() }}</div>
        </div>
        <div class="notif-dropdown" id="notif-dropdown">
          <div class="notif-header">
            <span class="notif-title">Notifications</span>
            <button type="button" class="notif-mark-read" onclick="markAllRead()">Mark all read</button>
          </div>
          <div class="notif-list" id="notif-list">
            <div class="notif-item" id="notif-empty">
              <div class="notif-content">
                <div class="notif-text">No notifications yet.</div>
              </div>
            </div>
          </div>
          <div class="notif-footer">
            <a href="{{ auth()->user()->dashboardUrl() }}">View dashboard →</a>
          </div>
        </div>
      </div>
      @endauth
      @auth
        <a href="{{ auth()->user()->dashboardUrl() }}" class="btn-log">My dashboard</a>
        <form method="POST" action="{{ route('logout') }}" class="nav-logout">
          @csrf
          <button type="submit" class="btn-login">Log out</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="btn-log">Join the Force</a>
        <button type="button" class="btn-login" onclick="openLoginModal()">Log in</button>
      @endauth
      <button class="f4g-ham" id="f4g-ham" aria-label="Open menu" aria-expanded="false" onclick="f4gToggle()">
        <span id="hb1"></span>
        <span id="hb2"></span>
        <span id="hb3"></span>
      </button>
    </div>
  </div>
</nav>

<div id="f4g-menu-backdrop" onclick="f4gClose()"></div>
<div id="f4g-dropmenu" aria-label="Mobile navigation">
  <div class="f4g-menu-top">
    <a href="{{ route('home') }}" class="f4g-menu-brand" onclick="f4gClose()">
      <!-- <img src="{{ asset('F4G_TextLogo_page-0002.png') }}" alt="F4G Logo" style="width: 50px; height: auto;"> -->
      <img src="{{ asset('Force4Good.png') }}" alt="Force4Good" style="width: 170px; height: auto;">
    </a>
    <button type="button" class="f4g-menu-close" onclick="f4gClose()" aria-label="Close menu">✕</button>
  </div>
  <div class="f4g-menu-links">
    <!-- <a href="{{ route('home') }}" onclick="f4gClose()"><span class="f4g-menu-icon">🏠</span><span>Feed</span></a> -->
    <a href="{{ route('volunteers') }}" onclick="f4gClose()"><span class="f4g-menu-icon">💪</span><span>The Force</span></a>
    <a href="{{ route('leaderboard') }}" onclick="f4gClose()"><span class="f4g-menu-icon">🏆</span><span>Leaderboard</span></a>
    <details class="f4g-menu-group">
      <summary><span class="f4g-menu-icon">🌍</span><span>Partner with Us</span></summary>
      <div class="f4g-menu-sub-links">
        <a href="{{ route('partner.employee') }}" onclick="f4gClose()">Employee Engagement</a>
        <a href="{{ route('partner.brand') }}" onclick="f4gClose()">Brand Engagement</a>
      </div>
    </details>
    <a href="{{ route('problems') }}" onclick="f4gClose()"><span class="f4g-menu-icon">🎯</span><span>Problems</span></a>
    <details class="f4g-menu-group">
      <summary><span class="f4g-menu-icon">🎁</span><span>Rewards</span></summary>
      <div class="f4g-menu-sub-links">
        <a href="{{ route('rewards') }}" onclick="f4gClose()">Rewards</a>
        <a href="{{ route('awards') }}" onclick="f4gClose()">Awards</a>
      </div>
    </details>
    <a href="{{ route('feedback') }}" onclick="f4gClose()"><span class="f4g-menu-icon">💬</span><span>Beta feedback</span></a>
    @auth
      <a href="{{ auth()->user()->dashboardUrl() }}" onclick="f4gClose()"><span class="f4g-menu-icon">👤</span><span>My dashboard</span></a>
    @endauth
  </div>
  <div class="f4g-menu-bottom">
    @auth
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Log out</button>
      </form>
    @else
      <a href="{{ route('login') }}" onclick="f4gClose(); openLoginModal(); return false;">Log in</a>
      <a href="{{ route('login') }}" onclick="f4gClose()">Sign up</a>
    @endauth
  </div>
</div>

<script>
  document.querySelectorAll('.nav-dropdown').forEach(function (dropdown) {
    dropdown.addEventListener('toggle', function () {
      if (!dropdown.open) return;

      document.querySelectorAll('.nav-dropdown[open]').forEach(function (otherDropdown) {
        if (otherDropdown !== dropdown) otherDropdown.removeAttribute('open');
      });
    });
  });
</script>
