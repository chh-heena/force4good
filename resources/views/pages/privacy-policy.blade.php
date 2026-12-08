@extends('layouts.app')

@section('title', 'Privacy Policy — Force4Good')
@section('meta_description', 'Read how Force4Good collects, uses, stores and protects personal information.')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/terms.css') }}?v={{ time() }}">
<link rel="stylesheet" href="{{ asset('css/pages/privacy-policy.css') }}?v={{ time() }}">
@endpush

@section('content')
<div class="page-hero">
  <div class="page-hero-inner">
    <div class="page-hero-eyebrow">Force4Good Privacy Policy</div>
    <h1>Privacy Policy</h1>
    <div class="page-hero-meta">
      <span><strong>Last updated:</strong> 2026/27</span>
      <span>Applies to Force4Good members and visitors</span>
    </div>
  </div>
</div>

<div class="main-wrap">
  <aside class="toc">
    <div class="toc-title">Contents</div>
    <ul class="toc-list">
      <li class="toc-item"><a href="#s1" class="toc-link">1. Who we are</a></li>
      <li class="toc-item"><a href="#s2" class="toc-link">2. Information we collect</a></li>
      <li class="toc-item"><a href="#s3" class="toc-link">3. How we use information</a></li>
      <li class="toc-item"><a href="#s4" class="toc-link">4. Public and private information</a></li>
      <li class="toc-item"><a href="#s5" class="toc-link">5. Who we share with</a></li>
      <li class="toc-item"><a href="#s6" class="toc-link">6. Aggregated data</a></li>
      <li class="toc-item"><a href="#s7" class="toc-link">7. Cookies</a></li>
      <li class="toc-item"><a href="#s8" class="toc-link">8. Storage and security</a></li>
      <li class="toc-item"><a href="#s9" class="toc-link">9. Data retention</a></li>
      <li class="toc-item"><a href="#s10" class="toc-link">10. Your rights</a></li>
      <li class="toc-item"><a href="#s11" class="toc-link">11. Age, changes and contact</a></li>
    </ul>
    <div class="toc-updated">Version 1.0 · 2026/27</div>
  </aside>

  <div class="content privacy-policy-content">
    <div class="mission-banner">
      <div class="mission-banner-text">
        Force4Good is run by volunteers, for volunteers. We have no interest in selling your data, and we never will.
      </div>
    </div>

    <section class="section" id="s1">
      <h2 class="section-heading"><span class="section-num">1</span>Who we are and why we collect data</h2>
      <p>Force4Good (force4good.biz) is operated by Leadersessence Pty Ltd, trading as Humanity in Business (ABN 31 605 022 482), in strategic partnership with The Hans Foundation. In this policy, "we", "us" and "our" mean Humanity in Business.</p>
      <p>We collect data for two reasons:</p>
      <ul class="key-list">
        <li><strong>To engage more employees as volunteers.</strong> Recognising the people who already give their time inspires others to start.</li>
        <li><strong>To understand where employee giving goes.</strong> We aggregate records of volunteering and donations so that, over time, the time and money employees give to the Not for Profit (NFP) sector can be allocated better.</li>
      </ul>
      <p>We do not use your data for any other purpose without asking you first.</p>
    </section>
    <div class="section-divider"></div>

    <section class="section" id="s2">
      <h2 class="section-heading"><span class="section-num">2</span>Information we collect</h2>
      <p>We collect only what we need to recognise volunteering and record giving.</p>
      <table class="def-table">
        <thead><tr><th>Who</th><th>What we collect</th><th>How</th></tr></thead>
        <tbody>
          <tr><td>Volunteers</td><td>Name, email, password (stored encrypted), job title, employer, LinkedIn URL, profile photo, "why I volunteer" statement and causes you care about.</td><td>You enter it when you join or edit your profile.</td></tr>
          <tr><td>Volunteers</td><td>Activities: NFP name and website, dates, hours, description, photos and confirmation letters.</td><td>You enter it when you log an activity.</td></tr>
          <tr><td>Companies</td><td>Company name, contact details, employee count, donation records and receipts.</td><td>Your company's administrator enters it.</td></tr>
          <tr><td>NFPs</td><td>Organisation name, website, registration details and contact person.</td><td>Your NFP's administrator enters it.</td></tr>
          <tr><td>Anyone</td><td>Name, email, phone and message.</td><td>When you send feedback or an enquiry.</td></tr>
          <tr><td>Anyone</td><td>IP address, browser, device type, pages visited and error logs.</td><td>Automatically, when you use the site.</td></tr>
        </tbody>
      </table>
      <p><strong>Information from others.</strong> An employer, NFP or event organiser may give us a record of your volunteering, such as an event attendance list. If a profile is created from such a record, it stays hidden until you accept it. You can ask us to delete it at any time.</p>
      <p>We do not ask for, and ask you not to post, sensitive information such as health, religion, caste or political views, or details that identify the people an NFP serves.</p>
    </section>
    <div class="section-divider"></div>

    <section class="section" id="s3">
      <h2 class="section-heading"><span class="section-num">3</span>How we use your information</h2>
      <p>We use your information to:</p>
      <ul class="key-list">
        <li>Create and run your account, and keep it secure.</li>
        <li>Verify volunteering hours and donation receipts.</li>
        <li>Display your profile, activities, hours and badges to recognise your contribution.</li>
        <li>Show company and NFP participation on leaderboards and reports.</li>
        <li>Send you service emails, such as verification results and account notices.</li>
        <li>Respond to your feedback and enquiries.</li>
        <li>Produce aggregated statistics on employee volunteering and giving (section 6).</li>
        <li>Fix errors and improve the site.</li>
        <li>Meet our legal obligations.</li>
      </ul>
      <p>We send newsletters or promotional emails only if you opt in, and every one includes an unsubscribe link. We do not use your information for advertising, and we do not build profiles of you for anyone else.</p>
    </section>
    <div class="section-divider"></div>

    <section class="section" id="s4">
      <h2 class="section-heading"><span class="section-num">4</span>What is public and what stays private</h2>
      <p>Force4Good exists to recognise volunteers publicly, so parts of your profile are visible to anyone, without logging in. You choose to make them public when you accept your profile.</p>
      <table class="def-table">
        <tbody>
          <tr><td><strong>Public:</strong></td><td>Your name, photo, job title, employer, LinkedIn link, "why I volunteer" statement, causes, activities (NFP, dates, hours, description, photos), total hours, rank and badges.</td></tr>
          <tr><td><strong>Always private:</strong></td><td>Your email, phone number, password, confirmation letters, donation amounts and receipts, and technical data such as your IP address.</td></tr>
        </tbody>
      </table>
      <p>If you or others use the share buttons, your activity is posted to LinkedIn, X, Facebook, Instagram or WhatsApp. Those platforms' own privacy policies then apply, and posts already shared may remain there after you delete your Force4Good profile.</p>
    </section>
    <div class="section-divider"></div>

    <section class="section" id="s5">
      <h2 class="section-heading"><span class="section-num">5</span>Who we share with</h2>
      <p>We do not sell, rent or trade your personal information, and we do not share it with third parties for their own marketing or any other purpose of theirs.</p>
      <p>We disclose information only in these limited cases:</p>
      <ul class="key-list">
        <li><strong>Service providers</strong> who run the site for us, such as our web host and email provider. They may use your data only to provide that service, under contract.</li>
        <li><strong>Your employer</strong>, if your company has joined Force4Good. Its administrators can see the activities and hours you log under that company, to recognise and report on employee volunteering.</li>
        <li><strong>The NFPs you volunteer with.</strong> We may contact them to verify your hours, which means sharing your name, dates and hours with them.</li>
        <li><strong>The Hans Foundation</strong>, our strategic partner, receives aggregated statistics only, never your personal details.</li>
        <li><strong>Where the law requires it</strong>, such as a valid court order or request from a regulator.</li>
      </ul>
      <p>If Force4Good is ever transferred to another organisation, we will tell you first, and your information will remain protected by this policy.</p>
    </section>
    <div class="section-divider"></div>

    <section class="section" id="s6">
      <h2 class="section-heading"><span class="section-num">6</span>Aggregated data</h2>
      <p>Our long-term aim is to show where employee time and money go in the NFP sector, so it can be directed where it is needed most.</p>
      <p>To do this, we combine records into totals, such as hours by cause, city or industry, or the share of a company's employees who volunteer. These totals do not identify you. We may publish them or share them with partners, NFPs and researchers.</p>
      <p>Donation amounts are only ever used in these combined totals. They are never shown against your name or your company's name.</p>
    </section>
    <div class="section-divider"></div>

    <section class="section" id="s7">
      <h2 class="section-heading"><span class="section-num">7</span>Cookies</h2>
      <p>We use a small number of cookies:</p>
      <ul class="key-list">
        <li><strong>Essential cookies</strong> keep you logged in and protect forms from misuse. The site does not work without them.</li>
      </ul>
      <p>We do not use advertising or tracking cookies. You can block or delete cookies in your browser settings, but you will not be able to log in without essential cookies.</p>
    </section>
    <div class="section-divider"></div>

    <section class="section" id="s8">
      <h2 class="section-heading"><span class="section-num">8</span>Storage, security and overseas transfer</h2>
      <p>Your data is stored on servers located in the USA. Because we serve volunteers in Australia and India, your data may be accessed from both countries by our team.</p>
      <p>We protect it with encrypted connections (HTTPS), encrypted passwords, limits on login attempts, and access restricted to the people who need it. No system is completely secure, so please use a strong password that you do not use elsewhere.</p>
      <p>If a data breach is likely to cause you serious harm, we will notify you and the relevant regulator as the law requires.</p>
    </section>
    <div class="section-divider"></div>

    <section class="section" id="s9">
      <h2 class="section-heading"><span class="section-num">9</span>How long we keep data</h2>
      <table class="def-table">
        <thead><tr><th>Data</th><th>How long</th></tr></thead>
        <tbody>
          <tr><td>Your profile and activities</td><td>While your account is active. Deleted within 30 days of your request.</td></tr>
          <tr><td>Inactive accounts</td><td>We email you after 3 years without a login, then delete the account if you do not respond within 30 days.</td></tr>
          <tr><td>Profiles created from event records and never accepted</td><td>12 months, then deleted.</td></tr>
          <tr><td>Feedback and enquiries</td><td>2 years.</td></tr>
          <tr><td>Technical logs</td><td>12 months.</td></tr>
          <tr><td>Aggregated totals</td><td>Kept, as they do not identify you.</td></tr>
        </tbody>
      </table>
      <p>We may keep some records longer where the law requires it, for example for tax or legal claims.</p>
    </section>
    <div class="section-divider"></div>

    <section class="section" id="s10">
      <h2 class="section-heading"><span class="section-num">10</span>Your rights and choices</h2>
      <p>You can:</p>
      <ul class="key-list">
        <li><strong>Access</strong> the information we hold about you.</li>
        <li><strong>Correct</strong> anything inaccurate or out of date.</li>
        <li><strong>Delete</strong> your profile and personal information.</li>
        <li><strong>Withdraw consent</strong> to your profile being public, at which point we hide it.</li>
        <li><strong>Opt out</strong> of any non-essential emails.</li>
        <li><strong>Nominate</strong> someone to exercise these rights for you if you die or become unable to (India).</li>
      </ul>
      <p>You can edit most profile details yourself. For anything else, email us using the contact details in section 11.</p>
    </section>
    <div class="section-divider"></div>

    <section class="section" id="s11">
      <h2 class="section-heading"><span class="section-num">11</span>Age, changes and contact</h2>
      <p><strong>Age.</strong> Force4Good is for people aged 18 and over. We do not knowingly collect data from anyone younger. If we learn we have, we delete it.</p>
      <p><strong>Changes to this policy.</strong> If we make a significant change, we will email registered users and show a notice on the site at least 14 days before it takes effect. The date at the top shows the latest version.</p>
      <p><strong>Contact.</strong> For any privacy question or request, email <a class="terms-i2" href="mailto:hello@humanityinbusiness.com.au">hello@humanityinbusiness.com.au</a>.</p>
      <p><strong>Grievance Officer (India):</strong> Muneesh Wadhwa, <a class="terms-i2" href="mailto:Muneesh@humanityinbusiness.com.au">Muneesh@humanityinbusiness.com.au</a>. We will acknowledge complaints within 7 days and resolve them within 30 days.</p>
      <p><strong>Complaints.</strong> If you are not satisfied with our response, you can complain to:</p>
      <ul class="key-list">
        <li><strong>Australia:</strong> the Office of the Australian Information Commissioner, <a class="terms-i2" href="https://www.oaic.gov.au/" target="_blank" rel="noopener noreferrer">oaic.gov.au</a></li>
        <li><strong>India:</strong> the Data Protection Board of India, once you have raised the complaint with us first.</li>
      </ul>
    </section>
  </div>
</div>
@endsection