@extends('layouts.app')

@section('title', 'Activity Feed — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/feed.css') }}?v={{ time() }}">
@endpush

@section('content')
<!-- HERO -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-text feed-i1">
      <div class="feed-i2">
        <span class="feed-i3">⭐</span>
        <span class="feed-i4">FOUNDING MEMBER ACCESS — NOW OPEN</span>
      </div>
      <h1 class="hero-title feed-i5">Recognising and Inspiring Employee Giving</h1>
      <p class="hero-tagline">Volunteers Promoting Volunteering</p>
      <div class="hero-actions feed-i6">
        @auth
          <a href="{{ auth()->user()->dashboardUrl() }}" class="btn-white">My dashboard →</a>
        @else
          <a href="{{ route('login') }}" class="btn-white">Join the Force →</a>
        @endauth
      </div>
    </div>
  </div>
</section>

<!-- FILTER BAR — full 15-cause list -->
<div class="filter-bar">
  <form class="filter-inner feed-i7" method="GET" action="{{ route('feed') }}" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;width:100%;">
    <label class="feed-i8">Filter by cause:</label>
    <select class="feed-i9" id="cause-filter" name="cause" onchange="this.form.submit()">
      <option value="all" @selected(($cause ?? 'all') === 'all')>All activities</option>
      <option value="Animal Welfare" @selected(str_contains(strtolower($cause ?? ''), 'animal'))>🐾  Animal Welfare</option>
      <option value="Arts and Culture" @selected(str_contains(strtolower($cause ?? ''), 'arts'))>🎭  Arts and Culture</option>
      <option value="Children" @selected(str_contains(strtolower($cause ?? ''), 'children'))>👶  Children</option>
      <option value="Civil Rights" @selected(str_contains(strtolower($cause ?? ''), 'civil'))>✊  Civil Rights and Social Action</option>
      <option value="Economic Empowerment" @selected(str_contains(strtolower($cause ?? ''), 'economic'))>💼  Economic Empowerment</option>
      <option value="Education" @selected(str_contains(strtolower($cause ?? ''), 'education'))>📚  Education</option>
      <option value="Environment" @selected(str_contains(strtolower($cause ?? ''), 'environment'))>🌱  Environment</option>
      <option value="Health" @selected(str_contains(strtolower($cause ?? ''), 'health'))>❤️  Health</option>
      <option value="Human Rights" @selected(str_contains(strtolower($cause ?? ''), 'human'))>🤝  Human Rights</option>
      <option value="Disaster" @selected(str_contains(strtolower($cause ?? ''), 'disaster'))>🆘  Disaster and Humanitarian Relief</option>
      <option value="Politics" @selected(str_contains(strtolower($cause ?? ''), 'politics'))>🏛  Politics</option>
      <option value="Poverty Alleviation" @selected(str_contains(strtolower($cause ?? ''), 'poverty'))>🏠  Poverty Alleviation</option>
      <option value="Science" @selected(str_contains(strtolower($cause ?? ''), 'science'))>🔬  Science and Technology</option>
      <option value="Social Services" @selected(str_contains(strtolower($cause ?? ''), 'social'))>🧡  Social Services</option>
      <option value="Veteran Support" @selected(str_contains(strtolower($cause ?? ''), 'veteran'))>🎖  Veteran Support</option>
    </select>
    <div class="feed-i10"></div>
    <div class="search-box feed-i11" style="flex:auto;min-width:180px;">
      <svg class="icon-sm" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search activities..." style="border:0;outline:0;background:transparent;width:100%;font:inherit;">
    </div>
  </form>
</div>

<!-- MAIN -->
<div class="main">
  <div class="feed">
    @forelse ($activities as $activity)
      @include('pages.partials.feed-activity-card', ['activity' => $activity])
    @empty
      <div class="activity-card">
        <div class="card-body">
          <p class="card-desc">No activities yet. Be the first to <a href="{{ auth()->check() ? route('profile') : route('login') }}">log your volunteering</a>.</p>
        </div>
      </div>
    @endforelse
    @if(method_exists($activities, 'links') && $activities->hasPages())
      <div class="feed-pagination-wrap">{{ $activities->onEachSide(1)->links() }}</div>
    @endif

  </div><!-- /feed -->

  <!-- SIDEBAR -->
  <aside class="sidebar">

    <div class="cta-card">
      <div class="cta-icon">🎖️</div>
      <div class="cta-title">How it Works</div>
      <ol class="cta-steps">
        <li class="cta-step"><span class="cta-step-number">01</span><span>Volunteer</span></li>
        <li class="cta-step"><span class="cta-step-number">02</span><span>Share It</span></li>
        <li class="cta-step"><span class="cta-step-number">03</span><span>Promote Volunteers</span></li>
        <li class="cta-step"><span class="cta-step-number">04</span><span>Inspire Volunteering</span></li>
        <li class="cta-step"><span class="cta-step-number">05</span><span>Earn Rewards</span></li>
      </ol>
      <a href="{{ route('rewards') }}" class="cta-btn">See the rewards →</a>
    </div>

    </aside>
