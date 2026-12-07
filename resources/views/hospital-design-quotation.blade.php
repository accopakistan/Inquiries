<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" href="@modernAsset('assets/img/Favicon.png')">
<title>Healthcare & Interior Design Quotation | Ahmed Construction Company (ACCO)</title>
<meta name="robots" content="noindex, nofollow">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="@modernAsset('css/acco-calculators.css')?v={{ filemtime(public_path('css/acco-calculators.css')) }}">
<style id="acco-quote-style">{!! file_get_contents(public_path('css/acco-quotation-doc.css')) !!}</style>
</head>
<body>

<div id="site">

<header class="bar">
  <div class="wrap">
    <a class="logo" href="#top" aria-label="ACCO — Ahmed Construction Company"><img class="logo-img" src="@modernAsset('assets/img/Blue-Logo.png')" alt="ACCO — Ahmed Construction Company"></a>
    <div class="calc-switch" aria-label="Calculators">
      <a href="{{ url('/house-construction-cost-calculator') }}">House</a>
      <a href="{{ url('/commercial-plaza-cost-calculator') }}">Commercial Plaza</a>
      <a href="{{ url('/hospital-design-quotation') }}" class="active">Healthcare</a>
    </div>
    <div class="nav-right">
      <a class="btn ghost printhide" href="{{ url('/inquiries') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Inquiries</a>
      <a class="btn gold printhide" href="#estimator"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="12" y2="14"/><line x1="8" y1="18" x2="12" y2="18"/></svg>Prepare quotation</a>
    </div>
  </div>
</header>

<!-- ═══ HERO ═══ -->
<div class="hero" id="top">
  <div class="wrap">
    <div class="year-tag">Healthcare &amp; Interior Design · Pakistan</div>
    <h1>Healthcare design services, <em>priced per square foot.</em></h1>
    <p class="lede">Architecture and interior design services for hospitals, clinics, pharmacies, day care centres, and specialised healthcare facilities. Select the project type, enter the plot, floors, and drawings to prepare a PDF quotation.</p>

    <div class="rates">
      <div class="rate">
        <div class="lbl"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1E356B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 12h6"/><path d="M12 9v6"/></svg>Design fee</div>
        <div class="val">Rs 25<small>/ SFT</small></div>
        <div class="sub">Architecture and construction design, charged on the total covered area of every floor.</div>
      </div>
      <div class="rate">
        <div class="lbl"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#2991FB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>Standard package</div>
        <div class="val">6<small>drawing sets</small></div>
        <div class="sub">3D elevations, furniture layouts, architectural, structural with stability certificate, public health, and electrical.</div>
      </div>
      <div class="rate">
        <div class="lbl"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1E356B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>Deliverables</div>
        <div class="val">A3<small>+ CAD files</small></div>
        <div class="sub">Drawings for approval and construction, complete with AutoCAD soft copies.</div>
      </div>
    </div>

    <div class="citystrip">
      <b>Compliance</b>
      <span>Building Code of Pakistan — seismic &amp; fire safety · PEC guidelines · Provincial Healthcare Commissions</span>
    </div>
  </div>
</div>

<nav class="subnav printhide" aria-label="Page sections">
  <div class="wrap">
    <a href="#estimator">Quotation Builder</a>
    <a href="#drawings">Drawings</a>
    <a href="#why">Why ACCO</a>
    <a href="#terms">Terms &amp; Conditions</a>
  </div>
</nav>

