@extends('layouts.app')

@section('title', 'Problems — Force4Good')

@push('page_css')
  <link rel="stylesheet" href="{{ asset('css/pages/problems.css') }}">
@endpush

@section('content')
  <!-- ── HERO ── -->
  <section class="hero">
    <div class="hero-inner">
      <div class="hero-eyebrow" data-content="problems_eyebrow">Why Force4Good exists</div>
      <h1 class="hero-title" data-content="problems_headline">The problems<br><em>we're here to solve</em></h1>
    </div>
  </section>

  <!-- ── PROBLEMS ── -->
  <div class="section problems-i1">
    <div class="problems-i2">

      <!-- PROBLEM 1 -->
      <div class="prob-card">
        <div class="prob-number">01</div>
        <div class="prob-content">
          <div class="prob-shift">
            <span class="prob-from">Only ~30% of employees volunteer</span>
          <svg class="prob-arrow" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            <span class="prob-to" data-content="problems_p1_to">Inspire the other 70%</span>
          </div>
          <p class="prob-text">
            Only approximately <strong>30% of employees volunteer</strong>. How can we inspire the other 70%?
          </p>
        </div>
      </div>

      <!-- PROBLEM 2 -->
      <div class="prob-card">
        <div class="prob-number">02</div>
        <div class="prob-content">
          <div class="prob-shift">
            <span class="prob-from">Smaller NFPs go unheard</span>
          <svg class="prob-arrow" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            <span class="prob-to" data-content="problems_p2_to">Amplify their impact</span>
          </div>
          <p class="prob-text">
          <strong>Smaller NFPs struggle with marketing and telling their story.</strong> Can we amplify their impact and get them more supporters?
          </p>
        </div>
      </div>

      <!-- PROBLEM 3 -->
      <div class="prob-card">
        <div class="prob-number">03</div>
        <div class="prob-content">
          <div class="prob-shift">
            <span class="prob-from">Giving goes untracked</span>
          <svg class="prob-arrow" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            <span class="prob-to" data-content="problems_p3_to">Make giving count</span>
          </div>
          <p class="prob-text">
          <strong>Volunteers and donors don't keep track of their giving.</strong> Employers view volunteer work as a key tiebreaker between otherwise identical candidates. Few donors track how much they have donated through the year — can donations have a bigger impact if they are organised?
          </p>
        </div>
      </div>

      <!-- PROBLEM 4 -->
      <div class="prob-card">
        <div class="prob-number">04</div>
        <div class="prob-content">
          <div class="prob-shift">
            <span class="prob-from">5 million hours of volunteering</span>
            <svg class="prob-arrow" viewBox="0 0 24 24">
              <line x1="5" y1="12" x2="19" y2="12" />
              <polyline points="12 5 19 12 12 19" />
            </svg>
            <span class="prob-to" data-content="problems_p4_to">Make allocation transparent</span>
          </div>

          <p class="prob-text">
            <strong>
              Top 100 companies give away 5 million hours of volunteering time,
              worth Rs.7500 crores.
            </strong>
            Where is it going? Is there a better way to allocate it if we make
            the allocation transparent?
          </p>

          <!-- Muneesh Wadhwa Signature / Attribution -->
          {{-- <div class="prob-signature">
            <p class="prob-text">
              <strong>Muneesh Wadhwa</strong><br>
              Founder<br>
              <strong>
                <a href="http://www.humanityinbusiness.com.au/" target="_blank" rel="noopener noreferrer">
                  Humanity in Business
                </a>
              </strong><br>
              <em>Leadership as a Force for Good</em>
            </p>

            <p class="prob-text">
              <strong>
                <a href="https://thehansfoundation.org/" target="_blank" rel="noopener noreferrer">
                  Advisor, The Hans Foundation
                </a>
              </strong>
            </p>

            <p class="prob-text">
              <strong>Aus:</strong>
              <a href="tel:+61424033909">+61424033909</a>
            </p>

            <p class="prob-text">
              <strong>Ind:</strong>
              <a href="tel:+917400181969">+917400181969</a>
            </p>

            <p class="prob-text">
              <strong>
                <a href="https://www.linkedin.com/in/muneeshwadhwasydney/" target="_blank" rel="noopener noreferrer">
                  Connect on LinkedIn
                </a>
              </strong>
            </p>

            <p class="prob-text">
              <strong>
                <a href="https://www.smh.com.au/lifestyle/firms-of-endearment-20130705-2pfzs.html" target="_blank"
                  rel="noopener noreferrer">
                  Read About Us in the SMH
                </a>
              </strong>
            </p>
          </div> --}}

        </div>
      </div>

    </div>
  </div>

  <!-- ── CTA ── -->
  <section class="problems-i3">
    <div class="problems-i4">
      <h2 class="problems-i5" data-content="problems_cta_headline">Be part of the solution</h2>
    <p class="problems-i6">Every founding member helps turn these problems into progress. Join the first cohort building a culture where every volunteer's time is recorded, recognised and celebrated.</p>
      <a class="problems-i7" href="{{ route('login') }}" data-content="problems_cta_btn">Become a founding member →</a>
    </div>
  </section>
@endsection
