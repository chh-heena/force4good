@extends('layouts.app')

@section('title', 'Rewards — Force4Good')

@push('page_css')
  <link rel="stylesheet" href="{{ asset('css/pages/rewards.css') }}?v={{ time() }}">
@endpush

@section('content')
  <!-- ── HERO ── -->
  <style>
    .rw-wrap {
      max-width: 1060px;
      margin: 0 auto;
      padding: 0 24px;
    }

    .rw-hero {
      background: linear-gradient(150deg, #12264a, #1a3568 55%, #234a86);
      color: #fff;
      padding: 64px 24px 70px;
      text-align: center;
    }

    .rw-eyebrow {
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .18em;
      text-transform: uppercase;
      color: #F7941D;
      margin-bottom: 14px;
    }

    .rw-hero h1 {
      font-family: 'DM Serif Display', serif;
      font-size: 46px;
      line-height: 1.05;
      margin: 0 0 16px;
    }

    .rw-hero h1 em {
      color: #F7941D;
      font-style: normal;
    }

    .rw-hero p {
      font-size: 17px;
      color: rgba(255, 255, 255, .9);
      max-width: 620px;
      margin: 0 auto 22px;
      line-height: 1.55;
    }

    .rw-pill {
      display: inline-block;
      background: rgba(255, 255, 255, .1);
      border: 1px solid rgba(255, 255, 255, .3);
      border-radius: 30px;
      padding: 7px 18px;
      font-size: 13px;
      font-weight: 700;
      margin-bottom: 26px;
    }

    .rw-cta {
      display: inline-block;
      background: #F7941D;
      color: #fff;
      font-weight: 700;
      font-size: 16px;
      text-decoration: none;
      padding: 14px 32px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(247, 148, 29, .35);
    }

    .rw-sec {
      padding: 52px 0;
    }

    .rw-sec h2 {
      font-family: 'DM Serif Display', serif;
      font-size: 30px;
      color: #1a3568;
      text-align: center;
      line-height: 1.15;
      margin: 0 0 10px;
    }

    .rw-sec .lead {
      font-size: 16px;
      color: #5a6b72;
      text-align: center;
      max-width: 680px;
      margin: 0 auto 34px;
      line-height: 1.6;
    }

    .rw-principle {
      background: #FEF6EC;
      border: 1px solid #FDDCAB;
      border-radius: 18px;
      padding: 30px 34px;
      text-align: center;
      max-width: 760px;
      margin: 0 auto;
    }

    .rw-principle .big {
      font-family: 'DM Serif Display', serif;
      font-size: 26px;
      color: #C4720D;
      margin-bottom: 10px;
    }

    .rw-principle p {
      font-size: 15px;
      color: #444;
      line-height: 1.6;
      margin: 0;
    }

    /* ladder */
    .rw-ladder {
      display: flex;
      flex-direction: column;
      gap: 16px;
      position: relative;
    }

    .rw-rank {
      display: flex;
      gap: 20px;
      align-items: stretch;
      background: #fff;
      border: 1px solid #ede8e1;
      border-radius: 18px;
      padding: 22px 24px;
      box-shadow: 0 1px 4px rgba(0, 0, 0, .05);
      position: relative;
    }

    .rw-rank .medal {
      flex-shrink: 0;
      width: 62px;
      height: 62px;
      border-radius: 50%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 800;
      font-family: 'DM Sans', sans-serif;
      line-height: 1;
    }

    .rw-rank .medal .n {
      font-size: 21px;
    }

    .rw-rank .medal .t {
      font-size: 8px;
      letter-spacing: .08em;
      text-transform: uppercase;
      margin-top: 2px;
      opacity: .85;
    }

    .rw-rank .body {
      flex: 1;
    }

    .rw-rank .rk-name {
      font-family: 'DM Serif Display', serif;
      font-size: 21px;
      color: #1a1a1a;
      line-height: 1;
    }

    .rw-rank .rk-earn {
      font-size: 13.5px;
      color: #5a6b72;
      margin: 5px 0 12px;
    }

    .rw-rank .rk-earn b {
      color: #1a3568;
    }

    .kit {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
    }

    .kit-item {
      width: 255px;
      text-align: center;
    }

    .kit-item .thumb {
      width: 255px;
      height: 220px;
      background: #fff;
      border: 1px solid #ece6dd;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 8px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
    }

    .kit-item .thumb svg {
      width: 100%;
      height: 100%;
    }

    .kit-item .thumb img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      border-radius: 8px;
    }

    .kit-item .lbl {
      font-size: 11.5px;
      color: #444;
      margin-top: 7px;
      line-height: 1.3;
      font-weight: 600;
      display: block;
    }

    .rk-tag {
      position: absolute;
      top: 18px;
      right: 20px;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
      border-radius: 20px;
      padding: 3px 10px;
    }

    .tag-emp {
      background: #E6F6F4;
      color: #0a5f56;
      border: 1px solid #a8ddd7;
    }

    .tag-gold {
      background: #fdf3d6;
      color: #946c00;
      border: 1px solid #f0d98a;
    }

    .tag-buy {
      background: #EEF2FB;
      color: #1a3568;
      border: 1px solid #c7d3ec;
    }

    /* flywheel */
    .rw-flow {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 14px;
    }

    .rw-flow .step {
      background: #fff;
      border: 1px solid #ede8e1;
      border-radius: 16px;
      padding: 20px;
      text-align: center;
    }

    .rw-flow .step .num {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: #1a3568;
      color: #fff;
      font-weight: 800;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 10px;
      font-size: 14px;
    }

    .rw-flow .step h4 {
      font-size: 14px;
      color: #1a3568;
      margin: 0 0 5px;
    }

    .rw-flow .step p {
      font-size: 12.5px;
      color: #666;
      line-height: 1.45;
      margin: 0;
    }

    .rw-emp {
      background: #1a3568;
      color: #fff;
      border-radius: 18px;
      padding: 30px 34px;
      display: flex;
      gap: 22px;
      align-items: center;
      flex-wrap: wrap;
    }

    .rw-emp .ic {
      font-size: 40px;
    }

    .rw-emp h3 {
      font-family: 'DM Serif Display', serif;
      font-size: 22px;
      margin: 0 0 6px;
    }

    .rw-emp p {
      margin: 0;
      font-size: 14.5px;
      color: rgba(255, 255, 255, .9);
      line-height: 1.55;
      flex: 1;
      min-width: 260px;
    }

    .rw-emp p b {
      color: #ffd76a;
    }

    .rw-donor {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      justify-content: center;
    }

    .rw-donor .d {
      flex: 1 1 200px;
      max-width: 240px;
      background: #E6F6F4;
      border: 1px solid #a8ddd7;
      border-radius: 16px;
      padding: 18px;
      text-align: center;
    }

    .rw-donor .d .rk {
      font-family: 'DM Serif Display', serif;
      font-size: 18px;
      color: #0a5f56;
    }

    .rw-donor .d .e {
      font-size: 12.5px;
      color: #3a6b63;
      margin-top: 6px;
      line-height: 1.4;
    }

    @media(max-width:760px) {
      .rw-hero h1 {
        font-size: 34px;
      }

      .rw-flow {
        grid-template-columns: 1fr 1fr;
      }

      .rw-rank {
        flex-direction: column;
        align-items: center;
        gap: 12px;
        text-align: center;
      }

      .rw-rank .body {
        width: 100%;
      }

      .rw-rank .kit {
        justify-content: center;
      }

      .rk-tag {
        position: static;
        display: inline-block;
        margin-top: 8px;
      }
    }
  </style>

  <section class="rw-hero">
    <div class="rw-eyebrow">Rewards · The Force</div>
    <h1 data-content="rewards_hero_headline">Join the Force.<br data-content="rewards_hero_subline"><em>Earn your
        Stripes.</em></h1>
        @guest
          <a href="{{ route('login') }}" class="rw-cta">Join the Force →</a>
        @endguest
  </section>

  <div class="rw-wrap">

    <!-- ladder -->
    @php $rankList = $ranks->values(); @endphp
    <div class="rw-sec rewards-i1">
      <div class="rw-ladder">
        @foreach ($rankList as $key => $rank)
          <div class="rw-rank">
            <!-- <div class="medal " style="background-color: {{ $rank->background_color }};"><span
                class="n">{{ $rank->level }}</span><span class="t">Rank</span></div> -->
            <div class="body">
              <div class="rk-name">{{ $rank->name }}</div>
              <div class="rk-earn">
                Earn it by: <b>
                  @if($rank->earnCriteriaLabel())
                    {{ $rank->earnCriteriaLabel() }}
                  @elseif($key == 0)
                    joining the platform and 5 shares on social media
                  @else
                    ~{{ $rank->hours_required }} hrs
                  @endif
                </b>
              </div>
              <div class="kit">
                <div class="kit-item">
                  <div class="thumb"><img src="{{ $rank->imageUrl() }}" alt=""></div><span
                    class="lbl">{{ $rank->kit_item ?? 'Digital badge' }}</span>
                </div>
              </div>
            </div>
          </div>
        @endforeach
        <!-- <div class="rw-rank" >

            <div class="medal rewards-i2"><span class="n">{{ $rankList->get(0)?->level ?? 1 }}</span><span class="t">Rank</span></div>
            <div class="body">
              <div class="rk-name">{{ $rankList->get(0)?->name ?? 'Recruit' }}</div>
              <div class="rk-earn">Earn it by: <b>{{ $rankList->get(0)?->earnCriteriaLabel() ?? 'joining the platform and 5 shares on social media' }}</b>.</div>
              <div class="kit"><div class="kit-item"><div class="thumb"><svg viewBox="0 0 140 140" xmlns="http://www.w3.org/2000/svg" font-family="Arial,sans-serif"><path d="M58,96 L52,120 L63,113 L70,121 L77,113 L88,120 L82,96 Z" fill="#C4720D"/><circle cx="70" cy="66" r="36" fill="#FEF6EC" stroke="#F7941D" stroke-width="3"/><rect x="53" y="49" width="34" height="34" rx="8.8" fill="#F7941D" stroke="#C4720D" stroke-width="1.02"/><path d="M63.9,64.3 L70.0,58.2 L76.1,64.3" fill="none" stroke="#fff" stroke-width="1.70" stroke-linecap="round" stroke-linejoin="round"/><path d="M63.9,67.7 L70.0,61.6 L76.1,67.7" fill="none" stroke="#fff" stroke-width="1.70" stroke-linecap="round" stroke-linejoin="round"/><path d="M63.9,71.1 L70.0,65.0 L76.1,71.1" fill="none" stroke="#fff" stroke-width="1.70" stroke-linecap="round" stroke-linejoin="round"/><text x="70.0" y="77.2" font-size="10.5" font-weight="900" fill="#fff" text-anchor="middle" font-family="Arial,sans-serif">F4G</text></svg></div><span class="lbl">{{ $rankList->get(0)?->kit_item ?? 'Digital badge' }}</span></div></div>
            </div>
          </div>

          <div class="rw-rank" >
            <div class="medal rewards-i3"><span class="n">{{ $rankList->get(1)?->level ?? 2 }}</span><span class="t">Rank</span></div>
            <div class="body">
              <div class="rk-name">{{ $rankList->get(1)?->name ?? 'Volunteer' }}</div>
              <div class="rk-earn">Earn it by: <b>{{ $rankList->get(1)?->earnCriteriaLabel() ?? '~8 hrs' }}</b>.</div>
              <div class="kit"><div class="kit-item"><div class="thumb"><img src="data:image/jpeg;base64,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" alt="Round lapel pin" loading="lazy"/></div><span class="lbl">{{ $rankList->get(1)?->kit_item ?? 'Round lapel pin' }}</span></div></div>
            </div>
          </div>

          <div class="rw-rank" >
            <div class="medal rewards-i4"><span class="n">{{ $rankList->get(2)?->level ?? 3 }}</span><span class="t">Rank</span></div>
            <div class="body">
              <div class="rk-name">{{ $rankList->get(2)?->name ?? 'Changemaker' }}</div>
              <div class="rk-earn">Earn it by: <b>{{ $rankList->get(2)?->earnCriteriaLabel() ?? '5 days / 40 hrs' }}</b>.</div>
              <div class="kit"><div class="kit-item"><div class="thumb"><img src="data:image/jpeg;base64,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" alt="Cap" loading="lazy"/></div><span class="lbl">{{ $rankList->get(2)?->kit_item ?? 'Cap' }}</span></div></div>
            </div>
          </div>

          <div class="rw-rank" >
            <div class="medal rewards-i5"><span class="n">{{ $rankList->get(3)?->level ?? 4 }}</span><span class="t">Rank</span></div>
            <div class="body">
              <div class="rk-name">{{ $rankList->get(3)?->name ?? 'Champion' }}</div>
              <div class="rk-earn">Earn it by: <b>{{ $rankList->get(3)?->earnCriteriaLabel() ?? '10 days / 80 hrs' }}</b>.</div>
              <div class="kit"><div class="kit-item"><div class="thumb"><img src="data:image/jpeg;base64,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" alt="T-shirt" loading="lazy"/></div><span class="lbl">{{ $rankList->get(3)?->kit_item ?? 'T-shirt' }}</span></div></div>
            </div>
          </div>

          <div class="rw-rank" >
            <div class="medal rewards-i6"><span class="n">{{ $rankList->get(4)?->level ?? 5 }}</span><span class="t">Rank</span></div>
            <div class="body">
              <div class="rk-name">{{ $rankList->get(4)?->name ?? 'Force Leader' }}</div>
              <div class="rk-earn">Earn it by: <b>{{ $rankList->get(4)?->earnCriteriaLabel() ?? '25 days' }}</b>.</div>
              <div class="kit"><div class="kit-item"><div class="thumb"><img src="data:image/jpeg;base64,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" alt="Cup" loading="lazy"/></div><span class="lbl">{{ $rankList->get(4)?->kit_item ?? 'Cup' }}</span></div></div>
            </div>
          </div>

          <div class="rw-rank rewards-i7">
            <div class="medal rewards-i8"><span class="n">{{ $rankList->get(5)?->level ?? 6 }}</span><span class="t">Legend</span></div>
            <div class="body">
              <div class="rk-name">{{ $rankList->get(5)?->name ?? 'Legend' }}</div>
              <div class="rk-earn">Earn it by: <b>{{ $rankList->get(5)?->earnCriteriaLabel() ?? '50+ days' }}</b>.</div>
              <div class="kit"><div class="kit-item"><div class="thumb"><img src="data:image/jpeg;base64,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" alt="Hoodie" loading="lazy"/></div><span class="lbl">{{ $rankList->get(5)?->kit_item ?? 'Hoodie' }}</span></div></div>
            </div>
          </div>

          <div class="rw-rank rewards-i7">
            <div class="medal rewards-i9"><span class="n">{{ $rankList->get(6)?->level ?? 7 }}</span><span class="t">Legend</span></div>
            <div class="body">
              <div class="rk-name">{{ $rankList->get(6)?->name ?? 'Force of Nature' }}</div>
              <div class="rk-earn">Earn it by: <b>{{ $rankList->get(6)?->earnCriteriaLabel() ?? '100+ days' }}</b>.</div>
              <div class="kit"><div class="kit-item"><div class="thumb"><img src="data:image/jpeg;base64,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" alt="Laptop bag" loading="lazy"/></div><span class="lbl">{{ $rankList->get(6)?->kit_item ?? 'Laptop bag' }}</span></div></div>
            </div>
          </div> -->

      </div>
    </div>

    <!-- employer -->
    <div class="rw-sec rewards-i10" id="contact">
      <div class="rw-emp rewards-i11">
        <div class="rewards-i12">
          <div class="ic">🏢</div>
          <p class="rewards-i13" data-content-html="true"><b data-content="rewards_employer_headline">Recognise your team
              or employees as a Force4Good for volunteering their time.</b> <span data-content="rewards_employer_body">Get
              in touch for purchasing the relevant rewards and other recognition activities.</span></p>
        </div>
        <!-- Contact form -->
        <div class="rewards-i14" id="emp-form">
          <div class="rewards-i15">GET IN TOUCH</div>
          <form method="POST" action="{{ route('rewards.enquiry.store') }}">
            @csrf
            <div class="rewards-i16">
              <div>
                <label class="rewards-i17">Full name *</label>
                <input class="rewards-i18" id="emp-name" name="name" type="text" value="{{ old('name') }}"
                  placeholder="e.g. Priya Mehta" required onfocus="this.style.borderColor='#ffd76a'"
                  onblur="this.style.borderColor='rgba(255,255,255,.2)'">
              </div>
              <div>
                <label class="rewards-i17">Job title *</label>
                <input class="rewards-i18" id="emp-title" name="job_title" type="text" value="{{ old('job_title') }}"
                  placeholder="e.g. Head of CSR" required onfocus="this.style.borderColor='#ffd76a'"
                  onblur="this.style.borderColor='rgba(255,255,255,.2)'">
              </div>
              <div>
                <label class="rewards-i17">Company *</label>
                <input class="rewards-i18" id="emp-company" name="company" type="text" value="{{ old('company') }}"
                  placeholder="e.g. Unilever" required onfocus="this.style.borderColor='#ffd76a'"
                  onblur="this.style.borderColor='rgba(255,255,255,.2)'">
              </div>
              <div>
                <label class="rewards-i17">Email address *</label>
                <input class="rewards-i18" id="emp-email" name="email" type="email" value="{{ old('email') }}"
                  placeholder="you@company.com" required onfocus="this.style.borderColor='#ffd76a'"
                  onblur="this.style.borderColor='rgba(255,255,255,.2)'">
              </div>
              <div class="rewards-i19">
                <label class="rewards-i17">Phone number</label>
                <input class="rewards-i18" id="emp-phone" name="phone" type="tel" value="{{ old('phone') }}"
                  placeholder="e.g. +91 98765 43210" onfocus="this.style.borderColor='#ffd76a'"
                  onblur="this.style.borderColor='rgba(255,255,255,.2)'">
              </div>
            </div>
            @if($errors->any())
              <div class="rewards-i21" style="display:block;color:#ffb4b4">{{ $errors->first() }}</div>
            @endif
            <button class="rewards-i20" type="submit">Send enquiry →</button>
          </form>
          <div class="rewards-i21" id="emp-confirm" @if(session('status')) style="display:block" @endif>✅
            {{ session('status', "Thank you! We'll be in touch within 2 business days.") }}
          </div>
        </div>
      </div>
    </div>

    <!-- flywheel -->
    <div class="rw-sec">
      <div class="rw-flow">
        <div class="step">
          <div class="num">1</div>
          <h4>Do good</h4>
          <p>Volunteer a day or back a cause — verified on the platform.</p>
        </div>
        <div class="step">
          <div class="num">2</div>
          <h4>Earn your rank</h4>
          <p>Unlock a badge and the kit that comes with it.</p>
        </div>
        <div class="step">
          <div class="num">3</div>
          <h4>Wear &amp; share it</h4>
          <p>Show your colours. Every badge unlock is a shareable moment.</p>
        </div>
        <div class="step">
          <div class="num">4</div>
          <h4>Peers enlist</h4>
          <p>“How do I get that?” Your people become our recruiters.</p>
        </div>
      </div>
    </div>


    <!-- cta -->
    <!-- <div class="rw-sec rewards-i22">
      <div class="rewards-i23">
        <a href="{{ route('login') }}" class="rw-cta rewards-i24">Join the Force →</a>
      </div>
    </div> -->

  </div>
  
@endsection