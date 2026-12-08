@extends('layouts.app')

@section('title', 'Terms of Service — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/terms.css') }}">
@endpush

@section('content')
<!-- HERO -->
<div class="page-hero">
  <div class="page-hero-inner">
    <div class="page-hero-eyebrow">Legal</div>
    <h1>Terms &amp; Conditions</h1>
    <div class="page-hero-meta">
      <span>📅 Effective date: 1 June 2026</span>
      <span>📝 Last updated: 5 October 2026</span>
      <span>🌍 Applies to all Force4Good members</span>
    </div>
  </div>
</div>

<!-- MAIN -->
<div class="main-wrap">

  <!-- TOC -->
  <aside class="toc">
    <div class="toc-title">Contents</div>
    <ul class="toc-list">
      <li class="toc-item"><a href="#s1" class="toc-link">1. About Force4Good</a></li>
      <li class="toc-item"><a href="#s2" class="toc-link">2. Key definitions</a></li>
      <li class="toc-item"><a href="#s3" class="toc-link">3. Eligibility</a></li>
      <li class="toc-item"><a href="#s4" class="toc-link">4. Your volunteer profile</a></li>
      <li class="toc-item"><a href="#s5" class="toc-link">5. NFP verification</a></li>
      <li class="toc-item"><a href="#s6" class="toc-link">6. Hours &amp; badge system</a></li>
      <li class="toc-item"><a href="#s7" class="toc-link">7. Content you post</a></li>
      <li class="toc-item"><a href="#s8" class="toc-link">8. Social sharing</a></li>
      <li class="toc-item"><a href="#s9" class="toc-link">9. Community standards</a></li>
      <li class="toc-item"><a href="#s10" class="toc-link">10. Privacy &amp; data</a></li>
      <li class="toc-item"><a href="#s11" class="toc-link">11. Intellectual property</a></li>
      <li class="toc-item"><a href="#s12" class="toc-link">12. Disclaimers</a></li>
      <li class="toc-item"><a href="#s13" class="toc-link">13. Termination</a></li>
      <li class="toc-item"><a href="#s14" class="toc-link">14. Governing law</a></li>
      <li class="toc-item"><a href="#s15" class="toc-link">15. Contact us</a></li>
    </ul>
    <div class="toc-divider"></div>
    <div class="toc-updated">Version 1.0 · 2026/27</div>
  </aside>

  <!-- CONTENT -->
  <div class="content">

    <!-- Mission banner -->
    <div class="mission-banner">
      <div class="mission-banner-icon">🌍</div>
      <div class="mission-banner-text">
        <strong>Our purpose shapes everything in these terms.</strong> Force4Good exists to inspire every employee to give time to the community, by recognising volunteers who are already doing so. These Terms are designed to protect that mission, the volunteers who drive it, and the Not for Profits who benefit from it. Please read them — they matter.
      </div>
    </div>

    <!-- ── 1 ── -->
    <div class="section" id="s1">
      <h2 class="section-heading"><span class="section-num">1</span>About Force4Good</h2>
      <p>Force4Good ("the Platform", "we", "us", "our") is a community platform operated by <strong>Humanity in Business</strong>, in strategic partnership with <strong>The Hans Foundation</strong>. Our mission is to inspire more employees to create social impact by publicly recognising the volunteers already doing so.</p>
      <p>Force4Good is a public-facing community — not a recruitment tool, not an advertising platform. Every feature of this Platform exists in service of one goal: getting more hours of skilled, passionate human energy flowing into the communities and Not for Profits that need it most.</p>
      <p>By registering as a volunteer or using any feature of this Platform, you agree to these Terms & Conditions in full. If you do not agree, please do not register or use the Platform.</p>
    </div>
    <div class="section-divider"></div>

    <!-- ── 2 ── -->
    <div class="section" id="s2">
      <h2 class="section-heading"><span class="section-num">2</span>Key definitions</h2>
      <table class="def-table">
        <thead><tr><th>Term</th><th>Meaning</th></tr></thead>
        <tbody>
          <tr><td>"Platform"</td><td>The Force4Good website and all its features, pages, and services.</td></tr>
          <tr><td>"Volunteer" / "Member"</td><td>Any individual who has registered a profile on the Platform.</td></tr>
          <tr><td>"NFP"</td><td>A Not for Profit organisation, registered charity, or community organisation that a volunteer has supported.</td></tr>
          <tr><td>"Activity"</td><td>A post uploaded by a Volunteer describing a volunteering experience, including photos, descriptions, NFP details, and hours given.</td></tr>
          <tr><td>"Confirmation Letter"</td><td>A written document from an NFP confirming the time a Volunteer contributed, uploaded as verification.</td></tr>
          <tr><td>"Hours Record"</td><td>The cumulative total of verified volunteering hours attributed to a Member on the Platform.</td></tr>
          <tr><td>"Badge"</td><td>A recognition award displayed on a Member's profile, earned by reaching defined thresholds of volunteering hours or social sharing activity.</td></tr>
          <tr><td>"Sharing Score"</td><td>A metric tracking the number of times a Member has shared another volunteer's Activity to an external social media platform.</td></tr>
          <tr><td>"HiB"</td><td>Humanity in Business, the organisation that operates Force4Good.</td></tr>
          <tr><td>"THF"</td><td>The Hans Foundation, Strategic Partner of Force4Good.</td></tr>
        </tbody>
      </table>
    </div>
    <div class="section-divider"></div>

    <!-- ── 3 ── -->
    <div class="section" id="s3">
      <h2 class="section-heading"><span class="section-num">3</span>Eligibility &amp; registration</h2>

      <div class="sub-heading">Who can join</div>
      <ul class="key-list">
        <li>You must be 18 years of age or older to register on Force4Good.</li>
        <li>You must be currently employed by, or have recently been employed by, a registered company or organisation.</li>
        <li>You must have genuinely volunteered time to a qualifying NFP — Force4Good is not for future commitments; it recognises work already done.</li>
        <li>You must agree to these Terms in full before submitting your registration.</li>
      </ul>

      <div class="sub-heading">What you agree to when registering</div>
      <p>By completing the registration form and ticking the consent checkbox, you confirm that:</p>
      <ul class="key-list">
        <li>All information provided — including your name, job title, company, LinkedIn profile URL, and volunteering details — is accurate and truthful.</li>
        <li>You are the person you claim to be. Impersonating another individual or creating a fictitious identity is strictly prohibited.</li>
        <li>The Not for Profit(s) you list genuinely received your time, and the confirmation letter you upload is authentic.</li>
        <li>Your profile and all activity posts will be <strong>publicly visible</strong> on the Force4Good platform and may be shared across social media platforms by any member of the community.</li>
      </ul>

      <div class="highlight-box">
        <strong>One profile per person.</strong> Each individual may only hold one active volunteer profile on Force4Good. Creating duplicate accounts is grounds for immediate removal.
      </div>
    </div>
    <div class="section-divider"></div>

    <!-- ── 4 ── -->
    <div class="section" id="s4">
      <h2 class="section-heading"><span class="section-num">4</span>Your volunteer profile</h2>
      <p>Your Force4Good profile is a <strong>public document</strong>. It is visible to anyone who visits the Platform, without requiring them to be logged in. By creating a profile, you consent to the public display of the following:</p>

      <div class="terms-i1">
        <div class="obligation-card">
          <div class="ob-icon">👤</div>
          <div><div class="ob-title">Identity information</div><div class="ob-text">Your full name, profile photo, job title, company or organisation, and LinkedIn profile link.</div></div>
        </div>
        <div class="obligation-card">
          <div class="ob-icon">❤️</div>
          <div><div class="ob-title">Volunteering statement</div><div class="ob-text">Your "Why I volunteer" response, as written by you during registration.</div></div>
        </div>
        <div class="obligation-card">
          <div class="ob-icon">🏠</div>
          <div><div class="ob-title">NFP history</div><div class="ob-text">The name of each NFP you've supported, the date(s) of volunteering, and hours contributed to each.</div></div>
        </div>
        <div class="obligation-card">
          <div class="ob-icon">⏱</div>
          <div><div class="ob-title">Hours &amp; badges</div><div class="ob-text">Your total hours volunteered (auto-calculated), your badge level, and your social sharing score.</div></div>
        </div>
        <div class="obligation-card">
          <div class="ob-icon">📸</div>
          <div><div class="ob-title">Activity posts</div><div class="ob-text">All activity posts you publish — including photos, descriptions, NFP names, causes, and hours.</div></div>
        </div>
        <div class="obligation-card">
          <div class="ob-icon">🌱</div>
          <div><div class="ob-title">Causes</div><div class="ob-text">The community causes you have selected as important to you.</div></div>
        </div>
      </div>

      <p>You may update or remove your profile at any time by contacting us at <a class="terms-i2" href="mailto:hello@humanityinbusiness.com.au">hello@humanityinbusiness.com.au</a>. Note that content already shared by other members to external social media platforms may remain accessible after your profile is removed.</p>
    </div>
    <div class="section-divider"></div>

    <!-- ── 5 ── -->
    <div class="section" id="s5">
      <h2 class="section-heading"><span class="section-num">5</span>NFP verification &amp; confirmation letters</h2>

      <p>Force4Good is built on transparency. To maintain the integrity of our community — and to ensure that the NFPs we celebrate are genuinely benefiting from the hours our volunteers give — we require verification of all volunteering claims.</p>

      <div class="sub-heading">Confirmation letter requirement</div>
      <p>For each NFP you list on your profile, you are required to upload a <strong>Confirmation Letter</strong> — a written communication from the NFP confirming:</p>
      <ul class="key-list">
        <li>The name of the volunteer</li>
        <li>The name and contact details of the NFP</li>
        <li>The date(s) on which volunteering took place</li>
        <li>The number of hours contributed</li>
        <li>A signature or stamp from an authorised representative of the NFP</li>
      </ul>

      <div class="warning-box">
        <span class="warning-icon">⚠️</span>
        <div><strong>Important:</strong> Uploading a false, altered, or fabricated Confirmation Letter is a serious breach of these Terms and will result in immediate removal from the Platform. We reserve the right to contact NFPs directly to verify submitted letters.</div>
      </div>

      <div class="sub-heading">What makes a qualifying NFP</div>
      <p>For the purposes of Force4Good, a qualifying Not for Profit is any organisation that:</p>
      <ul class="key-list">
        <li>Operates for community benefit rather than profit distribution</li>
        <li>Is a registered charity, trust, society, or non-governmental organisation in its country of operation</li>
        <li>Is not a political party, political campaign, or organisation primarily engaged in political lobbying</li>
        <li>Does not discriminate on the basis of race, religion, gender, sexuality, disability, or nationality in the provision of its services</li>
      </ul>
    </div>
    <div class="section-divider"></div>

    <!-- ── 6 ── -->
    <div class="section" id="s6">
      <h2 class="section-heading"><span class="section-num">6</span>Hours record &amp; badge system</h2>

      <p>Force4Good tracks volunteering hours on a <strong>per calendar year</strong> basis. Hours are attributed to the year in which the volunteering took place, as confirmed by the date entered on your registration or activity post.</p>

      <div class="sub-heading">Volunteer hours badges</div>
      <p>The following badges are awarded based on cumulative verified hours in a calendar year:</p>
      <table class="def-table">
        <thead><tr><th>Badge</th><th>Hours required / year</th><th>Context</th></tr></thead>
        <tbody>
          <tr><td>🌱 Newcomer</td><td>8 hours</td><td>One full day — the minimum entry point</td></tr>
          <tr><td>🤝 Contributor</td><td>16 hours</td><td>Two days — above India's corporate average</td></tr>
          <tr><td>⭐ Active Volunteer</td><td>32 hours</td><td>Four days — 4× the national average</td></tr>
          <tr><td>🔥 Dedicated</td><td>60 hours</td><td>One working week equivalent per year</td></tr>
          <tr><td>💪 Champion</td><td>100 hours</td><td>Top 5% of Indian corporate volunteers</td></tr>
          <tr><td>🏆 Legend</td><td>200 hours</td><td>Extraordinary, career-defining commitment</td></tr>
        </tbody>
      </table>

      <div class="sub-heading">Social sharing badges</div>
      <p>The following badges reward members who amplify the community by sharing other volunteers' posts to external social media platforms. Sharing counts are measured on a <strong>weekly basis</strong>:</p>
      <table class="def-table">
        <thead><tr><th>Badge</th><th>Shares required / week</th><th>What it means</th></tr></thead>
        <tbody>
          <tr><td>📢 Amplifier</td><td>10 shares</td><td>You're spreading the word</td></tr>
          <tr><td>📣 Advocate</td><td>25 shares</td><td>Inspiring your network regularly</td></tr>
          <tr><td>🎙 Influencer</td><td>50 shares</td><td>Moving the whole community</td></tr>
          <tr><td>🌟 Ambassador</td><td>75 shares</td><td>A force multiplier for good</td></tr>
          <tr><td>👑 Community Champion</td><td>100 shares</td><td>The highest honour on Force4Good</td></tr>
        </tbody>
      </table>

      <div class="highlight-box">
        <strong>Badges are indicators of community contribution — not endorsements.</strong> Force4Good badges recognise self-reported and verified volunteering activity. They do not constitute a professional qualification or certification of any kind.
      </div>
    </div>
    <div class="section-divider"></div>

    <!-- ── 7 ── -->
    <div class="section" id="s7">
      <h2 class="section-heading"><span class="section-num">7</span>Content you post</h2>

      <p>When you post an Activity on Force4Good — including photos, written descriptions, and NFP details — you grant Force4Good and Humanity in Business a <strong>non-exclusive, royalty-free, worldwide licence</strong> to display, reproduce, and share that content on the Platform and on associated social media channels for the purpose of promoting volunteering and community engagement.</p>

      <div class="sub-heading">What you are responsible for</div>
      <ul class="key-list">
        <li><strong>Accuracy:</strong> All content you post must accurately reflect a volunteering activity you personally participated in.</li>
        <li><strong>Consent:</strong> If your photos include other individuals, you must have obtained their consent to be photographed and for the image to be publicly shared.</li>
        <li><strong>Respect for NFPs:</strong> You must not post content that misrepresents, disparages, or harms the reputation of any NFP or its beneficiaries.</li>
        <li><strong>Privacy of beneficiaries:</strong> Do not include identifying information about vulnerable individuals — including children, patients, or people experiencing hardship — in your activity posts without appropriate consent.</li>
        <li><strong>No commercial promotion:</strong> Activity posts must not be used to advertise products, services, or your own business interests.</li>
      </ul>

      <p>We reserve the right to remove any content that breaches these terms or that we reasonably determine is harmful to the community, to NFPs, or to individuals featured in posts.</p>
    </div>
    <div class="section-divider"></div>

    <!-- ── 8 ── -->
    <div class="section" id="s8">
      <h2 class="section-heading"><span class="section-num">8</span>Social sharing</h2>

      <p>Force4Good encourages members to share volunteer activities — both their own and those of other members — to LinkedIn, Instagram, and Facebook. Sharing is a core mechanism through which we grow the movement and inspire more people to volunteer.</p>

      <div class="sub-heading">Sharing other members' content</div>
      <p>When you share another member's Activity post to an external social media platform:</p>
      <ul class="key-list">
        <li>You agree to share the content in a manner that is respectful and faithful to the original post.</li>
        <li>You must not alter, crop, or add to the content in a way that changes its meaning or misrepresents the volunteer or the NFP.</li>
        <li>Your share count is tracked and contributes to your Social Sharing Badge level.</li>
        <li>Automated or bot-driven sharing is prohibited and will result in removal of your account and Sharing Score.</li>
      </ul>

      <div class="sub-heading">Third-party platforms</div>
      <p>Force4Good is not responsible for the terms, policies, or practices of LinkedIn, Instagram, Facebook, or any other third-party social media platform. By sharing content to those platforms, you agree to be bound by their respective terms of service.</p>
    </div>
    <div class="section-divider"></div>

    <!-- ── 9 ── -->
    <div class="section" id="s9">
      <h2 class="section-heading"><span class="section-num">9</span>Community standards</h2>

      <p>Force4Good is a community built on empathy, generosity, and respect. All members agree to uphold the following standards:</p>

      <div class="obligation-card">
        <div class="ob-icon">🤝</div>
        <div><div class="ob-title">Respect every community member</div><div class="ob-text">You will not harass, intimidate, discriminate against, or demean any other member, NFP, or individual featured on the Platform, regardless of their background, beliefs, or volunteering approach.</div></div>
      </div>
      <div class="obligation-card">
        <div class="ob-icon">✅</div>
        <div><div class="ob-title">Be truthful</div><div class="ob-text">You will only post activities, hours, and NFP relationships that genuinely reflect your volunteering history. Fabricating, exaggerating, or falsifying volunteering records undermines the entire community and the NFPs who rely on our volunteers.</div></div>
      </div>
      <div class="obligation-card">
        <div class="ob-icon">🛡</div>
        <div><div class="ob-title">Protect vulnerable people</div><div class="ob-text">You will take particular care when posting content that involves children, people with disabilities, or individuals experiencing hardship. The dignity of those your work serves must always come first.</div></div>
      </div>
      <div class="obligation-card">
        <div class="ob-icon">🚫</div>
        <div><div class="ob-title">No self-promotion or spam</div><div class="ob-text">Force4Good is not an advertising platform. Content promoting personal services, commercial products, or business interests — even indirectly — is not permitted.</div></div>
      </div>
      <div class="obligation-card terms-i3">
        <div class="ob-icon">💚</div>
        <div><div class="ob-title">Champion the mission</div><div class="ob-text">You will use Force4Good in the spirit it was created — to inspire more giving back by recognising those who do. If you see something that undermines this, please report it to us.</div></div>
      </div>
    </div>
    <div class="section-divider"></div>

    <!-- ── 10 ── -->
    <div class="section" id="s10">
      <h2 class="section-heading"><span class="section-num">10</span>Privacy &amp; data</h2>

      <p>By registering on Force4Good, you acknowledge that:</p>
      <ul class="key-list">
        <li>Your profile information — including name, job title, company, LinkedIn profile, photo, NFPs, hours, and activity posts — is <strong>publicly visible</strong> by default to all visitors of the Platform.</li>
        <li>Your email address is used solely for account management, notifications, and communications related to your Force4Good membership. It is not displayed publicly.</li>
        <li>Confirmation Letters uploaded during registration are stored securely and used only for verification purposes. They are not shared publicly or with third parties.</li>
        <li>We may use aggregated, anonymised data about community activity (such as total hours volunteered, most-supported NFPs, and geographic trends) for reporting, research, and mission-related communications.</li>
        <li>You may request the deletion of your account and associated data at any time by writing to <a class="terms-i2" href="mailto:hello@humanityinbusiness.com.au">hello@humanityinbusiness.com.au</a>.</li>
      </ul>

      <div class="highlight-box">
        Force4Good does not sell, rent, or share your personal data with advertisers or commercial third parties. Our platform is ad-free and exists solely to serve the volunteering community.
      </div>

      <p>Our full Privacy Policy is available on request. For members in the European Union or United Kingdom, your rights under GDPR apply in full. For members in India, your rights under the Digital Personal Data Protection Act 2023 apply.</p>
    </div>
    <div class="section-divider"></div>

    <!-- ── 11 ── -->
    <div class="section" id="s11">
      <h2 class="section-heading"><span class="section-num">11</span>Intellectual property</h2>
      <p>The Force4Good name, logo, brand identity, platform design, and all original written content produced by Humanity in Business are the intellectual property of Humanity in Business and may not be reproduced, modified, or used commercially without prior written consent.</p>
      <p>Content you post on Force4Good — including photos, written descriptions, and activity updates — remains your intellectual property. By posting it, you grant Force4Good the licence described in Section 7. You may request removal of your content at any time.</p>
      <p>If you believe any content on Force4Good infringes your intellectual property rights, please contact us at <a class="terms-i2" href="mailto:hello@humanityinbusiness.com.au">hello@humanityinbusiness.com.au</a>.</p>
    </div>
    <div class="section-divider"></div>

    <!-- ── 12 ── -->
    <div class="section" id="s12">
      <h2 class="section-heading"><span class="section-num">12</span>Disclaimers &amp; limitation of liability</h2>

      <p>Force4Good is provided as a community platform in good faith and on an "as is" basis. To the fullest extent permitted by law:</p>
      <ul class="key-list">
        <li>We do not guarantee the accuracy, completeness, or timeliness of volunteering records, hours totals, or badge awards.</li>
        <li>We do not verify the legal status or charitable registration of every NFP listed by members, though we encourage members to volunteer with registered organisations.</li>
        <li>We are not liable for any loss, harm, or dispute that arises from a volunteering arrangement between a member and an NFP, whether facilitated through Force4Good or not.</li>
        <li>We are not responsible for the content of external websites, including LinkedIn, Instagram, Facebook, or the websites of NFPs linked from volunteer profiles.</li>
        <li>We are not liable for any indirect, incidental, or consequential loss arising from your use of the Platform.</li>
      </ul>

      <div class="warning-box">
        <span class="warning-icon">⚠️</span>
        <div>Nothing in these Terms limits our liability for death, personal injury caused by negligence, or any other liability that cannot be excluded by law.</div>
      </div>
    </div>
    <div class="section-divider"></div>

    <!-- ── 13 ── -->
    <div class="section" id="s13">
      <h2 class="section-heading"><span class="section-num">13</span>Termination &amp; removal</h2>

      <p>We reserve the right to suspend or permanently remove any member account, without notice, where we reasonably believe a member has:</p>
      <ul class="key-list">
        <li>Provided false, misleading, or fabricated information — including fake NFP confirmations or false hours records</li>
        <li>Impersonated another individual or created a fictitious identity</li>
        <li>Breached our Community Standards (Section 9)</li>
        <li>Used the Platform for commercial promotion, spam, or any purpose contrary to our mission</li>
        <li>Engaged in automated or bot-driven sharing activity</li>
        <li>Breached any applicable law in connection with their use of the Platform</li>
      </ul>

      <p>You may close your account at any time by contacting <a class="terms-i2" href="mailto:hello@humanityinbusiness.com.au">hello@humanityinbusiness.com.au</a>. Upon closure, your profile will be removed from public view. Content already shared by other members to external platforms may remain accessible beyond our control.</p>
    </div>
    <div class="section-divider"></div>

    <!-- ── 14 ── -->
    <div class="section" id="s14">
      <h2 class="section-heading"><span class="section-num">14</span>Governing law &amp; changes to these terms</h2>

      <p>These Terms are governed by the laws of <strong>New South Wales, Australia</strong>, and by the laws of <strong>India</strong> as applicable to members based there, without regard to conflict of law principles. Any disputes will be resolved through good-faith negotiation in the first instance, and thereafter through the courts of the relevant jurisdiction.</p>

      <p>We may update these Terms from time to time to reflect changes to the Platform, our mission, or applicable law. When we make material changes, we will notify members by email and update the "Last updated" date at the top of this page. Your continued use of the Platform after any update constitutes acceptance of the revised Terms.</p>

      <div class="highlight-box">
        We will never make changes to these Terms that reduce your rights without giving you reasonable notice and the opportunity to close your account if you do not agree.
      </div>
    </div>
    <div class="section-divider"></div>

    <!-- ── 15 ── -->
    <div class="section" id="s15">
      <h2 class="section-heading"><span class="section-num">15</span>Contact us</h2>
      <p>If you have questions about these Terms, a concern about content on the Platform, or a request related to your data or account, please reach out. We are a small, mission-driven team and we will respond as quickly as we can.</p>

      <div class="contact-card">
        <h3>Get in touch with the Force4Good team</h3>
        <p>Questions about these Terms, your account, data requests, or content concerns — we're here.</p>
        <a href="mailto:hello@humanityinbusiness.com.au" class="contact-btn">hello@humanityinbusiness.com.au</a>
        <p class="terms-i4">Humanity in Business · Sydney, Australia<br>In partnership with The Hans Foundation · India</p>
      </div>
    </div>

  </div><!-- /content -->
</div><!-- /main-wrap -->
@endsection
