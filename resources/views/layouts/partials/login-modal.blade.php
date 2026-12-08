{{-- Login modal (opened from header Log in button) --}}
<div id="login-modal-overlay" class="login-modal-overlay" onclick="if(event.target===this)closeLoginModal()">
  <div class="login-modal">
    <div class="login-modal-header">
      <div class="login-modal-title">Sign in</div>
      <button type="button" class="login-modal-close" onclick="closeLoginModal()" aria-label="Close">✕</button>
    </div>
    <form id="login-modal-form" method="POST" action="{{ route('login.store') }}">
      @csrf
      <div class="login-modal-field">
        <label class="login-modal-label" for="lm-email">Email address</label>
        <input id="lm-email" name="email" class="login-modal-input" type="email" placeholder="you@yourcompany.com" required>
      </div>
      <div class="login-modal-field login-modal-field-tight">
        <label class="login-modal-label" for="lm-pass">Password</label>
        <input id="lm-pass" name="password" class="login-modal-input" type="password" placeholder="••••••••" required>
      </div>
      <div id="lm-error" class="login-modal-error" hidden></div>
      <div class="login-modal-forgot">
        <a href="{{ route('password.request') }}">Forgot password?</a>
      </div>
      <button type="submit" class="login-modal-submit">Sign in →</button>
    </form>
    <div class="login-modal-footer">
      Don't have an account? <a href="{{ route('login') }}">Join the Force →</a>
    </div>
  </div>
</div>
