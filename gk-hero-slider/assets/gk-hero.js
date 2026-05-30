/**
 * GK Hero Slider — Vanilla JS (no jQuery, no dependencies)
 *
 * Bootstrap strategy:
 *  1. On a normal WP frontend page:    DOMContentLoaded fires → bootAll()
 *  2. Inside Elementor editor:         elementor/frontend/init fires →
 *     widget-ready hook → initWidget() for just that widget's scope.
 *
 * Each widget is scoped to its unique wrapper element, so multiple
 * hero sliders on the same page all work independently.
 */

(function () {
    'use strict';

    /* ── Core init: receive the wrapper <div> and boot the slider ──────── */
    function initWidget(wrapper) {

        /* Safety guard — never init twice on the same element */
        if (wrapper.dataset.gkhsReady === '1') return;
        wrapper.dataset.gkhsReady = '1';

        /* ── Parse JSON slides from PHP ─────────────────────────────── */
        var raw = wrapper.getAttribute('data-slides');
        if (!raw) { console.warn('GK Hero Slider: no data-slides attribute found.'); return; }

        var slides;
        try { slides = JSON.parse(raw); }
        catch (e) { console.error('GK Hero Slider: invalid JSON in data-slides.', e); return; }

        if (!slides || slides.length === 0) { console.warn('GK Hero Slider: empty slides array.'); return; }

        var autoplay = wrapper.getAttribute('data-autoplay') === 'true';
        var delay    = parseInt(wrapper.getAttribute('data-delay') || '5000', 10);

        /* ── DOM refs (all scoped to this widget wrapper) ────────────── */
        var bgLayer    = wrapper.querySelector('.gkhs-bg-layer');
        var textWrap   = wrapper.querySelector('.gkhs-text-content');
        var titleEl    = wrapper.querySelector('.gkhs-title');
        var subEl      = wrapper.querySelector('.gkhs-subtitle');
        var btnEl      = wrapper.querySelector('.gkhs-btn');
        var sliderCont = wrapper.querySelector('.gkhs-slider-container');
        var track      = wrapper.querySelector('.gkhs-cards-track');
        var pagination = wrapper.querySelector('.gkhs-pagination');
        var prevBtn    = wrapper.querySelector('.gkhs-prev');
        var nextBtn    = wrapper.querySelector('.gkhs-next');

        if (!track) { console.warn('GK Hero Slider: .gkhs-cards-track not found.'); return; }

        /* ── State ───────────────────────────────────────────────────── */
        var current     = 0;
        var isAnimating = false;
        var autoTimer   = null;

        /* ── Build Cards ──────────────────────────────────────────── */
        function buildCard(item, index) {
            var card = document.createElement('div');
            card.className = 'gkhs-card';
            card.setAttribute('data-idx', index);

            var imgDiv = document.createElement('div');
            imgDiv.className = 'gkhs-card-img';
            if (item.cardImg) {
                imgDiv.style.backgroundImage = "url('" + item.cardImg + "')";
            }

            var infoDiv = document.createElement('div');
            infoDiv.className = 'gkhs-card-info';
            infoDiv.innerHTML = '<i class="' + item.icon + '"></i> ' + item.label;

            card.appendChild(imgDiv);
            card.appendChild(infoDiv);
            track.appendChild(card);
            if (mobileObserver) mobileObserver.observe(card);
        }

        /* ── Swipe Dots (mobile only) ────────────────────────────── */
        var dotStrip = null;

        function buildSwipeDots() {
            dotStrip = document.createElement('div');
            dotStrip.className = 'gkhs-swipe-hint';
            slides.forEach(function (_, i) {
                var dot = document.createElement('span');
                dot.className = 'gkhs-swipe-dot' + (i === 0 ? ' active' : '');
                dotStrip.appendChild(dot);
            });
            /* Insert right after the slider container */
            if (sliderCont && sliderCont.parentNode) {
                sliderCont.parentNode.insertBefore(dotStrip, sliderCont.nextSibling);
            }
        }

        function updateSwipeDots() {
            if (!dotStrip) return;
            var dots = dotStrip.querySelectorAll('.gkhs-swipe-dot');
            dots.forEach(function (dot, i) {
                dot.classList.toggle('active', i === current);
            });
        }

        /* ── Intersection Observer for Mobile Scroll ─────────────────── */
        var mobileObserver = null;
        if (window.IntersectionObserver) {
            mobileObserver = new IntersectionObserver(function(entries) {
                if (window.innerWidth > 992) return; /* Only active on mobile */
                entries.forEach(function(entry) {
                    /* If card is mostly in the center */
                    if (entry.isIntersecting && entry.intersectionRatio >= 0.5) {
                        var card = entry.target;
                        var idx = parseInt(card.getAttribute('data-idx'), 10);
                        if (idx !== current) {
                            var activeData = slides[idx];
                            current = idx;
                            
                            if (textWrap) {
                                textWrap.classList.remove('gkhs-slide-in');
                                textWrap.classList.add('gkhs-slide-out');
                            }
                            
                            setTimeout(function() {
                                updateBg(activeData);
                                updateText(activeData);
                                updatePagination();
                                updateSwipeDots();
                                if (textWrap) {
                                    textWrap.classList.remove('gkhs-slide-out');
                                    textWrap.classList.add('gkhs-slide-in');
                                }
                            }, 300);
                        }
                    }
                });
            }, {
                root: sliderCont,
                threshold: 0.5
            });
        }

        /* ── Mobile peek centering ───────────────────────────────────── */
        /* Padding is now handled entirely by CSS using native scroll snap */
        function applyMobileCenter() {
            if (window.innerWidth > 992) {
                track.style.paddingLeft = '';
                track.style.paddingRight = '';
            }
        }

        /* ── Update pagination counter ─────────────────────────────── */
        function updatePagination() {
            if (!pagination) return;
            var cur = String(current + 1).padStart(2, '0');
            var tot = String(slides.length).padStart(2, '0');
            pagination.textContent = cur + ' / ' + tot;
        }

        /* ── Update left text panel to match active slide ────────────── */
        function updateText(data) {
            if (titleEl) titleEl.innerHTML = data.title;
            if (subEl)   subEl.textContent  = data.sub;
            if (btnEl) {
                btnEl.textContent = data.btnText || 'BOOK POOJA';
                btnEl.href = data.link || '#';
            }
        }

        /* ── Update background image ─────────────────────────────────── */
        function updateBg(data) {
            if (bgLayer && data.bgImg) {
                bgLayer.style.backgroundImage = "url('" + data.bgImg + "')";
            }
        }

        /* ── Slide to NEXT ───────────────────────────────────────────── */
        function slideNext() {
            if (window.innerWidth <= 992) return; /* Native scroll on mobile */
            if (isAnimating) return;
            isAnimating = true;

            var cards = track.querySelectorAll('.gkhs-card');
            if (cards.length < 2) { isAnimating = false; return; }

            var firstCard  = cards[0];
            var activeData = slides[parseInt(cards[1].getAttribute('data-idx'), 10)];

            var cardW = firstCard.getBoundingClientRect().width;
            var gap   = parseInt(window.getComputedStyle(track).gap, 10) || 25;

            track.style.transition = 'transform 0.8s cubic-bezier(0.23, 1, 0.32, 1)';
            track.style.transform  = 'translateX(-' + (cardW + gap) + 'px)';

            /* Fade out left text */
            if (textWrap) {
                textWrap.classList.remove('gkhs-slide-in');
                textWrap.classList.add('gkhs-slide-out');
            }

            setTimeout(function () {
                current = parseInt(cards[1].getAttribute('data-idx'), 10);

                track.style.transition = 'none';
                track.style.transform  = 'translateX(0)';
                track.appendChild(firstCard);

                /* Re-apply mobile centering after DOM change */
                applyMobileCenter();

                updateBg(activeData);
                updateText(activeData);
                updatePagination();
                updateSwipeDots();

                if (textWrap) {
                    textWrap.classList.remove('gkhs-slide-out');
                    textWrap.classList.add('gkhs-slide-in');
                }

                setTimeout(function () { isAnimating = false; }, 100);
            }, 800);
        }

        /* ── Slide to PREV ───────────────────────────────────────────── */
        function slidePrev() {
            if (window.innerWidth <= 992) return; /* Native scroll on mobile */
            if (isAnimating) return;
            isAnimating = true;

            var cards = track.querySelectorAll('.gkhs-card');
            if (cards.length < 2) { isAnimating = false; return; }

            var lastCard   = cards[cards.length - 1];
            var activeData = slides[parseInt(lastCard.getAttribute('data-idx'), 10)];

            /* Move last card to front, start off screen to the left */
            track.style.transition = 'none';
            track.insertBefore(lastCard, cards[0]);

            var cardW = lastCard.getBoundingClientRect().width;
            var gap   = parseInt(window.getComputedStyle(track).gap, 10) || 25;
            track.style.transform = 'translateX(-' + (cardW + gap) + 'px)';

            /* Fade out left text */
            if (textWrap) {
                textWrap.classList.remove('gkhs-slide-in');
                textWrap.classList.add('gkhs-slide-out');
            }

            /* Force reflow so browser registers starting position */
            void track.offsetWidth;

            track.style.transition = 'transform 0.8s cubic-bezier(0.23, 1, 0.32, 1)';
            track.style.transform  = 'translateX(0)';

            setTimeout(function () {
                current = parseInt(lastCard.getAttribute('data-idx'), 10);

                /* Re-apply mobile centering after DOM change */
                applyMobileCenter();

                updateBg(activeData);
                updateText(activeData);
                updatePagination();
                updateSwipeDots();

                if (textWrap) {
                    textWrap.classList.remove('gkhs-slide-out');
                    textWrap.classList.add('gkhs-slide-in');
                }

                setTimeout(function () { isAnimating = false; }, 100);
            }, 800);
        }

        /* ── Auto-play ───────────────────────────────────────────────── */
        var resumeTimeout = null;

        function startAutoPlay() {
            if (!autoplay || autoTimer) return;
            if (window.innerWidth <= 992) return; /* Disable JS autoplay on mobile */
            autoTimer = setInterval(slideNext, delay);
        }

        function stopAutoPlay() {
            if (autoTimer) { clearInterval(autoTimer); autoTimer = null; }
        }

        function resetAutoPlay() { stopAutoPlay(); startAutoPlay(); }

        /* ── Card click → navigate ───────────────────────────────────── */
        track.addEventListener('click', function (e) {
            var card = e.target.closest('.gkhs-card');
            if (!card) return;
            var idx = parseInt(card.getAttribute('data-idx'), 10);
            if (slides[idx] && slides[idx].link && slides[idx].link !== '#') {
                window.location.href = slides[idx].link;
            }
        });

        /* ── Wire buttons ────────────────────────────────────────────── */
        if (nextBtn) nextBtn.addEventListener('click', function () { slideNext(); resetAutoPlay(); });
        if (prevBtn) prevBtn.addEventListener('click', function () { slidePrev(); resetAutoPlay(); });

        /* ── Pause on hover ──────────────────────────────────────────── */
        wrapper.addEventListener('mouseenter', stopAutoPlay);
        wrapper.addEventListener('mouseleave', startAutoPlay);

        /* ── Build all cards & boot ───────────────────────────────── */
        slides.forEach(function (item, i) { buildCard(item, i); });
        buildSwipeDots();

        if (bgLayer && slides[0].bgImg) {
            bgLayer.style.backgroundImage = "url('" + slides[0].bgImg + "')";
        }

        updatePagination();
        updateSwipeDots();
        if (textWrap) textWrap.classList.add('gkhs-slide-in');

        /* Apply mobile peek centering — slight delay so card dimensions are ready */
        setTimeout(applyMobileCenter, 60);
        window.addEventListener('resize', applyMobileCenter);

        startAutoPlay();

        /* ── Touch / swipe support (mobile) ──────────────────────── */
        var touchStartX  = 0;
        var touchStartY  = 0;
        var touchMoved   = false;
        var SWIPE_THRESHOLD = 50; /* minimum px to count as a swipe */

        if (sliderCont) {
            sliderCont.addEventListener('touchstart', function (e) {
                if (window.innerWidth <= 992) return; /* Let native scroll handle it */
                var t = e.touches[0];
                touchStartX = t.clientX;
                touchStartY = t.clientY;
                touchMoved  = false;
                stopAutoPlay();
            }, { passive: true });

            sliderCont.addEventListener('touchmove', function (e) {
                /* Only mark as moved once we see a horizontal drag > 10px
                   so vertical scrolling still works normally */
                var dx = e.touches[0].clientX - touchStartX;
                var dy = e.touches[0].clientY - touchStartY;
                if (!touchMoved && Math.abs(dx) > 10 && Math.abs(dx) > Math.abs(dy)) {
                    touchMoved = true;
                }
            }, { passive: true });

            sliderCont.addEventListener('touchend', function (e) {
                if (!touchMoved) { startAutoPlay(); return; }
                var dx = e.changedTouches[0].clientX - touchStartX;
                if (Math.abs(dx) >= SWIPE_THRESHOLD) {
                    if (dx < 0) {
                        slideNext(); /* swipe left → next */
                    } else {
                        slidePrev(); /* swipe right → prev */
                    }
                }
                /* restart autoplay after user interaction */
                setTimeout(startAutoPlay, 800);
            }, { passive: true });
        }
    }

    /* ── Boot all widgets on the page (normal frontend load) ──────────── */
    function bootAll() {
        document.querySelectorAll('.gkhs-hero-wrap').forEach(function (w) { initWidget(w); });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootAll);
    } else {
        bootAll();
    }

    /* ── Elementor editor ──────────────────────────────────────────────── */
    window.addEventListener('elementor/frontend/init', function () {
        if (!window.elementorFrontend || !window.elementorFrontend.hooks) return;
        window.elementorFrontend.hooks.addAction(
            'frontend/element_ready/gkhs-hero-slider.default',
            function ($scope) {
                var wrapper = $scope[0].querySelector('.gkhs-hero-wrap');
                if (wrapper) initWidget(wrapper);
            }
        );
    });

})();
