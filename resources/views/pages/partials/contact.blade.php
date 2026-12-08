
@push('page_css')
<link rel="stylesheet" href="{{ asset('css/pages/about.css') }}">
@endpush

<!-- ── TESTIMONIALS ── -->
<div class="section-sm">
    <!-- ── GET IN TOUCH FORM ── -->
    <div class="about-i16" id="contact">
    <div class="about-i17">
        <div class="about-i18"><span class="about-i19"></span>Get in touch<span class="about-i19"></span></div>
        <h2 class="about-i20" data-content="about_contact_headline">Want to bring Force4Good to your organisation?</h2>
        <p class="about-i21" data-content="about_contact_sub">Tell us a little about yourself and we'll be in touch to explore how we can inspire your team to give back.</p>
    </div>

    <div class="about-i22">
        @if(session('status'))
        <div class="about-i30" id="ct-success" style="display:block">
            <div class="about-i31">🎉</div>
            <div class="about-i32">Thank you — we'll be in touch!</div>
            <div class="about-i33">{{ session('status') }}</div>
        </div>
        @else
        <form method="POST" action="{{ route('contact.store') }}">
        @csrf
        <input type="hidden" name="type" value="{{ $contactType ?? 'about' }}">
        <div class="about-i23">
            <div>
            <label class="about-i24">Full name <span class="about-i25">*</span></label>
            <input class="about-i26" id="ct-name" name="name" type="text" value="{{ old('name') }}" required placeholder="e.g. Priya Mehta"
                onfocus="this.style.borderColor='var(--org)'" onblur="this.style.borderColor='#e0dbd2'">
            </div>
            <div>
            <label class="about-i24">Email address <span class="about-i25">*</span></label>
            <input class="about-i26" id="ct-email" name="email" type="email" value="{{ old('email') }}" required placeholder="you@yourcompany.com"
                onfocus="this.style.borderColor='var(--org)'" onblur="this.style.borderColor='#e0dbd2'">
            </div>
        </div>
        <div class="about-i27">
            <label class="about-i24">How can we help? <span class="about-i25">*</span></label>
            <textarea class="about-i28" id="ct-message" name="message" required placeholder="Tell us about your organisation, what you're hoping to achieve, and any questions you have about Force4Good or our Better Team Day programme..."
            onfocus="this.style.borderColor='var(--org)'" onblur="this.style.borderColor='#e0dbd2'">{{ old('message') }}</textarea>
        </div>
        @if (config('services.turnstile.site_key'))
            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
        @endif
        @if($errors->any())
            <div class="about-i33" style="color:#c0392b;margin-bottom:12px;">{{ $errors->first() }}</div>
        @endif
        <button class="about-i29" type="submit"
            onmouseover="this.style.background='var(--org-d)'" onmouseout="this.style.background='var(--org)'">
            Send message →
        </button>
        </form>
        <div class="about-i30" id="ct-success">
        <div class="about-i31">🎉</div>
        <div class="about-i32">Thank you — we'll be in touch!</div>
        <div class="about-i33">A member of the Humanity in Business team will respond within 2 business days.</div>
        </div>
        @endif
    </div>
    </div>

</div>





@push('page_js')
@if (config('services.turnstile.site_key'))
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endif
<script>
  
</script>
@endpush

