@extends('layouts.app')

@section('title', 'Brand Engagement — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/about.css') }}?v={{ time() }}">
@endpush

@section('content')
<section class="hero">
  <div class="hero-inner">
    <div class="hero-eyebrow">Brand Engagement</div>
    <h1 class="hero-title">Brand Engagement</h1>
  </div>
</section>

<div class="engagement-panel" id="brand-engagement-panel" role="tabpanel">
  <div class="sp-hero">
    <div class="sp-in">
      <h1>Your people are more<br>credible than your brand.</h1>
      <p class="sp-deck">We film your employees' volunteering stories and put them where they count — and your company joins Force4Good.biz, where the hours behind the story are verified.</p>
    </div>
  </div>
  <div class="sp-wrap">
    <section class="sp-sec sp-premise">
      <h2>Nobody believes a company that praises itself. They do believe the people who work there.</h2>
      <p>Your social impact is real. The problem is the narrator. The moment the story comes from an employee instead of a brand channel, it clears a credibility bar your corporate account cannot.</p>
      <div class="sp-facts">
        <div class="sp-fact">
          <div class="n">3×</div>
          <div class="t">more likely to trust company information from an employee than from the CEO.</div>
          <div class="s"><a href="https://business.linkedin.com/content/dam/me/business/en-us/elevate/Resources/pdf/official-guide-to-employee-advocacy-ebook.pdf" target="_blank" rel="noopener">LinkedIn, Guide to Employee Advocacy →</a></div>
        </div>
        <div class="sp-fact">
          <div class="n">10×</div>
          <div class="t">more connections across your employees' networks than your company page has followers.</div>
          <div class="s"><a href="https://business.linkedin.com/content/dam/me/business/en-us/elevate/Resources/pdf/official-guide-to-employee-advocacy-ebook.pdf" target="_blank" rel="noopener">LinkedIn, Guide to Employee Advocacy →</a></div>
        </div>
      </div>
    </section>

    <div class="sp-split-h"><div class="k">Two reasons to call us</div></div>

    <div class="sp-split">
      <div class="sp-col">
        <div class="who">For Corporate Communications &amp; External Affairs</div>
        <h3>Proof, not assertion.</h3>
        <p class="sub">Turn a reporting obligation into something stakeholders actually watch and believe.</p>
        <ul>
          <li><b>Credibility you can't self-declare</b> — impact told by the people who did it, not by the brand claiming it.</li>
          <li><b>Substance behind ESG reporting</b> — verified hours and named partners, not a paragraph in a PDF.</li>
          <li><b>Reach beyond your own channels</b> — employees and NFP partners carry the story further than the corporate page.</li>
          <li><b>A defence against greenwashing scepticism</b> — evidence, dated and attributable.</li>
          <li><b>Stronger community and partner relationships</b> — your NFPs get visibility they can't buy.</li>
        </ul>
        <div class="sp-anchor"><b>Human stories are the gap</b>LinkedIn Creative Labs analysed 13,000+ B2B video ads and found only 7% contained any human emotion. <a href="https://searchengineland.com/linkedin-study-b2b-video-ads-engagement-lift-458873" target="_blank" rel="noopener">See the study →</a></div>
      </div>

      <div class="sp-col hr">
        <div class="who">For HR, Talent &amp; Employer Branding</div>
        <h3>Showcase your Employee Value Proposition</h3>
        <p class="sub">Candidates discount what you say about your culture. They don't discount your employees.</p>
        <ul>
          <li><b>EVP proof for candidates</b> — culture shown by employees, at the moment candidates are checking if it's real.</li>
          <li><b>Lower cost per hire</b> — organic, credible content reduces reliance on paid channels and agencies.</li>
          <li><b>Retention and pride</b> — recognition makes people stay and brings colleagues into the programme.</li>
          <li><b>Higher volunteering participation</b> — visible recognition is what grows a programme without more budget.</li>
          <li><b>Content your TA team can reuse</b> — careers pages, offers, onboarding, campus.</li>
        </ul>
        <div class="sp-anchor"><b>Hiring keeps getting more expensive</b>Executive cost per hire has more than doubled since 2017. Every candidate you attract on reputation is one you did not have to buy. <a href="https://www.shrm.org/content/dam/en/shrm/research/2025-recruiting-benchmarking-report.pdf" target="_blank" rel="noopener">SHRM 2025 Recruiting Benchmarking Report →</a></div>
      </div>
    </div>
  </div>
</div>

@include('pages.partials.contact', ['contactType' => 'brand_engagement'])
@endsection
