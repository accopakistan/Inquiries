/* ACCO Inquiries — app shell behaviour.
   Theme, sheets and dialogs, Ctrl K search, toasts, confirm prompts.
   Loaded at the end of <body> by layout/master, before page scripts. */
(function () {
    'use strict';

    var root = document.documentElement;

    /* Theme ---------------------------------------------------------------- */
    function isDark() { return root.classList.contains('dark-theme'); }

    function syncThemeControls() {
        var dark = isDark();
        document.querySelectorAll('#theme-toggle-btn').forEach(function (btn) {
            btn.innerHTML = dark ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon-stars"></i>';
            btn.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
        });
        document.querySelectorAll('[data-theme-label]').forEach(function (el) {
            el.textContent = dark ? 'Dark' : 'Light';
        });
    }

    function setTheme(dark) {
        root.classList.toggle('dark-theme', dark);
        try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
        syncThemeControls();
        document.dispatchEvent(new CustomEvent('acco:themechange', { detail: { dark: dark } }));
    }

    // Bound now (not on DOMContentLoaded) so the page's own listeners on
    // #theme-toggle-btn, such as the dashboard chart, see the new theme.
    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () { setTheme(!isDark()); });
    });
    syncThemeControls();

    // Follow the device setting while the user has not picked a theme.
    var media = window.matchMedia('(prefers-color-scheme: dark)');
    var onMedia = function (e) {
        var saved = null;
        try { saved = localStorage.getItem('theme'); } catch (err) {}
        if (!saved) { root.classList.toggle('dark-theme', e.matches); syncThemeControls(); }
    };
    if (media.addEventListener) media.addEventListener('change', onMedia);

    /* Sheets and dialogs -------------------------------------------------- */
    var openSheet = null;
    var lastFocus = null;

    function open(id) {
        var sheet = document.getElementById(id);
        if (!sheet) return;
        if (openSheet) close(openSheet, true);
        lastFocus = document.activeElement;
        sheet.hidden = false;
        sheet.classList.remove('closing');
        // next frame so the transition runs from the closed state
        requestAnimationFrame(function () {
            requestAnimationFrame(function () { sheet.classList.add('open'); });
        });
        document.body.style.overflow = 'hidden';
        openSheet = sheet;
        var target = sheet.querySelector('[autofocus], input, select, textarea') || sheet.querySelector('.acco-sheet-panel');
        setTimeout(function () { if (target) target.focus({ preventScroll: true }); }, 60);
    }

    function close(sheet, instant) {
        sheet = sheet || openSheet;
        if (!sheet) return;
        var panel = sheet.querySelector('.acco-sheet-panel');
        panel.style.transform = '';
        sheet.classList.remove('open');
        sheet.classList.add('closing');
        var done = function () {
            sheet.classList.remove('closing');
            sheet.hidden = true;
        };
        if (instant || window.matchMedia('(prefers-reduced-motion: reduce)').matches) done();
        else setTimeout(done, 320);
        document.body.style.overflow = '';
        if (openSheet === sheet) openSheet = null;
        if (lastFocus && lastFocus.focus) lastFocus.focus({ preventScroll: true });
    }

    document.addEventListener('click', function (e) {
        var opener = e.target.closest('[data-sheet-open]');
        if (opener) { e.preventDefault(); open(opener.getAttribute('data-sheet-open')); return; }
        if (e.target.closest('[data-sheet-close]') && openSheet) { e.preventDefault(); close(); }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && openSheet) { close(); return; }
        // Keep Tab inside an open sheet.
        if (e.key === 'Tab' && openSheet) {
            var items = openSheet.querySelectorAll('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])');
            if (!items.length) return;
            var first = items[0], last = items[items.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });

    // Sheets live at the end of <body>, so a page's own stacking layers
    // (the page view-transition, for one) can't trap them under the tab bar.
    document.querySelectorAll('.acco-sheet').forEach(function (sheet) {
        if (sheet.parentNode !== document.body) document.body.appendChild(sheet);
    });

    // Swipe a bottom sheet down to close it.
    document.querySelectorAll('.acco-sheet').forEach(function (sheet) {
        var panel = sheet.querySelector('.acco-sheet-panel');
        var startY = null, dy = 0;
        panel.addEventListener('touchstart', function (e) {
            if (panel.scrollTop > 0 && !e.target.closest('[data-sheet-grab]')) return;
            startY = e.touches[0].clientY; dy = 0;
            panel.style.transition = 'none';
        }, { passive: true });
        panel.addEventListener('touchmove', function (e) {
            if (startY === null) return;
            dy = Math.max(0, e.touches[0].clientY - startY);
            panel.style.transform = 'translateY(' + dy + 'px)';
        }, { passive: true });
        panel.addEventListener('touchend', function () {
            if (startY === null) return;
            panel.style.transition = '';
            if (dy > 90) close(sheet); else panel.style.transform = '';
            startY = null;
        });
    });

    /* Ctrl K / Cmd K search --------------------------------------------- */
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) {
            e.preventDefault();
            var input = document.getElementById('inquiry-search-input');
            var desktop = document.getElementById('acco-search-input');
            if (input && input.offsetParent) input.focus();
            else if (desktop && desktop.offsetParent) desktop.focus();
            else open('acco-search-sheet');
        }
    });
    var kbd = document.querySelector('.acco-kbd');
    if (kbd && /Mac|iPhone|iPad/.test(navigator.platform)) kbd.textContent = '⌘K';

    /* Top bar gets a hairline once the page scrolls --------------------- */
    var top = document.getElementById('acco-top');
    if (top) {
        var onScroll = function () { top.classList.toggle('scrolled', window.scrollY > 4); };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* Toasts ---------------------------------------------------------------- */
    function toast(message, type) {
        var region = document.getElementById('acco-toasts');
        if (!region) return;
        var el = document.createElement('div');
        el.className = 'acco-toast' + (type === 'error' ? ' error' : '');
        el.setAttribute('role', type === 'error' ? 'alert' : 'status');
        var icon = document.createElement('i');
        icon.className = 'bi ' + (type === 'error' ? 'bi-exclamation-circle-fill' : 'bi-check-circle-fill');
        var text = document.createElement('span');
        text.textContent = message;
        el.appendChild(icon); el.appendChild(text);
        region.appendChild(el);
        setTimeout(function () {
            el.classList.add('leaving');
            setTimeout(function () { el.remove(); }, 240);
        }, 3600);
    }

    /* Confirm prompts: <form data-confirm="Delete this inquiry?"> --------- */
    var confirmSheet = null;
    function ensureConfirmSheet() {
        if (confirmSheet) return confirmSheet;
        var wrap = document.createElement('div');
        wrap.className = 'acco-sheet';
        wrap.id = 'acco-confirm-sheet';
        wrap.setAttribute('role', 'alertdialog');
        wrap.setAttribute('aria-modal', 'true');
        wrap.setAttribute('aria-labelledby', 'acco-confirm-title');
        wrap.hidden = true;
        wrap.innerHTML =
            '<div class="acco-sheet-backdrop" data-sheet-close></div>' +
            '<div class="acco-sheet-panel" tabindex="-1">' +
            '<div class="acco-sheet-grab" data-sheet-grab aria-hidden="true"></div>' +
            '<h2 id="acco-confirm-title" style="font-size:19px;margin:4px 0 6px"></h2>' +
            '<p class="acco-confirm-text" style="color:var(--acco-ink-2);margin:0 0 20px"></p>' +
            '<div style="display:flex;gap:10px;flex-wrap:wrap">' +
            '<button type="button" class="acco-btn acco-btn-danger" data-confirm-yes style="flex:1">Delete</button>' +
            '<button type="button" class="acco-btn" data-sheet-close style="flex:1">Cancel</button>' +
            '</div></div>';
        document.body.appendChild(wrap);
        confirmSheet = wrap;
        return wrap;
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        var question = form.getAttribute('data-confirm');
        if (!question || form.dataset.confirmed === '1') return;
        e.preventDefault();
        var sheet = ensureConfirmSheet();
        sheet.querySelector('#acco-confirm-title').textContent = question;
        sheet.querySelector('.acco-confirm-text').textContent = form.getAttribute('data-confirm-text') || 'This cannot be undone.';
        var yes = sheet.querySelector('[data-confirm-yes]');
        yes.textContent = form.getAttribute('data-confirm-button') || 'Delete';
        yes.onclick = function () {
            form.dataset.confirmed = '1';
            close(sheet, true);
            form.submit();
        };
        open('acco-confirm-sheet');
    });

    /* Tabs: <div role="tablist" data-tabs> with role="tab" buttons ---------- */
    function selectTab(tab, focus) {
        var list = tab.closest('[data-tabs]');
        if (!list) return;
        list.querySelectorAll('[role="tab"]').forEach(function (t) {
            var on = t === tab;
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            var panel = document.getElementById(t.getAttribute('aria-controls'));
            if (panel) panel.hidden = !on;
        });
        if (focus) tab.focus();
        if (history.replaceState) history.replaceState(null, '', '#' + tab.id.replace(/^tab-/, ''));
    }
    document.querySelectorAll('[data-tabs]').forEach(function (list) {
        var tabs = Array.prototype.slice.call(list.querySelectorAll('[role="tab"]'));
        tabs.forEach(function (tab, i) {
            tab.addEventListener('click', function () { selectTab(tab); });
            tab.addEventListener('keydown', function (e) {
                var next = null;
                if (e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
                if (e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
                if (e.key === 'Home') next = tabs[0];
                if (e.key === 'End') next = tabs[tabs.length - 1];
                if (next) { e.preventDefault(); selectTab(next, true); }
            });
        });
        var fromHash = location.hash && document.getElementById('tab-' + location.hash.slice(1));
        if (fromHash && list.contains(fromHash)) selectTab(fromHash);
    });
    document.addEventListener('click', function (e) {
        var go = e.target.closest('[data-tab-go]');
        if (!go) return;
        var tab = document.getElementById(go.getAttribute('data-tab-go'));
        if (tab) { selectTab(tab, true); tab.scrollIntoView({ block: 'nearest', behavior: 'smooth' }); }
    });

    /* Form outline: highlight the section in view ------------------------ */
    var outline = document.querySelector('.form-outline');
    if (outline && 'IntersectionObserver' in window) {
        var links = outline.querySelectorAll('a[href^="#"]');
        var sectionObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                links.forEach(function (a) { a.classList.toggle('active', a.getAttribute('href') === '#' + entry.target.id); });
            });
        }, { rootMargin: '-30% 0px -60% 0px' });
        links.forEach(function (a) {
            var sec = document.querySelector(a.getAttribute('href'));
            if (sec) sectionObserver.observe(sec);
        });
        if (links[0]) links[0].classList.add('active');
    }

    /* Copy buttons: <button data-copy="text"> --------------------------- */
    function copyText(text) {
        // Prefer the clipboard API; if it is missing (plain-http addresses such as a
        // LAN IP) or the browser refuses it, copy through a hidden field instead.
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text).catch(function () { return copyWithField(text); });
        }
        return copyWithField(text);
    }
    function copyWithField(text) {
        return new Promise(function (resolve, reject) {
            var field = document.createElement('textarea');
            field.value = text;
            field.setAttribute('readonly', '');
            field.style.position = 'fixed';
            field.style.opacity = '0';
            document.body.appendChild(field);
            field.select();
            var ok = false;
            try { ok = document.execCommand('copy'); } catch (e) {}
            field.remove();
            ok ? resolve() : reject(new Error('copy failed'));
        });
    }
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-copy]');
        if (!btn) return;
        e.preventDefault();
        e.stopPropagation();
        var text = btn.getAttribute('data-copy');
        copyText(text).then(function () {
            toast('Copied ' + text);
            var icon = btn.querySelector('i');
            var label = btn.querySelector('span');
            btn.classList.add('copied');
            if (icon) icon.className = 'bi bi-check2';
            if (label) label.textContent = 'Copied';
            clearTimeout(btn._copyTimer);
            btn._copyTimer = setTimeout(function () {
                btn.classList.remove('copied');
                if (icon) icon.className = 'bi bi-copy';
                if (label) label.textContent = 'Copy';
            }, 1600);
        }).catch(function () {
            toast('Could not copy. Select the number and copy it instead.', 'error');
        });
    });

    /* Slim progress bar while the next page loads ------------------------ */
    var progress = document.getElementById('acco-progress');
    var progressTimer = null;
    function startProgress() {
        if (!progress) return;
        progress.classList.remove('run');
        void progress.offsetWidth;
        progress.classList.add('run');
        clearTimeout(progressTimer);
        progressTimer = setTimeout(function () { progress.classList.remove('run'); }, 10000);
    }
    // Exports download a file and never leave the page.
    var isExport = function (url) { return /\/export/.test(url); };
    document.addEventListener('click', function (e) {
        var a = e.target.closest('a[href]');
        if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (a.target && a.target !== '_self') return;
        if (a.hasAttribute('download') || a.origin !== location.origin || isExport(a.pathname)) return;
        if (a.pathname === location.pathname && a.search === location.search) return; // same page / hash link
        // Leave in-page handlers (live-search paging, sheets) a tick to cancel first.
        setTimeout(function () { if (!e.defaultPrevented) startProgress(); }, 0);
    });
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if ((form.target && form.target !== '_self') || isExport(form.action)) return;
        setTimeout(function () { if (!e.defaultPrevented) startProgress(); }, 0);
    });
    window.addEventListener('pageshow', function () { if (progress) progress.classList.remove('run'); });

    window.ACCO = { openSheet: open, closeSheet: close, toast: toast, setTheme: setTheme, isDark: isDark, copy: copyText };
})();
