<footer class="footer">
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <div class="footer-brand-name">Force4Good</div>
        <div class="footer-tagline">Inspiring Employee Giving · A Humanity in Business initiative</div>
        <div class="footer-partners">
          <span class="footer-partner-label">Partners:</span>
          <div class="footer-partner">
            <!-- <div class="hib-logo">hib</div> -->
            <div class="footer-hib-logo">
              <a href="https://www.humanityinbusiness.com.au/" target="_blank" rel="noopener">
                <img src="{{ asset('HiB-logo_new_small.png') }}" alt="Humanity in Business">
              </a>
            </div>
            <span class="footer-partner-name">Humanity in Business</span>
          </div>
          <div class="footer-thf">
            <!-- <div class="thf-emblem"><span class="thf-emblem-num">15</span></div> -->
               <div class="thf-logo footer-thf-logo">
            <a href="https://thehansfoundation.org/" target="_blank" rel="noopener">
                <img src="{{ asset('THF-Logo.png') }}" alt="The Hans Foundation">
              </a>
            </div>
            <div>
              <div class="footer-thf-name">The Hans Foundation</div>
              <div class="footer-thf-badge">Strategic Partner</div>
            </div>
          </div>
        </div>
      </div>
      <div class="footer-cols">
        <div class="footer-col">
          <h4>Platform</h4>
          <a href="{{ route('home') }}"><span class="footer-menu-icon">▤</span>Activity feed</a>
          <a href="{{ route('volunteers') }}"><span class="footer-menu-icon">✦</span>The Force</a>
          <a href="{{ route('leaderboard') }}"><span class="footer-menu-icon">♕</span>Leaderboard</a>
          <a href="{{ route('rewards') }}"><span class="footer-menu-icon">♕</span>Rewards</a>
          <a href="{{ route('awards') }}"><span class="footer-menu-icon">🏅</span>Awards</a>
          <a href="{{ route('login', ['role' => 'company']) }}"><span class="footer-menu-icon">▥</span>Companies</a>
          <a href="{{ route('problems') }}"><span class="footer-menu-icon">!</span>Problems</a>
          <a href="{{ route('opportunities') }}"><span class="footer-menu-icon">⌕</span>Find opportunities</a>
        </div>
        <div class="footer-col">
          <h4>Volunteers</h4>
          @guest
            <a href="{{ route('login') }}"><span class="footer-menu-icon">♧</span>Join the Force</a>
          @endguest
          <a href="{{ route('profile') }}"><span class="footer-menu-icon">♙</span>My profile</a>
        </div>
        <div class="footer-col">
          <h4>About</h4>
          <a href="https://www.thehansfoundation.org" target="_blank" rel="noopener"><span class="footer-menu-icon">♧</span>The Hans Foundation</a>
          <a href="https://www.humanityinbusiness.com.au" target="_blank" rel="noopener"><span class="footer-menu-icon">♧</span>Humanity in Business</a>
          <a href="{{ route('about') }}#contact"><span class="footer-menu-icon">⌕</span>Contact us</a>
          <a href="{{ route('feedback') }}"><span class="footer-menu-icon">✎</span>Beta feedback</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="footer-copy">© 2026/27 Force4Good · Humanity in Business. All rights reserved. · <a href="{{ route('privacy-policy') }}" style="color:#aaa">Privacy policy</a> · <a href="{{ route('terms') }}" style="color:#aaa">Terms</a></div>
      <div class="footer-wellness">Wellness for all, building futures · The Hans Foundation</div>
    </div>
  </div>
</footer>
