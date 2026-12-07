/* ==========================================================================
   ACCO Quotation — Word export
   Rebuilds the quotation that the calculator pages hand to AccoQuoteRender.render()
   (AccoQuoteRender.lastSpec) as an editable A4 Word document (.doc, MHTML) in the
   PDF's design: the page-1 banner, the continuation header and the footer band are
   drawn as images exactly as on the PDF, every text and table stays editable, and the
   pages break where the PDF's pages break. Sizes follow public/css/acco-quotation-doc.css
   (1 CSS px of the 210 mm sheet = 0.75 pt). Does no calculation of its own.
   Shared by the house, commercial plaza and healthcare quotation views.
   ========================================================================== */
(function (global) {
  "use strict";

  var NAVY = "#1E356B", BLUE = "#2991FB", INK = "#22262E", TEXT = "#2D323A", MUTED = "#5A6270",
      LINE = "#CBD5E1", SOFT = "#DCE3EE", PALE = "#F8FAFC", TINT = "#F4F9FF";
  var BF = "font-family:Inter,Arial,sans-serif;",
      HF = "font-family:'Plus Jakarta Sans',Arial,sans-serif;",
      MF = "font-family:'JetBrains Mono',Consolas,monospace;",
      SYM = "font-family:'Segoe UI Symbol','Segoe UI',Arial,sans-serif;";
  var PAGE_W = 794, PAGE_H_PT = 841.9;   // sheet width in CSS px (210 mm), A4 height in pt
  var MARGIN_X = 26;                      // .qsheet-body side padding, px
  var S = 3;                              // image resolution, pixels per CSS px

  // locations of the parts inside the MHTML file — they never leave the file
  var MAIN_LOC = "file:///C:/ACCO/quotation.htm";
  var DIR_LOC = "file:///C:/ACCO/quotation_files/";

  function pt(px) { return (Math.round(px * 75) / 100) + "pt"; }
  function esc(s) {
    return String(s == null ? "" : s).replace(/[&<>"]/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c];
    });
  }
  function all(root, sel) { return Array.prototype.slice.call(root.querySelectorAll(sel)); }
  function addStyle(el, css) {
    var old = el.getAttribute("style");
    el.setAttribute("style", css + (old ? ";" + old : ""));
  }
  function fromHtml(html) {
    var t = document.createElement("div");
    t.innerHTML = html;
    return t.firstElementChild;
  }
  function replace(el, html) { el.parentNode.replaceChild(fromHtml(html), el); }
  // a large box (list card, scope columns) that may continue onto the next page, as the PDF's do
  function replaceSplit(el, html) { var n = fromHtml(html); n.setAttribute("data-split", "1"); el.parentNode.replaceChild(n, el); }
  function unwrap(el) {
    while (el.firstChild) el.parentNode.insertBefore(el.firstChild, el);
    el.parentNode.removeChild(el);
  }
  // text of an element, with line breaks read as spaces ("Average Cost<br>per Square Foot")
  function txt(el) {
    if (!el) return "";
    var c = el.cloneNode(true);
    all(c, "br").forEach(function (b) { b.parentNode.replaceChild(document.createTextNode(" "), b); });
    return c.textContent.replace(/\s+/g, " ").trim();
  }

  // ── small builders for Word-friendly markup ──
  function p(css, html) { return '<p style="margin:0;' + BF + "color:" + TEXT + ";" + css + '">' + html + "</p>"; }
  function td(css, html, attrs) { return "<td" + (attrs ? " " + attrs : "") + ' valign="top" style="' + BF + css + '">' + html + "</td>"; }
  function table(rows, css, attrs) {
    return '<table data-w="1" border="0" cellspacing="0" cellpadding="0"' + (attrs === undefined ? ' width="100%"' : " " + attrs) +
      ' style="border-collapse:collapse;' + (attrs === undefined ? "width:100%;" : "") + (css || "") + '">' + rows + "</table>";
  }
  // one bordered box, as the PDF's cards and callouts
  function box(css, html, tableCss) { return table("<tr>" + td(css, html) + "</tr>", tableCss); }
  function bd(px, color) { return pt(px) + " solid " + color; }

  // ── images: drawn on a canvas at 3× and stored as MHTML parts ──
  var IMG = {};
  function canvas(w, h) {
    var c = document.createElement("canvas");
    c.width = Math.round(w * S); c.height = Math.round(h * S);
    var x = c.getContext("2d");
    x.scale(S, S);
    return { c: c, x: x };
  }
  function store(name, c) { IMG[name] = c.toDataURL("image/png").split(",")[1]; return name; }
  function loadImg(src) {
    return new Promise(function (res, rej) { var i = new Image(); i.onload = function () { res(i); }; i.onerror = rej; i.src = src; });
  }
  function svgSrc(svg, color, size) {
    var s = svg.replace(/currentColor/g, color)
      .replace("<svg ", '<svg xmlns="http://www.w3.org/2000/svg" width="' + size + '" height="' + size + '" ');
    return "data:image/svg+xml;charset=utf-8," + encodeURIComponent(s);
  }
  function poly(x, color, pts) {
    x.fillStyle = color; x.beginPath();
    pts.forEach(function (q, i) { if (i) x.lineTo(q[0], q[1]); else x.moveTo(q[0], q[1]); });
    x.closePath(); x.fill();
  }
  function img(name, w, h, prefix) {
    return '<img width="' + Math.round(w) + '" height="' + Math.round(h) + '" src="' + (prefix == null ? "quotation_files/" : prefix) + name + '.png" alt="">';
  }
  function loadFonts() {
    if (!document.fonts || !document.fonts.load) return Promise.resolve();
    return Promise.all(['700 14px "Plus Jakarta Sans"', '800 10px "Plus Jakarta Sans"', '600 9.2px "Inter"', '500 9px "Inter"']
      .map(function (f) { return document.fonts.load(f).catch(function () {}); }));
  }

  // icon name of an <svg> in the quotation, by comparing with the renderer's icon set
  var ICON_KEYS = null;
  function iconName(svgEl) {
    var set = global.AccoQuoteRender ? global.AccoQuoteRender.svg : {};
    if (!ICON_KEYS) {
      ICON_KEYS = {};
      Object.keys(set).forEach(function (k) { ICON_KEYS[fromHtml(set[k]).innerHTML] = k; });
    }
    return ICON_KEYS[svgEl.innerHTML] || null;
  }
  // colour and size of an icon, from where it sits (as acco-quotation-doc.css draws it)
  function iconLook(svgEl) {
    if (svgEl.closest(".qtotal-lbl")) return { c: BLUE, s: 22 };
    if (svgEl.closest(".qavg-card")) return { c: NAVY, s: 20 };
    if (svgEl.closest(".qtl-card")) return { c: NAVY, s: 22 };
    return { c: NAVY, s: 16 };
  }
  function iconKey(name, look) { return "ico-" + name + "-" + look.c.slice(1) + "-" + look.s; }
  function drawIcon(name, look) {
    var key = iconKey(name, look);
    if (IMG[key]) return Promise.resolve();
    return loadImg(svgSrc(global.AccoQuoteRender.svg[name], look.c, look.s * S)).then(function (im) {
      var cv = canvas(look.s, look.s);
      cv.x.drawImage(im, 0, 0, look.s, look.s);
      store(key, cv.c);
    });
  }
  // round pillar icon on page 1: 34 px circle, 17 px icon
  function drawPillar(name) {
    var key = "pillar-" + name;
    if (IMG[key]) return Promise.resolve();
    return loadImg(svgSrc(global.AccoQuoteRender.svg[name] || global.AccoQuoteRender.svg.award, BLUE, 17 * S)).then(function (im) {
      var cv = canvas(34, 34), x = cv.x;
      x.beginPath(); x.arc(17, 17, 16.5, 0, Math.PI * 2);
      x.fillStyle = "#EEF6FF"; x.fill(); x.lineWidth = 1; x.strokeStyle = "#B8DAFE"; x.stroke();
      x.drawImage(im, 8.5, 8.5, 17, 17);
      store(key, cv.c);
    });
  }

  // page 1 banner (.qhero): navy and blue angled bands, logo, motto
  function drawHero(logo) {
    var W = PAGE_W, H = 92, k = W / 800, cv = canvas(W, H), x = cv.x;
    x.fillStyle = "#FFFFFF"; x.fillRect(0, 0, W, H);
    poly(x, NAVY, [[0, 0], [470 * k, 0], [416 * k, 92], [0, 92]]);
    poly(x, BLUE, [[470 * k, 0], [492 * k, 0], [438 * k, 92], [416 * k, 92]]);
    x.fillStyle = "#E2E8F0"; x.fillRect(0, 89.75, W, 1.5);
    if (logo) x.drawImage(logo, MARGIN_X, 20, 52 * logo.width / logo.height, 52);
    // motto, right-aligned: "Design • Build • Deliver" over "AHMED CONSTRUCTION COMPANY (ACCO)"
    var right = W - MARGIN_X, top = (H - (14 * 1.48 + 3 + 9.2 * 1.48)) / 2;
    x.textBaseline = "middle";
    x.font = '700 14px "Plus Jakarta Sans", Arial, sans-serif';
    if ("letterSpacing" in x) x.letterSpacing = "-0.14px";
    var parts = [["Design", INK], ["\u2022", BLUE], ["Build", INK], ["\u2022", BLUE], ["Deliver", INK]];
    var widths = parts.map(function (q) { return x.measureText(q[0]).width; });
    var total = widths.reduce(function (a, b) { return a + b; }, 0) + 6 * 4, cx = right - total, y1 = top + 14 * 1.48 / 2;
    parts.forEach(function (q, i) {
      if (i) cx += 6;
      x.fillStyle = q[1]; x.textAlign = "left"; x.fillText(q[0], cx, y1);
      cx += widths[i] + (q[1] === BLUE ? 6 : 0);
    });
    x.font = '600 9.2px Inter, Arial, sans-serif';
    if ("letterSpacing" in x) x.letterSpacing = "0.74px";
    x.fillStyle = NAVY; x.textAlign = "right";
    x.fillText("AHMED CONSTRUCTION COMPANY (ACCO)", right + 0.74, top + 14 * 1.48 + 3 + 9.2 * 1.48 / 2);
    return store("hero", cv.c);
  }

  // continuation header (.qcont-head): bands and logo; the title and reference stay editable text
  function drawContHead(logo) {
    var W = PAGE_W, H = 60, k = W / 800, h = 58.5, ky = h / 60, cv = canvas(W, H), x = cv.x;
    x.fillStyle = "#FFFFFF"; x.fillRect(0, 0, W, H);
    poly(x, NAVY, [[0, 0], [144 * k, 0], [118 * k, 60 * ky], [0, 60 * ky]]);
    poly(x, BLUE, [[144 * k, 0], [158 * k, 0], [132 * k, 60 * ky], [118 * k, 60 * ky]]);
    x.fillStyle = BLUE; x.fillRect(0, h, W, 1.5);
    if (logo) x.drawImage(logo, 22, (h - 32) / 2, 32 * logo.width / logo.height, 32);
    return store("conthead", cv.c);
  }

  // footer band (.qsheet-foot) with its contact line; "Page X of Y" stays a live Word field
  function drawFoot(name, first, icons) {
    var W = PAGE_W, H = 36, k = W / 800, cv = canvas(W, H), x = cv.x;
    x.fillStyle = NAVY; x.fillRect(0, 0, W, H);
    poly(x, BLUE, [[658 * k, 0], [800 * k, 0], [800 * k, 36], [636 * k, 36]]);
    poly(x, "#162954", [[646 * k, 0], [658 * k, 0], [636 * k, 36], [624 * k, 36]]);
    var items = first
      ? [["pin", "Bigcity Plaza, Gulberg-III, Lahore"], ["phone", "0322-8000190"], ["mail", "info@acco.com.pk"], ["globe", "acco.com.pk"]]
      : [["globe", "www.acco.com.pk"], [null, "Ahmed Construction Company (ACCO) \u00B7 Architecture, Engineering & Construction"]];
    var cx = 22;
    x.font = '500 9px Inter, Arial, sans-serif'; x.textBaseline = "middle"; x.textAlign = "left"; x.fillStyle = "#F1F5F9";
    items.forEach(function (it, i) {
      if (i) cx += 14;
      if (it[0] && icons[it[0]]) { x.drawImage(icons[it[0]], cx, 18 - 5.75, 11.5, 11.5); cx += 11.5 + 5; }
      x.fillText(it[1], cx, 18.5);
      cx += x.measureText(it[1]).width;
    });
    return store(name, cv.c);
  }

  // ── section content: the PDF's cards, grids and tables rebuilt as Word tables ──
  function checkItem(html, size) {
    return p("margin-left:" + pt(15) + ";text-indent:-" + pt(15) + ";padding:" + pt(2) + " 0;font-size:" + pt(size) + ";line-height:140%",
      '<span style="' + SYM + "color:" + BLUE + ";font-size:" + pt(10) + '">\u2611</span>&nbsp;&nbsp;' + html);
  }
  // CSS columns:2 lists (☑ items), filled column by column
  function twoColumns(items, size, gapPx) {
    var half = Math.ceil(items.length / 2), cols = [items.slice(0, half), items.slice(half)];
    return table("<tr>" + cols.map(function (c, i) {
      return td("padding:0" + (i === 0 ? ";padding-right:" + pt(gapPx) : ""), c.map(function (h) { return checkItem(h, size); }).join("") || "&nbsp;", 'width="50%"');
    }).join("") + "</tr>", "margin:0");
  }

  function transform(root) {
    // icons → images drawn beforehand
    all(root, "svg").forEach(function (s) {
      var n = iconName(s), look = iconLook(s), key = n && iconKey(n, look);
      if (key && IMG[key]) s.parentNode.replaceChild(fromHtml(img(key, look.s, look.s)), s);
      else s.parentNode.removeChild(s);
    });

    // lists
    all(root, "ul.qlist").forEach(function (ul) {
      replace(ul, twoColumns(all(ul, "li").map(function (li) { return li.innerHTML; }), 9.6, 14));
    });
    all(root, "ol.qexcl").forEach(function (ol) {
      replace(ol, twoColumns(all(ol, "li").map(function (li) { return li.innerHTML; }), 9.8, 22));
    });
    all(root, "ol.terms").forEach(function (ol) {
      addStyle(ol, "margin-top:0;margin-bottom:0;margin-left:" + pt(18) + ";padding-left:0");
      all(ol, "li").forEach(function (li) {
        addStyle(li, BF + "font-size:" + pt(9.8) + ";color:" + TEXT + ";line-height:150%;margin:" + pt(2.5) + " 0");
      });
    });

    // inline pieces
    all(root, ".qd").forEach(function (el) { addStyle(el, "color:" + MUTED + ";font-size:" + pt(9.2)); });
    all(root, ".qstat").forEach(function (el) {
      var c = el.classList.contains("qstat-inc") ? ["#ECFDF5", "#166534", "#BBF7D0"]
            : el.classList.contains("qstat-opt") ? ["#EEF6FF", NAVY, "#B8DAFE"] : ["#FEF2F2", "#991B1B", "#FECACA"];
      el.innerHTML = "&nbsp;" + el.innerHTML + "&nbsp;";
      addStyle(el, "background:" + c[0] + ";color:" + c[1] + ";border:" + bd(1, c[2]) + ";font-size:" + pt(8.8) + ";font-weight:bold;letter-spacing:0.03em");
    });

    // the PDF's own tables: cost, schedules, BOQ, specification
    all(root, "table:not([data-w])").forEach(function (t) {
      var bom = t.classList.contains("qbom"), spec = t.classList.contains("spec"), fs = bom ? 9.6 : spec ? 9.8 : 10;
      var padV = bom ? 4.4 : spec ? 5 : 5.5;
      t.setAttribute("width", "100%"); t.setAttribute("border", "0"); t.setAttribute("cellspacing", "0"); t.setAttribute("cellpadding", "0");
      addStyle(t, "width:100%;border-collapse:collapse");
      all(t, "th").forEach(function (th) {
        addStyle(th, HF + "background:" + NAVY + ";color:#FFFFFF;font-size:" + pt(8.8) + ";font-weight:bold;text-transform:uppercase;letter-spacing:0.05em;" +
          "padding:" + pt(6.5) + " " + pt(8) + ";border:" + bd(1, "#2C4888") + ";vertical-align:top;text-align:" +
          (th.classList.contains("n") ? "right" : th.classList.contains("c") ? "center" : "left"));
        if (th.classList.contains("n") || th.classList.contains("c")) th.setAttribute("nowrap", "");
      });
      var body = t.tBodies[0] ? Array.prototype.slice.call(t.tBodies[0].rows) : [];
      body.forEach(function (tr, i) {
        var grp = tr.classList.contains("qgrp"), sub = tr.classList.contains("sub");
        Array.prototype.forEach.call(tr.cells, function (c) {
          var cls = c.classList, css = BF + "font-size:" + pt(fs) + ";color:" + TEXT + ";padding:" + pt(padV) + " " + pt(8) + ";border:" + bd(1, LINE) + ";vertical-align:top";
          if (i % 2 === 1) css += ";background:" + PALE;
          if (cls.contains("n")) { css += ";text-align:right;" + MF; c.setAttribute("nowrap", ""); }
          if (cls.contains("c")) { css += ";text-align:center"; c.setAttribute("nowrap", ""); }
          if (cls.contains("tick")) css += ";text-align:center;color:" + BLUE + ";font-weight:bold;font-size:" + pt(12.5);
          if (cls.contains("k")) {
            css += ";background:" + PALE + ";font-weight:bold;color:" + INK + (spec ? ";font-size:" + pt(9.6) : "");
            if (!c.getAttribute("width") && !/width/.test(c.getAttribute("style") || "")) c.setAttribute("width", spec ? "26%" : "24%");
          }
          if (sub) css += ";background:#EEF6FF;font-weight:bold;color:" + NAVY + ";border-top:" + bd(1.5, BLUE);
          if (grp) css += ";" + HF + "background:#EEF4FF;color:" + NAVY + ";font-weight:800;font-size:" + pt(9) + ";letter-spacing:0.07em;text-transform:uppercase;padding:" + pt(5) + " " + pt(8);
          addStyle(c, css);
        });
      });
    });

    // cards and boxes
    all(root, ".qcost-wrap").forEach(function (w) {
      var tot = w.querySelector(".qtotal-card"), avg = w.querySelector(".qavg-card"), cells = "";
      var card = "background:#EEF5FF;border:" + bd(1.5, BLUE) + ";vertical-align:middle;";
      if (tot) {
        var lbl = tot.querySelector(".qtotal-lbl"), ico = lbl ? lbl.querySelector("img") : null;
        var inner = table("<tr>" +
          td("padding:0;vertical-align:middle", (ico ? ico.outerHTML + "&nbsp;&nbsp;" : "") +
            '<span style="' + HF + "font-weight:800;font-size:" + pt(11.5) + ";color:" + NAVY + ';text-transform:uppercase;letter-spacing:0.02em">' + esc(txt(lbl)) + "</span>") +
          td("padding:0;vertical-align:middle;text-align:right", p(HF + "text-align:right;font-weight:800;font-size:" + pt(18) + ";color:" + INK, esc(txt(tot.querySelector(".qtotal-val")))), "nowrap") +
          "</tr>", "margin:0");
        cells += td(card + "padding:" + pt(12) + " " + pt(16), inner, 'width="' + (avg ? 68 : 100) + '%"');
      }
      if (avg) {
        var aico = avg.querySelector("img");
        cells += td("padding:0", "&nbsp;", 'width="2%"');
        cells += td(card + "padding:" + pt(10) + " " + pt(12) + ";text-align:center",
          (aico ? p("text-align:center", aico.outerHTML) : "") +
          p(HF + "text-align:center;font-size:" + pt(10) + ";font-weight:bold;color:" + INK + ";line-height:125%;margin:" + pt(3) + " 0", avg.querySelector(".qavg-title") ? avg.querySelector(".qavg-title").innerHTML : "") +
          p("text-align:center", '<span style="' + HF + "background:" + NAVY + ";color:#FFFFFF;font-weight:800;font-size:" + pt(13) + '">&nbsp;&nbsp;' + esc(txt(avg.querySelector(".qavg-badge"))) + "&nbsp;&nbsp;</span>"),
          'width="30%"');
      }
      replace(w, table("<tr>" + cells + "</tr>", "margin-top:" + pt(10)));
    });

    all(root, ".qwords").forEach(function (w) {
      replace(w, table("<tr>" +
        td(HF + "background:" + NAVY + ";color:#FFFFFF;font-weight:bold;font-size:" + pt(9.5) + ";letter-spacing:0.05em;text-transform:uppercase;padding:" + pt(8) + " " + pt(14) +
          ";border-right:" + bd(3, BLUE) + ";vertical-align:middle", esc(txt(w.querySelector(".qwords-tag"))), "nowrap") +
        td("padding:" + pt(8) + " " + pt(13) + ";font-size:" + pt(10.4) + ";font-weight:600;color:" + INK + ";vertical-align:middle", esc(txt(w.querySelector(".qwords-txt"))), 'width="100%"') +
        "</tr>", "margin-top:" + pt(9) + ";border:" + bd(1, LINE)));
    });

    all(root, ".qtl-cards").forEach(function (w) {
      var cards = all(w, ".qtl-card"), cells = [];
      cards.forEach(function (c, i) {
        var total = c.classList.contains("total"), ico = c.querySelector("img");
        if (i) cells.push(td("padding:0", "&nbsp;", 'width="1%"'));
        cells.push(td("background:" + (total ? TINT : "#FFFFFF") + ";border:" + bd(1, SOFT) + ";border-top:" + bd(2.5, total ? BLUE : NAVY) + ";padding:" + pt(8) + " " + pt(11) + ";vertical-align:middle",
          table("<tr>" + (ico ? td("padding:0 " + pt(10) + " 0 0;vertical-align:middle", ico.outerHTML, 'width="1%"') : "") +
            td("padding:0;vertical-align:middle",
              p("font-size:" + pt(8.6) + ";font-weight:bold;color:" + MUTED + ";text-transform:uppercase;letter-spacing:0.04em", esc(txt(c.querySelector("span")))) +
              p(HF + "font-size:" + pt(12) + ";font-weight:800;color:" + INK, esc(txt(c.querySelector("b"))))) + "</tr>", "margin:0"),
          'width="' + Math.floor(97 / cards.length) + '%"'));
      });
      replace(w, table("<tr>" + cells.join("") + "</tr>", "margin-bottom:" + pt(8)));
    });

    all(root, ".qcallout").forEach(function (w) {
      var t = w.querySelector(".qcallout-title");
      if (t) t.outerHTML = '<span style="' + HF + "font-weight:800;font-size:" + pt(10) + ";color:" + NAVY + '">' + esc(txt(t)) + "</span><br>";
      Array.prototype.slice.call(w.children).forEach(function (b) {
        if (b.tagName === "B") {
          addStyle(b, "font-weight:800;font-size:" + pt(9) + ";letter-spacing:0.06em;text-transform:uppercase;color:" + NAVY);
          b.insertAdjacentHTML("afterend", "&nbsp;&nbsp;");
        }
      });
      replace(w, box("background:" + TINT + ";border:" + bd(1, "#B8DAFE") + ";border-left:" + bd(4, BLUE) + ";padding:" + pt(8) + " " + pt(12) +
        ";font-size:" + pt(9.8) + ";color:" + TEXT + ";line-height:150%", w.innerHTML, "margin-top:" + pt(8)));
    });

    all(root, ".qsubj").forEach(function (w) {
      var b = w.querySelector("b"), label = txt(b);
      if (b) b.parentNode.removeChild(b);
      replace(w, box("background:#FFFFFF;border:" + bd(1, "#D5DEE9") + ";border-left:" + bd(4, BLUE) + ";padding:" + pt(8) + " " + pt(12),
        p("font-size:" + pt(10.6) + ";font-weight:bold;color:" + INK,
          '<span style="font-size:' + pt(8.6) + ";letter-spacing:0.08em;color:" + NAVY + '">' + esc(label.toUpperCase()) + "</span>&nbsp;&nbsp;&nbsp;" + esc(txt(w))),
        "margin-top:" + pt(10)));
    });

    all(root, ".qletter").forEach(function (w) {
      all(w, "p").forEach(function (q) { addStyle(q, BF + "margin:0 0 " + pt(3) + ";font-size:" + pt(10.3) + ";color:" + TEXT + ";line-height:145%"); });
      replace(w, box("padding:" + pt(8) + " 0 0 0", w.innerHTML, "margin:0"));
    });

    all(root, ".qcols").forEach(function (w) {
      var cols = Array.prototype.slice.call(w.children), extra = w.getAttribute("style") || "";
      cols.forEach(function (c) {
        all(c, "h4").forEach(function (h) {
          replace(h, p(HF + "font-weight:800;font-size:" + pt(10.6) + ";color:" + NAVY + ";text-transform:uppercase;letter-spacing:0.03em;" +
            "border-bottom:" + bd(1.5, BLUE) + ";padding-bottom:" + pt(4) + ";margin:" + pt(4) + " 0 " + pt(6), h.innerHTML));
        });
        all(c, "p:not([style*='border-bottom'])").forEach(function (q) { addStyle(q, "font-size:" + pt(9.8) + ";color:" + MUTED + ";margin:0 0 " + pt(5)); });
      });
      replaceSplit(w, table("<tr>" + cols.map(function (c, i) {
        return td("padding:" + pt(10) + " " + pt(13) + ";border:" + bd(1, SOFT) + (i ? ";border-left:" + bd(1, SOFT) : ""), c.innerHTML, 'width="' + Math.floor(100 / cols.length) + '%"');
      }).join("") + "</tr>", /margin-top/.test(extra) ? "margin-top:" + pt(6) : ""));
    });

    all(root, ".qcard-list").forEach(function (w) {
      replaceSplit(w, box("background:#FFFFFF;border:" + bd(1, SOFT) + ";padding:" + pt(10) + " " + pt(14), w.innerHTML));
    });

    all(root, ".qclose").forEach(function (w) {
      all(w, "p").forEach(function (q) { addStyle(q, BF + "margin:0 0 " + pt(2) + ";font-size:" + pt(10.2) + ";color:" + TEXT); });
      all(w, ".nm").forEach(function (n) { replace(n, p(HF + "font-weight:800;font-size:" + pt(11.2) + ";color:" + INK + ";margin-top:" + pt(5), n.innerHTML)); });
      unwrap(w);
    });
    all(root, ".qaccept").forEach(function (w) {
      replace(w, box("background:#FFFFFF;border:" + bd(1, SOFT) + ";padding:" + pt(11) + " " + pt(14), w.innerHTML, "margin-top:" + pt(10)));
    });

    // any other headings and paragraphs keep the document's font
    all(root, "h4").forEach(function (h) { addStyle(h, HF + "margin:0 0 " + pt(6)); });
    all(root, "p").forEach(function (q) { addStyle(q, BF + "margin:0;font-size:" + pt(10.6)); });
    // a row never splits across two pages (Word: "allow row to break across pages" off)
    // (the large boxes above may split, so a long list or scope continues on the next page)
    all(root, "tr").forEach(function (tr) {
      var t = tr.parentNode.closest("table");
      if (!t || !t.hasAttribute("data-split")) addStyle(tr, "page-break-inside:avoid");
    });
  }

  function parse(html) { var r = document.createElement("div"); r.innerHTML = html || ""; return r; }

  // ── page 1: title, client details and the proposal summary ──
  function introHtml(spec, extraRoot) {
    var pill = table("<tr>" + td("background:#FFFFFF;border:" + bd(1, SOFT) + ";border-left:" + bd(3.5, BLUE) + ";padding:" + pt(5) + " " + pt(12) + ";vertical-align:middle",
      (IMG["ico-pill"] ? img("ico-pill", 15, 15) + "&nbsp;&nbsp;" : "") +
      '<span style="' + HF + "font-weight:bold;font-size:" + pt(12) + ";color:" + NAVY + '">' + esc(spec.subtitle) + "</span>", "nowrap") + "</tr>",
      "margin:0 0 " + pt(12), "");
    var meta = table((spec.metaRows || []).map(function (r) {
      var v = String(r[1]).replace(/<small>/g, '<br><span style="font-size:' + pt(9.8) + ";color:" + MUTED + '">').replace(/<\/small>/g, "</span>");
      return "<tr>" +
        td("padding:" + pt(2.5) + " 0;font-size:" + pt(10.6) + ";font-weight:bold;color:" + INK, esc(r[0]), 'width="' + Math.round(112 * 0.75) + '"') +
        td("padding:" + pt(2.5) + " 0;font-size:" + pt(10.6) + ";font-weight:bold;color:" + BLUE, ":", 'width="9"') +
        td("padding:" + pt(2.5) + " 0;font-size:" + pt(10.6) + ";color:" + TEXT, v) + "</tr>";
    }).join(""), "margin:0");
    var left = p(HF + "font-weight:800;font-size:" + pt(23) + ";line-height:112%;letter-spacing:-0.02em;color:" + INK + ";text-transform:uppercase;margin:0 0 " + pt(8), esc(spec.title)) + pill + meta;

    var tail = extraRoot.innerHTML + p("font-size:" + pt(14) + ";line-height:" + pt(14), "&nbsp;");
    // proposal summary card (left out when the page passes no items)
    var items = spec.glanceItems || [], rows = "", pend = [];
    if (!items.length) return left + tail;
    function item(it, attrs) {
      return td("background:" + PALE + ";border:" + bd(1, "#E2E8F0") + ";padding:" + pt(7) + " " + pt(9),
        p("font-size:" + pt(8.4) + ";font-weight:bold;letter-spacing:0.06em;text-transform:uppercase;color:" + MUTED + ";margin:0 0 " + pt(2), esc(it.k)) +
        p(HF + "font-size:" + pt(11.4) + ";font-weight:800;color:" + INK + ";line-height:125%", esc(it.v)), attrs);
    }
    function flush() { if (pend.length) { rows += "<tr>" + pend.join("") + (pend.length === 1 ? "<td></td>" : "") + "</tr>"; pend = []; } }
    items.forEach(function (it) {
      if (it.full) { flush(); rows += "<tr>" + item(it, 'colspan="2"') + "</tr>"; }
      else { pend.push(item(it, 'width="50%"')); if (pend.length === 2) flush(); }
    });
    flush();
    var bar = table("<tr>" +
      td("padding:0 0 " + pt(8) + " 0;border-bottom:" + bd(1, "#E2E8F0") + ";vertical-align:middle",
        p(HF + "font-size:" + pt(9.5) + ";font-weight:800;letter-spacing:0.08em;text-transform:uppercase;color:" + NAVY, "Proposal summary")) +
      td("padding:0 0 " + pt(8) + " 0;border-bottom:" + bd(1, "#E2E8F0") + ";vertical-align:middle;text-align:right",
        p("text-align:right", '<span style="background:#EEF6FF;border:' + bd(1, "#B8DAFE") + ";color:" + NAVY + ";font-size:" + pt(8.8) + ';font-weight:bold;letter-spacing:0.05em;text-transform:uppercase">&nbsp;' + esc(spec.glanceTag || "2026 Rates") + "&nbsp;</span>"), "nowrap") +
      "</tr>", "margin:0 0 " + pt(5));
    var grid = '<table data-w="1" width="100%" border="0" cellspacing="5" cellpadding="0" style="width:100%;border-collapse:separate;margin:0 -' + pt(5) + '">' + rows + "</table>";
    var glance = box("background:#FFFFFF;border:" + bd(1, "#D9E1EC") + ";border-top:" + bd(3.5, NAVY) + ";padding:" + pt(12) + " " + pt(14), bar + grid, "margin:0");

    return table("<tr>" + td("padding:0", left, 'width="56%"') + td("padding:0", "&nbsp;", 'width="2%"') + td("padding:0", glance, 'width="42%"') + "</tr>", "margin:0") + tail;
  }

  function pillarsHtml(spec) {
    var list = spec.pillars || [
      { ico: "award", t: "Quality Construction" }, { ico: "team", t: "Experienced Team" },
      { ico: "handshake", t: "Transparent Process" }, { ico: "calendar", t: "On-Time Delivery" }];
    return table("<tr>" + list.map(function (q) {
      return td("padding:" + pt(12) + " " + pt(4) + " " + pt(6) + ";text-align:center;border-top:" + bd(1, "#E2E8F0"),
        p("text-align:center;margin:0 0 " + pt(6), img("pillar-" + q.ico, 34, 34)) +
        p(HF + "text-align:center;font-size:" + pt(9.8) + ";font-weight:bold;color:" + INK + ";line-height:125%", esc(q.t)), 'width="25%"');
    }).join("") + "</tr>", "margin-top:" + pt(12));
  }

  function sectionHead(sec) {
    return table("<tr>" +
      td("background:" + NAVY + ";padding:" + pt(5.5) + " " + pt(22) + " " + pt(5.5) + " " + pt(12) + ";border-bottom:" + bd(2, BLUE) + ";vertical-align:middle",
        p(HF + "font-size:" + pt(11) + ";font-weight:bold;letter-spacing:0.04em;text-transform:uppercase;color:#FFFFFF;page-break-after:avoid",
          '<span style="color:#7CC0FF;font-weight:800">' + esc(sec.num) + ".</span>&nbsp;&nbsp;" + sec.titleHtml), "nowrap") +
      td("padding:0;border-bottom:" + bd(1.5, "#E2E8F0"), p("page-break-after:avoid;font-size:" + pt(8), "&nbsp;"), 'width="100%"') +
      "</tr>", "margin:0 0 " + pt(9) + ";page-break-after:avoid");
  }

  // ── header and footer parts (header.htm) ──
  var SHAPETYPE = '<!--[if gte vml 1]><v:shapetype id="_x0000_t75" coordsize="21600,21600" o:spt="75" o:preferrelative="t" path="m@4@5l@4@11@9@11@9@5xe" filled="f" stroked="f">' +
    '<v:stroke joinstyle="miter"/><v:formulas><v:f eqn="if lineDrawn pixelLineWidth 0"/><v:f eqn="sum @0 1 0"/><v:f eqn="sum 0 0 @1"/><v:f eqn="prod @2 1 2"/>' +
    '<v:f eqn="prod @3 21600 pixelWidth"/><v:f eqn="prod @3 21600 pixelHeight"/><v:f eqn="sum @0 0 1"/><v:f eqn="prod @6 1 2"/><v:f eqn="prod @7 21600 pixelWidth"/>' +
    '<v:f eqn="sum @8 21600 0"/><v:f eqn="prod @7 21600 pixelHeight"/><v:f eqn="sum @10 21600 0"/></v:formulas>' +
    '<v:path o:extrusionok="f" gradientshapeok="t" o:connecttype="rect"/><o:lock v:ext="edit" aspectratio="t"/></v:shapetype><![endif]-->';
  // an image fixed to the page, behind the text — the full-width bands
  function pageImage(id, name, hPx, topPt) {
    return '<!--[if gte vml 1]><v:shape id="' + id + '" type="#_x0000_t75" style=\'position:absolute;margin-left:0;margin-top:' + topPt + "pt;width:595.3pt;height:" +
      pt(hPx) + ";z-index:-251658240;mso-position-horizontal:absolute;mso-position-horizontal-relative:page;mso-position-vertical:absolute;mso-position-vertical-relative:page'>" +
      '<v:imagedata src="' + name + '.png" o:title=""/><w:wrap anchorx="page" anchory="page"/></v:shape><![endif]-->';
  }
  function field(code) { return "<span style='mso-field-code:\" " + code + " \"'><span style='mso-no-proof:yes'>1</span></span>"; }

  function headerFooterHtml(spec) {
    var exact = "mso-line-height-rule:exactly;";
    var firstHead = '<p class="MsoHeader" style="margin:0;font-size:1pt;line-height:' + pt(92 + 12) + ";" + exact + '">' + pageImage("AccoHero", "hero", 92, 0) + "&nbsp;</p>";
    var contHead = '<table border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100%;border-collapse:collapse">' +
      "<tr style='height:" + pt(58.5) + ";mso-height-rule:exactly'>" +
      '<td width="' + (22 + 156 + 12 - MARGIN_X) + '" style="padding:0;vertical-align:middle">' +
        '<p class="MsoHeader" style="margin:0;font-size:1pt">' + pageImage("AccoContHead", "conthead", 60, 0) + "&nbsp;</p></td>" +
      '<td style="padding:0;vertical-align:middle">' +
        p(HF + "font-size:" + pt(11.5) + ";font-weight:800;letter-spacing:0.03em;text-transform:uppercase;color:" + INK, esc(spec.contTitle || spec.title)) +
        p("font-size:" + pt(9.8) + ";font-weight:600;color:" + NAVY, esc(spec.subtitle)) + "</td>" +
      '<td nowrap style="padding:0;vertical-align:middle;text-align:right">' +
        p("text-align:right;font-size:" + pt(9.5) + ";color:" + MUTED + ";line-height:145%", "Quotation Ref:") +
        p(MF + "text-align:right;font-size:" + pt(10) + ";font-weight:bold;color:" + NAVY + ";line-height:145%", esc(spec.ref)) +
        p("text-align:right;font-size:" + pt(9.5) + ";color:" + MUTED + ";line-height:145%", "Date: " + esc(spec.date)) + "</td>" +
      "</tr></table>" +
      '<p class="MsoHeader" style="margin:0;font-size:1pt;line-height:1pt;' + exact + '">&nbsp;</p>';
    function foot(id, name) {
      return '<p class="MsoFooter" style="margin:0;text-align:right;line-height:' + pt(36) + ";" + exact + '">' + pageImage(id, name, 36, (PAGE_H_PT - 27).toFixed(1)) +
        '<span style="' + HF + "font-size:" + pt(9.8) + ";font-weight:800;color:#FFFFFF;letter-spacing:0.02em;mso-text-raise:" + pt(10) + '">Page ' + field("PAGE") + " of " + field("NUMPAGES") + "</span></p>";
    }
    return '<html xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">' +
      '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"><link id="Main-File" rel="Main-File" href="../quotation.htm">' +
      "<style>v\\:*{behavior:url(#default#VML);}o\\:*{behavior:url(#default#VML);}w\\:*{behavior:url(#default#VML);}</style></head>" +
      '<body lang="EN-GB">' + SHAPETYPE +
      "<div style='mso-element:header' id=fh1>" + firstHead + "</div>" +
      "<div style='mso-element:header' id=h1>" + contHead + "</div>" +
      "<div style='mso-element:footer' id=ff1>" + foot("AccoFootFirst", "foot1") + "</div>" +
      "<div style='mso-element:footer' id=f1>" + foot("AccoFoot", "foot2") + "</div>" +
      "</body></html>";
  }

  function mainHtml(spec, title, parts) {
    var layout = spec.layout || { breaks: [], pillarsAfter: null }, breaks = {};
    (layout.breaks || []).forEach(function (n) { breaks[n] = true; });
    var pageBreak = "<p style='margin:0;font-size:1pt;line-height:1pt;mso-line-height-rule:exactly;page-break-before:always'>&nbsp;</p>";
    var body = introHtml(spec, parts.extra);
    if (layout.pillarsAfter === 0) body += pillarsHtml(spec);
    parts.sections.forEach(function (s) {
      var n = parseInt(s.sec.num, 10);
      body += (breaks[n] ? pageBreak : "") + sectionHead(s.sec) + s.root.innerHTML + p("font-size:" + pt(14) + ";line-height:" + pt(14), "&nbsp;");
      if (layout.pillarsAfter === n) body += pillarsHtml(spec);
    });
    body += parts.closing.innerHTML;
    var top = 60 + 16, bottom = 36 + 12;   // continuation header + body padding; footer + body padding (px)
    return '<html xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns:m="http://schemas.microsoft.com/office/2004/12/omml" xmlns="http://www.w3.org/TR/REC-html40">' +
      '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"><meta name="ProgId" content="Word.Document"><meta name="Generator" content="Microsoft Word 15">' +
      "<title>" + esc(title) + "</title>" +
      '<link rel="File-List" href="quotation_files/filelist.xml">' +
      "<!--[if gte mso 9]><xml><w:WordDocument><w:View>Print</w:View><w:Zoom>100</w:Zoom><w:DoNotOptimizeForBrowser/></w:WordDocument></xml><![endif]-->" +
      "<style>v\\:*{behavior:url(#default#VML);}o\\:*{behavior:url(#default#VML);}w\\:*{behavior:url(#default#VML);}" +
      "@page WordSection1{size:595.3pt 841.9pt;margin:" + pt(top) + " " + pt(MARGIN_X) + " " + pt(bottom) + " " + pt(MARGIN_X) + ";mso-header-margin:0pt;mso-footer-margin:0pt;mso-title-page:yes;" +
        "mso-header:url(\"quotation_files/header.htm\") h1;mso-footer:url(\"quotation_files/header.htm\") f1;" +
        "mso-first-header:url(\"quotation_files/header.htm\") fh1;mso-first-footer:url(\"quotation_files/header.htm\") ff1;mso-paper-source:0;}" +
      "div.WordSection1{page:WordSection1;}" +
      "p,li,td,th{font-family:Inter,Arial,sans-serif;font-size:" + pt(10.6) + ";color:" + TEXT + ";}" +
      "p{margin:0;}table{border-collapse:collapse;}" +
      "p.MsoHeader,p.MsoFooter{margin:0;font-size:1pt;}" +
      "</style></head>" +
      '<body lang="EN-GB" style="tab-interval:36pt"><div class="WordSection1">' + body + "</div></body></html>";
  }

  // ── MHTML packaging ──
  // quoted-printable over UTF-8, lines kept under 76 characters
  function qp(str) {
    var lines = str.replace(/\r\n?/g, "\n").split("\n"), out = [];
    lines.forEach(function (lineStr) {
      var bytes = unescape(encodeURIComponent(lineStr)), line = "";
      for (var i = 0; i < bytes.length; i++) {
        var c = bytes.charCodeAt(i), last = i === bytes.length - 1, tok;
        if ((c >= 33 && c <= 126 && c !== 61) || (c === 32 && !last)) tok = bytes.charAt(i);
        else tok = "=" + (c < 16 ? "0" : "") + c.toString(16).toUpperCase();
        if (line.length + tok.length > 75) { out.push(line + "="); line = ""; }
        line += tok;
      }
      out.push(line);
    });
    return out.join("\r\n");
  }
  function wrap76(b64) { return b64.replace(/.{1,76}/g, "$&\r\n"); }

  // draws every image the document needs, then assembles the MHTML text
  function build(spec, title) {
    IMG = {};
    var SVG = global.AccoQuoteRender.svg;
    var parts = {
      extra: parse(spec.introExtraHtml),
      closing: parse(spec.closingHtml),
      sections: (spec.sections || []).filter(function (s) { return s && s.bodyHtml; }).map(function (s) { return { sec: s, root: parse(s.bodyHtml) }; })
    };
    var roots = [parts.extra, parts.closing].concat(parts.sections.map(function (s) { return s.root; }));
    var jobs = [loadFonts()];
    roots.forEach(function (r) {
      all(r, "svg").forEach(function (s) { var n = iconName(s); if (n) jobs.push(drawIcon(n, iconLook(s))); });
    });
    (spec.pillars || [{ ico: "award" }, { ico: "team" }, { ico: "handshake" }, { ico: "calendar" }]).forEach(function (q) { jobs.push(drawPillar(q.ico)); });
    jobs.push(loadImg(svgSrc(SVG[spec.icon] || SVG.house, BLUE, 15 * S)).then(function (im) {
      var cv = canvas(15, 15); cv.x.drawImage(im, 0, 0, 15, 15); store("ico-pill", cv.c);
    }));
    var logoP = spec.logoWhite ? loadImg(spec.logoWhite).catch(function () { return null; }) : Promise.resolve(null);
    var footIcons = {};
    ["pin", "phone", "mail", "globe"].forEach(function (n) {
      jobs.push(loadImg(svgSrc(SVG[n], "#7CC0FF", 11.5 * S)).then(function (im) { footIcons[n] = im; }));
    });

    return Promise.all(jobs).then(function () { return logoP; }).then(function (logo) {
      drawHero(logo); drawContHead(logo);
      drawFoot("foot1", true, footIcons); drawFoot("foot2", false, footIcons);
      roots.forEach(transform);

      var B = "----=_NextPart_ACCO_QUOTATION";
      var part = function (loc, type, enc, data) {
        return "--" + B + "\r\nContent-Location: " + loc + "\r\nContent-Transfer-Encoding: " + enc + "\r\nContent-Type: " + type + "\r\n\r\n" + data + "\r\n\r\n";
      };
      var names = Object.keys(IMG);
      var filelist = '<xml xmlns:o="urn:schemas-microsoft-com:office:office">\n <o:MainFile HRef="../quotation.htm"/>\n <o:File HRef="header.htm"/>\n' +
        names.map(function (n) { return ' <o:File HRef="' + n + '.png"/>\n'; }).join("") + ' <o:File HRef="filelist.xml"/>\n</xml>';
      return "MIME-Version: 1.0\r\nContent-Type: multipart/related; boundary=\"" + B + "\"; type=\"text/html\"\r\n\r\n" +
        part(MAIN_LOC, 'text/html; charset="utf-8"', "quoted-printable", qp(mainHtml(spec, title, parts))) +
        part(DIR_LOC + "header.htm", 'text/html; charset="utf-8"', "quoted-printable", qp(headerFooterHtml(spec))) +
        names.map(function (n) { return part(DIR_LOC + n + ".png", "image/png", "base64", wrap76(IMG[n])); }).join("") +
        part(DIR_LOC + "filelist.xml", 'text/xml; charset="utf-8"', "quoted-printable", qp(filelist)) +
        "--" + B + "--\r\n";
    });
  }

  function download(spec, fileName) {
    if (!spec) { alert("Create the quotation first, then download it as Word."); return Promise.resolve(); }
    var name = (fileName || "ACCO-Quotation").replace(/[\\\/:*?"<>|]+/g, "-");
    return build(spec, name).then(function (doc) {
      var blob = new Blob([doc], { type: "application/msword" });
      var url = URL.createObjectURL(blob), a = document.createElement("a");
      a.href = url; a.download = name + ".doc";
      document.body.appendChild(a); a.click(); document.body.removeChild(a);
      setTimeout(function () { URL.revokeObjectURL(url); }, 4000);
    }).catch(function (e) {
      alert("The Word file could not be created: " + (e && e.message ? e.message : e));
    });
  }

  global.AccoQuoteWord = { build: build, download: download };
})(window);
