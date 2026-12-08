let currentStep = 1;
const totalSteps = 4;
let photoDataUrl = null;
let nfpCount = 0;
let hasHistory = null;
const letterFiles = {};

function setHistory(yes) {
  hasHistory = yes;
  document.getElementById('history-no').classList.toggle('selected', !yes);
  document.getElementById('history-yes').classList.toggle('selected', yes);
  document.getElementById('no-history-note').style.display = yes ? 'none' : 'block';
  document.getElementById('nfp-section').style.display = yes ? 'block' : 'none';
  showErr('err-history', false);
  if (yes && nfpCount === 0) addNFP();
}

function nextStep() {
  if (!validateStep(currentStep)) return;
  if (currentStep === 4) { submitForm(); return; }
  currentStep++;
  renderStep();
}

function prevStep() {
  if (currentStep > 1) { currentStep--; renderStep(); }
}

function renderStep() {
  document.querySelectorAll('.step-panel').forEach(p => p.classList.remove('active'));
  document.getElementById('step-' + currentStep).classList.add('active');
  document.getElementById('progress-fill').style.width = (currentStep / totalSteps * 100) + '%';
  for (let i = 1; i <= totalSteps; i++) {
    const sc = document.getElementById('sc-' + i);
    const sl = document.getElementById('sl-' + i);
    sc.className = 'step-circle ' + (i < currentStep ? 'done' : i === currentStep ? 'current' : 'upcoming');
    sc.textContent = i < currentStep ? '✓' : i;
    if (sl) sl.className = 'step-label' + (i > currentStep ? ' upcoming' : '');
  }
  for (let i = 1; i <= totalSteps - 1; i++) {
    const c = document.getElementById('conn-' + i);
    if (c) c.className = 'step-connector' + (i < currentStep ? ' done' : '');
  }
  document.getElementById('btn-prev').style.display = currentStep > 1 ? '' : 'none';
  const btnNext = document.getElementById('btn-next');
  if (currentStep === 4) {
    btnNext.className = 'btn-submit';
    btnNext.innerHTML = '✅ Create my profile';
  } else {
    btnNext.className = 'btn-next';
    btnNext.innerHTML = 'Continue →';
  }
  if (currentStep === 4) buildReview();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function validateStep(step) {
  let valid = true;
  if (step === 1) {
    const whyOk = document.getElementById('f-why').value.trim().length > 0;
    document.getElementById('f-why').classList.toggle('error', !whyOk);
    showErr('err-why', !whyOk);
    const pass = document.getElementById('f-password').value;
    const passOk = pass.length >= 8;
    document.getElementById('f-password').classList.toggle('error', !passOk);
    showErr('err-password', !passOk);
    const regionOk = document.getElementById('f-region').value !== '';
    document.getElementById('f-region').classList.toggle('error', !regionOk);
    showErr('err-region', !regionOk);
    valid = requireField('f-name','err-name') & requireField('f-title','err-title') &
            requireField('f-company','err-company') & requireField('f-employees','err-employees') &
            requireEmail('f-email','err-email') & whyOk & passOk & regionOk;
  }
  if (step === 2) {
    const causesOk = document.querySelectorAll('.cause-toggle.selected').length > 0;
    showErr('err-causes', !causesOk);
    const historyOk = hasHistory !== null;
    showErr('err-history', !historyOk);
    let nfpOk = true;
    if (hasHistory === true) {
      const nfps = getNFPs();
      nfpOk = nfps.length > 0 && nfps.every(n => n.name && n.website && n.hrs > 0);
      showErr('err-nfps', !nfpOk);
    }
    valid = causesOk && historyOk && nfpOk;
  }
  if (step === 4) {
    const c1 = document.getElementById('cb-1').classList.contains('checked');
    const c2 = document.getElementById('cb-2').classList.contains('checked');
    showErr('err-consent', !(c1 && c2));
    valid = c1 && c2;
  }
  return !!valid;
}

function requireField(id, errId) {
  const el = document.getElementById(id);
  const ok = el.value.trim().length > 0;
  el.classList.toggle('error', !ok);
  showErr(errId, !ok);
  return ok;
}

function requireEmail(id, errId) {
  const el = document.getElementById(id);
  const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value.trim());
  el.classList.toggle('error', !ok);
  showErr(errId, !ok);
  return ok;
}

function showErr(id, show) {
  const el = document.getElementById(id);
  if (el) el.classList.toggle('show', show);
}

function toggleCause(el) { el.classList.toggle('selected'); }

