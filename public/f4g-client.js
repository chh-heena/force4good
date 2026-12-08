/**
 * Force4Good — Frontend API Client
 * File: f4g-client.js
 * 
 * Replaces f4g-api.js. This version talks to the real PHP backend.
 * Every form on the site calls a function from this file.
 * 
 * Add to every HTML page before </body>:
 *   <script src="f4g-client.js"></script>
 */

(function () {
  'use strict';

  // ── API endpoint ──────────────────────────────────────────────────────────
  // Points to api.php in the same folder as the HTML pages.
  const API = (function () {
    try {
      const path = window.location.pathname.split('/');
      path.pop();
      return path.length ? path.join('/') + '/api.php' : '/api.php';
    } catch (e) {
      return '/api.php';
    }
  })();

  // ── CSRF token (fetched once, reused for session) ─────────────────────────
  let _csrf = null;

  async function getCsrf() {
    if (_csrf) return _csrf;
    const res = await fetch(API + '?action=csrf', { credentials: 'include' });
    const text = await res.text();
    let data = {};
    try { data = text ? JSON.parse(text) : {}; } catch (e) { throw new Error('API returned an invalid response.'); }
    if (!data.token) throw new Error(data.error || 'Could not load security token.');
    _csrf = data.token;
    return _csrf;
  }

  // ── Core fetch wrapper ────────────────────────────────────────────────────
  async function api(action, body = {}) {
    const csrf = await getCsrf();
    const res = await fetch(API, {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': csrf,
      },
      body: JSON.stringify({ action, ...body }),
    });
    const text = await res.text();
    let data = {};
    try { data = text ? JSON.parse(text) : {}; } catch (e) { throw new Error('The server returned an invalid response. Please refresh and try again.'); }
    if (!res.ok && !data.success) {
      throw new Error(data.error || 'Something went wrong. Please try again.');
    }
    return data;
  }

  // Public GET (no CSRF needed)
  async function apiGet(action, params = {}) {
    const qs = new URLSearchParams({ action, ...params }).toString();
    const res = await fetch(API + '?' + qs, { credentials: 'include' });
    const text = await res.text();
    try { return text ? JSON.parse(text) : {}; } catch (e) { throw new Error('The server returned an invalid response. Please refresh and try again.'); }
  }

  // ── Session state ─────────────────────────────────────────────────────────
  // Called on page load. Updates the nav to show "My profile" or "Log in".
  async function checkSession() {
    try {
      const data = await apiGet('me');
      if (data.logged_in) {
        // Swap "Log in" button for "My profile" link
        document.querySelectorAll('.btn-login').forEach(el => {
          el.textContent = data.name.split(' ')[0];
          el.style.fontWeight = '700';
          if (el.tagName === 'BUTTON') {
            el.onclick = () => { window.location.href = '/profile'; };
          }
        });
        // Store in sessionStorage for other JS to use
        sessionStorage.setItem('f4g_user', JSON.stringify({ name: data.name, email: data.email }));
      } else {
        sessionStorage.removeItem('f4g_user');
      }
    } catch (e) { /* session check failing silently is fine */ }
  }

  // ════════════════════════════════════════════════════════════════════════════
  // LOGIN MODAL — replaces the fake submitLogin()
  // ════════════════════════════════════════════════════════════════════════════

  window.submitLogin = async function () {
    const email = (document.getElementById('lm-email')?.value || '').trim();
    const pass  =  document.getElementById('lm-pass')?.value  || '';
    const btn   =  document.querySelector('#login-modal-overlay button[onclick="submitLogin()"]');

    if (!email || !pass) { showFormError('lm-error', 'Please enter your email and password.'); return; }

    setLoading(btn, true);
    try {
      const data = await api('login', { email, password: pass });
      closeLoginModal();
      window.location.href = data.redirect || '/profile';
    } catch (e) {
      showFormError('lm-error', e.message);
    } finally {
      setLoading(btn, false);
    }
  };

  // ════════════════════════════════════════════════════════════════════════════
  // VOLUNTEER JOIN FORM — replaces the fake submitForm()
  // ════════════════════════════════════════════════════════════════════════════

  window.submitForm = async function () {
    if (!window.validateStep || !validateStep(4)) return;

    const btn = document.querySelector('.m-btn-post, button[onclick="submitForm()"], #btn-finish');

    // Gather all form data
    const causes = [...document.querySelectorAll('.cause-toggle.selected')]
                   .map(el => el.textContent.trim().replace(/^[\p{Emoji}]+\s*/u, ''));
    const nfps   = typeof window.getNFPs === 'function' ? getNFPs() : [];

    const body = {
      full_name:      (document.getElementById('f-name')?.value     || '').trim(),
      job_title:      (document.getElementById('f-title')?.value    || '').trim(),
      company:        (document.getElementById('f-company')?.value  || '').trim(),
      email:          (document.getElementById('f-email')?.value    || '').trim(),
      linkedin_url:   (document.getElementById('f-linkedin')?.value || '').trim(),
      why_volunteer:  (document.getElementById('f-why')?.value      || '').trim(),
      password:       (document.getElementById('f-password')?.value || '').trim(),
      causes,
      has_history:    window.hasHistory === true,
      nfps,
      region:         detectRegion(),
    };

    setLoading(btn, true);
    try {
      const data = await api('register_volunteer', body);
      // Show success screen then redirect
      document.querySelector('.steps-header')?.style && (document.querySelector('.steps-header').style.display = 'none');
      document.querySelector('.progress-bar')?.style && (document.querySelector('.progress-bar').style.display = 'none');
      document.getElementById('form-nav')?.style && (document.getElementById('form-nav').style.display = 'none');
      document.querySelectorAll('.form-body').forEach(el => el.style.display = 'none');
      const success = document.getElementById('success-screen');
      if (success) { success.classList.add('show'); }
      window.scrollTo({ top: 0, behavior: 'smooth' });
      // Redirect after 3 seconds
      setTimeout(() => { window.location.href = data.redirect || '/profile'; }, 3000);
    } catch (e) {
      showStepError(e.message);
    } finally {
      setLoading(btn, false);
    }
  };

  // ════════════════════════════════════════════════════════════════════════════
  // NFP JOIN FORM
  // ════════════════════════════════════════════════════════════════════════════

  window.submitNFPForm = async function () {
    const btn = document.querySelector('button[onclick="submitNFPForm()"]');
    const body = {
      nfp_name:     (document.getElementById('n-name')?.value     || '').trim(),
      contact_name: (document.getElementById('n-contact')?.value  || '').trim(),
      job_title:    (document.getElementById('n-title')?.value    || '').trim(),
      email:        (document.getElementById('n-email')?.value    || '').trim(),
      about:        (document.getElementById('n-about')?.value    || '').trim(),
      website:      (document.getElementById('n-website')?.value  || '').trim(),
      cause:        (document.getElementById('n-cause')?.value    || '').trim(),
      region:       detectRegion(),
    };
    setLoading(btn, true);
    try {
      const data = await api('register_nfp', body);
      window.location.href = data.redirect || '/nfp-dashboard';
    } catch (e) {
      showFormError('nfp-error', e.message);
    } finally {
      setLoading(btn, false);
    }
  };

  // ════════════════════════════════════════════════════════════════════════════
  // COMPANY JOIN FORM
  // ════════════════════════════════════════════════════════════════════════════

  window.submitCompanyForm = async function () {
    const btn = document.querySelector('button[onclick="submitCompanyForm()"]');
    const causes = [...document.querySelectorAll('.cause-toggle.selected')]
                   .map(el => el.textContent.trim().replace(/^[\p{Emoji}]+\s*/u, ''));
    const body = {
      company_name:      (document.getElementById('c-company')?.value   || '').trim(),
      contact_name:      (document.getElementById('c-name')?.value      || '').trim(),
      role:              (document.getElementById('c-role')?.value      || '').trim(),
      industry:          (document.getElementById('c-industry')?.value  || '').trim(),
      email:             (document.getElementById('c-email')?.value     || '').trim(),
      employees:         (document.getElementById('c-employees')?.value || '').trim(),
      volunteering_days: (document.getElementById('c-vdays')?.value     || '').trim(),
      causes,
      region: detectRegion(),
    };
    setLoading(btn, true);
    try {
      const data = await api('register_company', body);
      window.location.href = data.redirect || '/company-dashboard';
    } catch (e) {
      showFormError('company-error', e.message);
    } finally {
      setLoading(btn, false);
    }
  };

  // ════════════════════════════════════════════════════════════════════════════
  // LOG AN ACTIVITY (volunteer profile modal)
  // ════════════════════════════════════════════════════════════════════════════

  window.submitActivity = async function () {
    const btn = document.querySelector('.m-btn-post');
    const body = {
      nfp_name:      (document.getElementById('m-nfp')?.value   || '').trim(),
      cause_name:    (document.getElementById('m-tags')?.value  || '').trim(),
      title:         (document.getElementById('m-title')?.value || '').trim(),
      description:   (document.getElementById('m-desc')?.value  || '').trim(),
      location:      (document.getElementById('m-loc')?.value   || '').trim(),
      hours:         (document.getElementById('m-hrs')?.value   || '').trim(),
      activity_date: (document.getElementById('m-date')?.value  || new Date().toISOString().split('T')[0]),
    };
    if (!body.nfp_name || !body.hours) {
      showToast('⚠️', 'Please fill in the NFP and hours.'); return;
    }
    setLoading(btn, true);
    try {
      await api('log_activity', body);
      closeActivityModal?.();
      showToast('✅', 'Activity logged successfully!');
      // Refresh the page after a moment so the new activity appears
      setTimeout(() => location.reload(), 1500);
    } catch (e) {
      showToast('❌', e.message);
    } finally {
      setLoading(btn, false);
    }
  };

  // ════════════════════════════════════════════════════════════════════════════
  // LOG A DONATION (private — volunteer profile)
  // ════════════════════════════════════════════════════════════════════════════

  window.submitDonation = async function () {
    const amount = (document.getElementById('d-amount')?.value || '').trim();
    const nfp    = (document.getElementById('d-nfp')?.value    || '').trim();
    const cause  =  document.getElementById('d-cause')?.value  || '';
    const date   = (document.getElementById('d-date')?.value   || '').trim();
    const note   = (document.getElementById('d-note')?.value   || '').trim();

    if (!amount || !nfp || !cause || !note) {
      alert('Please fill in the amount, NFP, cause and note.'); return;
    }

    try {
      await api('log_donation', {
        amount,
        nfp_name:      nfp,
        cause_name:    cause,
        donation_date: date || new Date().toISOString().split('T')[0],
        note,
      });
      closeDonationModal?.();
      showToast('🔒', 'Donation logged privately — never shown publicly.');
      ['d-amount','d-date','d-nfp','d-note'].forEach(id => {
        const el = document.getElementById(id); if (el) el.value = '';
      });
      const cs = document.getElementById('d-cause'); if (cs) cs.selectedIndex = 0;
    } catch (e) {
      alert(e.message);
    }
  };

  // ════════════════════════════════════════════════════════════════════════════
  // REWARDS EMPLOYER ENQUIRY FORM
  // ════════════════════════════════════════════════════════════════════════════

  window.submitEmpForm = async function () {
    const btn = document.querySelector('button[onclick="submitEmpForm()"]');
    const body = {
      full_name: (document.getElementById('emp-name')?.value    || '').trim(),
      job_title: (document.getElementById('emp-title')?.value   || '').trim(),
      company:   (document.getElementById('emp-company')?.value || '').trim(),
      email:     (document.getElementById('emp-email')?.value   || '').trim(),
      phone:     (document.getElementById('emp-phone')?.value   || '').trim(),
    };
    if (!body.full_name || !body.job_title || !body.company || !body.email) {
      alert('Please fill in your name, job title, company and email.'); return;
    }
    setLoading(btn, true);
    try {
      await api('rewards_enquiry', body);
      // Disable fields and show confirmation
      document.querySelectorAll('#emp-form input').forEach(i => i.disabled = true);
      if (btn) btn.style.display = 'none';
      const conf = document.getElementById('emp-confirm');
      if (conf) conf.style.display = 'block';
    } catch (e) {
      alert(e.message);
    } finally {
      setLoading(btn, false);
    }
  };

  // ════════════════════════════════════════════════════════════════════════════
  // ABOUT PAGE CONTACT FORM
  // ════════════════════════════════════════════════════════════════════════════

  window.submitContact = async function () {
    const btn = document.querySelector('button[onclick="submitContact()"]');
    const body = {
      full_name: (document.getElementById('ct-name')?.value    || '').trim(),
      job_title: (document.getElementById('ct-title')?.value   || '').trim(),
      company:   (document.getElementById('ct-company')?.value || '').trim(),
      email:     (document.getElementById('ct-email')?.value   || '').trim(),
      message:   (document.getElementById('ct-message')?.value || '').trim(),
    };
    const required = ['full_name','job_title','company','email','message'];
    for (const f of required) {
      if (!body[f]) { alert(`Please fill in your ${f.replace('_',' ')}.`); return; }
    }
    setLoading(btn, true);
    try {
      await api('contact', body);
      const form = document.querySelector('.contact-form, form');
      if (form) form.innerHTML = '<p style="color:var(--org);font-weight:700;padding:20px 0">✅ Thank you! We\'ll be in touch within 2 business days.</p>';
    } catch (e) {
      alert(e.message);
    } finally {
      setLoading(btn, false);
    }
  };

  // ════════════════════════════════════════════════════════════════════════════
  // CONTENT LOADER — replaces f4g-content.js
  // ════════════════════════════════════════════════════════════════════════════

  async function loadContent() {
    const CACHE = 'f4g_content_v2';
    try {
      const cached = sessionStorage.getItem(CACHE);
      if (cached) {
        const { data, ts } = JSON.parse(cached);
        if (Date.now() - ts < 5 * 60 * 1000) { applyContent(data); return; }
      }
    } catch (e) {}

    try {
      const res = await apiGet('get_content');
      if (res.data) {
        try { sessionStorage.setItem(CACHE, JSON.stringify({ data: res.data, ts: Date.now() })); } catch(e) {}
        applyContent(res.data);
      }
    } catch (e) { /* fall back to hardcoded text silently */ }
  }

  function applyContent(content) {
    document.querySelectorAll('[data-content]').forEach(el => {
      const val = content[el.getAttribute('data-content')];
      if (val == null) return;
      if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') el.value = val;
      else if (el.dataset.contentHtml) el.innerHTML = val;
      else el.textContent = val;
    });
  }

  window.f4gReloadContent = function () {
    try { sessionStorage.removeItem('f4g_content_v2'); } catch(e) {}
    loadContent();
  };

  // ════════════════════════════════════════════════════════════════════════════
  // UTILITY HELPERS
  // ════════════════════════════════════════════════════════════════════════════

  function detectRegion() {
    try { return localStorage.getItem('f4g_region') === 'au' ? 'au' : 'in'; }
    catch(e) { return 'in'; }
  }

  function setLoading(btn, loading) {
    if (!btn) return;
    btn.disabled = loading;
    btn.dataset.origText = btn.dataset.origText || btn.textContent;
    btn.textContent = loading ? 'Please wait...' : btn.dataset.origText;
  }

  function showFormError(id, msg) {
    const el = document.getElementById(id);
    if (el) { el.textContent = msg; el.style.display = 'block'; }
    else alert(msg);
  }

  function showStepError(msg) {
    const existing = document.getElementById('step-error-msg');
    const el = existing || document.createElement('div');
    el.id = 'step-error-msg';
    el.style.cssText = 'color:#c0392b;background:#fef0f0;border:1px solid #f5c6cb;border-radius:8px;padding:12px 16px;margin:16px 0;font-size:13.5px;';
    el.textContent = '⚠ ' + msg;
    if (!existing) {
      const nav = document.getElementById('form-nav');
      if (nav) nav.parentNode.insertBefore(el, nav);
    }
  }

  // Expose api for admin dashboard use
  window.f4gApi    = api;
  window.f4gApiGet = apiGet;

  // ── Init on every page ────────────────────────────────────────────────────
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => { checkSession(); loadContent(); });
  } else {
    checkSession();
    loadContent();
  }

})();
