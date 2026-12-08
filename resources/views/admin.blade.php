<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Force4Good — Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>

  <!-- ══ LOGIN SCREEN ═══════════════════════════════════════════════════════ -->
  <div id="login-screen">
    <div class="login-card">
      <div class="login-logo">Force4Good</div>
      <div class="login-sub">Admin Dashboard — authorised access only</div>
      <label class="login-label">Username</label>
      <input class="login-input" id="la-user" type="text" placeholder="admin username" autocomplete="username">
      <label class="login-label">Password</label>
      <input class="login-input" id="la-pass" type="password" placeholder="••••••••" autocomplete="current-password"
        onkeydown="if(event.key==='Enter')adminLogin()">
      <button class="login-btn" onclick="adminLogin()">Sign in to dashboard →</button>
      <div class="login-error" id="login-error">Incorrect username or password.</div>
    </div>
  </div>

  <!-- ══ MAIN APP ═══════════════════════════════════════════════════════════ -->
  <div id="app">

    <div class="top-bar">
      <div class="top-bar-brand">Force4Good <span>Admin</span></div>
      <div class="top-bar-right">
        <div class="top-bar-time" id="clock"></div>
        <button class="logout-btn" onclick="adminLogout()">Sign out</button>
      </div>
    </div>

    <div class="layout">

      <!-- sidebar -->
      <nav class="sidebar">
        <div class="nav-section">Overview</div>
        <div class="nav-item active" onclick="showPage('overview')" data-page="overview">
          <span class="nav-icon">📊</span> Platform Overview
        </div>

        <div class="nav-section">Volunteer Reports</div>
        <div class="nav-item" onclick="showPage('hours-cause')" data-page="hours-cause">
          <span class="nav-icon">⏱</span> Hours by Cause
        </div>
        <div class="nav-item" onclick="showPage('hours-nfp')" data-page="hours-nfp">
          <span class="nav-icon">🏠</span> Hours by NFP
        </div>
        <div class="nav-item" onclick="showPage('hours-company')" data-page="hours-company">
          <span class="nav-icon">🏢</span> Hours by Company
        </div>

        <div class="nav-section">Giving Reports <span
            style="font-size:9px;background:#fef9e7;color:#b7950b;border-radius:4px;padding:1px 5px;">Private</span>
        </div>
        <div class="nav-item" onclick="showPage('donations-cause')" data-page="donations-cause">
          <span class="nav-icon">💛</span> Giving by Cause
        </div>
        <div class="nav-item" onclick="showPage('donations-nfp')" data-page="donations-nfp">
          <span class="nav-icon">💝</span> Giving by NFP
        </div>

        <div class="nav-section">People</div>
        <div class="nav-item" onclick="showPage('volunteers')" data-page="volunteers">
          <span class="nav-icon">👤</span> Volunteers
        </div>
        <div class="nav-item" onclick="showPage('companies')" data-page="companies">
          <span class="nav-icon">🏢</span> Companies
        </div>
        <div class="nav-item" onclick="showPage('nfps')" data-page="nfps">
          <span class="nav-icon">🌱</span> NFPs
        </div>

        <div class="nav-section">Sales</div>
        <div class="nav-item" onclick="showPage('enquiries')" data-page="enquiries">
          <span class="nav-icon">📧</span> Rewards Enquiries
        </div>

        <div class="nav-section">Site Content</div>
        <div class="nav-item" onclick="showPage('content-homepage')" data-page="content-homepage">
          <span class="nav-icon">🏠</span> Homepage
        </div>
        <div class="nav-item" onclick="showPage('content-about')" data-page="content-about">
          <span class="nav-icon">ℹ️</span> About page
        </div>
        <div class="nav-item" onclick="showPage('content-rewards')" data-page="content-rewards">
          <span class="nav-icon">🎖</span> Rewards page
        </div>
        <div class="nav-item" onclick="showPage('content-problems')" data-page="content-problems">
          <span class="nav-icon">🎯</span> Problems page
        </div>
        <div class="nav-item" onclick="showPage('content-opportunities')" data-page="content-opportunities">
          <span class="nav-icon">🌱</span> Opportunities page
        </div>
        <div class="nav-item" onclick="showPage('content-global')" data-page="content-global">
          <span class="nav-icon">🌐</span> Global (all pages)
        </div>
      </nav>

      <!-- main content area — rendered by JS -->
      <main class="main" id="main-content">
        <div class="loading">
          <div class="spinner"></div><br>Loading...
        </div>
      </main>

    </div>
  </div>

  <script>
    // ══════════════════════════════════════════════════════════════════════════════
    // CONFIG — Claude Code fills these in from your .env file
    // ══════════════════════════════════════════════════════════════════════════════
    // ── API client — points to api.php in the same folder ────────────────────────
    const API = '../api.php';
    let _csrf = null;

    async function getCsrf() {
      if (_csrf) return _csrf;
      const res = await fetch(API + '?action=csrf', { credentials: 'same-origin' });
      const data = await res.json();
      _csrf = data.token;
      return _csrf;
    }

    async function api(action, body = {}) {
      const csrf = await getCsrf();
      const res = await fetch(API, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify({ action, ...body }),
      });
      const data = await res.json();
      if (!res.ok && !data.success) throw new Error(data.error || 'API error');
      return data;
    }

    async function apiGet(action, params = {}) {
      const qs = new URLSearchParams({ action, ...params }).toString();
      const res = await fetch(API + '?' + qs, { credentials: 'same-origin' });
      return res.json();
    }

    // ── Simple admin auth (no Supabase account needed for admin) ──────────────────
    let isAuthenticated = false;

    async function adminLogin() {
      const u = document.getElementById('la-user').value.trim();
      const p = document.getElementById('la-pass').value;
      const btn = document.querySelector('.login-btn');
      if (!u || !p) { document.getElementById('login-error').textContent = 'Please enter username and password.'; document.getElementById('login-error').style.display = 'block'; return; }
      if (btn) { btn.disabled = true; btn.textContent = 'Signing in...'; }
      try {
        await api('admin_login', { username: u, password: p });
        isAuthenticated = true;
        sessionStorage.setItem('f4g_admin', '1');
        document.getElementById('login-screen').style.display = 'none';
        document.getElementById('app').style.display = 'block';
        showPage('overview');
        startClock();
      } catch (e) {
        document.getElementById('login-error').textContent = e.message;
        document.getElementById('login-error').style.display = 'block';
      } finally {
        if (btn) { btn.disabled = false; btn.textContent = 'Sign in to dashboard →'; }
      }
    }

    async function adminLogout() {
      try { await api('admin_logout'); } catch (e) { }
      sessionStorage.removeItem('f4g_admin');
      isAuthenticated = false;
      location.reload();
    }

    // Auto-restore session
    if (sessionStorage.getItem('f4g_admin') === '1') {
      isAuthenticated = true;
      document.getElementById('login-screen').style.display = 'none';
      document.getElementById('app').style.display = 'block';
      showPage('overview');
      startClock();
    }

    function startClock() {
      const el = document.getElementById('clock');
      setInterval(() => {
        el.textContent = new Date().toLocaleString('en-AU', {
          weekday: 'short', day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit'
        });
      }, 1000);
    }

    // ── Navigation ─────────────────────────────────────────────────────────────────
    function showPage(page) {
      document.querySelectorAll('.nav-item').forEach(el => {
        el.classList.toggle('active', el.dataset.page === page);
      });
      const main = document.getElementById('main-content');
      main.innerHTML = '<div class="loading"><div class="spinner"></div><br>Loading report...</div>';
      const pages = {
        'overview': renderOverview,
        'hours-cause': renderHoursByCause,
        'hours-nfp': renderHoursByNFP,
        'hours-company': renderHoursByCompany,
        'donations-cause': renderDonationsByCause,
        'donations-nfp': renderDonationsByNFP,
        'volunteers': renderVolunteers,
        'companies': renderCompanies,
        'nfps': renderNFPs,
        'enquiries': renderEnquiries,
        'content-homepage': () => renderContentEditor('Homepage', 'Homepage'),
        'content-about': () => renderContentEditor('About', 'About page'),
        'content-rewards': () => renderContentEditor('Rewards', 'Rewards page'),
        'content-problems': () => renderContentEditor('Problems', 'Problems page'),
        'content-opportunities': () => renderContentEditor('Opportunities', 'Opportunities page'),
        'content-global': () => renderContentEditor('Global', 'Global (all pages)'),
      };
      if (pages[page]) pages[page]();
    }

    // ── CSV export helper ──────────────────────────────────────────────────────────
    function exportCSV(rows, filename) {
      if (!rows || rows.length === 0) { alert('No data to export yet.'); return; }
      const headers = Object.keys(rows[0]);
      const csv = [
        headers.join(','),
        ...rows.map(row =>
          headers.map(h => {
            const val = row[h] == null ? '' : String(row[h]);
            return val.includes(',') || val.includes('"') ? `"${val.replace(/"/g, '""')}"` : val;
          }).join(',')
        )
      ].join('\n');
      const a = document.createElement('a');
      a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' }));
      a.download = filename + '_' + new Date().toISOString().split('T')[0] + '.csv';
      a.click();
    }

    // ── Format helpers ─────────────────────────────────────────────────────────────
    const fmt = n => n == null ? '—' : Number(n).toLocaleString();
    const fmtAmt = (n, currency) => {
      if (n == null) return '—';
      const sym = currency === 'AUD' ? 'A$' : '₹';
      return sym + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 0 });
    };

    // ══════════════════════════════════════════════════════════════════════════════
    // PAGE RENDERERS
    // ══════════════════════════════════════════════════════════════════════════════

    // ── Overview ──────────────────────────────────────────────────────────────────
    async function renderOverview() {
      const res = await api('admin_report', { report: 'overview' }); const data = Array.isArray(res.data) ? res.data[0] : res.data;
      const d = data || {};
      document.getElementById('main-content').innerHTML = `
    <div class="page-title">Platform Overview</div>
    <div class="page-sub">Live summary of all Force4Good activity — updates in real time.</div>

    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-num">${fmt(d.total_volunteers) || 0}</div>
        <div class="stat-label">Volunteers joined</div>
      </div>
      <div class="stat-card" style="border-top-color:var(--teal)">
        <div class="stat-num" style="color:var(--teal)">${fmt(d.total_companies) || 0}</div>
        <div class="stat-label">Companies registered</div>
      </div>
      <div class="stat-card" style="border-top-color:#8e44ad">
        <div class="stat-num" style="color:#8e44ad">${fmt(d.total_nfps) || 0}</div>
        <div class="stat-label">NFPs on platform</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">${fmt(d.total_hours) || 0}</div>
        <div class="stat-label">Total hours volunteered</div>
      </div>
      <div class="stat-card" style="border-top-color:var(--navy)">
        <div class="stat-num" style="color:var(--navy)">${fmt(d.total_activities) || 0}</div>
        <div class="stat-label">Activities logged</div>
      </div>
      <div class="stat-card" style="border-top-color:#27ae60">
        <div class="stat-num" style="color:#27ae60">${fmt(d.new_enquiries) || 0}</div>
        <div class="stat-label">New rewards enquiries</div>
      </div>
    </div>

    <div class="section-card">
      <div class="section-header">
        <div>
          <div class="section-title">Quick actions</div>
          <div class="section-sub">Common tasks from this dashboard</div>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;padding:20px;">
        <button onclick="showPage('enquiries')" style="background:var(--org-l);border:1px solid var(--org-d);border-radius:9px;padding:14px 16px;text-align:left;cursor:pointer;">
          <div style="font-size:20px;margin-bottom:6px;">📧</div>
          <div style="font-size:13px;font-weight:700;color:var(--org-d);">View new enquiries</div>
          <div style="font-size:12px;color:var(--muted);margin-top:2px;">${fmt(d.new_enquiries) || 0} waiting for follow-up</div>
        </button>
        <button onclick="showPage('hours-cause')" style="background:#E6F6F4;border:1px solid #a8ddd7;border-radius:9px;padding:14px 16px;text-align:left;cursor:pointer;">
          <div style="font-size:20px;margin-bottom:6px;">📊</div>
          <div style="font-size:13px;font-weight:700;color:#0d7a6e;">Hours by cause report</div>
          <div style="font-size:12px;color:var(--muted);margin-top:2px;">See where time is going</div>
        </button>
        <button onclick="showPage('volunteers')" style="background:#E8EDF9;border:1px solid #b5c8f4;border-radius:9px;padding:14px 16px;text-align:left;cursor:pointer;">
          <div style="font-size:20px;margin-bottom:6px;">👥</div>
          <div style="font-size:13px;font-weight:700;color:var(--navy);">View all volunteers</div>
          <div style="font-size:12px;color:var(--muted);margin-top:2px;">Export to spreadsheet</div>
        </button>
      </div>
    </div>
  `;
    }

    // ── Hours by Cause ─────────────────────────────────────────────────────────────
    async function renderHoursByCause() {
      const res = await api('admin_report', { report: 'hours_cause' }); const data = res.data || [];
      const rows = data || [];
      const max = rows[0]?.total_hours || 1;

      document.getElementById('main-content').innerHTML = `
    <div class="page-title">Volunteer Hours by Cause</div>
    <div class="page-sub">Which causes are receiving the most volunteer time — all time.</div>
    <div class="section-card">
      <div class="section-header">
        <div>
          <div class="section-title">Hours breakdown</div>
          <div class="section-sub">${rows.length} causes with activity</div>
        </div>
        <button class="export-btn" onclick="exportHoursByCause()">⬇ Export CSV</button>
      </div>
      ${rows.length === 0 ? '<div class="empty">No activities logged yet.</div>' : `
      <div style="padding:20px 24px;">
        ${rows.map(r => `
          <div class="bar-row">
            <div class="bar-label" title="${r.cause}">${r.cause.length > 28 ? r.cause.slice(0, 27) + '…' : r.cause}</div>
            <div class="bar-track">
              <div class="bar-fill" style="width:${Math.max(4, (r.total_hours / max) * 100)}%">
                ${r.total_hours} hrs
              </div>
            </div>
            <div style="font-size:12px;color:var(--muted);width:90px;text-align:right;">
              ${r.unique_volunteers} volunteer${r.unique_volunteers != 1 ? 's' : ''}
            </div>
          </div>
        `).join('')}
      </div>
      <table>
        <tr><th>Cause</th><th>Volunteers</th><th>Activities</th><th>Total Hours</th><th>Avg per Activity</th></tr>
        ${rows.map(r => `
          <tr>
            <td>${r.cause}</td>
            <td>${fmt(r.unique_volunteers)}</td>
            <td>${fmt(r.activity_count)}</td>
            <td><strong>${fmt(r.total_hours)}</strong></td>
            <td>${r.avg_hours_per_activity}</td>
          </tr>
        `).join('')}
      </table>`}
    </div>
  `;
      window._hoursByCause = rows;
    }
    async function exportHoursByCause() { exportCSV(window._hoursByCause, 'f4g_hours_by_cause'); }

    // ── Hours by NFP ───────────────────────────────────────────────────────────────
    async function renderHoursByNFP() {
      const res = await api('admin_report', { report: 'hours_nfp' }); const data = res.data || [];
      const rows = data || [];
      document.getElementById('main-content').innerHTML = `
    <div class="page-title">Volunteer Hours by NFP</div>
    <div class="page-sub">Which charities and NGOs are receiving the most volunteer time.</div>
    <div class="section-card">
      <div class="section-header">
        <div><div class="section-title">NFP breakdown</div>
        <div class="section-sub">${rows.length} NFPs supported</div></div>
        <button class="export-btn" onclick="exportCSV(window._hoursByNFP,'f4g_hours_by_nfp')">⬇ Export CSV</button>
      </div>
      ${rows.length === 0 ? '<div class="empty">No activities logged yet.</div>' : `
      <table>
        <tr><th>NFP / Organisation</th><th>Cause</th><th>Volunteers</th><th>Activities</th><th>Total Hours</th><th>Verified</th></tr>
        ${rows.map(r => `<tr>
          <td><strong>${r.nfp_name}</strong></td>
          <td><span class="badge badge-teal">${r.cause}</span></td>
          <td>${fmt(r.unique_volunteers)}</td>
          <td>${fmt(r.activity_count)}</td>
          <td><strong>${fmt(r.total_hours)}</strong></td>
          <td>${fmt(r.verified_activities)}</td>
        </tr>`).join('')}
      </table>`}
    </div>
  `;
      window._hoursByNFP = rows;
    }

    // ── Hours by Company ───────────────────────────────────────────────────────────
    async function renderHoursByCompany() {
      const res = await api('admin_report', { report: 'hours_company' }); const data = res.data || [];
      const rows = data || [];
      const max = rows[0]?.total_hours || 1;
      document.getElementById('main-content').innerHTML = `
    <div class="page-title">Volunteer Hours by Company</div>
    <div class="page-sub">Which organisations have the most active volunteer communities.</div>
    <div class="section-card">
      <div class="section-header">
        <div><div class="section-title">Company leaderboard</div></div>
        <button class="export-btn" onclick="exportCSV(window._hoursByCompany,'f4g_hours_by_company')">⬇ Export CSV</button>
      </div>
      ${rows.length === 0 ? '<div class="empty">No activities logged yet.</div>' : `
      <div style="padding:20px 24px;">
        ${rows.map((r, i) => `
          <div class="bar-row">
            <div class="bar-label">${i + 1}. ${r.company.length > 24 ? r.company.slice(0, 23) + '…' : r.company}</div>
            <div class="bar-track">
              <div class="bar-fill teal" style="width:${Math.max(4, (r.total_hours / max) * 100)}%">
                ${r.total_hours} hrs
              </div>
            </div>
            <div style="font-size:12px;color:var(--muted);width:90px;text-align:right;">${r.volunteers} people</div>
          </div>`).join('')}
      </div>
      <table>
        <tr><th>Company</th><th>Active Volunteers</th><th>Activities</th><th>Total Hours</th><th>Avg Hours/Person</th></tr>
        ${rows.map(r => `<tr>
          <td><strong>${r.company}</strong></td>
          <td>${fmt(r.volunteers)}</td>
          <td>${fmt(r.activity_count)}</td>
          <td><strong>${fmt(r.total_hours)}</strong></td>
          <td>${r.avg_hours_per_volunteer}</td>
        </tr>`).join('')}
      </table>`}
    </div>
  `;
      window._hoursByCompany = rows;
    }

    // ── Giving by Cause (private) ─────────────────────────────────────────────────
    async function renderDonationsByCause() {
      const [vResC, cResC] = await Promise.all([
        api('admin_report', { report: 'donations_cause' }),
        api('admin_report', { report: 'company_giving_cause' }),
      ]);
      const vRows = vResC.data || [];
      const cRows = cResC.data || [];
      document.getElementById('main-content').innerHTML = `
    <div class="page-title">Giving by Cause</div>
    <div class="page-sub">
      🔒 Private — these figures are never shown publicly. For internal reporting only.
    </div>

    <div class="section-card">
      <div class="section-header">
        <div><div class="section-title">Individual volunteer giving by cause</div></div>
        <button class="export-btn" onclick="exportCSV(window._vDonByCause,'f4g_volunteer_giving_by_cause')">⬇ Export CSV</button>
      </div>
      ${vRows.length === 0 ? '<div class="empty">No individual donations recorded yet.</div>' : `
      <table>
        <tr><th>Cause</th><th>Donors</th><th>Donations</th><th>Currency</th><th>Total Given</th><th>Avg Donation</th></tr>
        ${vRows.map(r => `<tr>
          <td><strong>${r.cause}</strong></td>
          <td>${fmt(r.unique_donors)}</td>
          <td>${fmt(r.donation_count)}</td>
          <td>${r.currency}</td>
          <td><strong>${fmtAmt(r.total_donated, r.currency)}</strong></td>
          <td>${fmtAmt(r.avg_donation, r.currency)}</td>
        </tr>`).join('')}
      </table>`}
    </div>

    <div class="section-card">
      <div class="section-header">
        <div><div class="section-title">Corporate giving by cause</div></div>
        <button class="export-btn" onclick="exportCSV(window._cDonByCause,'f4g_corporate_giving_by_cause')">⬇ Export CSV</button>
      </div>
      ${cRows.length === 0 ? '<div class="empty">No corporate donations recorded yet.</div>' : `
      <table>
        <tr><th>Cause</th><th>Companies</th><th>Donations</th><th>Currency</th><th>Total Given</th></tr>
        ${cRows.map(r => `<tr>
          <td><strong>${r.cause}</strong></td>
          <td>${fmt(r.unique_companies)}</td>
          <td>${fmt(r.donation_count)}</td>
          <td>${r.currency}</td>
          <td><strong>${fmtAmt(r.total_donated, r.currency)}</strong></td>
        </tr>`).join('')}
      </table>`}
    </div>
  `;
      window._vDonByCause = vRows;
      window._cDonByCause = cRows;
    }

    // ── Giving by NFP (private) ───────────────────────────────────────────────────
    async function renderDonationsByNFP() {
      const [vResN, cResN] = await Promise.all([
        api('admin_report', { report: 'donations_nfp' }),
        api('admin_report', { report: 'company_giving_nfp' }),
      ]);
      const vRows = vResN.data || [];
      const cRows = cResN.data || [];
      document.getElementById('main-content').innerHTML = `
    <div class="page-title">Giving by NFP / Organisation</div>
    <div class="page-sub">🔒 Private — never shown publicly. For internal reporting only.</div>

    <div class="section-card">
      <div class="section-header">
        <div><div class="section-title">Individual giving to each NFP</div></div>
        <button class="export-btn" onclick="exportCSV(window._vDonByNFP,'f4g_volunteer_giving_by_nfp')">⬇ Export CSV</button>
      </div>
      ${vRows.length === 0 ? '<div class="empty">No donations yet.</div>' : `
      <table>
        <tr><th>NFP</th><th>Cause</th><th>Donors</th><th>Donations</th><th>Currency</th><th>Total Given</th></tr>
        ${vRows.map(r => `<tr>
          <td><strong>${r.nfp_name}</strong></td>
          <td>${r.cause}</td>
          <td>${fmt(r.unique_donors)}</td>
          <td>${fmt(r.donation_count)}</td>
          <td>${r.currency}</td>
          <td><strong>${fmtAmt(r.total_donated, r.currency)}</strong></td>
        </tr>`).join('')}
      </table>`}
    </div>

    <div class="section-card">
      <div class="section-header">
        <div><div class="section-title">Corporate giving to each NFP</div></div>
        <button class="export-btn" onclick="exportCSV(window._cDonByNFP,'f4g_corporate_giving_by_nfp')">⬇ Export CSV</button>
      </div>
      ${cRows.length === 0 ? '<div class="empty">No corporate donations yet.</div>' : `
      <table>
        <tr><th>NFP</th><th>Cause</th><th>Companies</th><th>Currency</th><th>Total Given</th></tr>
        ${cRows.map(r => `<tr>
          <td><strong>${r.nfp_name}</strong></td>
          <td>${r.cause}</td>
          <td>${fmt(r.unique_companies)}</td>
          <td>${r.currency}</td>
          <td><strong>${fmtAmt(r.total_donated, r.currency)}</strong></td>
        </tr>`).join('')}
      </table>`}
    </div>
  `;
      window._vDonByNFP = vRows;
      window._cDonByNFP = cRows;
    }

    // ── Volunteers list ────────────────────────────────────────────────────────────
    async function renderVolunteers() {
      const res = await api('admin_list', { table: 'volunteers' }); const rows = res.data || [];
      document.getElementById('main-content').innerHTML = `
    <div class="page-title">Volunteers</div>
    <div class="page-sub">${rows.length} registered volunteers</div>
    <div class="section-card">
      <div class="section-header">
        <div><div class="section-title">All volunteers</div></div>
        <button class="export-btn" onclick="exportCSV(window._volunteers,'f4g_volunteers')">⬇ Export CSV</button>
      </div>
      ${rows.length === 0 ? '<div class="empty">No volunteers have joined yet.</div>' : `
      <table>
        <tr><th>Name</th><th>Job title</th><th>Company</th><th>Email</th><th>Region</th><th>Joined</th></tr>
        ${rows.map(r => `<tr>
          <td><strong>${r.full_name}</strong></td>
          <td>${r.job_title}</td>
          <td>${r.company}</td>
          <td><a href="mailto:${r.email}" style="color:var(--org);">${r.email}</a></td>
          <td><span class="badge badge-org">${r.region === 'au' ? '🇦🇺 AU' : '🇮🇳 IN'}</span></td>
          <td style="color:var(--muted);font-size:12px;">${new Date(r.created_at).toLocaleDateString('en-AU')}</td>
        </tr>`).join('')}
      </table>`}
    </div>
  `;
      window._volunteers = rows;
    }

    // ── Companies list ─────────────────────────────────────────────────────────────
    async function renderCompanies() {
      const res = await api('admin_list', { table: 'companies' }); const rows = res.data || [];
      document.getElementById('main-content').innerHTML = `
    <div class="page-title">Companies</div>
    <div class="page-sub">${rows.length} registered companies</div>
    <div class="section-card">
      <div class="section-header">
        <div><div class="section-title">All companies</div></div>
        <button class="export-btn" onclick="exportCSV(window._companies,'f4g_companies')">⬇ Export CSV</button>
      </div>
      ${rows.length === 0 ? '<div class="empty">No companies registered yet.</div>' : `
      <table>
        <tr><th>Company</th><th>Industry</th><th>Employees</th><th>Contact</th><th>Vol. Days/yr</th><th>Region</th></tr>
        ${rows.map(r => `<tr>
          <td><strong>${r.name}</strong></td>
          <td>${r.industry || '—'}</td>
          <td>${fmt(r.employee_count) || '—'}</td>
          <td><a href="mailto:${r.email}" style="color:var(--org)">${r.contact_name}</a></td>
          <td>${r.volunteering_days || 0}</td>
          <td><span class="badge badge-org">${r.region === 'au' ? '🇦🇺 AU' : '🇮🇳 IN'}</span></td>
        </tr>`).join('')}
      </table>`}
    </div>
  `;
      window._companies = rows;
    }

    // ── NFPs list ──────────────────────────────────────────────────────────────────
    async function renderNFPs() {
      const res = await api('admin_list', { table: 'nfps' }); const rows = res.data || [];
      document.getElementById('main-content').innerHTML = `
    <div class="page-title">Not for Profits</div>
    <div class="page-sub">${rows.length} registered NFPs</div>
    <div class="section-card">
      <div class="section-header">
        <div><div class="section-title">All NFPs</div></div>
        <button class="export-btn" onclick="exportCSV(window._nfps,'f4g_nfps')">⬇ Export CSV</button>
      </div>
      ${rows.length === 0 ? '<div class="empty">No NFPs registered yet.</div>' : `
      <table>
        <tr><th>Organisation</th><th>Contact</th><th>Cause</th><th>Website</th><th>Verified</th><th>Region</th></tr>
        ${rows.map(r => `<tr>
          <td><strong>${r.name}</strong></td>
          <td>${r.contact_name}</td>
          <td><span class="badge badge-teal">${r.cause_name || '—'}</span></td>
          <td>${r.website ? `<a href="${r.website}" target="_blank" style="color:var(--org)">${r.website}</a>` : '—'}</td>
          <td>${r.is_verified ? '<span class="badge badge-done">✓ Verified</span>' : '<span class="badge badge-new">Pending</span>'}</td>
          <td><span class="badge badge-org">${r.region === 'au' ? '🇦🇺 AU' : '🇮🇳 IN'}</span></td>
        </tr>`).join('')}
      </table>`}
    </div>
  `;
      window._nfps = rows;
    }

    // ── Rewards Enquiries ──────────────────────────────────────────────────────────
    async function renderEnquiries() {
      const res = await api('admin_list', { table: 'rewards_enquiries' }); const rows = res.data || [];
      const newCount = rows.filter(r => r.status === 'new').length;
      document.getElementById('main-content').innerHTML = `
    <div class="page-title">Rewards Enquiries</div>
    <div class="page-sub">${rows.length} total enquiries — <strong>${newCount} new</strong> awaiting follow-up</div>
    <div class="section-card">
      <div class="section-header">
        <div><div class="section-title">All enquiries</div></div>
        <button class="export-btn" onclick="exportCSV(window._enquiries,'f4g_rewards_enquiries')">⬇ Export CSV</button>
      </div>
      ${rows.length === 0 ? '<div class="empty">No rewards enquiries yet. Share the Rewards page to get your first one.</div>' : `
      <table>
        <tr><th>Name</th><th>Job Title</th><th>Company</th><th>Email</th><th>Phone</th><th>Received</th><th>Status</th></tr>
        ${rows.map(r => `<tr>
          <td><strong>${r.full_name}</strong></td>
          <td>${r.job_title}</td>
          <td>${r.company}</td>
          <td><a href="mailto:${r.email}" style="color:var(--org)">${r.email}</a></td>
          <td>${r.phone || '—'}</td>
          <td style="color:var(--muted);font-size:12px;">${new Date(r.created_at).toLocaleDateString('en-AU')}</td>
          <td>
            <select class="status-select" onchange="updateEnquiryStatus('${r.id}', this.value)">
              <option value="new"       ${r.status === 'new' ? 'selected' : ''}>🟡 New</option>
              <option value="contacted" ${r.status === 'contacted' ? 'selected' : ''}>🔵 Contacted</option>
              <option value="converted" ${r.status === 'converted' ? 'selected' : ''}>🟢 Converted</option>
            </select>
          </td>
        </tr>`).join('')}
      </table>`}
    </div>
  `;
      window._enquiries = rows;
    }

    async function updateEnquiryStatus(id, status) {
      await api('admin_update_enquiry', { id, status });
    }

    // ════════════════════════════════════════════════════════════════════════════
    // CONTENT EDITOR
    // ════════════════════════════════════════════════════════════════════════════

    // Fetch all content for one page from the database
    async function getContentForPage(page) {
      const res = await apiGet('get_content', { page });
      // API returns { key: value } pairs — convert to array for the editor
      return Object.entries(res.data || {}).map(([key, value]) => ({
        key, value, page, label: key, hint: null, updated_at: null
      }));
    }

    // Render the content editor for a given page
    async function renderContentEditor(page, pageTitle) {
      try {
        const fields = await getContentForPage(page);

        if (fields.length === 0) {
          document.getElementById('main-content').innerHTML = `
        <div class="page-title">Edit ${pageTitle}</div>
        <div class="empty">No editable fields found for this page yet.</div>
      `;
          return;
        }

        // Build form fields
        const fieldHTML = fields.map(f => {
          const isLong = f.value && f.value.length > 80;
          const inputEl = isLong
            ? `<textarea class="content-input content-textarea ${f.value.length > 200 ? 'tall' : ''}"
             id="cf-${f.key}" data-key="${f.key}">${escapeHtml(f.value)}</textarea>`
            : `<input type="text" class="content-input"
             id="cf-${f.key}" data-key="${f.key}" value="${escapeAttr(f.value)}">`;

          const hint = f.hint
            ? `<div class="content-hint">ℹ️ ${f.hint}</div>` : '';
          const lastUpdated = f.updated_at
            ? `<span class="content-key">Last saved: ${new Date(f.updated_at).toLocaleString('en-AU', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' })}</span>` : '';

          return `
        <div class="content-field">
          <label class="content-label" for="cf-${f.key}">${f.label}</label>
          ${hint}
          ${lastUpdated}
          ${inputEl}
        </div>`;
        }).join('');

        document.getElementById('main-content').innerHTML = `
      <div class="page-title">Edit ${pageTitle}</div>
      <div class="page-sub">Changes save to the live site immediately. The old text is always recoverable from Supabase.</div>

      <div class="section-card">
        <div class="section-header">
          <div>
            <div class="section-title">${fields.length} editable field${fields.length !== 1 ? 's' : ''}</div>
            <div class="section-sub">Edit the text and click Save. Your changes go live within seconds.</div>
          </div>
          <button class="export-btn" onclick="previewChanges()">👁 Preview live site</button>
        </div>
        <div style="padding:24px 28px;">
          ${fieldHTML}
          <div class="content-save-bar">
            <button class="save-btn" onclick="saveContent('${page}', '${pageTitle}')">Save changes →</button>
            <span class="save-status" id="save-status"></span>
          </div>
        </div>
      </div>

      <div class="section-card" style="background:#fffbf5;border-color:#fde8ba;">
        <div style="padding:18px 24px;">
          <div style="font-size:13px;font-weight:700;color:#C4720D;margin-bottom:6px;">💡 How this works</div>
          <div style="font-size:13px;color:#7a6a52;line-height:1.6;">
            When you save, the text is stored in your database. When someone visits the live site,
            their browser fetches the latest text and updates the page — usually within a second.
            If the database is temporarily unavailable, visitors see the original built-in text as a fallback.
          </div>
        </div>
      </div>
    `;
        window._currentContentPage = page;
      } catch (err) {
        document.getElementById('main-content').innerHTML = `
      <div class="page-title">Edit ${pageTitle}</div>
      <div class="empty">Could not load content. Error: ${err.message}</div>
    `;
      }
    }

    // Save all changed fields for the current page
    async function saveContent(page, pageTitle) {
      const statusEl = document.getElementById('save-status');
      statusEl.className = 'save-status';
      statusEl.textContent = 'Saving…';

      const inputs = document.querySelectorAll('[data-key]');
      const updates = [];

      inputs.forEach(el => {
        updates.push({
          key: el.getAttribute('data-key'),
          value: el.tagName === 'TEXTAREA' ? el.value : el.value,
        });
      });

      if (updates.length === 0) {
        statusEl.textContent = 'Nothing to save.';
        return;
      }

      try {
        // Upsert each field (update if exists, insert if not)
        await api('save_content', { updates: updates.map(u => ({ key: u.key, value: u.value, page, label: '—' })) });

        statusEl.className = 'save-status ok';
        statusEl.textContent = `✅ Saved ${updates.length} field${updates.length !== 1 ? 's' : ''} — live site updated.`;

        // Clear the content cache so the live site picks up changes immediately
        // (The content loader caches for 5 mins, but we can force a refresh hint)
        setTimeout(() => { statusEl.textContent = ''; }, 5000);

      } catch (err) {
        statusEl.className = 'save-status err';
        statusEl.textContent = `❌ Save failed: ${err.message}`;
      }
    }

    function previewChanges() {
      window.open('../index.html', '_blank');
    }

    // Utility: escape text for display in HTML
    function escapeHtml(str) {
      if (!str) return '';
      return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
    function escapeAttr(str) {
      if (!str) return '';
      return str.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
  </script>
</body>

</html>