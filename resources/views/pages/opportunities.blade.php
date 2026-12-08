@extends('layouts.app')

@section('title', 'Find Opportunities — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/opportunities.css') }}">
@endpush

@section('content')
<!-- ── HERO ── -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-eyebrow" data-content="opps_eyebrow">Haven't started volunteering yet?</div>
    <h1 class="hero-title" data-content="opps_headline">Find your way in.<br><em data-content="opps_subline">Then come back and join.</em></h1>
  </div>
</section>

<!-- ── OPPORTUNITIES ── -->
<div class="section opportunities-i1">
  <div class="opportunities-i2">

    <div class="opportunities-i3">
      <span class="opportunities-i4" data-region="in">🇮🇳 Showing India</span>
      <span class="opportunities-i5" data-region="au">🇦🇺 Showing Australia</span>
    </div>
    <p class="opportunities-i6" data-content="opps_intro">These are independent, well-established platforms and peak bodies — not run by Force4Good. Find a role that fits, volunteer your hours, then come back and log it here to start earning rank.</p>

    <!-- ===== INDIA ===== -->
    <div data-region="in">

      <div class="opp-group">
        <h2 class="opp-group-title">National matching platforms</h2>
        <p class="opp-group-sub">Search by cause, city and time commitment.</p>
        <div class="opp-list">
          <a href="https://www.ivolunteer.in/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">iVolunteer India <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Corporate &amp; individual volunteering matched to NGOs across India — the same network behind several Force4Good partners.</div>
            </div>
          </a>
          <a href="https://youthforseva.org/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">Youth for Seva <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">One of India's largest volunteering movements, spanning education, health, environment and rural development.</div>
            </div>
          </a>
          <a href="https://www.goodera.com/volunteer-opportunities/india" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">Goodera <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Curated, employer-friendly volunteering activities across causes — built for teams and individuals new to giving.</div>
            </div>
          </a>
          <a href="https://www.giveindia.org/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">GiveIndia <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">India's largest donation platform, vetting 200+ NGOs for credibility — also lists volunteering and skilled-giving options.</div>
            </div>
          </a>
        </div>
      </div>

      <div class="opp-group">
        <h2 class="opp-group-title">Skilled &amp; online volunteering</h2>
        <p class="opp-group-sub">For giving time remotely, or putting a professional skill to use.</p>
        <div class="opp-list">
          <a href="https://www.onlinevolunteering.org/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">UN Volunteers — Online Volunteering <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">UN-run global platform matching skilled remote volunteers to NGOs and UN agencies, including many India-based projects.</div>
            </div>
          </a>
        </div>
      </div>

      <div class="opp-group">
        <h2 class="opp-group-title">Government &amp; youth schemes</h2>
        <p class="opp-group-sub">Structured, large-scale programmes — best suited to students and early-career employees.</p>
        <div class="opp-list">
          <a href="https://nss.gov.in/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">National Service Scheme (NSS) <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Government of India scheme run through colleges and universities — one of the world's largest youth volunteering programmes.</div>
            </div>
          </a>
        </div>
      </div>

    </div>

    <!-- ===== AUSTRALIA ===== -->
    <div class="opportunities-i7" data-region="au">

      <div class="opp-group">
        <h2 class="opp-group-title">National matching platforms</h2>
        <p class="opp-group-sub">Search by cause, location and time commitment, anywhere in Australia.</p>
        <div class="opp-list">
          <a href="https://govolunteer.com.au/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">GoVolunteer <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">An initiative of Volunteering Australia, matching volunteers with opportunities using a national database.</div>
            </div>
          </a>
          <a href="https://www.volunteer.com.au/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">SEEK Volunteer <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Australia's largest source of volunteer opportunities, from one-off events to ongoing roles, at no cost.</div>
            </div>
          </a>
          <a href="https://www.dss.gov.au/volunteering/site/index.html" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">volunteering.gov.au <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Australian Government volunteering portal — a good first stop for finding a role near you.</div>
            </div>
          </a>
        </div>
      </div>

      <div class="opp-group">
        <h2 class="opp-group-title">National &amp; state peak bodies</h2>
        <p class="opp-group-sub">The official volunteering body for your state or territory — good for local roles, advice and training.</p>
        <div class="opp-list">
          <a href="https://www.volunteeringaustralia.org/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">Volunteering Australia <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">The national peak body for volunteering in Australia.</div>
            </div>
          </a>
          <a href="https://www.volunteeringact.org.au/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">VolunteeringACT <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Peak body for volunteering in the Canberra region.</div>
            </div>
          </a>
          <a href="https://www.volunteering.com.au/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">The Centre for Volunteering (NSW) <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Almost 50 years leading volunteering advocacy and support services in New South Wales.</div>
            </div>
          </a>
          <a href="https://www.volunteeringqld.org.au/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">Volunteering Queensland <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Queensland's peak body, representing 300+ member organisations across the state.</div>
            </div>
          </a>
          <a href="https://www.vsant.org.au/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">Volunteering SA&amp;NT <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Peak body for South Australia and the Northern Territory.</div>
            </div>
          </a>
          <a href="https://volunteeringtas.org.au/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">Volunteering Tasmania <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Peak body for volunteering across Tasmania.</div>
            </div>
          </a>
          <a href="https://www.volunteeringvictoria.org.au/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">Volunteering Victoria <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">State peak body for Victoria — advocacy, sector development and volunteering platforms.</div>
            </div>
          </a>
          <a href="https://www.volunteeringwa.org.au/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">Volunteering WA <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Peak body for volunteering in Western Australia, and home of the GoVolunteer helpdesk.</div>
            </div>
          </a>
        </div>
      </div>

      <div class="opp-group">
        <h2 class="opp-group-title">Skilled &amp; online volunteering</h2>
        <p class="opp-group-sub">For giving time remotely, or putting a professional skill to use.</p>
        <div class="opp-list">
          <a href="https://www.vollie.com.au/" target="_blank" rel="noopener" class="opp-row">
            <div class="opp-row-main">
              <div class="opp-row-name">Vollie <span class="opp-arrow">↗</span></div>
              <div class="opp-row-desc">Online volunteering for skilled professionals, Australia-wide.</div>
            </div>
          </a>
        </div>
      </div>

    </div>

  </div>
