/**
 * Grah Kalyan Checkout Skin v1.0.0
 * Transforms the WooCommerce checkout into a Vaikuntha-style mini checkout.
 *
 * Strategy:
 *   1. Build a new shell (.gk-co-shell) at the top of the checkout form
 *   2. Move each WC field into a styled card (.gk-co-section) with title + help
 *   3. Build a top product chip from order-review data
 *   4. Hide the order-review sidebar (positioned off-screen, still submitted)
 *   5. Auto-select first payment method + auto-check T&C (still validated)
 *   6. Build a sticky bottom CTA that triggers WC's #place_order
 *   7. Re-run on `updated_checkout` event so it survives WC AJAX refreshes
 */
(function() {
    'use strict';

    /* ═══════════════════════════════════════════════════════════
     * FIELD CONFIG — title + help text per field
     * Add new entries as you add new checkout fields.
     * Keys can match field id, name, or label fragment (case-insensitive).
     * ═══════════════════════════════════════════════════════════ */
    var FIELD_MAP = [
        { match: ['first_name', 'full_name', 'full name'],
          title: 'Full Name',
          help:  'Pandit Ji will chant this name during the rituals.',
          icon:  'user' },

        { match: ['last_name', 'surname'],
          title: 'Last Name',
          help:  '',
          icon:  'user' },

        { match: ['phone', 'whatsapp', 'mobile'],
          title: 'WhatsApp Number',
          help:  'Puja updates, videos & photos will be sent here.',
          icon:  'phone',
          phone: true },

        { match: ['gotra'],
          title: 'Fill Participant Gotra',
          help:  'Gotra will be chanted by Pandit Ji during rituals.',
          icon:  'leaf',
          extra: 'gotra-unknown' },

        { match: ['rashi', 'zodiac'],
          title: 'Rashi (Zodiac Sign)',
          help:  'Used to align the puja with your astrological chart.',
          icon:  'star' },

        { match: ['sankalp', 'wish', 'intention'],
          title: 'Special Sankalp',
          help:  'Optional — write your wish or intention.',
          icon:  'spark' },

        { match: ['email'],
          title: 'Email',
          help:  'Optional — receive booking confirmation here.',
          icon:  'mail' },

        { match: ['address', 'street'],
          title: 'Address',
          help:  'Required only if you ordered the Prasad Box.',
          icon:  'pin' },

        { match: ['city'],     title: 'City',       help: '', icon: 'pin' },
        { match: ['state'],    title: 'State',      help: '', icon: 'pin' },
        { match: ['postcode', 'zip'], title: 'PIN Code', help: '', icon: 'pin' },
    ];

    /* SVG icon set */
    var ICONS = {
        user:  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>',
        phone: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        leaf:  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 4 13c0-7 6-12 17-12 0 11-5 17-12 17a7 7 0 0 1 0-14"/><path d="M2 22c0-4 4-8 8-8"/></svg>',
        star:  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15 9 22 9 17 14 19 21 12 17 5 21 7 14 2 9 9 9"/></svg>',
        spark: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>',
        mail:  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>',
        pin:   '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        gift:  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="8" width="18" height="13" rx="2"/><path d="M3 12h18M12 8v13M7.5 8a2.5 2.5 0 0 1 0-5C10 3 12 5 12 8c0-3 2-5 4.5-5a2.5 2.5 0 0 1 0 5"/></svg>',
        back:  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>',
        help:  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        cart:  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>',
    };

    function findFieldConfig(field) {
        var hay = ((field.id || '') + ' ' + (field.name || '') + ' ' + (field.labelText || '')).toLowerCase();
        for (var i = 0; i < FIELD_MAP.length; i++) {
            var cfg = FIELD_MAP[i];
            for (var j = 0; j < cfg.match.length; j++) {
                if (hay.indexOf(cfg.match[j]) !== -1) return cfg;
            }
        }
        return null;
    }

    /* ═══════════════════════════════════════════════════════════
     * MAIN BUILDER
     * ═══════════════════════════════════════════════════════════ */
    function buildSkin() {
        var form = document.querySelector('form.checkout, form.woocommerce-checkout');
        if (!form) return;
        if (form.dataset.gkCoBuilt === '1') {
            // Re-run only the dynamic bits (chips + price + prasad position)
            renderChips();
            updatePrice();
            repositionPrasad(form);
            return;
        }
        form.dataset.gkCoBuilt = '1';

        /* 1. Build shell — IMPORTANT: place INSIDE the form so moved fields
         *    stay within form.checkout and get submitted by WC. */
        var shell = document.createElement('div');
        shell.className = 'gk-co-shell';
        form.insertBefore(shell, form.firstChild);

        /* 2. Topbar */
        var topbar = document.createElement('div');
        topbar.className = 'gk-co-topbar';
        topbar.innerHTML =
            '<a class="gk-co-back" href="' + (document.referrer || '/') + '">' + ICONS.back + 'Back</a>' +
            '<a class="gk-co-help" href="https://wa.me/917500300011" target="_blank" rel="noopener">' + ICONS.help + 'Help</a>';
        shell.appendChild(topbar);

        /* 3. Product chips container (one chip per cart item, each with its own qty control) */
        var chipsWrap = document.createElement('div');
        chipsWrap.className = 'gk-co-chips';
        chipsWrap.setAttribute('data-gk-chips', '1');
        shell.appendChild(chipsWrap);
        renderChips(chipsWrap);

        /* 4. Move billing field rows into card sections */
        var billingWrap = form.querySelector('.woocommerce-billing-fields, #customer_details, .woocommerce-billing-fields__field-wrapper');
        if (billingWrap) {
            var rows = billingWrap.querySelectorAll('.form-row, p.form-row');
            rows.forEach(function(row) { transformRowToCard(row, shell); });
            // Hide the leftover wrapper (heading + emptied container)
            var heading = billingWrap.querySelector('h3');
            if (heading) heading.style.display = 'none';
            // Hide the wrapper itself if it has no remaining visible content
            billingWrap.style.display = 'none';
        }
        // Also hide the standalone Devotee/Billing heading if it's outside the wrapper
        form.querySelectorAll('h3#order_review_heading, .woocommerce-billing-fields > h3, #customer_details > h3').forEach(function(h) {
            h.style.display = 'none';
        });

        /* 5. Hide order_comments — user removes via PHP snippet but in case it leaks */
        var orderNotesRow = form.querySelector('#order_comments_field, .form-row[id*="order_comments"]');
        if (orderNotesRow) orderNotesRow.style.display = 'none';

        /* 6. Move user's existing Prasad Box (#gk-prasad-wrap) into our shell */
        repositionPrasad(form, shell);

        /* 7. Auto-handle payment method + T&C */
        autoHandlePaymentAndTerms(form);

        /* 8. Sticky CTA */
        buildStickyCta(form, shell);

        /* 9. Initial price sync (qty is set per-chip during render) */
        updatePrice();
    }

    /* ─────────────────────────────────────────────────────────
     * Move user's existing #gk-prasad-wrap into our shell as a card.
     * Their existing JS bindings remain intact (jQuery .on bound to
     * elements, not parents). Address fields are styled via CSS.
     * ───────────────────────────────────────────────────────── */
    function repositionPrasad(form, shell) {
        if (!shell) shell = form.querySelector('.gk-co-shell');
        if (!shell) return;
        var prasadWrap = document.querySelector('#gk-prasad-wrap');
        if (!prasadWrap || prasadWrap.dataset.gkMoved === '1') return;
        prasadWrap.dataset.gkMoved = '1';

        var section = document.createElement('div');
        section.className = 'gk-co-section gk-co-prasad-section';
        section.appendChild(prasadWrap);
        shell.appendChild(section);
    }

    /* ─────────────────────────────────────────────────────────
     * Get all cart items from the (hidden) order review
     * ───────────────────────────────────────────────────────── */
    function getReviewItems() {
        return document.querySelectorAll(
            '.woocommerce-checkout-review-order-table tbody tr.cart_item, ' +
            '#order_review tr.cart_item'
        );
    }

    /* ─────────────────────────────────────────────────────────
     * Render one chip per cart item into the chips container.
     * Safe to call repeatedly — clears and rebuilds children.
     * ───────────────────────────────────────────────────────── */
    function renderChips(chipsWrap) {
        if (!chipsWrap) chipsWrap = document.querySelector('[data-gk-chips]');
        if (!chipsWrap) return;

        var items = getReviewItems();
        chipsWrap.innerHTML = '';
        if (!items.length) return;

        items.forEach(function(row, index) {
            var nameEl  = row.querySelector('.product-name, td.product-name');
            var priceEl = row.querySelector('.product-total .amount, .amount');

            // Read qty from the dedicated quantity element if present,
            // otherwise fall back to parsing the trailing "× N" / "- N".
            var qty = 1;
            var qtyNode = nameEl ? nameEl.querySelector('.product-quantity, strong.product-quantity, strong') : null;
            if (qtyNode) {
                var qm = qtyNode.textContent.match(/(\d+)/);
                if (qm) qty = parseInt(qm[1], 10);
            }

            // Build clean name by cloning the cell, removing the qty / variation
            // markup, and stripping any trailing separators left behind.
            var cleanName = 'Your Booking';
            if (nameEl) {
                var clone = nameEl.cloneNode(true);
                clone.querySelectorAll('.product-quantity, strong, dl.variation, .variation, .wc-item-meta').forEach(function(n) {
                    n.remove();
                });
                cleanName = clone.textContent
                    .replace(/[\s\u00a0]+/g, ' ')
                    .replace(/[\s]*[×xX*\-–—][\s\d]*$/g, '')
                    .trim() || 'Your Booking';
                if (qty < 1) {
                    var fbMatch = cleanName.match(/×\s*(\d+)/);
                    if (fbMatch) qty = parseInt(fbMatch[1], 10);
                }
            }
            if (qty < 1) qty = 1;

            var chip = document.createElement('div');
            chip.className = 'gk-co-product-chip';
            chip.setAttribute('data-gk-chip-index', index);

            var info = document.createElement('div');
            info.className = 'gk-co-product-info';
            info.innerHTML =
                '<span class="gk-co-product-tag">Sacred Booking</span>' +
                '<div class="gk-co-product-name"></div>';
            info.querySelector('.gk-co-product-name').textContent = cleanName;
            chip.appendChild(info);

            var price = document.createElement('div');
            price.className = 'gk-co-product-price';
            price.setAttribute('data-gk-chip-price', index);
            price.innerHTML = priceEl ? priceEl.innerHTML : '';
            chip.appendChild(price);

            chipsWrap.appendChild(chip);
            buildQtyControl(chip, index, qty);
        });
    }

    /* ─────────────────────────────────────────────────────────
     * Wrap a single .form-row in a card section
     * ───────────────────────────────────────────────────────── */
    function transformRowToCard(row, shell, override) {
        if (!row || row.dataset.gkMoved) return;

        var inputEl = row.querySelector('input, textarea, select');
        // Skip wrapper rows that have no real input — they would otherwise
        // render as empty "Detail" cards.
        if (!inputEl) return;
        // Skip account-creation fields if any slip through.
        if (inputEl && /^account_/.test(inputEl.id || '')) {
            row.style.display = 'none';
            return;
        }
        row.dataset.gkMoved = '1';

        // Read label text BEFORE we hide it
        var labelEl = row.querySelector('label');
        var labelText = labelEl ? labelEl.childNodes[0].textContent.trim() : '';
        var fieldMeta = {
            id:        inputEl ? inputEl.id : '',
            name:      inputEl ? inputEl.name : '',
            labelText: labelText
        };

        var cfg = override || findFieldConfig(fieldMeta) || {
            title: labelText || 'Detail',
            help:  '',
            icon:  'user'
        };

        var section = document.createElement('div');
        section.className = 'gk-co-section';
        section.setAttribute('data-gk-field', fieldMeta.name || fieldMeta.id || '');

        var title = document.createElement('div');
        title.className = 'gk-co-section-title';
        title.innerHTML = '<span class="gk-co-icon">' + (ICONS[cfg.icon] || ICONS.user) + '</span>' + cfg.title;
        section.appendChild(title);

        if (cfg.help) {
            var help = document.createElement('div');
            help.className = 'gk-co-section-help';
            help.textContent = cfg.help;
            section.appendChild(help);
        }

        // Phone: wrap input with +91 prefix
        if (cfg.phone && inputEl) {
            var wrap = document.createElement('div');
            wrap.className = 'gk-co-phone-wrap';
            var cc = document.createElement('span');
            cc.className = 'gk-co-cc';
            cc.textContent = '+91';
            wrap.appendChild(cc);
            row.appendChild(wrap);
            wrap.appendChild(inputEl);
            inputEl.placeholder = 'Enter 10 digit number';
        } else if (inputEl && !inputEl.placeholder) {
            inputEl.placeholder = cfg.title;
        }

        section.appendChild(row);

        // "I don't know my gotra" extra option
        if (cfg.extra === 'gotra-unknown' && inputEl) {
            var checkRow = document.createElement('label');
            checkRow.className = 'gk-co-checkbox-row';
            checkRow.innerHTML =
                '<input type="checkbox" class="gk-co-gotra-unknown"> ' +
                '<span>I don\'t know my gotra (will use "Kashyap")</span>';
            section.appendChild(checkRow);
            checkRow.querySelector('input').addEventListener('change', function(e) {
                if (e.target.checked) {
                    inputEl.value = 'Kashyap';
                    inputEl.setAttribute('readonly', 'readonly');
                    inputEl.style.opacity = '0.6';
                } else {
                    inputEl.value = '';
                    inputEl.removeAttribute('readonly');
                    inputEl.style.opacity = '';
                }
            });
        }

        shell.appendChild(section);
    }

    /* ─────────────────────────────────────────────────────────
     * Prasad Box toggle card
     * ───────────────────────────────────────────────────────── */
    function buildPrasadCard(toggleEl, shell) {
        var section = document.createElement('div');
        section.className = 'gk-co-section gk-co-toggle-section';

        section.innerHTML =
            '<div class="gk-co-toggle-info">' +
                '<div class="gk-co-section-title">' +
                    '<span class="gk-co-icon">' + ICONS.gift + '</span>' +
                    'Add Ashirbad Box (Prasad)' +
                '</div>' +
                '<div class="gk-co-section-help">Receive blessed prasad — Ganga Jal, Roli, Kumkum, Chawal & Kalava — at your doorstep.</div>' +
            '</div>' +
            '<div class="gk-co-toggle"></div>';

        var toggleSlot = section.querySelector('.gk-co-toggle');
        toggleSlot.appendChild(toggleEl);
        shell.appendChild(section);
    }

    /* ─────────────────────────────────────────────────────────
     * Auto-pick payment method, auto-check T&C
     * ───────────────────────────────────────────────────────── */
    function autoHandlePaymentAndTerms(form) {
        // Auto-select first available payment method
        function selectFirstPayment() {
            var radios = form.querySelectorAll('input[name="payment_method"]');
            var anyChecked = Array.prototype.some.call(radios, function(r) { return r.checked; });
            if (!anyChecked && radios[0]) {
                radios[0].checked = true;
                if (window.jQuery) window.jQuery(form).trigger('payment_method_selected');
            }
        }
        selectFirstPayment();

        // Auto-check T&C on submit
        form.addEventListener('submit', function() {
            var tc = form.querySelector('input[name="terms"]');
            if (tc && !tc.checked) tc.checked = true;
            selectFirstPayment();
        }, true); // capture so we run before WC's handler
    }

    /* ─────────────────────────────────────────────────────────
     * Sticky CTA at the bottom
     * ───────────────────────────────────────────────────────── */
    function buildStickyCta(form, shell) {
        var sticky = document.createElement('div');
        sticky.className = 'gk-co-sticky';
        sticky.innerHTML =
            '<div class="gk-co-sticky-inner">' +
                '<button type="button" class="gk-co-cta">' +
                    '<span>Proceed to Payment</span>' +
                    '<span class="gk-co-cta-price" data-gk-cta-price>—</span>' +
                '</button>' +
            '</div>';

        document.body.appendChild(sticky);

        var ctaBtn = sticky.querySelector('.gk-co-cta');
        ctaBtn.addEventListener('click', function() {
            // Auto-check T&C and select payment
            var tc = form.querySelector('input[name="terms"]');
            if (tc && !tc.checked) tc.checked = true;
            var radios = form.querySelectorAll('input[name="payment_method"]');
            var anyChecked = Array.prototype.some.call(radios, function(r) { return r.checked; });
            if (!anyChecked && radios[0]) radios[0].checked = true;

            // Click WC's hidden Place Order button
            var placeOrder = form.querySelector('#place_order');
            if (placeOrder) {
                ctaBtn.disabled = true;
                ctaBtn.querySelector('span').textContent = 'Processing…';
                placeOrder.click();
                // Re-enable after a delay in case of validation error
                setTimeout(function() {
                    ctaBtn.disabled = false;
                    ctaBtn.querySelector('span').textContent = 'Proceed to Payment';
                }, 6000);
            }
        });
    }

    /* ─────────────────────────────────────────────────────────
     * Quantity control inside the product chip.
     * Calls the user's existing `gk_update_qty` AJAX endpoint
     * (defined in their Code Snippet) to update cart quantity.
     * ───────────────────────────────────────────────────────── */
    function buildQtyControl(chip, index, qty) {
        if (!chip || chip.querySelector('.gk-co-qty')) return;

        var qtyEl = document.createElement('div');
        qtyEl.className = 'gk-co-qty';
        qtyEl.setAttribute('data-gk-qty-index', index);
        // Minus-only control. When qty === 1, pressing minus removes the item
        // (qty=0 is sent to gk_update_qty which removes the cart item).
        qtyEl.innerHTML =
            '<button type="button" class="gk-co-qty-btn gk-co-qty-minus" data-act="dec" aria-label="Decrease quantity">−</button>' +
            '<span class="gk-co-qty-num" data-gk-qty>' + qty + '</span>';

        var info = chip.querySelector('.gk-co-product-info');
        if (info) info.appendChild(qtyEl); else chip.appendChild(qtyEl);

        qtyEl.addEventListener('click', function(e) {
            var btn = e.target.closest('.gk-co-qty-btn');
            if (!btn) return;
            e.preventDefault();
            e.stopPropagation();
            if (qtyEl.classList.contains('is-loading')) return;

            var numEl = qtyEl.querySelector('[data-gk-qty]');
            var current = parseInt(numEl.textContent, 10) || 1;
            var next = current - 1; // minus-only
            if (next < 0) next = 0;
            if (next === current) return;

            // If qty drops to 0, mark the chip as removing for visual feedback.
            if (next === 0) {
                chip.classList.add('is-removing');
            }

            numEl.textContent = next;
            var idx = parseInt(qtyEl.getAttribute('data-gk-qty-index'), 10) || 0;
            updateCartQty(idx, next, qtyEl);
        });
    }

    /* Call the user's gk_update_qty AJAX (from their Code Snippet) */
    function updateCartQty(index, qty, qtyEl) {
        if (!window.jQuery || !window.wc_checkout_params) return;
        if (qtyEl) qtyEl.classList.add('is-loading');
        window.jQuery.ajax({
            type: 'POST',
            url:  window.wc_checkout_params.ajax_url,
            data: { action: 'gk_update_qty', index: index, quantity: qty },
            complete: function() {
                if (qtyEl) qtyEl.classList.remove('is-loading');
                window.jQuery('body').trigger('update_checkout');
            }
        });
    }

    /* ─────────────────────────────────────────────────────────
     * Sync price into product chip + sticky CTA
     * ───────────────────────────────────────────────────────── */
    function updatePrice() {
        // Per-chip price sync from each cart item's product-total
        var items = getReviewItems();
        items.forEach(function(row, index) {
            var priceEl = row.querySelector('.product-total .amount, .amount');
            var chipPrice = document.querySelector('[data-gk-chip-price="' + index + '"]');
            if (chipPrice && priceEl) chipPrice.innerHTML = priceEl.innerHTML;
        });

        // Sticky CTA shows the order total
        var totalEl = document.querySelector('.order-total .amount, tr.order-total .woocommerce-Price-amount');
        var ctaPrice = document.querySelector('[data-gk-cta-price]');
        if (totalEl && ctaPrice) ctaPrice.textContent = totalEl.textContent.trim();
    }

    /* ═══════════════════════════════════════════════════════════
     * INIT — run on DOM ready and on every WC AJAX refresh
     * ═══════════════════════════════════════════════════════════ */
    function init() {
        buildSkin();
        // Belt & suspenders for slow/late renders
        [200, 600, 1500].forEach(function(d) {
            setTimeout(buildSkin, d);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // WC fires this on AJAX checkout updates (qty change, coupon, prasad toggle, etc.)
    if (window.jQuery) {
        window.jQuery(document.body).on('updated_checkout', function() {
            renderChips();
            updatePrice();
            // Re-position prasad in case it was re-rendered outside our shell
            var form = document.querySelector('form.checkout, form.woocommerce-checkout');
            if (form) repositionPrasad(form);
        });
    }
})();
