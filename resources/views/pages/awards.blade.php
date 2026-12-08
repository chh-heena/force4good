@extends('layouts.app')

@section('title', 'Awards & Recognition — Force4Good')

@section('content')
  <style>
    .aw-wrap {
      max-width: 1060px;
      margin: 0 auto;
      padding: 0 24px;
    }

    .aw-hero {
      background: linear-gradient(150deg, #12264a, #1a3568 55%, #234a86);
      color: #fff;
      padding: 64px 24px 70px;
      text-align: center;
    }

    .aw-eyebrow {
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .18em;
      text-transform: uppercase;
      color: #F7941D;
      margin-bottom: 14px;
    }

    .aw-hero h1 {
      font-family: 'DM Serif Display', serif;
      font-size: 46px;
      line-height: 1.05;
      margin: 0 0 16px;
    }

    .aw-hero h1 em {
      color: #F7941D;
      font-style: normal;
    }

    .aw-hero p {
      font-size: 17px;
      color: rgba(255, 255, 255, .9);
      max-width: 620px;
      margin: 0 auto 22px;
      line-height: 1.55;
    }

    .aw-sec {
      padding: 52px 0;
    }

    .aw-sec h2 {
      font-family: 'DM Serif Display', serif;
      font-size: 30px;
      color: #1a3568;
      text-align: center;
      line-height: 1.15;
      margin: 0 0 10px;
    }

    .aw-sec .lead {
      font-size: 16px;
      color: #5a6b72;
      text-align: center;
      max-width: 680px;
      margin: 0 auto 34px;
      line-height: 1.6;
    }

    .aw-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 24px;
    }

    .aw-card {
      background: #fff;
      border: 1px solid #ede8e1;
      border-radius: 18px;
      padding: 24px;
      box-shadow: 0 1px 4px rgba(0, 0, 0, .05);
    }

    .aw-card .photo {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 16px;
    }

    .aw-card .name {
      font-family: 'DM Serif Display', serif;
      font-size: 20px;
      color: #1a1a1a;
      margin-bottom: 4px;
    }

    .aw-card .title {
      font-size: 14px;
      color: #5a6b72;
      margin-bottom: 12px;
    }

    .aw-card .company {
      font-size: 13px;
      color: #7a8b92;
      margin-bottom: 16px;
    }

    .aw-card .cert-img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 16px;
      background: #f5f5f5;
    }

    .aw-card .btn-group {
      display: flex;
      gap: 12px;
    }

    .aw-card .btn {
      flex: 1;
      padding: 10px 16px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      text-align: center;
      text-decoration: none;
      cursor: pointer;
      border: none;
    }

    .aw-card .btn-accept {
      background: #10b981;
      color: #fff;
    }

    .aw-card .btn-decline {
      background: #ef4444;
      color: #fff;
    }

    .aw-card .btn-accept:hover {
      background: #059669;
    }

    .aw-card .btn-decline:hover {
      background: #dc2626;
    }

    .aw-card .badge {
      display: inline-block;
      background: #E6F6F4;
      color: #0a5f56;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
      border-radius: 20px;
      padding: 4px 10px;
      margin-bottom: 8px;
    }

    .aw-card .pending {
      background: #fef3c7;
      color: #92400e;
    }

    .aw-card .accepted {
      background: #d1fae5;
      color: #065f46;
    }

    .aw-card .declined {
      background: #fee2e2;
      color: #991b1b;
    }

    .aw-card .hours {
      font-size: 13px;
      color: #1a3568;
      font-weight: 600;
      margin-bottom: 12px;
    }

    .aw-photos {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 16px;
    }

    .aw-photo {
      margin: 0;
      background: #fff;
      border: 1px solid #ede8e1;
      border-radius: 14px;
      overflow: hidden;
    }

    .aw-photo img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      display: block;
    }

    .aw-photo figcaption {
      padding: 10px 12px;
      font-size: 13px;
      color: #5a6b72;
    }

    .aw-empty {
      text-align: center;
      padding: 28px 16px;
      color: #5a6b72;
      background: #fff;
      border: 1px dashed #ede8e1;
      border-radius: 14px;
    }

    @media(max-width:760px) {
      .aw-hero h1 {
        font-size: 34px;
      }

      .aw-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>

  <section class="aw-hero">
    <div class="aw-eyebrow">Awards & Recognition</div>
    <h1>The Hans Foundation <em>Force4Good Hackathon</em></h1>
    <p>These attendees volunteered with The Hans Foundation and are recognised for their 8 hour contribution</p>
  </section>

  <div class="aw-wrap">

    <div class="aw-sec">

      @if ($activities->isNotEmpty())
        <div class="aw-grid">
          @foreach ($activities as $activity)
            @php
              $volunteer = $activity->volunteer;
              $status = $volunteer->communityJoinStatus();
            @endphp
            <div class="aw-card">
              @if ($volunteer->photoUrl())
                <img src="{{ $volunteer->photoUrl() }}" alt="{{ $volunteer->name }}" class="photo">
              @endif
              <div class="name">{{ $volunteer->name }}</div>
              <div class="title">{{ $volunteer->job_title }}</div>
              <div class="company">{{ $volunteer->company->name ?? 'Independent' }}</div>
              <div class="hours">{{ $activity->recognisedHoursLabel() }}</div>
              <span class="badge {{ $status }}">{{ ucfirst($status) }}</span>
              @if ($activity->certificateUrl())
                <a href="{{ route('volunteers.show', $volunteer) }}">
                  <img src="{{ $activity->certificateUrl() }}" alt="Force4Good certificate for {{ $volunteer->name }}" class="cert-img">
                </a>
              @endif
              @if ($status === 'accepted')
                <div class="btn" style="background:#d1fae5;color:#065f46;">Joined the community</div>
              @endif
            </div>
          @endforeach
        </div>
      @else
        <div class="aw-empty">No certificates awarded yet. Check back soon.</div>
      @endif
    </div>
  </div>

@endsection

