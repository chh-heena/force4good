const VERIFIED_COMPANIES = [
  'Tata Consultancy Services (TCS)', 'Infosys', 'Wipro', 'HCLTech', 'Tech Mahindra',
  'Hindustan Unilever', 'HSBC India', 'Accenture', 'Cognizant', 'Capgemini',
  'Deloitte India', 'Reliance Industries', 'Mahindra Group', 'ICICI Bank', 'Axis Bank'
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
    const matches = source.filter(function (x) { return x.toLowerCase().includes(q); }).slice(0, 6);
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

function showErr(id, show) {
  const el = document.getElementById(id);
  if (el) el.classList.toggle('show', show);
}

function req(id, errId) {
  const el = document.getElementById(id);
  const ok = el.value.trim().length > 0;
  el.classList.toggle('error', !ok);
  showErr(errId, !ok);
  return ok;
}

function reqEmail(id, errId) {
  const el = document.getElementById(id);
  const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value.trim());
  el.classList.toggle('error', !ok);
  showErr(errId, !ok);
  return ok;
}

function reqPassword(id, errId) {
  const el = document.getElementById(id);
  const ok = el.value.length >= 8;
  el.classList.toggle('error', !ok);
  showErr(errId, !ok);
  return ok;
}

function toggleCause(el) {
  el.classList.toggle('selected');
}

let donCount = 0;

function addDonRow() {
  donCount += 1;
  const id = donCount;
  const card = document.createElement('div');
  card.className = 'nfp-card';
  card.id = 'don-' + id;
  card.innerHTML =
    '<div class="nfp-card-head">' +
      '<div class="nfp-entry-icon"><svg width="14" height="14" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg></div>' +
      '<span class="nfp-card-title">Donation ' + id + '</span>' +
      (id > 1 ? '<button type="button" class="nfp-remove-btn" onclick="removeDonRow(' + id + ')" aria-label="Remove">✕</button>' : '') +
    '</div>' +
    '<div class="nfp-fields don-fields">' +
      '<div class="nfp-field">' +
        '<label>Amount</label>' +
        '<input class="form-input" type="number" min="0" placeholder="₹ amount">' +
      '</div>' +
      '<div class="nfp-field">' +
        '<label>Not for Profit</label>' +
        '<input class="form-input don-nfp-name" type="text" placeholder="e.g. Teach For India">' +
      '</div>' +
      '<div class="nfp-field don-field-file">' +
        '<label>Receipt <span class="volunteerjoin-i11">(optional)</span></label>' +
        '<div class="don-file-row">' +
          '<button type="button" class="nfp-letter-btn" onclick="document.getElementById(\'don-file-' + id + '\').click()">Upload receipt</button>' +
          '<span class="nfp-letter-name" id="don-file-name-' + id + '"></span>' +
        '</div>' +
        '<input type="file" id="don-file-' + id + '" accept="image/*,application/pdf" style="display:none" onchange="handleDonFile(this,' + id + ')">' +
      '</div>' +
    '</div>';
  document.getElementById('don-rows').appendChild(card);
}

function removeDonRow(id) {
  const el = document.getElementById('don-' + id);
  if (el) el.remove();
}

function handleDonFile(input, id) {
  const nameEl = document.getElementById('don-file-name-' + id);
  if (nameEl && input.files[0]) nameEl.textContent = input.files[0].name;
}

document.addEventListener('DOMContentLoaded', function () {
  attachAutocomplete(document.getElementById('c-company'), VERIFIED_COMPANIES);
  const form = document.getElementById('company-join-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      const ok = req('c-name', 'e-name') & req('c-role', 'e-role') & req('c-company', 'e-company') &
        reqEmail('c-email', 'e-email') & reqPassword('c-password', 'e-password');
      if (!ok) e.preventDefault();
    });
  }
});