</div>

<style>
  .opp-group{margin-bottom:42px;}
  .opp-group-title{font-family:'DM Serif Display',serif;font-size:24px;color:#1a1a1a;margin-bottom:4px;}
  .opp-group-sub{font-size:13.5px;color:#999;margin-bottom:16px;}
  .opp-list{display:flex;flex-direction:column;gap:10px;}
  .opp-row{display:block;background:#fff;border:1px solid #ece6dd;border-radius:10px;padding:16px 20px;text-decoration:none;transition:box-shadow .15s,border-color .15s;}
  .opp-row:hover{box-shadow:0 4px 16px rgba(0,0,0,.06);border-color:var(--org);}
  .opp-row-name{font-size:15px;font-weight:700;color:#1a1a1a;margin-bottom:4px;}
  .opp-arrow{color:var(--org-d);font-weight:400;}
  .opp-row-desc{font-size:13px;color:#777;line-height:1.55;}
</style>
<script>
  (function(){
    function applyRegion(){
      var r = 'in';
      try { var u=new URLSearchParams(location.search); if(u.get('region')) r=u.get('region'); else { var s=localStorage.getItem('f4g_region'); if(s) r=s; } } catch(e){}
      document.querySelectorAll('[data-region="in"]').forEach(function(el){ el.style.display = (r === 'in') ? '' : 'none'; });
      document.querySelectorAll('[data-region="au"]').forEach(function(el){ el.style.display = (r === 'au') ? '' : 'none'; });
    }
    applyRegion();
  })();
</script>

<!-- ── CTA ── -->
<section class="opportunities-i8">
  <div class="opportunities-i9">
    <h2 class="opportunities-i10" data-content="opps_cta_headline">Found something?</h2>
    <p class="opportunities-i11" data-content="opps_cta_body">Once you've volunteered — or even before, if you'd rather join now and log it later — come back and join the Force.</p>
    <a class="opportunities-i12" href="{{ route('login') }}">Join the Force →</a>
  </div>
</section>
@endsection