</div><!-- /main -->

<!-- BROWSE OPPORTUNITIES — a fallback for anyone who's reached here with no volunteering history yet -->
<div class="feed-i44" id="browse-opportunities">
  <div class="feed-i45">
    <div>
      <h2 class="feed-i46">Haven't started volunteering yet?</h2>
      <p class="feed-i47">Browse trusted platforms across India and Australia, find a role, then come back and log it on Force4Good.</p>
    </div>
    <a class="feed-i48" href="{{ route('opportunities') }}">Find opportunities →</a>
  </div>
</div>

<!-- ── VISION PREVIEW SECTION ── -->
<section class="feed-i49">
  <div class="feed-i50">
    <div class="feed-i51">
      <div class="feed-i52">Our Vision</div>
      <h2 class="feed-i53">Every employee in every company helping the community</h2>
    </div>
    <div class="feed-i54">
      <div class="feed-i55">
        <div class="feed-i56">🎖</div>
        <div class="feed-i57">Recognition that matters</div>
        <div class="feed-i58">Verified hours, badges, and a shareable record of your giving that you can carry to LinkedIn and beyond.</div>
      </div>
    </div>
    <div class="feed-i59">
      @guest
        <a class="feed-i60" href="{{ route('login') }}">Help us build it — become a founding member →</a>
      @endguest
      <div class="feed-i61">Backed by The Hans Foundation · A Humanity in Business initiative</div>
    </div>
  </div>
</section>
@endsection

@push('page_js')
<script>
(function () {
  var canRecordShare = @json(auth()->check());
  var shareStoreUrl = @json(route('shares.store'));
  var inspireUrlTemplate = @json(url('/activities/__ID__/inspire'));
  var heartSvg = '<svg class="icon-sm" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>';

  function renderInspireButton(btn, inspired, count) {
    btn.dataset.inspired = inspired ? '1' : '0';
    btn.dataset.count = String(count);
    btn.classList.toggle('liked', inspired);
    btn.innerHTML = heartSvg + (inspired ? 'Inspired ✓' : 'Inspired') + ' · ' + count;
  }

  document.querySelectorAll('.activity-card [data-share-platform]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();

      var platform = btn.dataset.sharePlatform;
      var shareUrl = btn.dataset.shareUrl || window.location.href.split('?')[0];
      var shareText = btn.dataset.shareText || shareUrl;

      if (canRecordShare) {
        fetch(shareStoreUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({
            platform: platform,
            shareable_type: btn.dataset.shareType,
            shareable_id: Number(btn.dataset.shareId)
          })
        }).catch(function () {});
      }

      if (window.Force4GoodShare) {
        window.Force4GoodShare.openShare(platform, shareText, shareUrl, btn.href);
      } else {
        window.open(btn.href || shareUrl, '_blank', 'noopener,noreferrer,width=700,height=600');
      }
      btn.classList.add('is-shared');
    });
  });

  document.querySelectorAll('[data-inspire-btn]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!canRecordShare) {
        if (typeof openLoginModal === 'function') openLoginModal();
        return;
      }

      var activityId = btn.dataset.activityId;
      if (!activityId || btn.dataset.busy === '1') return;

      btn.dataset.busy = '1';
      fetch(inspireUrlTemplate.replace('__ID__', activityId), {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
      }).then(function (res) {
        if (!res.ok) throw new Error('inspire failed');
        return res.json();
      }).then(function (data) {
        renderInspireButton(btn, !!data.inspired, Number(data.count || 0));
      }).catch(function () {
        // keep previous state on failure
      }).finally(function () {
        btn.dataset.busy = '0';
      });
    });
  });
})();
</script>
@endpush