function addNFP() {
  nfpCount++;
  const id = nfpCount;
  const today = new Date().toISOString().split('T')[0];
  const entry = document.createElement('div');
  entry.className = 'nfp-card';
  entry.id = 'nfp-' + id;
  entry.innerHTML = `
    <div class="nfp-card-head">
      <div class="nfp-entry-icon">
        <svg width="14" height="14" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
      </div>
      <span class="nfp-card-title">Not for Profit ${id}</span>
      ${nfpCount > 1 ? `<button type="button" class="nfp-remove-btn" onclick="removeNFP(${id})" title="Remove this NFP" aria-label="Remove">✕</button>` : ''}
    </div>
    <div class="nfp-fields">
      <div class="nfp-field nfp-field-name">
        <label for="nfp-name-${id}">Organisation name <span class="req">*</span></label>
        <input class="form-input nfp-name-input" id="nfp-name-${id}" type="text" placeholder="e.g. Teach For India" oninput="updateTotal()">
      </div>
      <div class="nfp-field nfp-field-website">
        <label for="nfp-website-${id}">Website <span class="req">*</span></label>
        <input class="form-input nfp-website-input" id="nfp-website-${id}" type="url" placeholder="e.g. https://www.teachforindia.org" oninput="updateTotal()">
      </div>
      <div class="nfp-field nfp-field-hrs">
        <label for="nfp-hrs-${id}">Hours <span class="req">*</span></label>
        <div class="nfp-hrs-wrap">
          <input class="form-input nfp-hrs-input" id="nfp-hrs-${id}" type="number" min="0" max="9999" placeholder="0" oninput="updateTotal()">
          <span class="nfp-hrs-label">hrs</span>
        </div>
      </div>
      <div class="nfp-field nfp-field-date">
        <label for="nfp-date-${id}">Date of volunteering <span class="req">*</span></label>
        <input class="form-input nfp-date-input" type="date" max="${today}" id="nfp-date-${id}">
      </div>
      <div class="nfp-field nfp-field-letter">
        <label>Confirmation letter <span class="volunteerjoin-i11">(optional)</span></label>
        <div class="nfp-letter-row">
          <button type="button" class="nfp-letter-btn" onclick="document.getElementById('nfp-letter-${id}').click()">Upload letter</button>
          <span class="nfp-letter-name" id="nfp-letter-name-${id}"></span>
        </div>
      </div>
    </div>
    <input type="file" id="nfp-letter-${id}" accept=".pdf,image/jpeg,image/png" style="display:none;" onchange="handleLetter(this, ${id})">
  `;
  document.getElementById('nfp-list').appendChild(entry);
  attachAutocomplete(entry.querySelector('.nfp-name-input'), VERIFIED_NFPS);
  updateTotal();
}

function removeNFP(id) {
  const el = document.getElementById('nfp-' + id);
  if (el) { el.remove(); delete letterFiles[id]; }
  updateTotal();
}

function getNFPs() {
  const entries = document.querySelectorAll('.nfp-card');
  return [...entries].map(e => {
    const id = e.id.replace('nfp-','');
    const dateEl = document.getElementById('nfp-date-' + id);
    return {
      name: e.querySelector('.nfp-name-input').value.trim(),
      website: e.querySelector('.nfp-website-input') ? e.querySelector('.nfp-website-input').value.trim() : '',
      hrs: parseFloat(e.querySelector('.nfp-hrs-input').value) || 0,
      date: dateEl ? dateEl.value : '',
      hasLetter: !!letterFiles[id]
    };
  });
}

function updateTotal() {
  const total = getNFPs().reduce((s, n) => s + n.hrs, 0);
  const display = document.getElementById('total-hrs-display');
  if (display) display.textContent = total;
}

function handleLetter(input, id) {
  const file = input.files[0];
  if (!file) return;
  letterFiles[id] = file.name;
  const nameEl = document.getElementById('nfp-letter-name-' + id);
  if (nameEl) nameEl.textContent = file.name;
}

function handlePhoto(input) {
  const file = input.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    photoDataUrl = e.target.result;
    document.getElementById('photo-img').src = photoDataUrl;
    document.getElementById('photo-img').style.display = 'block';
    document.getElementById('photo-icon').style.display = 'none';
    document.getElementById('upload-zone').querySelector('.upload-main').textContent = '✅ Photo uploaded — click to change';
  };
  reader.readAsDataURL(file);
}

const zone = document.getElementById('upload-zone');
if (zone) {
  zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
  zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
  zone.addEventListener('drop', e => {
    e.preventDefault(); zone.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file && (file.type === 'image/jpeg' || file.type === 'image/png')) {
      const dt = new DataTransfer(); dt.items.add(file);
      document.getElementById('photo-file-input').files = dt.files;
      handlePhoto(document.getElementById('photo-file-input'));
    }
  });
}

function toggleCheck(id) { document.getElementById(id).classList.toggle('checked'); }

