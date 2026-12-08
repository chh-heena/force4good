<!DOCTYPE html>
<html lang="en" data-region="{{ session('region', 'india') === 'australia' ? 'au' : 'in' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Force4Good — Recognising and Inspiring Employee Giving')</title>
  <meta name="description" content="@yield('meta_description', 'Force4Good is a platform that recognises and inspires employee volunteering. Verified hours, real stories, rewards you earn — not buy.')">
  <meta property="og:title" content="@yield('og_title', 'Force4Good — Recognising and Inspiring Employee Giving')">
  <meta property="og:description" content="@yield('og_description', 'Verified hours, real stories, recognition that follows you.')">
  <meta property="og:type" content="website">
  <meta property="og:url" content="@yield('og_url', url()->current())">
  <meta property="og:image" content="@yield('og_image', asset('HiB-logo_new_small.png'))">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('og_title', 'Force4Good — Recognising and Inspiring Employee Giving')">
  <meta name="twitter:description" content="@yield('og_description', 'Verified hours, real stories, recognition that follows you.')">
  <meta name="twitter:image" content="@yield('og_image', asset('HiB-logo_new_small.png'))">
  <meta name="robots" content="index, follow">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/common.css') }}?v={{ time() }}">
  @stack('page_css')
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}?v={{ time() }}">
</head>
<body>
  @include('layouts.partials.launch-banner')

  @include('layouts.partials.header')

  @if (session('region_notice'))
    <div class="region-notice" role="alert">{{ session('region_notice') }}</div>
  @endif

  @yield('content')

  @include('layouts.partials.footer')
  {{-- Mobile bottom navigation is intentionally disabled; use the header hamburger menu. --}}
  @guest
    @include('layouts.partials.login-modal')
  @endguest

  <script src="{{ asset('f4g-client.js') }}?v={{ time() }}"></script>
  <script src="{{ asset('js/social-share.js') }}?v={{ time() }}"></script>
  <script src="{{ asset('region.js') }}?v={{ time() }}"></script>
  <script>
    function openLoginModal() {
      var el = document.getElementById('login-modal-overlay');
      if (el) el.classList.add('is-open');
    }
    function closeLoginModal() {
      var el = document.getElementById('login-modal-overlay');
      if (el) el.classList.remove('is-open');
    }
    document.addEventListener('DOMContentLoaded', function () {
      var form = document.getElementById('login-modal-form');
      if (!form) return;
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var err = document.getElementById('lm-error');
        var btn = form.querySelector('.login-modal-submit');
        err.hidden = true;
        err.textContent = '';
        err.classList.remove('login-modal-notice');
        btn.disabled = true;
        fetch(form.action, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: new FormData(form)
        }).then(function (res) {
          return res.json().then(function (data) { return { ok: res.ok, data: data }; });
        }).then(function (result) {
          if (result.ok && result.data.redirect) {
            if (result.data.notice) {
              err.textContent = result.data.notice;
              err.classList.add('login-modal-notice');
              err.hidden = false;
              window.setTimeout(function () {
                window.location.href = result.data.redirect;
              }, 1200);
              return;
            }
            window.location.href = result.data.redirect;
            return;
          }
          err.textContent = (result.data && result.data.message) ? result.data.message : 'Could not sign in.';
          if (result.data && result.data.errors) {
            var first = Object.values(result.data.errors)[0];
            if (first && first[0]) err.textContent = first[0];
          }
          err.hidden = false;
          btn.disabled = false;
        }).catch(function () {
          err.textContent = 'Could not sign in. Please try again.';
          err.hidden = false;
          btn.disabled = false;
        });
      });
    });
    @auth
    const notifIndexUrl = @json(route('notifications.index'));
    const notifReadUrl = @json(route('notifications.read'));
    const notifCsrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    function escapeNotifHtml(value) {
      return String(value ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }
    function toggleNotifs() {
      var dd = document.getElementById('notif-dropdown');
      if (!dd) return;
      dd.classList.toggle('open');
    }
    function renderNotifications(items) {
      var list = document.getElementById('notif-list');
      if (!list) return;
      if (!items || !items.length) {
        list.innerHTML = '<div class="notif-item"><div class="notif-content"><div class="notif-text">No notifications yet.</div></div></div>';
        return;
      }
      list.innerHTML = items.map(function (item) {
        return '<div class="notif-item' + (item.read_at ? '' : ' unread') + '" data-link="' + escapeNotifHtml(item.link) + '" role="link" tabindex="0" style="cursor:pointer;">'
          + '<div class="notif-avatar">' + escapeNotifHtml(item.tagger_initials) + '</div>'
          + '<div class="notif-content"><div class="notif-text"><strong>' + escapeNotifHtml(item.tagger_name) + '</strong> tagged you in a photo post</div>'
          + '<div class="notif-time">🤝 Tagged · ' + escapeNotifHtml(item.time || '') + '</div></div>'
          + '<div class="notif-tag-icon">🤝</div></div>';
      }).join('');
    }
    function updateNotifBadge(count) {
      var badge = document.getElementById('notif-count');
      if (!badge) return;
      if (count > 0) {
        badge.textContent = count > 9 ? '9+' : count;
        badge.style.display = 'flex';
      } else {
        badge.textContent = '0';
        badge.style.display = 'none';
      }
    }
    function fetchNotifications() {
      if (!document.getElementById('notif-dropdown')) return;
      fetch(notifIndexUrl, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (res) { return res.ok ? res.json() : null; })
        .then(function (data) {
          if (!data) return;
          updateNotifBadge(Number(data.unread_count || 0));
          renderNotifications(data.notifications || []);
        })
        .catch(function () {});
    }
    function markAllRead() {
      fetch(notifReadUrl, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': notifCsrf, 'X-Requested-With': 'XMLHttpRequest' },
      })
        .then(function (res) { return res.ok ? res.json() : null; })
        .then(function (data) {
          document.querySelectorAll('.notif-item.unread').forEach(function (el) { el.classList.remove('unread'); });
          updateNotifBadge(Number((data && data.unread_count) || 0));
          var dd = document.getElementById('notif-dropdown');
          if (dd) dd.classList.remove('open');
        })
        .catch(function () {});
    }
    document.addEventListener('click', function (e) {
      var item = e.target && e.target.closest ? e.target.closest('.notif-item[data-link]') : null;
      if (item) {
        var link = item.getAttribute('data-link');
        if (link) window.location.href = link;
        return;
      }
      var wrap = document.querySelector('.notif-wrap');
      if (wrap && !wrap.contains(e.target)) {
        var dd = document.getElementById('notif-dropdown');
        if (dd) dd.classList.remove('open');
      }
    });
    document.addEventListener('DOMContentLoaded', function () {
      fetchNotifications();
      setInterval(fetchNotifications, 30000);
    });
    @endauth
    var f4gOpen = false;
    function f4gToggle() {
      f4gOpen = !f4gOpen;
      var m = document.getElementById('f4g-dropmenu');
      var h = document.getElementById('f4g-ham');
      var b = document.getElementById('f4g-menu-backdrop');
      if (m) { m.classList.toggle('open', f4gOpen); }
      if (b) { b.classList.toggle('open', f4gOpen); }
      if (h) {
        h.setAttribute('aria-expanded', f4gOpen ? 'true' : 'false');
        document.getElementById('hb1').style.transform = f4gOpen ? 'translateY(7px) rotate(45deg)' : '';
        document.getElementById('hb2').style.opacity = f4gOpen ? '0' : '1';
        document.getElementById('hb3').style.transform = f4gOpen ? 'translateY(-7px) rotate(-45deg)' : '';
      }
    }
    function f4gClose() {
      f4gOpen = false;
      var m = document.getElementById('f4g-dropmenu');
      var b = document.getElementById('f4g-menu-backdrop');
      if (m) m.classList.remove('open');
      if (b) b.classList.remove('open');
      var h = document.getElementById('f4g-ham');
      if (h) {
        h.setAttribute('aria-expanded', 'false');
        document.getElementById('hb1').style.transform = '';
        document.getElementById('hb2').style.opacity = '1';
        document.getElementById('hb3').style.transform = '';
      }
    }
    (function () {
      function closeShareMenus() {
        document.querySelectorAll('.share-menu.open').forEach(function (menu) {
          menu.classList.remove('open');
          var trigger = menu.parentElement.querySelector('[data-open-share-menu]');
          if (trigger) trigger.setAttribute('aria-expanded', 'false');
        });
      }

      document.addEventListener('click', function (event) {
        var trigger = event.target.closest('[data-open-share-menu]');
        if (trigger) {
          var menu = trigger.parentElement.querySelector('.share-menu');
          var shouldOpen = menu && !menu.classList.contains('open');
          closeShareMenus();
          if (shouldOpen) {
            menu.classList.add('open');
            trigger.setAttribute('aria-expanded', 'true');
          }
          return;
        }

        if (event.target.closest('.share-menu .share-btn') || !event.target.closest('.share-menu-wrap')) {
          closeShareMenus();
        }
      });
    })();
  </script>
  @stack('page_js')
</body>
</html>