<!-- ═══ ESTIMATOR ═══ -->
<section class="tint" id="estimator">
  <div class="wrap">
    <p class="eyebrow">Quotation builder</p>
    <h2>Prepare a healthcare design quotation</h2>
    <p class="section-lede">Fetch the client from the inquiries list, select the healthcare or interior project type, configure plot and floors, and choose the drawing sets.</p>

    <div class="wf-steps printhide" aria-label="Quotation workflow steps">
      <a class="wf-step" href="#step-client"><b>1</b>Client &amp; Inquiry</a>
      <a class="wf-step" href="#step-project"><b>2</b>Project &amp; Plot</a>
      <a class="wf-step" href="#step-floors"><b>3</b>Floors &amp; Area</a>
      <a class="wf-step" href="#step-drawings"><b>4</b>Drawings &amp; Fee</a>
    </div>

    <div class="est">
      <div class="est-controls">
        <!-- Step 1: Client & Inquiry -->
        <div class="ecard" id="step-client">
          <div class="ecard-head">
            <span class="step-num">1</span>
            <div>
              <h3>Client &amp; Inquiry Lookup</h3>
              <p>Pull client details by inquiry number or enter the client and organisation manually.</p>
            </div>
            <span class="opt-badge">Optional</span>
          </div>
          <div class="field">
            <label class="mini" for="qInq">Client ID — inquiry number</label>
            <div class="lookup">
              <input type="number" id="qInq" class="txt" min="1" step="1" inputmode="numeric" placeholder="e.g. 1235">
              <button type="button" class="btn" id="qInqGo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>Fetch client</button>
            </div>
            <div class="lookstat" id="qInqStat" role="status"></div>
            <div id="qInqSource"></div>
            <div class="grid2" style="margin-top:10px">
              <div><label class="mini" for="qClient">Client name</label><input type="text" id="qClient" class="txt" placeholder="e.g. Dr Bilal Alvi"></div>
              <div><label class="mini" for="qSal">Salutation</label>
                <select id="qSal" class="sel"><option value="Sir">Dear Sir</option><option value="Madam">Dear Madam</option><option value="Sir / Madam">Dear Sir / Madam</option></select></div>
              <div class="full"><label class="mini" for="qOrg">Organisation / project name</label><input type="text" id="qOrg" class="txt" placeholder="e.g. Rahim-u-din Foundation Hospital"></div>
              <div class="full"><label class="mini" for="qLoc">Location of project</label><input type="text" id="qLoc" class="txt" placeholder="e.g. Azad Jammu and Kashmir"></div>
            </div>
          </div>
        </div>

        <!-- Step 2: Healthcare Project & Plot -->
        <div class="ecard" id="step-project">
          <div class="ecard-head">
            <span class="step-num">2</span>
            <div>
              <h3>Healthcare Project &amp; Plot Size</h3>
              <p>Choose the facility category, optional bed count, and plot measurement unit.</p>
            </div>
          </div>

          <div class="field">
            <span class="ctrl-label">Healthcare project</span>
            <div class="grid2">
              <div><label class="mini" for="qBeds">Number of beds / seats (optional)</label><input type="number" id="qBeds" class="txt" min="0" step="1" inputmode="numeric" placeholder="e.g. 500"></div>
              <div><label class="mini" for="qType">Project type</label><select id="qType" class="sel"></select></div>
              <div class="full" id="qTypeCustomWrap" hidden><label class="mini" for="qTypeCustom">Custom project type</label><input type="text" id="qTypeCustom" class="txt" placeholder="e.g. Veterinary clinic or wellness centre"></div>
            </div>
          </div>

          <div class="field">
            <span class="ctrl-label">Plot size</span>
            <div class="plotin">
              <input type="number" id="pVal" min="0" step="any" value="10" inputmode="decimal" aria-label="Plot size">
              <select id="pUnit" class="sel" aria-label="Plot size unit"></select>
            </div>
            <div class="plotarea" id="plotArea">—</div>
          </div>
        </div>

        <!-- Step 3: Floors & Covered Area -->
        <div class="ecard" id="step-floors">
          <div class="ecard-head">
            <span class="step-num">3</span>
            <div>
              <h3>Floors &amp; Covered Area</h3>
              <p>Set basements, above-ground floors, coverage percentage, and per-floor areas.</p>
            </div>
          </div>

          <div class="field">
            <span class="ctrl-label">Floors</span>
            <div class="counts">
              <div><span class="mini">Basements</span>
                <div class="stepper" data-k="b"><button type="button" data-d="-1" aria-label="Fewer basements">−</button><input type="number" id="vB" min="0" max="5" step="1" inputmode="numeric" aria-label="Number of basements"><button type="button" data-d="1" aria-label="More basements">+</button></div>
              </div>
              <div><span class="mini">Floors above ground</span>
                <div class="stepper" data-k="u"><button type="button" data-d="-1" aria-label="Fewer upper floors">−</button><input type="number" id="vU" min="0" max="30" step="1" inputmode="numeric" aria-label="Number of floors above ground"><button type="button" data-d="1" aria-label="More upper floors">+</button></div>
              </div>
              <div class="covbox"><label class="mini" for="cov">Coverage %</label><input type="number" id="cov" min="0" max="100" step="any" inputmode="decimal"></div>
            </div>
            <div class="hint" id="cfgHint"></div>
          </div>

          <div class="field">
            <span class="ctrl-label">Covered area by floor (SFT)</span>
            <div class="floortbl">
              <table>
                <thead><tr><th>Floor</th><th class="num">Area (SFT)</th></tr></thead>
                <tbody id="floorBody"></tbody>
                <tfoot><tr><td>Total covered area</td><td class="num" id="floorTotal">—</td></tr></tfoot>
              </table>
            </div>
            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:10px">
              <label class="mini" for="allArea" style="margin:0">Same area on every floor</label>
              <input type="number" id="allArea" min="0" step="any" inputmode="decimal" placeholder="SFT" style="width:140px;font-size:14px;padding:7px 9px">
              <button type="button" class="linkbtn" id="applyAll">Apply</button>
              <button type="button" class="linkbtn" id="resetAreas">Reset to coverage</button>
            </div>
            <div style="margin-top:12px"><label class="mini" for="other">Mumty, machine rooms and service areas (SFT)</label>
              <input type="number" id="other" min="0" step="any" value="0" inputmode="decimal"></div>
            <div class="hint">Each floor defaults to plot area × coverage. Type over any floor to match the client's brief.</div>
          </div>
        </div>

        <!-- Step 4: Drawings, Rate & Delivery -->
        <div class="ecard" id="step-drawings">
          <div class="ecard-head">
            <span class="step-num">4</span>
            <div>
              <h3>Drawings, Design Rate &amp; Delivery</h3>
              <p>Select deliverable drawing sets, per-SFT design fee, and delivery schedule.</p>
            </div>
          </div>

          <div class="field" id="drawings">
            <span class="ctrl-label">Drawings and design work to be provided</span>
            <div id="drwList"></div>
            <div style="margin-top:10px">
              <button type="button" class="linkbtn" id="drwStd">Standard package</button>
              <button type="button" class="linkbtn" id="drwAll">Select all</button>
              <button type="button" class="linkbtn" id="drwNone">Clear</button>
            </div>
          </div>

          <div class="field grid2">
            <div>
              <span class="ctrl-label">Design rate</span>
              <label class="mini" for="rate">Rs per SFT of covered area</label>
              <input type="number" id="rate" min="0" step="any" inputmode="decimal">
              <div class="hint">Covers all selected drawings. Raise for specialist sets.</div>
            </div>
            <div>
              <span class="ctrl-label">Completion time</span>
              <label class="mini" for="days">Design completion (days)</label>
              <input type="number" id="days" min="1" step="1" inputmode="numeric" placeholder="Enter days">
              <div class="hint">Counted from advance payment on the quotation.</div>
            </div>
          </div>

          <div class="field">
            <span class="ctrl-label">Discount</span>
            <label class="chkline"><input type="checkbox" id="discOn"> Give a discount on this quotation</label>
            <div id="discWrap" hidden class="subpanel">
              <label class="mini" for="discAmt">Discount amount (Rs)</label>
              <input type="number" id="discAmt" min="0" step="1000" inputmode="numeric" placeholder="Enter amount">
              <div class="hint">Deducted from the total design fee and shown in the cost summary.</div>
            </div>
          </div>

          <div class="field">
            <span class="ctrl-label">Quotation options</span>
            <label class="chkline"><input type="checkbox" id="optProfile" checked> Include "Why ACCO" — healthcare design profile</label>
          </div>
        </div>
      </div>

      <div class="est-out" id="estOut">
        <div class="est-out-head">
          <h3>Design Fee Summary</h3>
          <span class="est-out-badge">Healthcare</span>
        </div>
        <div class="out-row"><div class="k">Plot<em id="oPlotBreak">—</em></div><div class="v" id="oPlot">—</div></div>
        <div class="out-row"><div class="k">Building<em id="oCfgBreak">—</em></div><div class="v" id="oCfg">—</div></div>
        <div class="out-row"><div class="k">Covered area<em id="oAreaBreak">—</em></div><div class="v" id="oArea">—</div></div>
        <div class="out-row"><div class="k">Design rate<em>PER SFT OF COVERED AREA</em></div><div class="v" id="oRate">—</div></div>
        <div class="out-row"><div class="k">Drawings<em id="oDrwBreak">—</em></div><div class="v" id="oDrw">—</div></div>
        <ul class="out-list" id="oDrwList"></ul>
        <div class="out-row"><div class="k">Completion time<em id="oDaysBreak">DESIGN DELIVERY</em></div><div class="v" id="oDays">—</div></div>
        <div class="out-row" id="rowDisc" hidden><div class="k">Discount<em>DEDUCTED FROM THE DESIGN FEE</em></div><div class="v" id="oDisc">—</div></div>

        <div class="note-box" id="calcWarn" role="status"></div>
        <div class="total">
          <div class="k">Total design fee</div>
          <div class="big" id="oTotal">—</div>
          <div class="alt" id="oAlt">—</div>
        </div>

        <button class="btn gold" type="button" id="qGen" style="width:100%;margin-top:16px;padding:13px 16px;font-size:14.5px"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>Create PDF quotation</button>
        <p class="disclaim">Design services only — construction, authority fees, soil investigation and site supervision are not included. If the covered area increases at the design stage, the fee increases at the same rate.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ WHY ACCO ═══ -->
