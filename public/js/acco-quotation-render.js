/* ==========================================================================
   ACCO Quotation Document Renderer & Dynamic A4 Paginator (Design 2)
   Shared exclusively by the three calculator quotation views.
   Does NOT perform or alter any cost calculation or business wording.
   ========================================================================== */
(function (global) {
  "use strict";

  var SVG = {
    house: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
    plaza: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/></svg>',
    hospital: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 12h6M12 9v6"/></svg>',
    plot: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>',
    area: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>',
    scope: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 12 2 2 4-4"/></svg>',
    rate: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9.5 9.5c0-1 1.1-1.8 2.5-1.8s2.5.8 2.5 1.8-1.1 1.7-2.5 1.8-2.5.8-2.5 1.9 1.1 1.8 2.5 1.8 2.5-.8 2.5-1.8"/></svg>',
    clock: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>',
    calendar: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
    layers: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
    award: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
    team: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    handshake: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
    pin: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
    phone: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
    mail: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>',
    globe: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>'
  };

  function esc(s) {
    return String(s || "").replace(/[&<>"]/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c];
    });
  }

  function heroBannerHtml(spec) {
    return (
      '<div class="qhero">' +
        '<svg class="qhero-bg" viewBox="0 0 800 92" preserveAspectRatio="none" aria-hidden="true">' +
          '<rect x="0" y="0" width="800" height="92" fill="#FFFFFF"/>' +
          '<polygon points="0,0 470,0 416,92 0,92" fill="#1E356B"/>' +
          '<polygon points="470,0 492,0 438,92 416,92" fill="#2991FB"/>' +
          '<line x1="0" y1="90.5" x2="800" y2="90.5" stroke="#E2E8F0" stroke-width="1.5"/>' +
        '</svg>' +
        '<div class="qhero-inner">' +
          '<img class="qhero-logo" src="' + spec.logoWhite + '" alt="Ahmed Construction Company">' +
          '<div class="qhero-motto">Design<span class="dot">&bull;</span>Build<span class="dot">&bull;</span>Deliver' +
            '<small>Ahmed Construction Company (ACCO)</small></div>' +
        '</div>' +
      '</div>'
    );
  }

  function contHeaderHtml(spec) {
    return (
      '<div class="qcont-head">' +
        '<svg class="qcont-bg" viewBox="0 0 800 60" preserveAspectRatio="none" aria-hidden="true">' +
          '<rect x="0" y="0" width="800" height="60" fill="#FFFFFF"/>' +
          '<polygon points="0,0 144,0 118,60 0,60" fill="#1E356B"/>' +
          '<polygon points="144,0 158,0 132,60 118,60" fill="#2991FB"/>' +
        '</svg>' +
        '<div class="qcont-inner">' +
          '<div class="qcont-logo-wrap"><img class="qcont-logo" src="' + spec.logoWhite + '" alt="ACCO"></div>' +
          '<div class="qcont-mid"><b>' + esc(spec.contTitle || spec.title) + '</b><span>' + esc(spec.subtitle) + '</span></div>' +
          '<div class="qcont-ref">Quotation Ref:<b>' + esc(spec.ref) + '</b>Date: ' + esc(spec.date) + '</div>' +
        '</div>' +
      '</div>'
    );
  }

  function sheetFooterHtml(spec, isFirst) {
    var leftHtml = isFirst
      ? '<span class="qfoot-item">' + SVG.pin + 'Bigcity Plaza, Gulberg-III, Lahore</span>' +
        '<span class="qfoot-item">' + SVG.phone + '0322-8000190</span>' +
        '<span class="qfoot-item">' + SVG.mail + 'info@acco.com.pk</span>' +
        '<span class="qfoot-item">' + SVG.globe + 'acco.com.pk</span>'
      : '<span class="qfoot-item">' + SVG.globe + 'www.acco.com.pk</span>' +
        '<span class="qfoot-item">Ahmed Construction Company (ACCO) &middot; Architecture, Engineering &amp; Construction</span>';

    return (
      '<div class="qsheet-foot">' +
        '<svg class="qsheet-foot-bg" viewBox="0 0 800 36" preserveAspectRatio="none" aria-hidden="true">' +
          '<rect x="0" y="0" width="800" height="36" fill="#1E356B"/>' +
          '<polygon points="658,0 800,0 800,36 636,36" fill="#2991FB"/>' +
          '<polygon points="646,0 658,0 636,36 624,36" fill="#162954"/>' +
        '</svg>' +
        '<div class="qsheet-foot-inner">' +
          '<div class="qfoot-left">' + leftHtml + '</div>' +
          '<div class="qfoot-page">Page 1 of 1</div>' +
        '</div>' +
      '</div>'
    );
  }

  function introHtml(spec) {
    var iconSvg = SVG[spec.icon] || SVG.house;
    var metaRows = (spec.metaRows || []).map(function (r) {
      return '<tr><td class="ml">' + esc(r[0]) + '</td><td class="mc">:</td><td class="mv">' + r[1] + '</td></tr>';
    }).join("");

    var glanceItems = (spec.glanceItems || []).map(function (it) {
      return '<div class="qglance-item' + (it.full ? ' full' : '') + '"><div class="gk">' + esc(it.k) + '</div><div class="gv">' + esc(it.v) + '</div></div>';
    }).join("");

    return (
      '<div class="qintro">' +
        '<div class="qintro-top' + (glanceItems ? '' : ' solo') + '">' +
          '<div>' +
            '<h1 class="qdoc-title">' + esc(spec.title) + '</h1>' +
            '<div class="qdoc-pill">' + iconSvg + '<span>' + esc(spec.subtitle) + '</span></div>' +
            '<table class="qmeta-list"><tbody>' + metaRows + '</tbody></table>' +
          '</div>' +
          (glanceItems ? '<div class="qglance">' +
            '<div class="qglance-bar"><span>Proposal summary</span><i>' + esc(spec.glanceTag || '2026 Rates') + '</i></div>' +
            '<div class="qglance-grid">' + glanceItems + '</div>' +
          '</div>' : '') +
        '</div>' +
        (spec.introExtraHtml || '') +
      '</div>'
    );
  }

  function pillarsHtml(items) {
    var list = items || [
      { ico: "award", t: "Quality Construction" },
      { ico: "team", t: "Experienced Team" },
      { ico: "handshake", t: "Transparent Process" },
      { ico: "calendar", t: "On-Time Delivery" }
    ];
    return '<div class="qpillars">' + list.map(function (p) {
      return '<div class="qpillar"><div class="qpillar-ico">' + (SVG[p.ico] || SVG.award) + '</div><b>' + esc(p.t) + '</b></div>';
    }).join("") + '</div>';
  }

  function sectionHeadHtml(numStr, titleHtml, isCont) {
    return (
      '<h2>' +
        '<span class="qsec-pill"><i>' + esc(numStr) + '.</i> ' + titleHtml + '</span>' +
        (isCont ? '<span class="qsec-cont">Continued</span>' : '') +
      '</h2>'
    );
  }

  function buildSectionEl(sec, isCont) {
    var el = document.createElement("div");
    el.className = "qsection";
    el.innerHTML = sectionHeadHtml(sec.num, sec.titleHtml, isCont) + sec.bodyHtml;
    return el;
  }

  function splitTableOverflow(sec, bodyEl, maxBodyPx, createNextSheet) {
    var secEl = bodyEl.lastElementChild;
    var table = secEl ? secEl.querySelector("table.qt, table.spec") : null;
    if (!table || !table.tBodies || !table.tBodies[0]) return false;

    var tbody = table.tBodies[0];
    var rows = Array.prototype.slice.call(tbody.children);
    if (rows.length <= 1) return false;

    // Preserve any trailing notes after the table so they land only at the end of the final split chunk.
    var trailing = [];
    while (table.nextElementSibling) {
      trailing.push(table.nextElementSibling);
      secEl.removeChild(table.nextElementSibling);
    }

    var popped = [];
    while (tbody.children.length > 1 && bodyEl.offsetHeight > maxBodyPx) {
      var last = tbody.lastElementChild;
      tbody.removeChild(last);
      popped.unshift(last);
    }

    // Never leave an orphan category group header at the bottom of a page.
    while (tbody.children.length > 0 && tbody.lastElementChild.classList.contains("qgrp")) {
      var grp = tbody.lastElementChild;
      tbody.removeChild(grp);
      popped.unshift(grp);
    }

    if (!tbody.children.length) {
      // Nothing fit here: restore and let caller move entire section to fresh sheet
      popped.forEach(function (r) { tbody.appendChild(r); });
      trailing.forEach(function (n) { secEl.appendChild(n); });
      return false;
    }

    if (!popped.length && trailing.length) {
      // All rows fit, only trailing notes pushed it over -> move trailing notes to next page
      var testCont = createNextSheet();
      var contSecOnly = document.createElement("div");
      contSecOnly.className = "qsection";
      contSecOnly.innerHTML = sectionHeadHtml(sec.num, sec.titleHtml, true);
      trailing.forEach(function (n) { contSecOnly.appendChild(n); });
      testCont.body.appendChild(contSecOnly);
      return testCont;
    }

    // Build continuation chunk(s)
    var theadHtml = table.tHead ? '<thead>' + table.tHead.innerHTML + '</thead>' : '';
    var tableClass = table.className || 'qt';
    var nextSheet = createNextSheet();

    var contDiv = document.createElement("div");
    contDiv.className = "qsection";
    contDiv.innerHTML = sectionHeadHtml(sec.num, sec.titleHtml, true) +
      '<table class="' + esc(tableClass) + '">' + theadHtml + '<tbody></tbody></table>';
    var contTbody = contDiv.querySelector("tbody");
    popped.forEach(function (r) { contTbody.appendChild(r); });
    trailing.forEach(function (n) { contDiv.appendChild(n); });
    nextSheet.body.appendChild(contDiv);

    // Recursively split if the remainder still exceeds a whole sheet
    if (nextSheet.body.offsetHeight > nextSheet.maxBodyPx) {
      return splitTableOverflow(sec, nextSheet.body, nextSheet.maxBodyPx, createNextSheet) || nextSheet;
    }
    return nextSheet;
  }

  function splitListOverflow(sec, bodyEl, maxBodyPx, createNextSheet) {
    var secEl = bodyEl.lastElementChild;
    var ol = secEl ? secEl.querySelector("ol.terms") : null;
    if (!ol || ol.children.length <= 1) return false;

    var trailing = [];
    while (ol.parentElement && ol.parentElement !== secEl && ol.parentElement.nextElementSibling) {
      var nx = ol.parentElement.nextElementSibling;
      trailing.push(nx);
      secEl.removeChild(nx);
    }
    while (ol.nextElementSibling) {
      var n2 = ol.nextElementSibling;
      trailing.push(n2);
      secEl.removeChild(n2);
    }

    var startAt = parseInt(ol.getAttribute("start") || "1", 10);
    var popped = [];
    while (ol.children.length > 1 && bodyEl.offsetHeight > maxBodyPx) {
      var last = ol.lastElementChild;
      ol.removeChild(last);
      popped.unshift(last);
    }

    if (!ol.children.length || !popped.length) {
      popped.forEach(function (li) { ol.appendChild(li); });
      trailing.forEach(function (n) { secEl.appendChild(n); });
      return false;
    }

    var nextStart = startAt + ol.children.length;
    var nextSheet = createNextSheet();
    var contDiv = document.createElement("div");
    contDiv.className = "qsection";
    var listWrap = ol.parentElement && ol.parentElement.classList.contains("qcard-list");
    var olClass = ol.className || "terms";
    contDiv.innerHTML = sectionHeadHtml(sec.num, sec.titleHtml, true) +
      (listWrap ? '<div class="qcard-list">' : '') +
      '<ol class="' + esc(olClass) + '" start="' + nextStart + '"></ol>' +
      (listWrap ? '</div>' : '');
    var contOl = contDiv.querySelector("ol");
    popped.forEach(function (li) { contOl.appendChild(li); });
    trailing.forEach(function (n) { contDiv.appendChild(n); });
    nextSheet.body.appendChild(contDiv);

    if (nextSheet.body.offsetHeight > nextSheet.maxBodyPx) {
      return splitListOverflow(sec, nextSheet.body, nextSheet.maxBodyPx, createNextSheet) || nextSheet;
    }
    return nextSheet;
  }

  function render(targetEl, spec) {
    if (!targetEl) return;
    // kept for the Word export (public/js/acco-quotation-word.js), which rebuilds the same content
    global.AccoQuoteRender.lastSpec = spec;

    // Ensure target container is momentarily measurable if #quoteWrap is still hidden
    var wrap = document.getElementById("quoteWrap");
    var wasHidden = wrap && wrap.hidden;
    var prevVis = wrap ? wrap.style.visibility : "";
    if (wasHidden) {
      wrap.style.visibility = "hidden";
      wrap.hidden = false;
    }

    targetEl.innerHTML = "";
    var sheets = [];

    function makeSheet(isFirst) {
      var sheet = document.createElement("div");
      sheet.className = "qsheet " + (isFirst ? "qsheet-1" : "qsheet-cont");
      sheet.innerHTML =
        (isFirst ? heroBannerHtml(spec) : contHeaderHtml(spec)) +
        '<div class="qsheet-body"><div class="qsheet-content"></div></div>' +
        sheetFooterHtml(spec, isFirst);
      targetEl.appendChild(sheet);

      var bodyOuter = sheet.querySelector(".qsheet-body");
      var cs = global.getComputedStyle ? global.getComputedStyle(bodyOuter) : null;
      var padV = cs ? (parseFloat(cs.paddingTop) || 0) + (parseFloat(cs.paddingBottom) || 0) : 28;
      var headH = sheet.firstElementChild.offsetHeight || (isFirst ? 92 : 60);
      var footH = sheet.lastElementChild.offsetHeight || 36;
      // 296mm at 96dpi is ~1118px; use measured offsetHeight when on desktop viewport, otherwise A4 pixel height
      var sheetH = sheet.offsetHeight >= 1050 ? sheet.offsetHeight : 1118;
      var maxBodyPx = sheetH - headH - footH - padV - 10;

      var ctx = {
        el: sheet,
        body: sheet.querySelector(".qsheet-content"),
        maxBodyPx: maxBodyPx,
        isFirst: isFirst
      };
      sheets.push(ctx);
      return ctx;
    }

    var current = makeSheet(true);
    current.body.insertAdjacentHTML("beforeend", introHtml(spec));

    var firstPagePillarsPlaced = false;
    var sections = spec.sections || [];

    function tryPlacePillars(sheetCtx) {
      if (!sheetCtx.isFirst || spec.showPillars === false || firstPagePillarsPlaced) return;
      var pWrap = document.createElement("div");
      pWrap.innerHTML = pillarsHtml(spec.pillars);
      var pNode = pWrap.firstElementChild;
      sheetCtx.body.appendChild(pNode);
      if (sheetCtx.body.offsetHeight > sheetCtx.maxBodyPx) {
        sheetCtx.body.removeChild(pNode);
      } else {
        firstPagePillarsPlaced = true;
      }
    }

    sections.forEach(function (sec) {
      if (!sec || !sec.bodyHtml) return;

      // Avoid breaking away from a nearly empty sheet (e.g. a lone trailing note).
      var minBreakHeight = current.isFirst ? 340 : 230;
      if (sec.breakBefore && current.body.children.length > (current.isFirst ? 1 : 0) && current.body.offsetHeight > minBreakHeight) {
        tryPlacePillars(current);
        current = makeSheet(false);
      }

      var secEl = buildSectionEl(sec, false);
      current.body.appendChild(secEl);

      if (current.body.offsetHeight > current.maxBodyPx) {
        var minChildren = current.isFirst ? 1 : 0;
        if (current.body.children.length > minChildren + 1) {
          current.body.removeChild(secEl);
          tryPlacePillars(current);
          current = makeSheet(false);
          current.body.appendChild(secEl);
        }

        if (current.body.offsetHeight > current.maxBodyPx) {
          var contSheet = false;
          if (sec.splitMode === "table") {
            contSheet = splitTableOverflow(sec, current.body, current.maxBodyPx, function () { return makeSheet(false); });
          } else if (sec.splitMode === "list") {
            contSheet = splitListOverflow(sec, current.body, current.maxBodyPx, function () { return makeSheet(false); });
          }
          if (contSheet) {
            current = contSheet;
          }
        }
      }
    });

    if (spec.closingHtml) {
      var tmpClose = document.createElement("div");
      tmpClose.innerHTML = spec.closingHtml;
      var closeNode = tmpClose.firstElementChild;
      if (closeNode) {
        current.body.appendChild(closeNode);
        if (current.body.offsetHeight > current.maxBodyPx && current.body.children.length > 1) {
          current.body.removeChild(closeNode);
          var prevSheet = current;
          var lastSec = prevSheet.body.lastElementChild;
          var prevOl = lastSec ? lastSec.querySelector("ol.terms:not(.qexcl)") : null;
          current = makeSheet(false);
          // Avoid an almost-empty final acceptance page by carrying over trailing terms cleanly
          if (prevOl && prevOl.children.length >= 6) {
            var startAt = parseInt(prevOl.getAttribute("start") || "1", 10);
            var carry = [];
            for (var k = 0; k < 3; k++) {
              var li = prevOl.lastElementChild;
              prevOl.removeChild(li);
              carry.unshift(li);
            }
            var nextStart = startAt + prevOl.children.length;
            var prevPill = lastSec.querySelector(".qsec-pill");
            var pillHtml = prevPill ? prevPill.innerHTML : '<i>00.</i> Terms and conditions';
            var contTerms = document.createElement("div");
            contTerms.className = "qsection";
            contTerms.innerHTML = '<h2><span class="qsec-pill">' + pillHtml + '</span><span class="qsec-cont">Continued</span></h2>' +
              '<div class="qcard-list"><ol class="terms" start="' + nextStart + '"></ol></div>';
            var contOl = contTerms.querySelector("ol");
            carry.forEach(function (li) { contOl.appendChild(li); });
            current.body.appendChild(contTerms);
          }
          current.body.appendChild(closeNode);
        }
      }
    }

    // Where the pages broke, for the Word export: sections that start a new sheet, and the last
    // section on sheet 1 (the pillars follow it there)
    var layout = { breaks: [], pillarsAfter: firstPagePillarsPlaced ? 0 : null };
    sheets.forEach(function (s, i) {
      Array.prototype.forEach.call(s.body.children, function (el, j) {
        if (!el.classList.contains("qsection")) return;
        var pill = el.querySelector(".qsec-pill i"), num = pill ? parseInt(pill.textContent, 10) : 0;
        var cont = !!el.querySelector(".qsec-cont");
        if (i > 0 && j === 0 && !cont) layout.breaks.push(num);
        if (i === 0 && firstPagePillarsPlaced && !cont) layout.pillarsAfter = num;
      });
    });
    spec.layout = layout;

    // Stamp exact Page X of Y into every sheet footer
    var total = sheets.length;
    sheets.forEach(function (s, i) {
      var pg = s.el.querySelector(".qfoot-page");
      if (pg) pg.textContent = "Page " + (i + 1) + " of " + total;
    });

    if (wasHidden) {
      wrap.hidden = true;
      wrap.style.visibility = prevVis;
    }
  }

  global.AccoQuoteRender = {
    svg: SVG,
    esc: esc,
    render: render
  };
})(window);
