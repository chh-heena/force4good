@extends('layouts.app')

@section('title', 'Join as NFP — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/volunteer-join.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/nfp-join.css') }}">
@endpush

@section('content')
<div class="page-wrap">

  <div class="form-card">
    <div class="steps-header">
      <div class="volunteerjoin-i1">
        <span class="volunteerjoin-i2">🏠</span>
        <span class="volunteerjoin-i3">NOT FOR PROFIT REGISTRATION</span>
      </div>
      <h1>Register your Not for Profit</h1>
      <p>Join Force4Good to connect with skilled business leaders ready to give their time — and put forward a challenge our community of volunteers can help you solve.</p>
    </div>

    @if($errors->any())
      <div class="error-msg show nfpjoin-banner">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register.nfp') }}">
      @csrf
      <div class="form-body">
        <div class="step-title">Tell us about your organisation</div>
        <div class="step-subtitle">This information will appear publicly on your Force4Good NFP profile.</div>

        <div class="why-highlight">
          <label class="form-label" for="f-challenge"><span class="why-icon">💬</span> About your organisation <span class="req">*</span></label>
          <textarea class="form-textarea @error('description') error @enderror" id="f-challenge" name="description" maxlength="600" placeholder="e.g. We're Teach For India — we work with under-resourced schools so every child gets an excellent education. Volunteers help us mentor students, run workshops and share our story." oninput="updateCount()">{{ old('description') }}</textarea>
          <div class="form-hint volunteerjoin-i6">
            <svg class="icon-sm" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Share who you are, the work you do, and why volunteers should get involved.
          </div>
          <div class="char-count"><span id="cc">{{ strlen((string) old('description', '')) }}</span> / 600</div>
          <div class="error-msg @error('description') show @enderror">{{ $errors->first('description') ?: 'Please tell us about your organisation' }}</div>
        </div>

        <div class="field-grid">
          <div class="form-group">
            <label class="form-label" for="f-name">Your name <span class="req">*</span></label>
            <input type="text" class="form-input @error('name') error @enderror" id="f-name" name="name" value="{{ old('name') }}" placeholder="e.g. Anjali Sharma">
            <div class="error-msg @error('name') show @enderror">{{ $errors->first('name') ?: 'Please enter your name' }}</div>
          </div>
          <div class="form-group">
            <label class="form-label" for="f-title">Job title <span class="req">*</span></label>
            <input type="text" class="form-input @error('job_title') error @enderror" id="f-title" name="job_title" value="{{ old('job_title') }}" placeholder="e.g. Programme Director">
            <div class="error-msg @error('job_title') show @enderror">{{ $errors->first('job_title') ?: 'Please enter your job title' }}</div>
          </div>
          <div class="form-group field-span-full">
            <label class="form-label" for="f-nfp">Not for Profit name <span class="req">*</span></label>
            <input type="text" class="form-input @error('nfp_name') error @enderror" id="f-nfp" name="nfp_name" value="{{ old('nfp_name') }}" placeholder="e.g. Teach For India">
            <div class="error-msg @error('nfp_name') show @enderror">{{ $errors->first('nfp_name') ?: 'Please enter your organisation name' }}</div>
          </div>
          <div class="form-group">
            <label class="form-label" for="f-website">Website or social link <span class="req">*</span></label>
            <input type="text" class="form-input @error('website') error @enderror" id="f-website" name="website" value="{{ old('website') }}" placeholder="e.g. https://www.teachforindia.org">
            <div class="form-hint">Your website, Instagram, Facebook or LinkedIn.</div>
            <div class="error-msg @error('website') show @enderror">{{ $errors->first('website') ?: 'Please add a website or social link' }}</div>
          </div>
          <div class="form-group">
            <label class="form-label" for="f-cause">Cause <span class="req">*</span></label>
            <select class="form-input form-select @error('cause') error @enderror" id="f-cause" name="cause">
              <option value="">Select a cause…</option>
              @foreach(['📚 Education','❤️ Health','🌱 Environment','👶 Children','🏠 Poverty Alleviation','🆘 Disaster & Humanitarian Relief','🐾 Animal Welfare','🤝 Human Rights','🧡 Social Services','💼 Economic Empowerment','🎭 Arts and Culture','🎖 Veteran Support'] as $cause)
                <option value="{{ $cause }}" @selected(old('cause') === $cause)>{{ $cause }}</option>
              @endforeach
            </select>
            <div class="error-msg @error('cause') show @enderror">{{ $errors->first('cause') ?: 'Please select a cause' }}</div>
          </div>
          <div class="form-group">
            <label class="form-label" for="f-region">Country <span class="req">*</span></label>
            <select class="form-input form-select @error('region') error @enderror" id="f-region" name="region" required>
              <option value="">Select country…</option>
              <option value="india" @selected(old('region') === 'india')>India</option>
              <option value="australia" @selected(old('region') === 'australia')>Australia</option>
            </select>
            <div class="error-msg @error('region') show @enderror">{{ $errors->first('region') ?: 'Please select a country' }}</div>
          </div>
          <div class="form-group field-span-full">
            <label class="form-label" for="f-email">Email address <span class="req">*</span></label>
            <input type="email" class="form-input @error('email') error @enderror" id="f-email" name="email" value="{{ old('email') }}" placeholder="you@yourorg.org">
            <div class="error-msg @error('email') show @enderror">{{ $errors->first('email') ?: 'Please enter a valid email address' }}</div>
          </div>
        </div>

        <div class="form-group volunteerjoin-i8">
          <label class="form-label" for="f-password">Choose a password <span class="req">*</span>
            <span class="volunteerjoin-i9">(min. 8 characters)</span>
          </label>
          <input class="form-input @error('password') error @enderror" id="f-password" name="password" type="password" placeholder="At least 8 characters" autocomplete="new-password">
          <div class="error-msg @error('password') show @enderror">{{ $errors->first('password') ?: 'Password must be at least 8 characters.' }}</div>
        </div>
      </div>

      <div class="form-nav">
        <button type="submit" class="btn-next">Register our organisation →</button>
      </div>
    </form>
  </div>

  <aside class="join-sidebar">
    <div class="sidebar-card volunteerjoin-i28">
      <div class="sidebar-card-header">
        <div class="sidebar-card-title volunteerjoin-i29">⭐ Why NFPs join</div>
      </div>
      <div class="sidebar-card-body">
        <div class="why-item">
          <div class="why-icon">🤝</div>
          <div>
            <div class="why-text-title">Meet skilled volunteers</div>
            <div class="why-text-sub">Connect with business leaders who want to give their time to your cause.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-icon">📣</div>
          <div>
            <div class="why-text-title">Amplify your story</div>
            <div class="why-text-sub">Hours logged on Force4Good help more people discover and support your work.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-icon">🌱</div>
          <div>
            <div class="why-text-title">Shape the movement</div>
            <div class="why-text-sub">Early partners help us build a platform that works for real Not for Profits.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="quote-card">
      <div class="quote-mark">"</div>
      <div class="quote-text">The best way to find yourself is to lose yourself in the service of others.</div>
      <div class="quote-author">Mahatma Gandhi</div>
      <div class="quote-role">Leader of India's independence movement</div>
    </div>

    <div class="sidebar-card">
      <div class="sidebar-card-header">
        <div class="sidebar-card-title">Already on Force4Good</div>
      </div>
      <div class="sidebar-card-body">
        <div class="member-preview">
          @forelse ($nfpPreview as $nfp)
            @php $tone = 30 + ($loop->index % 4); @endphp
            <div class="member-row">
              <div class="member-av volunteerjoin-i{{ $tone }}">{{ $nfp->initials() }}</div>
              <div class="member-info">
                <div class="member-name">{{ $nfp->name }}</div>
                <div class="member-co">{{ $nfp->cause ?: 'Not for Profit' }}</div>
              </div>
            </div>
          @empty
            <div class="volunteerjoin-i34">Be the first NFP to register.</div>
          @endforelse
        </div>
        @if ($nfpCount > $nfpPreview->count())
          <div class="volunteerjoin-i34">+ {{ $nfpCount - $nfpPreview->count() }} more organisations</div>
        @endif
      </div>
    </div>

    <div class="nfp-signin-note">
      Already registered? <a href="{{ route('login', ['role' => 'nfp']) }}">Sign in to your NFP dashboard →</a>
    </div>
  </aside>
</div>
@endsection

@push('page_js')
<script>
function updateCount() {
  var el = document.getElementById('f-challenge');
  var cc = document.getElementById('cc');
  if (el && cc) cc.textContent = el.value.length;
}
</script>
@endpush