<section class="dark" id="why">
  <div class="wrap">
    <p class="eyebrow">Why ACCO</p>
    <h2>Healthcare and interior design experts</h2>
    <p class="section-lede">ACCO Architects delivers practical, compliant and efficient designs for hospitals, clinics, pharmacies, day care centres and specialised healthcare facilities across Pakistan.</p>
    <div class="caps" id="whyCaps"></div>
  </div>
</section>

<!-- ═══ TERMS ═══ -->
<section id="terms">
  <div class="wrap">
    <p class="eyebrow">Terms</p>
    <h2>Terms and conditions in the quotation</h2>
    <div class="grid3" id="termCells"></div>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="foot-brand">
      <img class="foot-logo" src="@modernAsset('assets/img/Blue-Logo.png')" alt="ACCO">
      <div><b>Ahmed Construction Company (ACCO)</b> — Architecture · Engineering · Construction · 25+ years</div>
    </div>
    <div>Healthcare design quotation builder. Rates are indicative, not a contractual offer.</div>
  </div>
</footer>

</div><!-- /#site -->

<div id="quoteWrap" hidden>
  <div class="quote-toolbar">
    <div class="wrap">
      <span class="ttl">Quotation preview<br><span style="letter-spacing:0;text-transform:none;font-size:11.5px">In the print dialog choose <b>A4</b> paper and enable <b>Background graphics</b></span></span>
      <button class="btn ghost" type="button" id="qBack"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>Back to builder</button>
      <button class="btn ghost" type="button" id="qSaveCopy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>Save copy</button>
      <button class="btn ghost" type="button" id="qWord"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="m8 12 1.5 6 2.5-4 2.5 4 1.5-6"/></svg>Download Word</button>
      <button class="btn gold" type="button" id="qPrint"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>Save as PDF</button>
    </div>
  </div>
  <div class="quote-stage"><div class="quote-doc" id="quoteDoc"></div></div>
</div>

<script src="@modernAsset('js/inquiry-lookup.js')?v={{ filemtime(public_path('js/inquiry-lookup.js')) }}"></script>
<script src="@modernAsset('js/acco-quotation-render.js')?v={{ filemtime(public_path('js/acco-quotation-render.js')) }}"></script>
<script src="@modernAsset('js/acco-quotation-word.js')?v={{ filemtime(public_path('js/acco-quotation-word.js')) }}"></script>
<script src="@modernAsset('js/hospital-design-calc.js')?v={{ filemtime(public_path('js/hospital-design-calc.js')) }}"></script>
<script>

