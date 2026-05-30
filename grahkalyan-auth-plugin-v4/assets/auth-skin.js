/**
 * Grah Kalyan Auth Skin v4
 *
 * Builds a split-card layout: BRAND PANEL (left) + FORM PANEL (right).
 * The form panel has LOGIN | REGISTER pill tabs that switch between two panes.
 *
 * Critical rule: We do NOT touch any form internals. We only MOVE the
 * existing <form> elements into our panes. XooWL keeps full control over
 * phone, OTP, validation, etc. — we just style them with CSS.
 */
(function () {
    'use strict';

    var sliderEl, loginBtn, regBtn, loginPane, regPane;
    var _tries = 0;

    function ensureFonts() {
        if (document.getElementById('gk-auth-v4-fonts')) return;
        var pc1 = document.createElement('link');
        pc1.rel = 'preconnect'; pc1.href = 'https://fonts.googleapis.com';
        document.head.appendChild(pc1);
        var pc2 = document.createElement('link');
        pc2.rel = 'preconnect'; pc2.href = 'https://fonts.gstatic.com'; pc2.crossOrigin = 'anonymous';
        document.head.appendChild(pc2);
        var f = document.createElement('link');
        f.id = 'gk-auth-v4-fonts'; f.rel = 'stylesheet';
        f.href = 'https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap';
        document.head.appendChild(f);
    }

    function ensureBodyClass() {
        if (document.body && !document.body.classList.contains('gk-auth-v4')) {
            document.body.classList.add('gk-auth-v4');
        }
    }

    function init() {
        ensureBodyClass();
        ensureFonts();

        // Already built — don't rebuild
        if (document.querySelector('.gk-sk-shell')) return;

        // Find the WooCommerce content wrapper
        var root = (
            document.querySelector('.woocommerce-MyAccount-content') ||
            document.querySelector('#customer_login') ||
            document.querySelector('main .woocommerce') ||
            document.querySelector('.woocommerce')
        );
        if (!root) {
            if (_tries++ < 20) setTimeout(init, 250);
            return;
        }

        // Find the two-column container WC renders
        var col2 = (
            root.querySelector('#customer_login') ||
            root.querySelector('.col2-set') ||
            root.querySelector('.u-columns')
        );
        if (root.id === 'customer_login') col2 = root;

        var loginCol, regCol;
        if (col2) {
            loginCol = col2.querySelector('.u-column1, .col-1');
            regCol   = col2.querySelector('.u-column2, .col-2');
            if (!loginCol || !regCol) {
                var divs = Array.prototype.filter.call(col2.children, function (el) { return el.tagName === 'DIV'; });
                loginCol = loginCol || divs[0] || null;
                regCol   = regCol   || divs[1] || null;
            }
        }
        // Fallback — find forms directly
        if (!loginCol) loginCol = root.querySelector('.woocommerce-form-login');
        if (!regCol)   regCol   = root.querySelector('.woocommerce-form-register');

        buildLayout(root, loginCol, regCol);
    }

    function buildLayout(root, loginCol, regCol) {
        var logoUrl = window.GK_AUTH_V4_LOGO || '';

        // SHELL + decorative blobs
        var shell = document.createElement('div');
        shell.className = 'gk-sk-shell';
        shell.innerHTML = '<div class="gk-sk-blob gk-sk-blob-1" aria-hidden="true"></div>'
                        + '<div class="gk-sk-blob gk-sk-blob-2" aria-hidden="true"></div>';

        // CARD
        var card = document.createElement('div');
        card.className = 'gk-sk-card';

        // BRAND PANEL (left)
        var brand = document.createElement('div');
        brand.className = 'gk-sk-brand';
        brand.setAttribute('aria-hidden', 'true');
        var logoHTML = logoUrl
            ? '<img src="' + logoUrl + '" alt="Grah Kalyan" class="gk-sk-logo-img" loading="lazy">'
            : '<span class="gk-sk-om">ॐ</span>';
        brand.innerHTML =
              '<div class="gk-sk-brand-glow"></div>'
            + '<div class="gk-sk-diya">' + logoHTML + '</div>'
            + '<div class="gk-sk-brand-body">'
            +   '<h2 class="gk-sk-brand-name">Grah Kalyan</h2>'
            +   '<p class="gk-sk-brand-tag">Book poojas, chadava &amp;<br>temple services — anytime.</p>'
            +   '<ul class="gk-sk-feats">'
            +     '<li><span class="gk-dot"></span>Online Pooja Booking</li>'
            +     '<li><span class="gk-dot"></span>Chadava &amp; Offerings</li>'
            +     '<li><span class="gk-dot"></span>Offline Mandir Visits</li>'
            +   '</ul>'
            + '</div>'
            + '<p class="gk-sk-foot">Connecting devotees with divine services</p>';

        // RIGHT PANEL
        var right = document.createElement('div');
        right.className = 'gk-sk-right';

        // Heading
        var heading = document.createElement('h1');
        heading.className = 'gk-sk-heading';
        heading.textContent = 'My Account';
        var subheading = document.createElement('p');
        subheading.className = 'gk-sk-subheading';
        subheading.textContent = 'Manage bookings, track pooja status, and update your details.';

        // PILL TABS
        var pillWrap = document.createElement('div');
        pillWrap.className = 'gk-sk-pill-wrap';
        pillWrap.setAttribute('role', 'tablist');

        sliderEl = document.createElement('span');
        sliderEl.className = 'gk-sk-slider';
        sliderEl.setAttribute('aria-hidden', 'true');

        loginBtn = document.createElement('button');
        loginBtn.type = 'button';
        loginBtn.className = 'gk-sk-tab gk-active';
        loginBtn.id = 'gk-tab-login';
        loginBtn.setAttribute('role', 'tab');
        loginBtn.setAttribute('aria-selected', 'true');
        loginBtn.textContent = 'Login';

        regBtn = document.createElement('button');
        regBtn.type = 'button';
        regBtn.className = 'gk-sk-tab';
        regBtn.id = 'gk-tab-reg';
        regBtn.setAttribute('role', 'tab');
        regBtn.setAttribute('aria-selected', 'false');
        regBtn.textContent = 'Register';

        pillWrap.appendChild(sliderEl);
        pillWrap.appendChild(loginBtn);
        pillWrap.appendChild(regBtn);

        // PANES
        loginPane = document.createElement('div');
        loginPane.className = 'gk-sk-pane';
        loginPane.id = 'gk-pane-login';
        loginPane.setAttribute('role', 'tabpanel');

        regPane = document.createElement('div');
        regPane.className = 'gk-sk-pane gk-hidden';
        regPane.id = 'gk-pane-reg';
        regPane.setAttribute('role', 'tabpanel');
        regPane.setAttribute('hidden', '');

        // MOVE existing forms into panes (no rewriting of internals)
        if (loginCol) moveChildren(loginCol, loginPane);
        if (regCol)   moveChildren(regCol,   regPane);
        if (!loginCol && !regCol) moveChildren(root, loginPane);

        // FALLBACK: if loginPane ended up empty (some setups place everything
        // under .u-column2 only), grab the login form from anywhere in the
        // original root and move its container into loginPane.
        if (loginPane.children.length === 0) {
            var stragglerLogin = (
                root.querySelector('.woocommerce-form-login') ||
                document.querySelector('.woocommerce-form-login')
            );
            if (stragglerLogin) {
                // Move the form + any preceding XooWL OTP UI siblings
                var parent = stragglerLogin.parentNode;
                while (parent.firstChild) loginPane.appendChild(parent.firstChild);
            }
        }

        // Strip display:none from NON-form elements in loginPane so XooWL's
        // OTP UI (which lives in divs) becomes visible. Forms are left alone
        // so XooWL's OTP↔Email toggle keeps working.
        loginPane.querySelectorAll('*').forEach(function (el) {
            if (el.tagName === 'FORM') return;
            if (el.style && el.style.display === 'none') el.style.display = '';
        });

        // Move WooCommerce notices into the right panel above heading
        var notices = document.querySelectorAll('.woocommerce-notices-wrapper');
        var noticesContainer = document.createElement('div');
        noticesContainer.className = 'gk-sk-notices';
        notices.forEach(function (n) {
            while (n.firstChild) noticesContainer.appendChild(n.firstChild);
        });

        // BACK TO HOME button
        var backBtn = document.createElement('a');
        backBtn.className = 'gk-sk-back';
        backBtn.href = '/';
        backBtn.innerHTML = '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg><span>Back to Home</span>';

        // ASSEMBLE
        right.appendChild(backBtn);
        right.appendChild(noticesContainer);
        right.appendChild(heading);
        right.appendChild(subheading);
        right.appendChild(pillWrap);
        right.appendChild(loginPane);
        right.appendChild(regPane);

        card.appendChild(brand);
        card.appendChild(right);
        shell.appendChild(card);

        // Insert shell where the original WC content was, then hide the original
        root.parentNode.insertBefore(shell, root);
        root.style.display = 'none';

        // Hide WP page content above the form (Welcome + duplicate intro)
        hideChrome();

        // Set phone placeholder if XooWL hasn't already
        setPhonePlaceholder();
        [300, 800, 1800].forEach(function (d) { setTimeout(setPhonePlaceholder, d); });

        // Wire tabs
        loginBtn.addEventListener('click', function () { switchTo('login'); });
        regBtn.addEventListener('click',   function () { switchTo('register'); });

        // Dedupe toggle buttons by TEXT CONTENT (more robust than class names —
        // XooWL renders multiple variants we can't enumerate). Keep only the
        // first of each label inside loginPane; hide every other instance.
        dedupeToggleButtons();
        [200, 600, 1500, 3000].forEach(function (d) { setTimeout(dedupeToggleButtons, d); });

        // Wire OTP <-> Email toggle (document-level, with multiple selectors).
        document.addEventListener('click', function (e) {
            if (e.target.closest('.gk-toggle-email-keep, .xoo-ml-low-back, [class*="low-back"]')) {
                loginPane.classList.add('gk-show-email');
            } else if (e.target.closest('.gk-toggle-otp-keep, .xoo-ml-low-otp, [class*="low-otp"]')) {
                loginPane.classList.remove('gk-show-email');
            }
        });

        // FORCE cream bg on html element (some themes set html bg white).
        document.documentElement.style.setProperty('background', '#FFF9F0', 'important');
        document.body.style.setProperty('background', '#FFF9F0', 'important');

        // Position slider after layout
        requestAnimationFrame(positionSlider);
        window.addEventListener('resize', function () {
            requestAnimationFrame(positionSlider);
        });

        // If URL has ?action=register, open Register tab
        if (/[?&]action=register/.test(window.location.search)) {
            switchTo('register');
        }
    }

    /* Strip display:none from register form + any wrapper divs inside regPane
     * so the form is visible when the Register tab is active.
     * Only called when register tab opens — never touches login pane (XooWL
     * relies on display:none there for its OTP↔email toggle). */
    var _regForcedVisible = false;
    function forceRegisterVisible() {
        if (_regForcedVisible || !regPane) return;
        // Strip display:none from EVERY element inside regPane.
        // Register pane only contains the register form — no toggles to break.
        regPane.querySelectorAll('*').forEach(function (el) {
            if (el.style && el.style.display === 'none') el.style.display = '';
        });
        // Also force the register form visible
        regPane.querySelectorAll('form.woocommerce-form-register, form.register, form').forEach(function (f) {
            f.style.display = 'block';
            f.style.visibility = 'visible';
            f.style.opacity = '1';
        });
        _regForcedVisible = true;
    }

    /* Find every element labeled "LOGIN WITH OTP" / "LOGIN WITH EMAIL & PASSWORD"
     * across the whole page. Keep the first of each inside loginPane (tag it
     * with a stable class so click handlers work); hide every other instance.
     * Idempotent — safe to call many times. */
    function dedupeToggleButtons() {
        if (!loginPane) return;
        var groups = { otp: [], email: [] };

        // Only target REAL interactive elements (not generic divs/spans)
        document.querySelectorAll('button, a, input[type="button"], input[type="submit"]').forEach(function (el) {
            // Skip our own UI
            if (el.classList.contains('gk-sk-tab') ||
                el.classList.contains('gk-sk-back')) return;
            var text = (el.textContent || el.value || '').trim().toUpperCase().replace(/\s+/g, ' ');
            if (text === 'LOGIN WITH OTP') groups.otp.push(el);
            else if (text === 'LOGIN WITH EMAIL & PASSWORD' ||
                     text === 'LOGIN WITH EMAIL AND PASSWORD') groups.email.push(el);
        });

        Object.keys(groups).forEach(function (key) {
            var arr = groups[key];
            if (!arr.length) return;
            var keepClass = key === 'otp' ? 'gk-toggle-otp-keep' : 'gk-toggle-email-keep';

            // Prefer the one already inside loginPane; else first one overall.
            var keep = null;
            for (var i = 0; i < arr.length; i++) {
                if (loginPane.contains(arr[i])) { keep = arr[i]; break; }
            }
            if (!keep) keep = arr[0];

            // Tag the keeper so click handler always finds it. Clear any inline
            // hiding we (or XooWL) might have applied previously.
            keep.classList.add(keepClass);
            keep.style.cssText = '';

            // If keeper is OUTSIDE loginPane, MOVE it inside so it's visible.
            if (!loginPane.contains(keep)) {
                loginPane.appendChild(keep);
            }

            // Hide everyone else with the same label.
            arr.forEach(function (el) {
                if (el === keep) return;
                el.style.cssText = 'display:none!important;height:0!important;width:0!important;overflow:hidden!important;visibility:hidden!important;margin:0!important;padding:0!important;border:0!important;position:absolute!important;left:-9999px!important;top:-9999px!important;pointer-events:none!important;';
            });
        });
    }

    /* Add placeholder to phone input field if missing */
    function setPhonePlaceholder() {
        document.querySelectorAll('.gk-sk-shell input.xoo-ml-phone-input, .gk-sk-shell input[type="tel"]').forEach(function (input) {
            if (!input.getAttribute('placeholder') || input.getAttribute('placeholder').trim() === '') {
                input.setAttribute('placeholder', 'Enter your number here');
            }
        });
    }

    /* Hide surrounding WP page chrome (duplicate Welcome heading + intro etc.) */
    function hideChrome() {
        var selectors = [
            '.entry-title', 'h1.entry-title', '.page-title',
            '.ast-breadcrumbs-wrap', '.woocommerce-breadcrumb',
            '.ast-post-title-bar',
            '.wp-block-heading',
            '.entry-content > h1',
            '.entry-content > h2',
            '.entry-content > p',
            '.entry-content > hr',
            '.woocommerce-MyAccount-content > h1',
            '.woocommerce-MyAccount-content > h2',
            '.woocommerce-MyAccount-content > p',
            '.woocommerce-MyAccount-content > hr'
        ];
        selectors.forEach(function (sel) {
            document.querySelectorAll(sel).forEach(function (el) {
                if (!el.closest('.gk-sk-shell')) el.style.display = 'none';
            });
        });
    }

    function moveChildren(src, dest) {
        while (src.firstChild) dest.appendChild(src.firstChild);
    }

    function switchTo(which) {
        var isLogin = which === 'login';
        loginBtn.classList.toggle('gk-active', isLogin);
        regBtn.classList.toggle('gk-active', !isLogin);
        loginBtn.setAttribute('aria-selected', isLogin ? 'true' : 'false');
        regBtn.setAttribute('aria-selected',  isLogin ? 'false' : 'true');

        loginPane.classList.toggle('gk-hidden', !isLogin);
        regPane.classList.toggle('gk-hidden', isLogin);
        if (isLogin) {
            loginPane.removeAttribute('hidden');
            regPane.setAttribute('hidden', '');
        } else {
            regPane.removeAttribute('hidden');
            loginPane.setAttribute('hidden', '');
            // First time register opens, unhide any plugin-hidden wrappers
            forceRegisterVisible();
        }
        positionSlider();
    }

    function positionSlider() {
        if (!sliderEl || !loginBtn || !regBtn) return;
        var activeBtn = loginBtn.classList.contains('gk-active') ? loginBtn : regBtn;
        sliderEl.style.width  = activeBtn.offsetWidth + 'px';
        sliderEl.style.transform = 'translateX(' + activeBtn.offsetLeft + 'px)';
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
