@extends('layouts.app')

@section('title', 'About Us — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/about.css') }}">
@endpush

@section('content')
<!-- ── HERO ── -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-eyebrow">About Force4Good</div>
    <h1 class="hero-title" data-content="about_headline">Recognising and Inspiring <em>Employee Giving</em></h1>
  </div>
</section>

<!-- ── VISION & MISSION ── -->
<div class="section">
  <div class="vm-grid">

    <div class="vm-card vm-card-vision">
      <div class="vm-card-icon">🌍</div>
      <div class="vm-card-label">Our Vision</div>
      <div class="vm-card-text">Every employee in every company helping the community.</div>
    </div>

    <div class="vm-card vm-card-mission">
      <div class="vm-card-icon">🎯</div>
      <div class="vm-card-label">Our Mission</div>
      <div class="vm-card-text">Inspire every employee to take action and be a Force4Good.</div>
    </div>

  </div>
</div>

<div class="divider-line"></div>



<!-- ── OUR SERVICE ── -->

  <div class="service-bg">
    <div class="section">

      <div class="eyebrow">Our service</div>
      <h2 class="section-title" data-content="about_service_headline">Engage Your Team as a Force for Good</h2>
      <p class="section-sub" data-content="about_service_intro">We help companies use the skills and energy of their teams to deliver meaningful projects for charities and Not for Profits — creating real impact while building stronger, more engaged workplaces.</p>

      <div class="service-header">
        <div class="service-intro">
          <p data-content="about_service_body">Force4Good brings together the power of corporate teams with the needs of the community. Through our structured hackathon model, your employees collaborate on real challenges faced by charities aligned to your business values — and come away with a deeper sense of purpose, stronger team bonds, and a story worth sharing.</p>
        </div>
        <div>
          <div class="service-quote">
            <div class="sq-text">"These forums always offer an opportunity to improve on how to contribute — both to discussions and to achieving outcomes. It's important to always refine the way you deliver in a group."</div>
            <div class="sq-attr">— Participant, Deloitte</div>
          </div>
        </div>
      </div>

      <!-- Benefits -->
      <div class="eyebrow about-i1">Why participate</div>
      <div class="benefits-grid">
        <div class="benefit-item">
          <div class="benefit-icon">🧠</div>
          <div class="benefit-text"><strong>Build capability in your Not for Profit partner</strong> by deploying the professional skills of your employees where they're needed most.</div>
        </div>
        <div class="benefit-item">
          <div class="benefit-icon">🤝</div>
          <div class="benefit-text"><strong>Improve employee engagement</strong> by giving your people a genuine sense of purpose, pride, and community.</div>
        </div>
        <div class="benefit-item">
          <div class="benefit-icon">💡</div>
          <div class="benefit-text"><strong>Foster innovation</strong> by collaborating with charities aligned to your business offering, sparking fresh thinking and creative problem-solving.</div>
        </div>
        <div class="benefit-item">
          <div class="benefit-icon">👥</div>
          <div class="benefit-text"><strong>Improve customer centricity</strong> across your teams by learning human-centred design in a real-world setting.</div>
        </div>
        <div class="benefit-item">
          <div class="benefit-icon">⚡</div>
          <div class="benefit-text"><strong>Build agility</strong> through action learning — helping teams take initiative, move fast, and overcome a fear of failure.</div>
        </div>
        <div class="benefit-item">
          <div class="benefit-icon">🏗</div>
          <div class="benefit-text"><strong>Break down silos</strong> and improve collaboration across disparate teams who may rarely work together.</div>
        </div>
        <div class="benefit-item">
          <div class="benefit-icon">🌐</div>
          <div class="benefit-text"><strong>Engage your wider ecosystem</strong> — customers, partners, suppliers and stakeholders — by building trust through shared purpose.</div>
        </div>
        <div class="benefit-item">
          <div class="benefit-icon">📣</div>
          <div class="benefit-text"><strong>Build your employer brand</strong> by sharing your team's story across HiB's 10,000+ social media followers and your own channels.</div>
        </div>
      </div>

    </div>
  </div>