(function(){
  "use strict";

  // calculation engine — public/js/hospital-design-calc.js; every figure comes from C.estimate()
  var C = window.HospitalCalc;
  if(!C){
    document.getElementById("calcWarn").textContent = "The calculation script (public/js/hospital-design-calc.js) did not load, so the quotation cannot be prepared. Check that the file is uploaded to the server.";
    return;
  }
  var fmt = C.fmt, ordinal = C.ordinal, estimate = C.estimate, inWords = C.inWords;
  var LOOKUP_URL = "{{ url('/quotation/inquiry') }}";

  var TYPES = ["General hospital","Teaching hospital","Specialty hospital","Multi-specialty hospital",
    "Gynaecology & paediatric hospital","Oncology & radiology centre","Cardiac & dialysis unit",
    "Emergency & trauma centre","Maternity & neonatal care unit","Diagnostic lab & imaging centre",
    "Clinic / medical centre","Dental clinic","Pharmacy","Day care centre","Interior design",
    "Healthcare fit-out","Nursing home","Physiotherapy & rehabilitation centre","Veterinary clinic",
    "Other healthcare project"];

  var WHY = [
    {t:"PHC standard-compliant design", d:"Designed to Healthcare Commission guidelines for healthcare facilities.",
      l:["Patient safety and hygiene protocols","Infection control zoning","Ventilation, isolation and sanitation areas","Emergency department planning","Medical waste management areas"]},
    {t:"Trusted by healthcare leaders", d:"Consultants and surgeons, hospital CEOs and healthcare groups, medical universities, government health departments, NGOs and donor-funded projects.",
      l:["Clinical accuracy for ICUs, OTs, radiology suites and diagnostic labs"]},
    {t:"Complete design-build services", d:"Concept to completion under one roof.",
      l:["Feasibility and site selection","Hospital master planning","MEP and HVAC for healthcare standards","Medical gas and specialised systems","Structural engineering","Fire protection and safety compliance","Construction supervision and quality control"]},
    {t:"PHC-aligned infrastructure", d:"Ready for routine operations and for trauma care, epidemics and disaster readiness.",
      l:["Infection prevention and control (IPC)","Emergency preparedness planning","Patient and caregiver safety","Staff workflow efficiency","Sustainable, climate-responsive concepts"]},
    {t:"Healthcare designs for all scales", d:"From small clinics and pharmacies to 500-bed multi-specialty hospitals.",
      l:["General and teaching hospitals","Gynaecology and paediatric hospitals","Oncology and radiology centres","Cardiac and dialysis units","Emergency and trauma centres","Maternity and neonatal care units","Clinics, pharmacies and day care centres","Interior and healthcare fit-outs"]},
    {t:"National and international codes", d:"Headquartered in Lahore, serving Pakistan, the Middle East and South Asia.",
      l:["Building Code of Pakistan — seismic and fire safety","Pakistan Engineering Council (PEC) guidelines","Provincial Healthcare Commissions of Pakistan"]}
  ];

  function terms(){
    return [
      "This quotation excludes any tax.",
      "Work will start after advance payment.",
      "We will be providing A3 size drawings for approval and construction, along with CAD files.",
      "If the area of the design increases, the charge will also increase accordingly at the same rate per SFT.",
      "Drawings and services not listed in this quotation are not included and will be quoted separately if required.",
      "Authority scrutiny fees, NOCs, soil investigation and site supervision are not part of this quotation.",
      "This quotation is valid for 30 days from the above-mentioned date."
    ];
  }

  // ── formatting ────────────────────────────────
  function rs(n){ return "Rs " + fmt(n); }
  function months(d){ return (Math.round(d/30*2)/2).toString(); }   // to the nearest half month, as on the other quotation pages
  function qty(n){ return (Math.round(n*100)/100).toLocaleString("en-US", {maximumFractionDigits:2}); }
  function sft(n){ return qty(n) + " SFT"; }
  function words(n){
    if(n >= 10000000) return "≈ Rs " + (n/10000000).toFixed(2) + " Crore";
    if(n >= 100000)   return "≈ Rs " + (n/100000).toFixed(2) + " Lakh";
    return "";
  }
  function esc(s){
    return String(s == null ? "" : s).replace(/[&<>"]/g, function(c){
      return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c];
    });
  }
  function val(id){ return document.getElementById(id).value.trim(); }

  // ── state ─────────────────────────────────────
  var state = {plot:10, unit:"kanal", cov:C.COVERAGE, b:1, u:3, other:0, rate:C.RATE, over:{}, drw:{},
               days:0,    // design completion time entered for the quotation (0 = not entered)
               disc:false, discAmt:0};   // lump-sum discount off the design fee
  C.DRAWINGS.forEach(function(d){ state.drw[d.id] = d.on; });

  function cfgNow(){
    return {plot:state.plot, unit:state.unit, cov:state.cov, b:state.b, u:state.u, other:state.other, rate:state.rate, over:state.over,
            disc:state.disc ? state.discAmt : 0};
  }
  function chosen(){ return C.DRAWINGS.filter(function(d){ return state.drw[d.id]; }); }

  // ── controls ──────────────────────────────────
  document.getElementById("qType").innerHTML = TYPES.map(function(t){ return '<option>' + esc(t) + '</option>'; }).join("");
  document.getElementById("qType").addEventListener("change", function(){
    var custom = document.getElementById("qType").value === "Other healthcare project";
    document.getElementById("qTypeCustomWrap").hidden = !custom;
    if(custom) document.getElementById("qTypeCustom").focus();
  });
  var pUnit = document.getElementById("pUnit");
  pUnit.innerHTML = C.UNITS.map(function(u){ return '<option value="' + u.id + '">' + esc(u.label) + '</option>'; }).join("");
  pUnit.value = state.unit;

  function numInput(id, fn){
    var el = document.getElementById(id);
    el.addEventListener("input", function(){
      var v = parseFloat(el.value), ok = el.value !== "" && isFinite(v) && v >= 0;
      el.style.borderColor = ok ? "" : "#B3261E";
      if(ok) fn(v);
    });
  }
  numInput("pVal", function(v){ state.plot = v; state.over = {}; renderAll(); });
  pUnit.addEventListener("change", function(){ state.unit = pUnit.value; state.over = {}; renderAll(); });
  numInput("cov", function(v){ state.cov = Math.min(100, v); state.over = {}; renderAll(); });
  numInput("other", function(v){ state.other = v; render(); });
  numInput("rate", function(v){ state.rate = v; render(); });
  numInput("days", function(v){ state.days = Math.round(v); render(); });
  numInput("discAmt", function(v){ state.discAmt = v; render(); });
  document.getElementById("discOn").addEventListener("change", function(e){
    state.disc = e.target.checked;
    document.getElementById("discWrap").hidden = !state.disc;
    if(state.disc) document.getElementById("discAmt").focus();
    render();
  });

  function setCount(k, v){
    state[k] = Math.max(0, Math.min(C.MAX[k], Math.round(v)));
    var keys = C.rowsOf(C.sanitize(cfgNow())).map(function(r){ return r.k; });
    Object.keys(state.over).forEach(function(key){ if(keys.indexOf(key) === -1) delete state.over[key]; });
  }
  Array.prototype.forEach.call(document.querySelectorAll(".stepper"), function(st){
    var k = st.getAttribute("data-k");
    st.addEventListener("click", function(e){
      var b = e.target.closest("button");
      if(!b || b.disabled) return;
      setCount(k, state[k] + parseInt(b.getAttribute("data-d"), 10));
      renderAll();
    });
    st.querySelector("input").addEventListener("input", function(e){
      var v = parseFloat(e.target.value);
      if(!isFinite(v)) return;
      setCount(k, v);
      renderAll();
    });
  });

  document.getElementById("applyAll").addEventListener("click", function(){
    var v = parseFloat(document.getElementById("allArea").value);
    if(!isFinite(v) || v < 0) return;
    C.rowsOf(C.sanitize(cfgNow())).forEach(function(r){ if(r.k !== "other") state.over[r.k] = v; });
    renderAll();
  });
  document.getElementById("resetAreas").addEventListener("click", function(){ state.over = {}; renderAll(); });

  // drawings checklist
  var drwList = document.getElementById("drwList");
  drwList.innerHTML = C.DRAWINGS.map(function(d){
    return '<label class="drw"><input type="checkbox" data-id="' + d.id + '">' +
      '<div><b>' + esc(d.label) + (d.on ? '<span class="std">STANDARD</span>' : '') + '</b><span>' + esc(d.desc) + '</span></div></label>';
  }).join("");
  drwList.addEventListener("change", function(e){
    var id = e.target.getAttribute("data-id");
    if(!id) return;
    state.drw[id] = e.target.checked;
    render();
  });
  function setDrawings(fn){ C.DRAWINGS.forEach(function(d){ state.drw[d.id] = fn(d); }); renderDrawings(); render(); }
  document.getElementById("drwStd").addEventListener("click", function(){ setDrawings(function(d){ return d.on; }); });
  document.getElementById("drwAll").addEventListener("click", function(){ setDrawings(function(){ return true; }); });
  document.getElementById("drwNone").addEventListener("click", function(){ setDrawings(function(){ return false; }); });
  function renderDrawings(){
    Array.prototype.forEach.call(drwList.querySelectorAll("input"), function(i){ i.checked = !!state.drw[i.getAttribute("data-id")]; });
  }

  // ── inquiry lookup — public/js/inquiry-lookup.js ──
  function attachLookup(){
    return InquiryLookup.attach({url:LOOKUP_URL, input:"qInq", button:"qInqGo", status:"qInqStat", source:"qInqSource", onFound:function(d){
      var h = d.hints, set = InquiryLookup.set, got = ["client name"], todo = [];
      document.getElementById("qClient").value = d.name || "";
      if(d.location){ document.getElementById("qLoc").value = d.location; got.push("location"); }
      if(h.hospital_type && set("qType", h.hospital_type, "change")) got.push(h.hospital_type.toLowerCase());
      if(h.beds){ set("qBeds", h.beds); got.push(h.beds + " beds"); }
      if(h.plot){
        // frontage × depth goes in as SFT; the other units exist on the page as they are
        set("pUnit", h.plot.w ? "sft" : h.plot.unit, "change");
        set("pVal", h.plot.w ? h.plot.sft : h.plot.value);
        got.push("plot " + InquiryLookup.plotText(h.plot));
      } else todo.push("plot size");
      if(h.floors){
        if(h.floors.b != null) set("vB", h.floors.b);
        if(h.floors.u != null) set("vU", h.floors.u);
        got.push("floors (" + h.floors.text + ")");
      } else todo.push("basements and floors");
      todo.push("covered area of each floor", "drawings");
      return {applied:got, notes:todo};
    }});
  }

  // ── rendering ─────────────────────────────────
  function setVal(id, v){ var el = document.getElementById(id); if(document.activeElement !== el) el.value = v; }

  function renderControls(){
    setVal("pVal", state.plot); setVal("cov", state.cov); setVal("other", state.other); setVal("rate", state.rate);
    setVal("vB", state.b); setVal("vU", state.u);
    pUnit.value = state.unit;
    Array.prototype.forEach.call(document.querySelectorAll(".stepper"), function(st){
      var k = st.getAttribute("data-k"), btns = st.querySelectorAll("button");
      btns[0].disabled = state[k] <= 0;
      btns[1].disabled = state[k] >= C.MAX[k];
    });
  }

  function renderFloors(){
    var rows = C.rowsOf(C.sanitize(cfgNow())).filter(function(r){ return r.k !== "other"; });
    var tb = document.getElementById("floorBody");
    tb.innerHTML = "";
    rows.forEach(function(r){
      var tr = document.createElement("tr");
      if(state.over[r.k] != null && state.over[r.k] !== r.def) tr.className = "edited";
      tr.innerHTML = '<td class="name">' + esc(r.label) + '</td>' +
        '<td class="num"><input type="number" min="0" step="any" inputmode="decimal" aria-label="' + esc(r.label) + ' area" value="' + (Math.round(r.area * 100) / 100) + '"></td>';
      tr.querySelector("input").addEventListener("input", function(e){
        var v = parseFloat(e.target.value);
        if(e.target.value === "") delete state.over[r.k];
        else state.over[r.k] = (isFinite(v) && v >= 0) ? v : 0;
        tr.className = (state.over[r.k] != null && state.over[r.k] !== r.def) ? "edited" : "";
        render();
      });
      tb.appendChild(tr);
    });
  }

  function render(){
    var e = estimate(cfgNow()), cfg = e.cfg, d = chosen();
    document.getElementById("calcWarn").textContent = e.warnings.length ? "Check inputs: " + e.warnings.join(" · ") + "." : "";
    var unit = C.byId(C.UNITS, cfg.unit);

    document.getElementById("plotArea").textContent = fmt(e.plotSft) + " SFT · " + fmt(e.plotSft / 9) + " sq yd · " + (Math.round(e.plotSft / 43560 * 100) / 100) + " acre";
    document.getElementById("cfgHint").textContent = e.desc + " — " + e.floors + (e.floors > 1 ? " floors" : " floor") + ".";
    document.getElementById("floorTotal").textContent = sft(e.total);

    document.getElementById("oPlot").textContent = qty(cfg.plot) + " " + unit.label;
    document.getElementById("oPlotBreak").textContent = fmt(e.plotSft) + " SFT · " + qty(cfg.cov) + "% COVERAGE";
    document.getElementById("oCfg").textContent = e.floors + (e.floors > 1 ? " floors" : " floor");
    document.getElementById("oCfgBreak").textContent = e.desc.toUpperCase();
    document.getElementById("oArea").textContent = sft(e.total);
    document.getElementById("oAreaBreak").textContent = e.uniform != null ? fmt(e.uniform) + " SFT EACH FLOOR" + (cfg.other ? " + " + fmt(cfg.other) + " OTHER" : "") : "AS PER FLOOR SCHEDULE";
    document.getElementById("oRate").textContent = "Rs " + qty(cfg.rate);
    document.getElementById("oDrw").textContent = d.length + " of " + C.DRAWINGS.length;
    document.getElementById("oDrwBreak").textContent = d.length ? "TICKED BELOW" : "NONE SELECTED";
    document.getElementById("oDrwList").innerHTML = d.map(function(x){ return "<li>" + esc(x.label) + "</li>"; }).join("");
    document.getElementById("oDays").textContent = state.days ? state.days + " days" : "Enter days";
    document.getElementById("oDaysBreak").textContent = state.days ? "≈ " + months(state.days) + " MONTHS · DESIGN DELIVERY" : "DESIGN DELIVERY";
    document.getElementById("rowDisc").hidden = !e.disc;
    document.getElementById("oDisc").textContent = "− " + rs(e.disc);
    document.getElementById("oTotal").textContent = rs(e.net);
    document.getElementById("oAlt").textContent = e.net ? words(e.net) + "   ·   " + sft(e.total) + " × Rs " + qty(cfg.rate) + (e.disc ? " − " + rs(e.disc) + " discount" : "") : "";
  }

  function renderAll(){ renderControls(); renderFloors(); render(); }

  document.getElementById("whyCaps").innerHTML = WHY.map(function(w, i){
    return '<div class="cap"><div class="n">0' + (i + 1) + '</div><h4>' + esc(w.t) + '</h4><p>' + esc(w.d) + '</p>' +
      '<ul>' + w.l.map(function(x){ return '<li>' + esc(x) + '</li>'; }).join("") + '</ul></div>';
  }).join("");
  document.getElementById("termCells").innerHTML = terms().map(function(t, i){
    return '<div class="cell"><div class="n">TERM ' + (i < 9 ? "0" : "") + (i + 1) + '</div><p style="color:#3B4A5E">' + esc(t) + '</p></div>';
  }).join("");

  // ══ QUOTATION GENERATOR ═══════════════════════════════
  var LOGO = "data:image/png;base64,{{ base64_encode(file_get_contents(public_path('assets/img/Logo.png'))) }}";

  var MONTHS = ["January","February","March","April","May","June","July","August","September","October","November","December"];
  function dateTxt(d){ return MONTHS[d.getMonth()] + " " + d.getDate() + ", " + d.getFullYear(); }
  function today(){ return dateTxt(new Date()); }
  function validTill(){ var d = new Date(); d.setDate(d.getDate() + 30); return dateTxt(d); }
  function inqNo(){ var n = parseInt(val("qInq"), 10); return n > 0 ? n : null; }
  var QREF = "";
  function projectCode(){
    var type = document.getElementById("qType").value;
    if(type === "Other healthcare project") type = val("qTypeCustom") || "Healthcare project";
    var lower = type.toLowerCase();
    if(lower.indexOf("interior") !== -1 || lower.indexOf("fit-out") !== -1) return "INT";
    if(lower.indexOf("pharmacy") !== -1) return "PHA";
    if(lower.indexOf("day care") !== -1) return "DCC";
    if(lower.indexOf("clinic") !== -1 || lower.indexOf("centre") !== -1 || lower.indexOf("center") !== -1) return "CLN";
    if(lower.indexOf("hospital") !== -1) return "HOS";
    return "HCF";
  }
  function refNo(){
    var n = inqNo();
    var code = projectCode();
    if(n) return "ACCO/QTN/" + code + n;
    var d = new Date(), p = function(x){ return (x<10?"0":"") + x; };
    return "ACCO/QTN/" + code + "-" + d.getFullYear() + p(d.getMonth()+1) + p(d.getDate()) + "-" + String(Math.floor(Math.random()*900)+100);
  }

  function buildQuote(){
    QREF = refNo();
    var e = estimate(cfgNow()), cfg = e.cfg, d = chosen(), unit = C.byId(C.UNITS, cfg.unit);
    var client = val("qClient") || "—", org = val("qOrg"), loc = val("qLoc");
    var beds = parseInt(val("qBeds"), 10), type = document.getElementById("qType").value;
    if(type === "Other healthcare project") type = val("qTypeCustom") || "Healthcare project";
    var hospitalLike = /hospital|maternity|medical|cardiac|dialysis|trauma|oncology|radiology|pharmacy|care/i.test(type);
    var interiorLike = /interior|fit-out|fitout/i.test(type);
    var bldg = (beds > 0 && hospitalLike ? beds + " Bed " : "") + type + (hospitalLike ? " Building" : "");
    var subject = (interiorLike
      ? "Quotation for " + type + " Services"
      : "Quotation for design of " + bldg) + (loc ? " at " + loc : "");
    var costDescription = interiorLike
      ? type + " Services"
      : "Architecture and Construction Design of " + e.floors + " Floor " + bldg;
    var sec = 0;
    var nextNum = function(){ sec++; return String(sec); };
    var SVG = AccoQuoteRender.svg;

    var body1 = '<table class="qt"><tbody>' +
      '<tr><td class="k">Project</td><td colspan="3"><b>' + esc(bldg) + '</b>' + (bldg !== type ? ' &nbsp;<span class="qd">' + esc(type) + '</span>' : '') + '</td></tr>' +
      '<tr><td class="k">Location</td><td colspan="3">' + esc(loc || "—") + '</td></tr>' +
      '<tr><td class="k">Plot size</td><td>' + qty(cfg.plot) + ' ' + esc(unit.label) + ' &nbsp;(' + fmt(e.plotSft) + ' SFT)</td>' +
          '<td class="k">Floors</td><td><b>' + e.floors + '</b> &mdash; ' + esc(e.desc) + '</td></tr>' +
      '<tr><td class="k">Total covered area</td><td><b>' + sft(e.total) + '</b></td><td class="k">Design rate</td><td>Rs ' + qty(cfg.rate) + ' / SFT</td></tr>' +
      '<tr><td class="k">Completion period</td><td colspan="3"><b>' + state.days + ' days</b> from receipt of the advance payment (&asymp; ' + months(state.days) + ' months)</td></tr>' +
      '</tbody></table>';

    var areaNote = e.uniform != null ? "Covered area of each floor (" + fmt(e.uniform) + " SFT)" + (cfg.other ? ", plus " + fmt(cfg.other) + " SFT mumty, machine rooms and service areas" : "")
      : "Covered area as per the floor schedule above";
    var bodyCost =
      '<table class="qt"><thead><tr><th class="c">Sr.#</th><th>Description</th><th class="n">Covered area</th><th class="n">Rate (Rs.)</th><th class="n">Amount (Rs.)</th></tr></thead><tbody>' +
      '<tr><td class="c">1</td><td><b>' + esc(costDescription) + ' (' + esc(e.desc) + ')</b><br><span class="qd">' + esc(areaNote) + '</span></td>' +
        '<td class="n">' + qty(e.total) + ' SFT</td><td class="n">' + qty(cfg.rate) + '/-</td><td class="n">' + fmt(e.fee) + '/-</td></tr>' +
      (e.disc ? '<tr class="sub"><td colspan="4">SUBTOTAL</td><td class="n">' + fmt(e.fee) + '/-</td></tr>' +
                '<tr><td class="c">2</td><td colspan="3"><b>Less: Discount</b><br><span class="qd">Deducted from the design fee</span></td><td class="n">&minus; ' + fmt(e.disc) + '/-</td></tr>' : '') +
      '</tbody></table>' +
      '<div class="qcost-wrap">' +
        '<div class="qtotal-card">' +
          '<div class="qtotal-lbl">' + SVG.rate + '<span>Total Cost</span></div>' +
          '<div class="qtotal-val">' + rs(e.net) + '/-</div>' +
        '</div>' +
        '<div class="qavg-card">' + SVG.layers + '<div class="qavg-title">Design Rate<br>per Square Foot</div><div class="qavg-badge">Rs ' + qty(cfg.rate) + ' / SFT</div></div>' +
      '</div>' +
      '<div class="qwords"><div class="qwords-tag">Amount in Words</div><div class="qwords-txt">' + inWords(e.net) + '</div></div>';

    var bodyArea = '<table class="qt"><thead><tr><th>Floor</th><th class="n">Covered area (SFT)</th></tr></thead><tbody>' +
      e.rows.map(function(r){ return '<tr><td><b>' + esc(r.label) + '</b></td><td class="n">' + qty(r.area) + '</td></tr>'; }).join("") +
      '<tr class="sub"><td>TOTAL COVERED AREA</td><td class="n">' + qty(e.total) + '</td></tr></tbody></table>';

    var bodyDrawings = d.length
      ? '<table class="qt"><thead><tr><th class="c">Status</th><th>Deliverable / Drawing Set</th></tr></thead><tbody>' + d.map(function(x){
          return '<tr><td class="tick">&#10003;</td><td><b>' + esc(x.label) + '</b><br><span class="qd">' + esc(x.desc) + '</span></td></tr>';
        }).join("") + '</tbody></table>'
      : '<div class="qcallout">No drawings selected.</div>';

    var profileOn = document.getElementById("optProfile").checked;
    var sections = [
      { num: nextNum(), titleHtml: "Project particulars", bodyHtml: body1, splitMode: "none" },
      { num: nextNum(), titleHtml: "Cost summary", bodyHtml: bodyCost, splitMode: "none" },
      { num: nextNum(), titleHtml: "Covered area schedule", breakBefore: true, bodyHtml: bodyArea, splitMode: "table" },
      { num: nextNum(), titleHtml: "List of architectural design work", bodyHtml: bodyDrawings, splitMode: "table" }
    ];

    if(profileOn){
      sections.push({
        num: nextNum(),
        titleHtml: "ACCO Architects — Healthcare design experts",
        breakBefore: true,
        bodyHtml: '<div class="qcols">' +
          [WHY.slice(0, 3), WHY.slice(3)].map(function(col){
            return '<div>' + col.map(function(w){
              return '<h4>' + esc(w.t) + '</h4><p>' + esc(w.d) + '</p><ul class="qlist">' + w.l.map(function(x){ return '<li>' + esc(x) + '</li>'; }).join("") + '</ul>';
            }).join("") + '</div>';
          }).join("") +
        '</div>',
        splitMode: "none"
      });
    }

    sections.push({
      num: nextNum(),
      titleHtml: "Terms &amp; conditions",
      breakBefore: !profileOn,
      bodyHtml: '<div class="qcard-list"><ol class="terms">' + terms().map(function(x){ return '<li>' + esc(x) + '</li>'; }).join("") + '</ol></div>',
      splitMode: "list"
    });

    var closingHtml =
      '<div class="qaccept" style="margin-top:14px">' +
        '<div class="qclose" style="margin:0"><p>We will be obliged for your cooperation in this regard.</p><p>Thanks &amp; Regards,</p>' +
          '<div class="nm">Tanveer Ahmed</div><p>Director, Ahmed Construction Company</p></div>' +
      '</div>';

    var clientDisplay = '<b>' + esc(client) + '</b>' + (org ? '<small>' + esc(org) + '</small>' : '');

    AccoQuoteRender.render(document.getElementById("quoteDoc"), {
      logoWhite: LOGO,
      icon: "hospital",
      title: "Quotation — " + type,
      contTitle: "Design Quotation — " + type,
      subtitle: "Architecture & Construction Design Services",
      ref: QREF,
      date: today(),
      glanceTag: "Design Quotation",
      metaRows: [
        ["To", clientDisplay],
        ["Project Site", esc(loc || "—")],
        ["Quotation Ref.", "<b>" + esc(QREF) + "</b>"],
        ["Date", esc(today())],
        ["Valid Till", esc(validTill())]
      ],
      glanceItems: [
        { k: "Plot Size", v: qty(cfg.plot) + " " + unit.label + " (" + fmt(e.plotSft) + " SFT)" },
        { k: "Floors", v: e.floors + " — " + e.desc },
        { k: "Covered Area", v: sft(e.total) },
        { k: "Design Fee", v: rs(e.net) + "/-" },
        { k: "Facility", v: bldg, full: true }
      ],
      introExtraHtml:
        '<div class="qsubj"><b>SUBJECT</b>' + esc(subject.toUpperCase()) + '</div>' +
        '<div class="qletter"><p>Dear ' + esc(document.getElementById("qSal").value) + ',</p><p>ACCO is pleased to submit our best quote for the subject work as follows:</p></div>',
      pillars: [
        { ico: "hospital", t: "Clinical Expertise" },
        { ico: "award", t: "Code Compliant" },
        { ico: "team", t: "Experienced Team" },
        { ico: "calendar", t: "On-Time Delivery" }
      ],
      sections: sections,
      closingHtml: closingHtml
    });
  }

  function showQuote(show){
    document.body.classList.toggle("quote-mode", show);
    document.getElementById("site").hidden = show;
    document.getElementById("quoteWrap").hidden = !show;
    window.scrollTo(0,0);
  }

  document.getElementById("qGen").addEventListener("click", function(){
    // a ticked discount needs its amount
    if(state.disc && !state.discAmt){
      var da = document.getElementById("discAmt");
      da.style.borderColor = "#B3261E";
      da.scrollIntoView({block:"center"});
      da.focus();
      return;
    }
    // the completion time is always entered by hand
    if(!state.days){
      var d = document.getElementById("days");
      d.style.borderColor = "#B3261E";
      d.scrollIntoView({block:"center"});
      d.focus();
      return;
    }
    buildQuote(); showQuote(true);
  });
  document.getElementById("qBack").addEventListener("click", function(){ showQuote(false); });

  // filename used for both save actions — inquiry number first, then client name
  function quoteFileName(){
    var c = val("qClient").replace(/[^A-Za-z0-9 ]/g,"").replace(/\s+/g,"-");
    var n = inqNo();
    return [n ? projectCode() + n : "", c].filter(Boolean).join("-") || QREF.replace(/[^A-Za-z0-9]/g,"-");
  }

  function needClient(){
    if(val("qClient")) return false;
    showQuote(false);
    var el = document.getElementById("qClient");
    el.focus();
    el.style.borderColor = "#0057B8";
    el.placeholder = "Enter client name — used for the file name";
    return true;
  }

  // Save as PDF — names the file via document.title, then opens the print dialog
  document.getElementById("qPrint").addEventListener("click", function(){
    if(needClient()) return;
    var t = document.title;
    document.title = quoteFileName();
    window.print();
    setTimeout(function(){ document.title = t; }, 1200);
  });

  // Download Word — the same quotation as an editable A4 Word file (public/js/acco-quotation-word.js)
  document.getElementById("qWord").addEventListener("click", function(){
    if(needClient()) return;
    AccoQuoteWord.download(AccoQuoteRender.lastSpec, quoteFileName());
  });

  // Save copy — downloads the quotation as a standalone HTML file
  document.getElementById("qSaveCopy").addEventListener("click", function(){
    if(needClient()) return;
    var css = "";
    Array.prototype.forEach.call(document.querySelectorAll("style"), function(s){ css += s.textContent + "\n"; });
    var doc = '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">' +
      '<meta name="viewport" content="width=device-width, initial-scale=1">' +
      '<title>' + esc(quoteFileName()) + '</title>' +
      '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">' +
      '<style>' + css +
        'body{margin:0;background:#E2E8F0}' +
        '@media print{@page{size:A4 portrait;margin:0}' +
        'html,body{background:#fff!important;margin:0!important}.quote-stage{padding:0!important;background:#fff!important}' +
        '.quote-doc{width:210mm!important;max-width:none!important;gap:0!important}}' +
      '</style></head>' +
      '<body class="quote-mode"><div class="quote-stage"><div class="quote-doc">' +
      document.getElementById("quoteDoc").innerHTML +
      '</div></div></body></html>';
    var blob = new Blob([doc], {type:"text/html;charset=utf-8"});
    var url = URL.createObjectURL(blob);
    var link = document.createElement("a");
    link.href = url; link.download = quoteFileName() + ".html";
    document.body.appendChild(link); link.click(); document.body.removeChild(link);
    setTimeout(function(){ URL.revokeObjectURL(url); }, 4000);
  });

  renderDrawings();
  renderAll();
  attachLookup();   // also fetches ?inquiry=1235 straight away
})();

</script>
</body>
</html>
