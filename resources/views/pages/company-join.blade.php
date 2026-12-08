@extends('layouts.app')

@section('title', 'Join as Company — Force4Good')

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/volunteer-join.css') }}">
<link rel="stylesheet" href="{{ asset('css/pages/company-join.css') }}">
@endpush

@section('content')
<div class="page-wrap">

  <div class="form-card">
    <div class="steps-header">
      <div class="volunteerjoin-i1">
        <span class="volunteerjoin-i2">🏢</span>
        <span class="volunteerjoin-i3">COMPANY REGISTRATION</span>
      </div>
      <h1>Register your company</h1>
      <p>Join Force4Good to engage your employees in volunteering, recognise their contribution, and report your impact across the causes you care about.</p>
    </div>

    @if($errors->any())
      <div class="error-msg show nfpjoin-banner">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register.company') }}" id="company-join-form">
      @csrf
      <div class="form-body">
        <div class="step-title">Tell us about your company</div>
        <div class="step-subtitle">This information will appear on your Force4Good company profile.</div>

        <div class="field-grid">
          <div class="form-group">
            <label class="form-label" for="c-name">Your name <span class="req">*</span></label>
            <input type="text" class="form-input" id="c-name" name="name" value="{{ old('name') }}" placeholder="e.g. Alex Taylor">
            <div class="error-msg" id="e-name">Please enter your name</div>
          </div>
          <div class="form-group">
            <label class="form-label" for="c-role">Your role <span class="req">*</span></label>
            <input type="text" class="form-input" id="c-role" name="job_title" value="{{ old('job_title') }}" placeholder="e.g. Head of CSR">
            <div class="error-msg" id="e-role">Please enter your role</div>
          </div>
          <div class="form-group field-span-full">
            <label class="form-label" for="c-company">Company name <span class="req">*</span></label>
            <input type="text" class="form-input" id="c-company" name="company_name" value="{{ old('company_name') }}" placeholder="Start typing… e.g. Unilever" autocomplete="off">
            <div class="error-msg" id="e-company">Please enter your company name</div>
          </div>
          <div class="form-group">
            <label class="form-label" for="c-industry">Industry</label>
            <select class="form-input form-select" id="c-industry" name="industry">
              <option value="">Select…</option>
              @foreach(['Technology & IT', 'Banking & Financial Services', 'Consumer Goods', 'Manufacturing', 'Healthcare & Pharma', 'Consulting & Professional Services', 'Retail', 'Energy', 'Telecom', 'Other'] as $industry)
                <option value="{{ $industry }}" @selected(old('industry') === $industry)>{{ $industry }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="c-employees">Number of employees</label>
            <input type="number" class="form-input" id="c-employees" name="employee_count" value="{{ old('employee_count') }}" min="1" placeholder="e.g. 5000">
            <div class="form-hint">Used to calculate your company participation rate. Add it now or later.</div>
          </div>
          <div class="form-group">
            <label class="form-label" for="c-region">Country <span class="req">*</span></label>
            <select class="form-input form-select" id="c-region" name="region" required>
              <option value="">Select country…</option>
              <option value="india" @selected(old('region') === 'india')>India</option>
              <option value="australia" @selected(old('region') === 'australia')>Australia</option>
            </select>
            <div class="error-msg" id="e-region">Please select a country</div>
          </div>
          <div class="form-group field-span-full">
            <label class="form-label" for="c-email">Work email <span class="req">*</span></label>
            <input type="email" class="form-input" id="c-email" name="email" value="{{ old('email') }}" placeholder="you@yourcompany.com">
            <div class="error-msg" id="e-email">Please enter a valid work email</div>
          </div>
        </div>

        <div class="form-group volunteerjoin-i8">
          <label class="form-label" for="c-password">Choose a password <span class="req">*</span>
            <span class="volunteerjoin-i9">(min. 8 characters)</span>
          </label>
          <input class="form-input" id="c-password" name="password" type="password" placeholder="At least 8 characters" autocomplete="new-password">
          <div class="error-msg" id="e-password">Password must be at least 8 characters</div>
        </div>

        <div class="form-group volunteerjoin-i8">
          <label class="form-label" for="c-vdays">Volunteering days for employees <span class="volunteerjoin-i11">(paid, per year)</span></label>
          <input type="number" class="form-input" id="c-vdays" min="0" placeholder="e.g. 2">
          <div class="form-hint">Many companies give employees paid days each year to volunteer. Add the number you offer — or 0 if none yet.</div>
        </div>

        <div class="form-group volunteerjoin-i8">
          <label class="form-label">Causes your company supports <span class="volunteerjoin-i11">(optional)</span></label>
          <div class="causes-grid" id="c-causes">
            @foreach(['📚 Education','❤️ Health','🌱 Environment','👶 Children','🏠 Poverty Alleviation','🆘 Disaster & Humanitarian Relief','🐾 Animal Welfare','🤝 Human Rights','🧡 Social Services','💼 Economic Empowerment','🎭 Arts and Culture','🎖 Veteran Support'] as $cause)
              <div class="cause-toggle" onclick="toggleCause(this)">{{ $cause }}</div>
            @endforeach
          </div>
        </div>

        <div class="form-group volunteerjoin-i8">
          <label class="form-label">Donations to NFPs</label>
          <div class="form-hint volunteerjoin-i6">
            <svg class="icon-sm" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Donate directly to the NFP, upload the receipt, and it’s shown on your profile. Force4Good never processes payments.
          </div>
          <div class="volunteerjoin-i23" id="don-rows"></div>
          <button type="button" class="add-nfp-btn" onclick="addDonRow()">
            <div class="add-nfp-icon">+</div>
            Add an NFP donation
          </button>
        </div>
      </div>

      <div class="form-nav">
        <button type="submit" class="btn-next">Create company account →</button>
      </div>
    </form>
  </div>

  <aside class="join-sidebar">
    <div class="sidebar-card volunteerjoin-i28">
      <div class="sidebar-card-header">
        <div class="sidebar-card-title volunteerjoin-i29">⭐ Why companies join</div>
      </div>
      <div class="sidebar-card-body">
        <div class="why-item">
          <div class="why-icon">👥</div>
          <div>
            <div class="why-text-title">Engage your people</div>
            <div class="why-text-sub">Give employees a simple way to log volunteering and see their impact together.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-icon">📊</div>
          <div>
            <div class="why-text-title">Report your impact</div>
            <div class="why-text-sub">Hours, causes and NFPs in one place — ready to share internally and publicly.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-icon">🌱</div>
          <div>
            <div class="why-text-title">Shape the movement</div>
            <div class="why-text-sub">Early company partners help us build a platform that works for real CSR teams.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="quote-card">
      <div class="quote-mark">"</div>
      <div class="quote-text">My passion is to put empathy at the center of everything I pursue — from the products we launch, to the new markets we enter, to the employees, customers, and partners we work with.</div>
      <div class="quote-author">Satya Nadella</div>
      <div class="quote-role">CEO of Microsoft</div>
    </div>

    <div class="sidebar-card">
      <div class="sidebar-card-header">
        <div class="sidebar-card-title">Already on Force4Good</div>
      </div>
      <div class="sidebar-card-body">
        <div class="member-preview">
          @forelse ($companyPreview as $company)
            @php $tone = 30 + ($loop->index % 4); @endphp
            <div class="member-row">
              <div class="member-av volunteerjoin-i{{ $tone }}">{{ $company->initials() }}</div>
              <div class="member-info">
                <div class="member-name">{{ $company->name }}</div>
                <div class="member-co">{{ $company->industry ?: 'Company' }}</div>
              </div>
            </div>
          @empty
            <div class="volunteerjoin-i34">Be the first company to register.</div>
          @endforelse
        </div>
        @if ($companyCount > $companyPreview->count())
          <div class="volunteerjoin-i34">+ {{ $companyCount - $companyPreview->count() }} more companies</div>
        @endif
      </div>
    </div>

    <div class="nfp-signin-note">
      Already registered? <a href="{{ route('login', ['role' => 'company']) }}">Sign in</a>
      · Not a company? <a href="{{ route('volunteer-join') }}">Join as a volunteer</a>
    </div>
  </aside>
</div>
@endsection

@push('page_js')
<script src="{{ asset('js/company-join.js') }}"></script>
@endpush