function escapeHtml(value) {
  return String(value ?? '').replace(/[&<>"']/g, function (ch) {
    return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
  });
}

function reviewInitials(name) {
  const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
  if (!parts.length) return 'F4';
  return parts.slice(0, 2).map(function (part) { return part.charAt(0).toUpperCase(); }).join('');
}

function buildReview() {
  const name = document.getElementById('f-name').value.trim();
  const title = document.getElementById('f-title').value.trim();
  const company = document.getElementById('f-company').value.trim();
  const employees = document.getElementById('f-employees').value.trim();
  const email = document.getElementById('f-email').value.trim();
  const linkedin = document.getElementById('f-linkedin').value.trim();
  const why = document.getElementById('f-why').value.trim();
  const causes = [...document.querySelectorAll('.cause-toggle.selected')].map(c => c.textContent.trim());
  const nfps = getNFPs();
  const total = nfps.reduce((s, n) => s + n.hrs, 0);
  const photo = photoDataUrl;
  const initials = reviewInitials(name);

  const avatar = photo
    ? `<img class="review-avatar-img" src="${escapeHtml(photo)}" alt="">`
    : `<span>${escapeHtml(initials)}</span>`;

  const linkedinRow = linkedin
    ? `<div class="review-meta-row">
        <span class="review-meta-key">LinkedIn</span>
        <a class="review-meta-link" href="${escapeHtml(linkedin)}" target="_blank" rel="noopener">${escapeHtml(linkedin)}</a>
      </div>`
    : '';

  const nfpBlock = hasHistory
    ? `<div class="review-section">
        <div class="review-section-head">
          <div class="review-section-title">NFPs &amp; hours</div>
          <div class="review-hours-pill">${escapeHtml(String(total))} hrs total</div>
        </div>
        <div class="review-nfp-list">
          ${nfps.map(function (n) {
            const dateBit = n.date ? ` · ${escapeHtml(n.date)}` : '';
            const siteBit = n.website ? ` · ${escapeHtml(n.website)}` : '';
            const letterBit = n.hasLetter ? '<span class="review-letter-tag">Letter attached</span>' : '';
            return `<div class="review-nfp-item">
              <div class="review-nfp-icon">🏛</div>
              <div class="review-nfp-body">
                <div class="review-nfp-name">${escapeHtml(n.name || 'Untitled NFP')}</div>
                <div class="review-nfp-meta">${escapeHtml(String(n.hrs))} hrs${dateBit}${siteBit} ${letterBit}</div>
              </div>
            </div>`;
          }).join('')}
        </div>
      </div>`
    : `<div class="review-section">
        <div class="review-section-title">Starting rank</div>
        <div class="review-rank-note">You're joining as a <strong>Recruit</strong> with no hours logged yet. You can add activities after you join.</div>
      </div>`;

  document.getElementById('review-content').innerHTML = `
    <div class="review-card">
      <div class="review-hero">
        <div class="review-avatar">${avatar}</div>
        <div class="review-hero-text">
          <div class="review-name">${escapeHtml(name)}</div>
          <div class="review-role">${escapeHtml(title)} · <strong>${escapeHtml(company)}</strong></div>
          <div class="review-founding">⭐ Founding member</div>
        </div>
      </div>
      <div class="review-meta">
        <div class="review-meta-row">
          <span class="review-meta-key">Email</span>
          <span class="review-meta-val">${escapeHtml(email)}</span>
        </div>
        <div class="review-meta-row">
          <span class="review-meta-key">Company size</span>
          <span class="review-meta-val">${escapeHtml(employees)} employees</span>
        </div>
        ${linkedinRow}
      </div>
    </div>
    <div class="review-section">
      <div class="review-section-title">Why I volunteer</div>
      <blockquote class="review-why">${escapeHtml(why)}</blockquote>
    </div>
    <div class="review-section">
      <div class="review-section-title">Causes</div>
      <div class="review-causes">${causes.map(function (c) {
        return `<span class="review-cause-chip">${escapeHtml(c)}</span>`;
      }).join('')}</div>
    </div>
    ${nfpBlock}
  `;
}

function firstErrorMessage(data) {
  if (data && data.errors) {
    const first = Object.values(data.errors)[0];
    if (first && first[0]) return first[0];
  }
  return (data && data.message) ? data.message : 'Could not create your profile. Please try again.';
}