<!-- ── HOW IT WORKS ── -->
<div class="hiw-bg">
  <div class="about-i2">
    <div class="about-i3">
      <div class="eyebrow about-i4">The process</div>
      <h2 class="about-i5" data-content="about_process_headline">How it works</h2>
      <p class="about-i6" data-content="about_process_sub">Four steps from conversation to community impact.</p>
    </div>
    <div class="hiw-grid">
      <div class="hiw-step">
        <div class="hiw-num">1</div>
        <div class="hiw-step-title">Choose a Cause</div>
        <div class="hiw-step-text">Choose a cause that aligns with your business values — or we can help you identify the right fit from the UN Sustainable Development Goals.</div>
      </div>
      <div class="hiw-step">
        <div class="hiw-num">2</div>
        <div class="hiw-step-title">Tell Us Your Skills</div>
        <div class="hiw-step-text">Tell us what skills your team has and how many employees in each area. The bigger the team, the more ambitious the project we can tackle together.</div>
      </div>
      <div class="hiw-step">
        <div class="hiw-num">3</div>
        <div class="hiw-step-title">Delivery</div>
        <div class="hiw-step-text">We work with the charity to identify the project that best matches your team's capability — ensuring a clear, achievable, and meaningful outcome.</div>
      </div>
      <div class="hiw-step">
        <div class="hiw-num">4</div>
        <div class="hiw-step-title">Recognise &amp; Reward</div>
        <div class="hiw-step-text">We acknowledge the team for their great work and share their stories across our collective social media channels — celebrating impact publicly.</div>
      </div>
    </div>
  </div>
</div>

<!-- ── TESTIMONIALS ── -->
<div class="section-sm">
  <div class="eyebrow">Voices from the community</div>
  <h2 class="section-title">What participants say</h2>
  <div class="testimonials-grid about-i7">
    <div class="testimonial">
      <div class="testimonial-mark">"</div>
      <div class="testimonial-text">I learnt how to be collaborative — and how to ask small, open questions that lead to big answers.</div>
      <div class="testimonial-company">
        <div class="testimonial-logo">AL</div>
        <div class="testimonial-name">Allianz</div>
      </div>
    </div>
    <div class="testimonial">
      <div class="testimonial-mark">"</div>
      <div class="testimonial-text">These forums always offer an opportunity to improve on how to contribute to discussions and deliver outcomes. It's important to keep refining how you work in a group.</div>
      <div class="testimonial-company">
        <div class="testimonial-logo about-i8">DL</div>
        <div class="testimonial-name">Deloitte</div>
      </div>
    </div>
    <div class="testimonial">
      <div class="testimonial-mark">"</div>
      <div class="testimonial-text">I learnt about project planning capability and collaborative decision making — skills I've carried back into my day job.</div>
      <div class="testimonial-company">
        <div class="testimonial-logo about-i9">ME</div>
        <div class="testimonial-name">Minter Ellison</div>
      </div>
    </div>
  </div>

  <!-- YouTube video below testimonials -->
  <div class="about-i10">
    <div class="about-i11">See it in action</div>
    <div class="about-i12">
      <iframe class="about-i13"
        src="https://www.youtube.com/embed/O5ySfhguKLI"
        title="Force4Good — Better Team Day"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        allowfullscreen
       >
      </iframe>
    </div>
    <p class="about-i14">
      Can't see the video?
      <a class="about-i15" href="https://youtu.be/O5ySfhguKLI" target="_blank">Watch on YouTube →</a>
    </p>
  </div>

<!-- ── GET IN TOUCH FORM ── -->
<div class="about-i16" id="contact">
  <div class="about-i17">
    <div class="about-i18"><span class="about-i19"></span>Get in touch<span class="about-i19"></span></div>
    <h2 class="about-i20" data-content="about_contact_headline">Want to bring Force4Good to your organisation?</h2>
    <p class="about-i21" data-content="about_contact_sub">Tell us a little about yourself and we'll be in touch to explore how we can inspire your team to give back.</p>
  </div>

  <div class="about-i22">
    @if(session('status'))
      <div class="about-i30" id="ct-success" style="display:block">
        <div class="about-i31">🎉</div>
        <div class="about-i32">Thank you — we'll be in touch!</div>
        <div class="about-i33">{{ session('status') }}</div>
      </div>
    @else
    <form method="POST" action="{{ route('contact.store') }}">
      @csrf
      <input type="hidden" name="type" value="about">
      <div class="about-i23">
        <div>
          <label class="about-i24">Full name <span class="about-i25">*</span></label>
          <input class="about-i26" id="ct-name" name="name" type="text" value="{{ old('name') }}" required placeholder="e.g. Priya Mehta"
            onfocus="this.style.borderColor='var(--org)'" onblur="this.style.borderColor='#e0dbd2'">
        </div>
        <div>
          <label class="about-i24">Email address <span class="about-i25">*</span></label>
          <input class="about-i26" id="ct-email" name="email" type="email" value="{{ old('email') }}" required placeholder="you@yourcompany.com"
            onfocus="this.style.borderColor='var(--org)'" onblur="this.style.borderColor='#e0dbd2'">
        </div>
      </div>
      <div class="about-i27">
        <label class="about-i24">How can we help? <span class="about-i25">*</span></label>
        <textarea class="about-i28" id="ct-message" name="message" required placeholder="Tell us about your organisation, what you're hoping to achieve, and any questions you have about Force4Good or our Better Team Day programme..."
          onfocus="this.style.borderColor='var(--org)'" onblur="this.style.borderColor='#e0dbd2'">{{ old('message') }}</textarea>
      </div>
      @if (config('services.turnstile.site_key'))
        <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
      @endif
      @if($errors->any())
        <div class="about-i33" style="color:#c0392b;margin-bottom:12px;">{{ $errors->first() }}</div>
      @endif
      <button class="about-i29" type="submit"
        onmouseover="this.style.background='var(--org-d)'" onmouseout="this.style.background='var(--org)'">
        Send message →
      </button>
    </form>
    <div class="about-i30" id="ct-success">
      <div class="about-i31">🎉</div>
      <div class="about-i32">Thank you — we'll be in touch!</div>
      <div class="about-i33">A member of the Humanity in Business team will respond within 2 business days.</div>
    </div>
    @endif
  </div>
