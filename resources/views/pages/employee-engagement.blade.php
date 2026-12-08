@extends('layouts.app')

@section('title', 'Employee Engagement — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/about.css') }}?v={{ time() }}">
@endpush

@section('content')
<section class="hero">
  <div class="hero-inner">
    <div class="hero-eyebrow">Employee Engagement</div>
    <h1 class="hero-title">Employee Engagement</h1>
  </div>
</section>

<div class="engagement-panel" id="employee-engagement-panel" role="tabpanel">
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

      <div class="eyebrow about-i1">Why participate</div>
      <div class="benefits-grid">
        <div class="benefit-item"><div class="benefit-icon">🧠</div><div class="benefit-text"><strong>Build capability in your Not for Profit partner</strong> by deploying the professional skills of your employees where they're needed most.</div></div>
        <div class="benefit-item"><div class="benefit-icon">🤝</div><div class="benefit-text"><strong>Improve employee engagement</strong> by giving your people a genuine sense of purpose, pride, and community.</div></div>
        <div class="benefit-item"><div class="benefit-icon">💡</div><div class="benefit-text"><strong>Foster innovation</strong> by collaborating with charities aligned to your business offering, sparking fresh thinking and creative problem-solving.</div></div>
        <div class="benefit-item"><div class="benefit-icon">👥</div><div class="benefit-text"><strong>Improve customer centricity</strong> across your teams by learning human-centred design in a real-world setting.</div></div>
        <div class="benefit-item"><div class="benefit-icon">⚡</div><div class="benefit-text"><strong>Build agility</strong> through action learning — helping teams take initiative, move fast, and overcome a fear of failure.</div></div>
        <div class="benefit-item"><div class="benefit-icon">🏗</div><div class="benefit-text"><strong>Break down silos</strong> and improve collaboration across disparate teams who may rarely work together.</div></div>
        <div class="benefit-item"><div class="benefit-icon">🌐</div><div class="benefit-text"><strong>Engage your wider ecosystem</strong> — customers, partners, suppliers and stakeholders — by building trust through shared purpose.</div></div>
        <div class="benefit-item"><div class="benefit-icon">📣</div><div class="benefit-text"><strong>Build your employer brand</strong> by sharing your team's story across HiB's 10,000+ social media followers and your own channels.</div></div>
      </div>
    </div>
  </div>
  @include('pages.partials.contact', ['contactType' => 'employee_engagement'])
</div>
@endsection