function submitForm() {
  if (!validateStep(4)) return;
  const cfg = window.F4G_JOIN || {};
  const btn = document.getElementById('btn-next');
  const serverErr = document.getElementById('join-server-error');
  btn.disabled = true;
  if (serverErr) { serverErr.classList.remove('show'); serverErr.textContent = ''; }

  const fd = new FormData();
  fd.append('_token', cfg.csrf || '');
  fd.append('name', document.getElementById('f-name').value.trim());
  fd.append('email', document.getElementById('f-email').value.trim());
  fd.append('password', document.getElementById('f-password').value);
  fd.append('job_title', document.getElementById('f-title').value.trim());
  fd.append('company', document.getElementById('f-company').value.trim());
  fd.append('employee_count', document.getElementById('f-employees').value.trim());
  fd.append('linkedin', document.getElementById('f-linkedin').value.trim());
  fd.append('bio', document.getElementById('f-why').value.trim());
  fd.append('region', document.getElementById('f-region').value.trim());
  if (hasHistory) {
    getNFPs().forEach(function (nfp, index) {
      fd.append('nfps[' + index + '][name]', nfp.name);
      fd.append('nfps[' + index + '][website]', nfp.website);
      fd.append('nfps[' + index + '][hrs]', String(nfp.hrs));
      if (nfp.date) fd.append('nfps[' + index + '][date]', nfp.date);
    });
  }

  fetch(cfg.registerUrl, {
    method: 'POST',
    headers: {
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': cfg.csrf || ''
    },
    body: fd
  }).then(res => res.json().then(data => ({ ok: res.ok, data }))).then(result => {
    if (result.ok && result.data.redirect) {
      if (result.data.notice && serverErr) {
        serverErr.textContent = result.data.notice;
        serverErr.classList.add('show', 'signup-region-notice');
        window.setTimeout(() => {
          window.location.href = result.data.redirect;
        }, 1200);
        return;
      }
      window.location.href = result.data.redirect;
      return;
    }
    const message = firstErrorMessage(result.data);
    if (serverErr) {
      serverErr.textContent = message;
      serverErr.classList.add('show');
    }
    if (result.data && result.data.errors && (result.data.errors.email || result.data.errors.password || result.data.errors.name)) {
      currentStep = 1;
      renderStep();
    }
    btn.disabled = false;
  }).catch(() => {
    if (serverErr) {
      serverErr.textContent = 'Could not create your profile. Please try again.';
      serverErr.classList.add('show');
    }
    btn.disabled = false;
  });
}

const VERIFIED_NFPS = [
  "Teach For India","Pratham","CRY (Child Rights and You)","Goonj",
  "Akshaya Patra Foundation","Smile Foundation","Magic Bus India Foundation",
  "HelpAge India","CARE India","GiveIndia","Educate Girls"
];
const VERIFIED_COMPANIES = [
  "Tata Consultancy Services (TCS)","Infosys","Wipro","HCLTech","Tech Mahindra",
  "Hindustan Unilever","HSBC India","Accenture","Cognizant","Capgemini",
  "Deloitte India","Reliance Industries","Mahindra Group","ICICI Bank","Axis Bank"
];

function closeAutocomplete(dd) {
  if (!dd) return;
  dd.classList.remove('open');
  dd.innerHTML = '';
}

function attachAutocomplete(input, list) {
  if (!input || input.dataset.acAttached) return;
  input.dataset.acAttached = '1';
  input.setAttribute('autocomplete', 'off');
  const wrap = document.createElement('div');
  wrap.className = 'ac-wrap';
  input.parentNode.insertBefore(wrap, input);
  wrap.appendChild(input);
  const dd = document.createElement('div');
  dd.className = 'ac-dropdown';
  wrap.appendChild(dd);

  function render() {
    const q = input.value.trim().toLowerCase();
    dd.innerHTML = '';
    if (!q) {
      closeAutocomplete(dd);
      return;
    }
    const source = window.f4gLocalize ? list.map(window.f4gLocalize) : list;
    const matches = source.filter(x => x.toLowerCase().includes(q)).slice(0, 6);
    if (!matches.length) {
      closeAutocomplete(dd);
      return;
    }
    matches.forEach(function (m) {
      const item = document.createElement('div');
      item.className = 'ac-item';
      item.textContent = m;
      item.addEventListener('mousedown', function (e) {
        e.preventDefault();
        e.stopPropagation();
        input.value = m;
        closeAutocomplete(dd);
        if (typeof updateTotal === 'function') updateTotal();
        input.blur();
      });
      dd.appendChild(item);
    });
    dd.classList.add('open');
  }

  input.addEventListener('input', render);
  input.addEventListener('focus', render);
  input.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' || e.key === 'Tab') closeAutocomplete(dd);
  });
}

document.addEventListener('click', function (e) {
  document.querySelectorAll('.ac-dropdown.open').forEach(function (dd) {
    if (!dd.parentNode.contains(e.target)) closeAutocomplete(dd);
  });
});

document.addEventListener('DOMContentLoaded', function () {
  attachAutocomplete(document.getElementById('f-company'), VERIFIED_COMPANIES);
});