</div>

</div>

<!-- ── PARTNERS ── -->
<div class="partners-section">
  <div class="partners-inner">
    <div class="eyebrow about-i34">Our partners</div>
    <h2 class="partners-title">The people behind Force4Good</h2>
    <p class="partners-sub">Built through a partnership between Humanity in Business and The Hans Foundation — united by a belief that business can and should be a force for good in the world.</p>
    <div class="partners-grid">

      <!-- HiB -->
      <div class="partner-card">
        <div class="partner-card-top">
          <div class="partner-logo-hib">hib</div>
          <div>
            <div class="partner-org-name">Humanity in Business</div>
            <div class="partner-org-type">Leadership movement · Sydney, Australia</div>
          </div>
        </div>
        <p class="partner-desc">Humanity in Business is a leadership movement that creates purposeful businesses — helping organisations improve employee engagement, foster innovation, and build cultures of compassion by connecting teams to causes that matter. Through events, hackathons, and the Force4Good platform, hib turns good intentions into measurable community impact.</p>
        <a href="https://www.humanityinbusiness.com.au" target="_blank" class="partner-link">
          Visit humanityinbusiness.com.au
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        </a>
      </div>

      <!-- THF -->
      <div class="partner-card">
        <div class="partner-card-top">
          <div class="partner-logo-thf">15</div>
          <div>
            <div class="partner-org-name">The Hans Foundation</div>
            <div class="partner-org-type">Strategic Partner · India</div>
            <span class="partner-badge">Strategic Partner</span>
          </div>
        </div>
        <p class="partner-desc">The Hans Foundation is one of India's leading philanthropic organisations, working under the vision "Wellness for all, building futures." The Foundation supports marginalised communities across India through programmes in health, livelihood, disability, and education — and brings Force4Good's mission to the Indian corporate sector as our Strategic Partner.</p>
        <a href="https://www.thehansfoundation.org" target="_blank" class="partner-link">
          Visit thehansfoundation.org
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        </a>
      </div>

    </div>
  </div>
</div>

<!-- ── CTA ── -->
<div class="cta-section">
  <div class="cta-inner">
    <h2 class="cta-title">Ready to lead by example?</h2>
    <p class="cta-sub">Join the community of business leaders who are openly sharing their volunteering journey — and inspiring thousands of others to do the same.</p>
    <div class="cta-actions">
      <a href="{{ route('login') }}" class="btn-white">Join the Force</a>
      <a href="{{ route('feed') }}" class="btn-ghost">Explore the feed</a>
    </div>
  </div>
</div>

@push('page_js')
@if (config('services.turnstile.site_key'))
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endif
<script>
  function activateEngagementFromHash() {
    var engagement = window.location.hash === '#brand-engagement-panel' ? 'brand' : window.location.hash === '#employee-engagement-panel' ? 'employee' : null;
    if (!engagement) return;

    var tab = document.querySelector('[data-engagement-tab="' + engagement + '"]');
    if (tab) tab.click();
  }

  document.querySelectorAll('[data-engagement-tab]').forEach(function (tab) {
    tab.addEventListener('click', function () {
      var engagement = tab.dataset.engagementTab;

      document.querySelectorAll('[data-engagement-tab]').forEach(function (item) {
        var isActive = item === tab;
        item.classList.toggle('active', isActive);
        item.setAttribute('aria-selected', isActive ? 'true' : 'false');
      });

      document.getElementById('employee-engagement-panel').hidden = engagement !== 'employee';
      document.getElementById('brand-engagement-panel').hidden = engagement !== 'brand';
    });
  });

  activateEngagementFromHash();
</script>
@endpush
@endsection
