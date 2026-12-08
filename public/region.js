/* Force4Good — region localization (India ⇄ Australia)
   - Reads region from ?region= param, then localStorage, defaults to 'in'
   - In 'au' mode: converts ₹ amounts to A$ (illustrative FX), swaps key terminology,
     remaps India-only pages to their AU equivalents, and tags links so region persists.
   - Adds a floating region switcher to every page that includes this script. */
(function () {
  var FX = 55; // illustrative INR per AUD — demo only

  function getRegion() {
    try { var pageRegion = document.documentElement.getAttribute('data-region'); if (pageRegion === 'in' || pageRegion === 'au') return pageRegion; } catch (e) {}
    try { var u = new URLSearchParams(location.search); if (u.get('region')) return u.get('region'); } catch (e) {}
    try { var s = localStorage.getItem('f4g_region'); if (s) return s; } catch (e) {}
    return 'in';
  }
  function store(r) { try { localStorage.setItem('f4g_region', r); } catch (e) {} }

  var region = getRegion();
  store(region);

  function fmtAUD(inr) {
    var a = inr / FX;
    if (a >= 1e6) return 'A$' + (a / 1e6).toFixed(a >= 1e7 ? 0 : 1).replace(/\.0$/, '') + 'M';
    if (a >= 1000) return 'A$' + (Math.round(a / 100) * 100).toLocaleString('en-AU');
    return 'A$' + (Math.max(1, Math.round(a / 10) * 10)).toLocaleString('en-AU');
  }
  function toAUD(num, suf) {
    var v = parseFloat(String(num).replace(/,/g, '')); if (isNaN(v)) return null;
    suf = (suf || '').toLowerCase();
    if (suf === 'cr' || suf === 'crore') v *= 1e7;
    else if (suf === 'l' || suf === 'lakh' || suf === 'lakhs') v *= 1e5;
    return fmtAUD(v);
  }
  function convCurrency(text) {
    // ₹-prefixed amounts (with or without lakh/crore suffix)
    text = text.replace(/₹\s?([\d,]+(?:\.\d+)?)\s?(crore|cr|lakhs|lakh|L)?/gi, function (m, n, s) {
      var r = toAUD(n, s); return r === null ? m : r;
    });
    // bare lakh/crore amounts that had no ₹ symbol (e.g. "of 4.5L")
    text = text.replace(/\b([\d,]+(?:\.\d+)?)\s?(crore|cr|lakhs|lakh|L)\b/g, function (m, n, s) {
      var r = toAUD(n, s); return r === null ? m : r;
    });
    return text;
  }

  // Plain phrase swaps (India → Australia), applied as literal replacements
  var PHRASES = [
    // full registered names (must precede the short forms below)
    ['CRY (Child Rights and You)','Save the Children Australia'],
    ['SNEHA (Society for Nutrition, Education and Health Action)','Beyond Blue'],
    ['Akshaya Patra Foundation','Foodbank Australia'],
    ['Magic Bus India Foundation','The Reach Foundation'],
    ['SaveLIFE Foundation','Royal Life Saving'],
    // charities / NFPs
    ['Teach For India','The Smith Family'],
    ['Magic Bus India','The Reach Foundation'],
    ['Magic Bus','The Reach Foundation'],
    ['HelpAge India','COTA Australia'],
    ['CARE India','CARE Australia'],
    ['Doctors For You','Royal Flying Doctor Service'],
    ['Salaam Baalak Trust','Berry Street'],
    ['Salaam Baalak','Berry Street'],
    ['Educate Girls','Country Education Foundation'],
    ['Akshaya Patra','Foodbank Australia'],
    ['Smile Foundation','Variety Australia'],
    ['Nanhi Kali','Australian Literacy & Numeracy Foundation'],
    ['GiveIndia','Australian Communities Foundation'],
    ['SaveLIFE','Royal Life Saving'],
    ['Apnalaya','Brotherhood of St Laurence'],
    ['Pratham','Ardoch'],
    ['SNEHA','Beyond Blue'],
    ['Goonj','GIVIT'],
    ['Rang De','Good Shepherd'],
    ['Awaaz Foundation','Clean Up Australia'],
    ['Awaaz','Clean Up Australia'],
    // companies
    ['Tata Consultancy Services (TCS)','Telstra'],
    ['Tata Consultancy Services','Telstra'],
    ['Tech Mahindra','WiseTech Global'],
    ['Hindustan Unilever','Unilever Australia'],
    ['HCLTech','Computershare'],
    ['Deloitte India','Deloitte Australia'],
    ['Reliance Industries','Woolworths Group'],
    ['ICICI Bank','Westpac'],
    ['Axis Bank','ANZ'],
    ['HSBC India','Commonwealth Bank'],
    ['Infosys','Atlassian'],
    ['Wipro','Canva'],
    // people (initials preserved so avatars still match)
    ['Rajiv Gupta','Ryan Grant'],
    ['Priya Mehta','Paige Mitchell'],
    ['Amit Kumar','Aaron Kelly'],
    ['Vikram Kapoor','Vincent King'],
    ['Pooja Nair','Phoebe Nguyen'],
    ['Maya Rao','Maya Roberts'],
    ['Deepa Varma','Daniel Vaughan'],
    ['Anjali Desai','Ashley Dunn'],
    ['Anita Desai','Amber Dixon'],
    ['Anjali Sharma','Amber Stewart'],
    ['Neha Singh','Natalie Scott'],
    ['Rohan Bose','Ryan Brooks'],
    ['Sanjay Rao','Scott Ross'],
    ['Neha Kapoor','Natalie King'],
    // places / activities
    ['Juhu Beach','Bondi Beach'],
    ['Govt. Senior Secondary School','Public High School'],
    ['Koramangala Shelter','Northbridge Shelter'],
    ['Lajpat Nagar','Parramatta'],
    ['New Delhi','Melbourne'],
    ['Dharavi','Mount Druitt'],
    ['Koramangala','Northbridge'],
    ['Bengaluru','Perth'],
    ['Bangalore','Perth'],
    ['Mumbai','Sydney'],
    ['Delhi','Melbourne'],
    ['Pune','Brisbane'],
    ['Maharashtra','New South Wales'],
    ['Karnataka','Western Australia'],
    ['Rajasthan','Queensland'],
    ['Goa','Tasmania']
  ];
  var RXTERMS = [
    [/NGO Darpan/g, 'ACNC Register'],
    [/\b80G\b/g, 'DGR'],
    [/\bCRY\b/g, 'Save the Children Australia'],
    [/\bTCS\b/g, 'Telstra'],
    [/\bHSBC\b/g, 'Commonwealth Bank'],
    [/\bTFI\b/g, 'TSF'],
    [/\bNGOs\b/g, 'charities'],
    [/\bNGO\b/g, 'charity'],
    [/\bIndian\b/g, 'Australian'],
    [/\bIndia\b/g, 'Australia']
  ];
  function convContent(text) {
    for (var i = 0; i < PHRASES.length; i++) {
      if (text.indexOf(PHRASES[i][0]) > -1) text = text.split(PHRASES[i][0]).join(PHRASES[i][1]);
    }
    for (var j = 0; j < RXTERMS.length; j++) text = text.replace(RXTERMS[j][0], RXTERMS[j][1]);
    return text;
  }

  // Exposed so page scripts (e.g. autocomplete lists) can localize their own data
  window.f4gRegion = region;
  window.f4gLocalize = function (s) {
    try { return region === 'au' ? convContent(convCurrency(String(s))) : s; } catch (e) { return s; }
  };

  function walk(node) {
    if (node.nodeType === 3) {
      var t = node.nodeValue, nt = convContent(convCurrency(t));
      if (nt !== t) node.nodeValue = nt;
    } else if (node.nodeType === 1 && !/^(SCRIPT|STYLE|TEXTAREA|INPUT|SELECT)$/.test(node.tagName) && !(node.classList && node.classList.contains('rg-skip'))) {
      for (var i = 0; i < node.childNodes.length; i++) walk(node.childNodes[i]);
    }
  }

  // India-only pages → AU equivalents when in AU mode
  var REMAP = {
    'force4good-csr-report.html': 'force4good-au-impact-report.html',
    'force4good-nfp-compliance.html': 'force4good-au-charity-compliance.html'
  };
  function fixLinks() {
    var links = document.querySelectorAll('a[href]');
    for (var i = 0; i < links.length; i++) {
      var a = links[i], h = a.getAttribute('href');
      if (!h || h.indexOf('http') === 0 || h.charAt(0) === '#') continue;
      var base = h.split('?')[0].split('#')[0];
      if (region === 'au' && REMAP[base]) { base = REMAP[base]; h = base; }
      if (base.slice(-5) === '.html' && h.indexOf('region=') === -1) {
        a.setAttribute('href', h + (h.indexOf('?') > -1 ? '&' : '?') + 'region=' + region);
      }
    }
  }

  function addSwitcher() {
    var bar = document.createElement('div');
    bar.style.cssText = 'position:fixed;right:14px;bottom:14px;z-index:99999;background:#fff;border:1px solid #e0dbd2;border-radius:30px;box-shadow:0 6px 22px rgba(0,0,0,.16);padding:7px 9px 7px 13px;display:flex;align-items:center;gap:9px;font-family:\'DM Sans\',system-ui,sans-serif;font-size:13px;cursor:pointer;user-select:none;transition:opacity .25s ease;';
    var label = document.createElement('span');
    label.style.cssText = 'font-weight:700;color:#1a3568;';
    label.textContent = (region === 'au' ? '🇦🇺 Australia' : '🇮🇳 India');
    var swap = document.createElement('span');
    swap.style.cssText = 'font-size:11px;color:#fff;background:#F7941D;border-radius:20px;padding:3px 9px;font-weight:700;';
    swap.textContent = (region === 'au' ? 'Switch to 🇮🇳' : 'Switch to 🇦🇺');
    bar.appendChild(label); bar.appendChild(swap);
    bar.title = 'Switch region (currency & terminology)';
    bar.onclick = function () {
      var next = (region === 'au' ? 'in' : 'au');
      store(next);
      var u = new URL(location.href); u.searchParams.set('region', next); location.href = u.toString();
    };
    document.body.appendChild(bar);

    // hide the toggle once the footer is in view so it never covers page/footer logos
    var ftr = document.querySelector('footer');
    if (ftr) {
      var reposition = function () {
        var top = ftr.getBoundingClientRect().top;
        var hide = top < (window.innerHeight - 36);
        bar.style.opacity = hide ? '0' : '1';
        bar.style.pointerEvents = hide ? 'none' : 'auto';
      };
      window.addEventListener('scroll', reposition, { passive: true });
      window.addEventListener('resize', reposition, { passive: true });
      reposition();
    }
  }

  function init() {
    if (region === 'au') walk(document.body);
    fixLinks();
    var page = location.pathname.split('/').pop();
    // if (page !== '{{route('volunteers')}}') addSwitcher();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
