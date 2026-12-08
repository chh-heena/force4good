@extends('layouts.app')

@section('title', 'Join the Force — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/volunteer-join.css') }}">
@endpush

@section('content')
<!-- PAGE -->
<div class="page-wrap">

  <!-- FORM CARD -->
  <div class="form-card" id="form-card">

    <!-- Steps header -->
    <div class="steps-header">
      <div class="volunteerjoin-i1">
        <span class="volunteerjoin-i2">⭐</span>
        <span class="volunteerjoin-i3">JOIN AS A FOUNDING MEMBER</span>
      </div>
      <h1>Become a founding member</h1>
      <p>Be one of the first business leaders on Force4Good. Whether you've volunteered for years or haven't started yet, you can join today — founding members get a permanent badge, and our team will help you find your first activity.</p>
      <div class="steps-row">
        <div class="step-item">
          <div class="step-circle current" id="sc-1">1</div>
          <span class="step-label" id="sl-1">Your details</span>
        </div>
        <div class="step-connector" id="conn-1"></div>
        <div class="step-item">
          <div class="step-circle upcoming" id="sc-2">2</div>
          <span class="step-label upcoming" id="sl-2">Causes &amp; history</span>
        </div>
        <div class="step-connector" id="conn-2"></div>
        <div class="step-item">
          <div class="step-circle upcoming" id="sc-3">3</div>
          <span class="step-label upcoming" id="sl-3">Profile photo</span>
        </div>
        <div class="step-connector" id="conn-3"></div>
        <div class="step-item volunteerjoin-i4">
          <div class="step-circle upcoming" id="sc-4">4</div>
          <span class="step-label upcoming" id="sl-4">Review &amp; join</span>
        </div>
      </div>
    </div>

    <div class="progress-bar"><div class="progress-fill volunteerjoin-i5" id="progress-fill"></div></div>
    <div class="error-msg volunteerjoin-i8" id="join-server-error"></div>

    <!-- STEP 1: Details -->
    <div class="form-body">
      <div class="step-panel active" id="step-1">
        <div class="step-title">Tell us about yourself</div>
        <div class="step-subtitle">This information will appear publicly on your Force4Good profile.</div>

        <!-- Why I volunteer — first and prominent -->
        <div class="why-highlight">
          <label class="form-label"><span class="why-icon">💬</span> Why I volunteer <span class="req">*</span></label>
          <textarea class="form-textarea" id="f-why" placeholder="Tell the community why you give your time to volunteering. What drives you? What impact do you hope to make? This will appear on your public profile..."></textarea>
          <div class="form-hint volunteerjoin-i6">
            <svg class="icon-sm" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Your answer is shown publicly on your volunteer profile — inspire others with your story.
          </div>
          <div class="error-msg" id="err-why">Please tell us why you volunteer</div>
        </div>

        <div class="field-grid">
          <div class="form-group">
            <label class="form-label">Full name <span class="req">*</span></label>
            <input type="text" class="form-input" id="f-name" placeholder="e.g. Sarah Chen">
            <div class="error-msg" id="err-name">Please enter your full name</div>
          </div>
          <div class="form-group">
            <label class="form-label">Job title <span class="req">*</span></label>
            <input type="text" class="form-input" id="f-title" placeholder="e.g. Head of Sustainability">
            <div class="error-msg" id="err-title">Please enter your job title</div>
          </div>
          <div class="form-group">
            <label class="form-label">Company / organisation <span class="req">*</span></label>
            <input type="text" class="form-input" id="f-company" placeholder="e.g. Unilever">
            <div class="error-msg" id="err-company">Please enter your company name</div>
          </div>
          <div class="form-group">
            <label class="form-label">Number of employees at your company <span class="req">*</span></label>
            <input type="number" class="form-input" id="f-employees" min="1" placeholder="e.g. 500">
            <div class="volunteerjoin-i7">Used to calculate your company's participation rate on the leaderboard — the share of employees who volunteer, so company size never decides the ranking.</div>
            <div class="error-msg" id="err-employees">Please enter your company's total number of employees</div>
          </div>
          <div class="form-group">
            <label class="form-label">Country <span class="req">*</span></label>
            <select class="form-input" id="f-region" name="region" required>
              <option value="">Select country…</option>
              <option value="india">India</option>
              <option value="australia">Australia</option>
            </select>
            <div class="error-msg" id="err-region">Please select a country</div>
          </div>
          <div class="form-group field-span-full">
            <label class="form-label">Email address <span class="req">*</span></label>
            <input type="email" class="form-input" id="f-email" placeholder="you@yourcompany.com">
            <div class="error-msg" id="err-email">Please enter a valid email address</div>
          </div>
        </div>

        <!-- Password -->
        <div class="form-group volunteerjoin-i8">
          <label class="form-label">Choose a password <span class="req">*</span>
            <span class="volunteerjoin-i9">(min. 8 characters)</span>
          </label>
          <input class="form-input" id="f-password" type="password"
                 placeholder="At least 8 characters" autocomplete="new-password">
          <div class="error-msg" id="err-password">Password must be at least 8 characters.</div>
        </div>

        <!-- LinkedIn — full width, prominent -->
        <div class="form-group volunteerjoin-i8">
          <label class="form-label">
            <span class="volunteerjoin-i10">in</span>
            LinkedIn profile URL <span class="volunteerjoin-i11">(optional)</span>
          </label>
          <div class="li-field-wrap">
            <div class="li-field-prefix">in</div>
            <input type="url" class="form-input li-field-input" id="f-linkedin" placeholder="https://linkedin.com/in/your-name">
          </div>
          <div class="form-hint">
            <svg class="icon-sm" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Your LinkedIn link will be shown publicly on your profile and on every activity card — it verifies your professional identity.
          </div>
          <div class="error-msg" id="err-linkedin">Please enter your LinkedIn profile URL</div>
        </div>
      </div>

      <!-- STEP 2: Causes & NFPs -->
      <div class="step-panel" id="step-2">
        <div class="step-title">Your causes &amp; volunteering hours</div>
        <div class="step-subtitle">Select the causes you care about — then tell us whether you've already started volunteering.</div>

        <div class="form-group">
          <label class="form-label">Causes you care about <span class="req">*</span></label>
          <div class="causes-grid" id="causes-grid">
            <div class="cause-toggle" onclick="toggleCause(this)">🐾 Animal Welfare</div>
            <div class="cause-toggle" onclick="toggleCause(this)">🎭 Arts and Culture</div>
            <div class="cause-toggle" onclick="toggleCause(this)">👶 Children</div>
            <div class="cause-toggle" onclick="toggleCause(this)">✊ Civil Rights and Social Action</div>
            <div class="cause-toggle" onclick="toggleCause(this)">💼 Economic Empowerment</div>
            <div class="cause-toggle" onclick="toggleCause(this)">📚 Education</div>
            <div class="cause-toggle" onclick="toggleCause(this)">🌱 Environment</div>
            <div class="cause-toggle" onclick="toggleCause(this)">❤️ Health</div>
            <div class="cause-toggle" onclick="toggleCause(this)">🤝 Human Rights</div>
            <div class="cause-toggle" onclick="toggleCause(this)">🆘 Disaster and Humanitarian Relief</div>
            <div class="cause-toggle" onclick="toggleCause(this)">🏛 Politics</div>
            <div class="cause-toggle" onclick="toggleCause(this)">🏠 Poverty Alleviation</div>
            <div class="cause-toggle" onclick="toggleCause(this)">🔬 Science and Technology</div>
            <div class="cause-toggle" onclick="toggleCause(this)">🧡 Social Services</div>
            <div class="cause-toggle" onclick="toggleCause(this)">🎖 Veteran Support</div>
          </div>
          <div class="error-msg" id="err-causes">Please select at least one cause</div>
        </div>

        <!-- Has-history fork — this is the fix: joining no longer requires prior volunteering -->
        <div class="form-group volunteerjoin-i12">
          <label class="form-label">Have you volunteered before? <span class="req">*</span></label>
          <div class="volunteerjoin-i13">
            <div class="history-toggle" id="history-no" onclick="setHistory(false)">
              <div class="volunteerjoin-i14">🌱</div>
              <div class="volunteerjoin-i15">Not yet — I'm new to this</div>
              <div class="volunteerjoin-i16">Join now as a Recruit. Browse opportunities and log your first activity whenever you're ready — no rush.</div>
            </div>
            <div class="history-toggle" id="history-yes" onclick="setHistory(true)">
              <div class="volunteerjoin-i14">✅</div>
              <div class="volunteerjoin-i15">Yes — I want to log it now</div>
              <div class="volunteerjoin-i16">Add the NFPs you've already volunteered with and start earning rank straight away.</div>
            </div>
          </div>
          <div class="error-msg" id="err-history">Please choose one of the options above</div>
        </div>

        <!-- Zero-history path: a single encouraging note, nothing to fill in -->
        <div class="volunteerjoin-i17" id="no-history-note">
          <div class="volunteerjoin-i18">
            <strong class="volunteerjoin-i19">That's completely fine — most people start here.</strong> You'll join as a <strong>Recruit</strong> today. Once you log your first activity, you'll start climbing the ranks. Need ideas? <a class="volunteerjoin-i20" href="{{ route('opportunities') }}">Find opportunities</a> after you join.
          </div>
        </div>

        <!-- Has-history path: existing detailed NFP logging, now optional/conditional -->
        <div class="form-group volunteerjoin-i21" id="nfp-section">
          <label class="form-label">Not for Profits you've volunteered for <span class="req">*</span></label>
          <div class="form-hint volunteerjoin-i22">
            <svg class="icon-sm" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Add each NFP, their website, the date you volunteered, hours given, and upload their confirmation letter if you have one. The website helps us recognise the same organisation even if the name is written differently.
          </div>

          <!-- Dynamic NFP list — populated by JS -->
          <div class="volunteerjoin-i23" id="nfp-list"></div>

          <!-- Add another NFP button -->
          <button type="button" class="add-nfp-btn" id="add-nfp-btn" onclick="addNFP()">
            <div class="add-nfp-icon">+</div>
            Add a Not for Profit
          </button>
          <div class="error-msg" id="err-nfps">Please add at least one NFP with its name, website and hours</div>

          <div class="total-banner volunteerjoin-i24" id="total-banner">
            <div class="total-banner-text">
              <div class="total-banner-label">Total hours volunteered</div>
              <div class="total-banner-note">Updates as you enter your hours above</div>
            </div>
            <div>
              <div class="total-banner-num" id="total-hrs-display">0</div>
              <div class="total-banner-unit">hours</div>
            </div>
          </div>
        </div>
      </div>

      <!-- STEP 3: Photo -->
      <div class="step-panel" id="step-3">
        <div class="step-title">Add your profile photo</div>
        <div class="step-subtitle">Optional — a clear photo helps the community put a face to your volunteering story. You can always add one later.</div>

        <div class="photo-row">
          <div class="photo-preview" id="photo-preview">
            <img id="photo-img" src="" alt="Preview">
            <span class="photo-preview-icon" id="photo-icon">👤</span>
          </div>
          <div class="upload-zone" id="upload-zone" onclick="document.getElementById('photo-file-input').click()">
            <div class="upload-icon">📸</div>
            <div class="upload-main">Click to upload your photo</div>
            <div class="upload-sub">Or drag and drop here · JPG or PNG · Max 5MB · Square crop preferred</div>
          </div>
          <input type="file" id="photo-file-input" accept="image/jpeg,image/png" onchange="handlePhoto(this)">
        </div>

        <div class="volunteerjoin-i25">
          💡 <strong>Tip:</strong> A professional headshot or a photo of you volunteering works best — but skipping this is fine too. We'll show your initials until you add one.
        </div>
      </div>

      <!-- STEP 4: Review -->
      <div class="step-panel" id="step-4">
        <div class="step-title">Review your profile</div>
        <div class="step-subtitle">Check everything looks right before your profile goes live on Force4Good.</div>

        <!-- Review content built by JS -->
        <div class="review-content" id="review-content"></div>

        <div class="consent-box">
          <div class="consent-title">⚡ Your profile will be publicly visible</div>
          <div class="consent-text" id="consent-fields-text">The following will appear publicly on Force4Good and may be shared via LinkedIn, Instagram and Facebook: your <strong>name, job title, company, causes</strong>, and, if added, <strong>your photo, LinkedIn link, NFPs supported and hours given</strong>.</div>
        </div>

        <div class="checkbox-row">
          <div class="custom-checkbox" id="cb-1" onclick="toggleCheck('cb-1')"></div>
          <div class="checkbox-label" onclick="toggleCheck('cb-1')">I confirm my details are accurate and I agree to my profile and volunteering hours being displayed publicly on Force4Good.</div>
        </div>
        <div class="checkbox-row">
          <div class="custom-checkbox" id="cb-2" onclick="toggleCheck('cb-2')"></div>
          <div class="checkbox-label" onclick="toggleCheck('cb-2')">I agree to the <a class="volunteerjoin-i26" href="{{ route('terms') }}" target="_blank">Terms &amp; Conditions</a> and <a class="volunteerjoin-i26" href="{{ route('terms') }}" target="_blank">Terms of Use</a>.</div>
        </div>
        <div class="error-msg" id="err-consent">Please tick both boxes to continue</div>
      </div>

    </div><!-- /form-body -->

    <!-- Form navigation buttons -->
    <div class="form-nav" id="form-nav">
      <button type="button" class="btn-prev volunteerjoin-i27" id="btn-prev" onclick="prevStep()">← Back</button>
      <button type="button" class="btn-next" id="btn-next" onclick="nextStep()">Continue →</button>
    </div>

    <!-- Success screen (hidden until submit) -->
    <div class="success-screen" id="success-screen">
      <div class="success-tick">✅</div>
      <div class="success-title">Welcome to the Force!</div>
      <p class="success-sub">Your profile has been created and is now live on Force4Good.<br>Start inspiring others by logging your first activity.</p>
      <div class="success-actions">
        <a href="{{ route('feed') }}" class="btn-feed">Go to the feed</a>
        <a href="{{ route('profile') }}" class="btn-profile">View my profile</a>
      </div>
    </div>

  </div><!-- /form-card -->

  <!-- SIDEBAR -->
  <aside class="join-sidebar">

    <!-- Founding member perks -->
    <div class="sidebar-card volunteerjoin-i28">
      <div class="sidebar-card-header">
        <div class="sidebar-card-title volunteerjoin-i29">⭐ Founding member perks</div>
      </div>
      <div class="sidebar-card-body">
        <div class="why-item">
          <div class="why-icon">🏅</div>
          <div>
            <div class="why-text-title">Permanent founding badge</div>
            <div class="why-text-sub">A mark of distinction on your profile, forever — you were here first.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-icon">🙋</div>
          <div>
            <div class="why-text-title">Personal onboarding</div>
            <div class="why-text-sub">Our team helps you set up your profile and log your first activity, one-to-one.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-icon">🌱</div>
          <div>
            <div class="why-text-title">Shape the movement</div>
            <div class="why-text-sub">Your feedback directly influences how Force4Good grows from here.</div>
          </div>
        </div>
      </div>
    </div>


    <!-- Quote -->
    <div class="quote-card">
      <div class="quote-mark">"</div>
      <div class="quote-text">My passion is to put empathy at the center of everything I pursue — from the products we launch, to the new markets we enter, to the employees, customers, and partners we work with.</div>
      <div class="quote-author">Satya Nadella</div>
      <div class="quote-role">CEO of Microsoft</div>
    </div>

    <!-- Members already in -->
    <div class="sidebar-card">
      <div class="sidebar-card-header">
        <div class="sidebar-card-title">Already in the Force</div>
      </div>
      <div class="sidebar-card-body">
        <div class="member-preview">
          @forelse ($forcePreview as $member)
            @php
              $tone = 30 + ($loop->index % 4);
              $hours = (float) $member->total_hours;
              $hoursLabel = fmod($hours, 1.0) === 0.0
                  ? (string) (int) $hours
                  : number_format($hours, 1);
            @endphp
            <div class="member-row">
              <div class="member-av volunteerjoin-i{{ $tone }}">{{ $member->initials() }}</div>
              <div class="member-info">
                <div class="member-name">{{ $member->name }}</div>
                <div class="member-co">{{ $member->company?->name ?? 'Independent' }}</div>
              </div>
              <div class="member-hrs">{{ $hoursLabel }} hrs</div>
            </div>
          @empty
            <div class="volunteerjoin-i34">Be the first founding member.</div>
          @endforelse
        </div>
        @if ($forceVolunteerCount > $forcePreview->count())
          <div class="volunteerjoin-i34">+ {{ $forceVolunteerCount - $forcePreview->count() }} more volunteers</div>
        @endif
      </div>
    </div>

  </aside>
</div><!-- /page-wrap -->
@endsection

@push('page_js')
<script>
window.F4G_JOIN = {
  registerUrl: @json(route('register.volunteer')),
  csrf: @json(csrf_token())
};
</script>
<script src="{{ asset('js/volunteer-join.js') }}"></script>
@endpush
