/**
 * ProgK Kit — Shared JavaScript Utilities
 * Handles hero slider re-init for Elementor editor context.
 */
(function () {
	'use strict';

	/**
	 * Initialize all ProgK Hero sliders on the page.
	 * Called on DOMContentLoaded and on Elementor frontend init.
	 */
	function initAllHeroSliders() {
		document.querySelectorAll('.progk-hero-section[data-initialized="0"]').forEach(function (section) {
			initHeroSlider(section);
		});
	}

	function initHeroSlider(section) {
		const id          = section.id;
		const slidesData  = JSON.parse(section.dataset.slides || '[]');
		if (!slidesData.length) return;

		const bgLayer     = section.querySelector('.progk-hero-bg');
		const textContent = section.querySelector('.progk-hero-text');
		const titleEl     = section.querySelector('.progk-hero-title');
		const subEl       = section.querySelector('.progk-hero-sub');
		const btnEl       = section.querySelector('.progk-hero-btn');
		const track       = section.querySelector('.progk-hero-track');
		const pagination  = section.querySelector('.progk-hero-pagination');
		const nextBtn     = section.querySelector('.progk-hero-next');
		const prevBtn     = section.querySelector('.progk-hero-prev');

		if (!track) return;

		let current  = 0;
		let isAnim   = false;
		let autoPlay = null;
		const DELAY  = 5000;

		function updateBg(data) {
			if (bgLayer && data.bgImg) {
				bgLayer.style.backgroundImage = "url('" + data.bgImg + "')";
			}
		}

		function updateText(data) {
			if (titleEl) titleEl.innerHTML = data.title || '';
			if (subEl)   subEl.textContent = data.sub   || '';
			if (btnEl)   btnEl.href        = data.link  || '#';
		}

		function updatePagination() {
			if (pagination) {
				const total = slidesData.length;
				pagination.textContent = pad(current + 1) + ' / ' + pad(total);
			}
		}

		function pad(n) {
			return n < 10 ? '0' + n : '' + n;
		}

		function slideNext() {
			if (isAnim) return;
			isAnim = true;
			const cards = track.querySelectorAll('.progk-hero-card');
			if (cards.length < 2) { isAnim = false; return; }

			const first   = cards[0];
			const nextIdx = parseInt(cards[1].dataset.idx, 10);
			const data    = slidesData[nextIdx];
			const w       = first.getBoundingClientRect().width;
			const gap     = parseInt(getComputedStyle(track).gap) || 25;

			track.style.transition = 'transform 0.8s cubic-bezier(0.23,1,0.32,1)';
			track.style.transform  = 'translateX(-' + (w + gap) + 'px)';
			textOut();

			setTimeout(function () {
				current = nextIdx;
				updateBg(data);
				updateText(data);
				updatePagination();
				track.style.transition = 'none';
				track.style.transform  = 'translateX(0)';
				track.appendChild(first);
				textIn();
				setTimeout(function () { isAnim = false; }, 100);
			}, 800);
		}

		function slidePrev() {
			if (isAnim) return;
			isAnim = true;
			const cards   = track.querySelectorAll('.progk-hero-card');
			if (cards.length < 2) { isAnim = false; return; }
			const last    = cards[cards.length - 1];
			const nextIdx = parseInt(last.dataset.idx, 10);
			const data    = slidesData[nextIdx];

			track.style.transition = 'none';
			track.insertBefore(last, cards[0]);
			const w   = last.getBoundingClientRect().width;
			const gap = parseInt(getComputedStyle(track).gap) || 25;
			track.style.transform = 'translateX(-' + (w + gap) + 'px)';
			textOut();
			void track.offsetWidth;

			track.style.transition = 'transform 0.8s cubic-bezier(0.23,1,0.32,1)';
			track.style.transform  = 'translateX(0)';

			setTimeout(function () {
				current = nextIdx;
				updateBg(data);
				updateText(data);
				updatePagination();
				textIn();
				setTimeout(function () { isAnim = false; }, 100);
			}, 800);
		}

		function textOut() {
			if (textContent) { textContent.classList.remove('progk-slide-in'); textContent.classList.add('progk-slide-out'); }
		}
		function textIn() {
			if (textContent) { textContent.classList.remove('progk-slide-out'); textContent.classList.add('progk-slide-in'); }
		}

		function startAuto()  { if (!autoPlay) autoPlay = setInterval(slideNext, DELAY); }
		function stopAuto()   { clearInterval(autoPlay); autoPlay = null; }
		function resetAuto()  { stopAuto(); startAuto(); }

		// Init
		updateBg(slidesData[0]);
		updateText(slidesData[0]);
		updatePagination();
		textIn();
		startAuto();

		if (nextBtn) nextBtn.addEventListener('click', function () { slideNext(); resetAuto(); });
		if (prevBtn) prevBtn.addEventListener('click', function () { slidePrev(); resetAuto(); });
		section.addEventListener('mouseenter', stopAuto);
		section.addEventListener('mouseleave', startAuto);

		section.dataset.initialized = '1';
	}

	// ----- Testimonials slider -----
	function initAllTestiSliders() {
		document.querySelectorAll('.progk-testi-section[data-initialized="0"]').forEach(function (section) {
			initTestiSlider(section);
		});
	}

	function initTestiSlider(section) {
		const track    = section.querySelector('.progk-testi-track');
		const prevBtn  = section.querySelector('.progk-testi-prev');
		const nextBtn  = section.querySelector('.progk-testi-next');
		if (!track) return;

		const cards = track.querySelectorAll('.progk-testi-card');
		const total = cards.length;
		let cur = 0;

		function go(dir) {
			cur = (cur + dir + total) % total;
			track.style.transform = 'translateX(-' + (cur * (100 / total)) + '%)';
		}

		if (prevBtn) prevBtn.addEventListener('click', function () { go(-1); });
		if (nextBtn) nextBtn.addEventListener('click', function () { go(1); });
		section.dataset.initialized = '1';
	}

	// Run on page load
	document.addEventListener('DOMContentLoaded', function () {
		initAllHeroSliders();
		initAllTestiSliders();
	});

	// Re-run in Elementor editor
	if (window.elementorFrontend) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/progk-hero/default', function () {
			document.querySelectorAll('.progk-hero-section').forEach(function (s) {
				s.dataset.initialized = '0';
			});
			initAllHeroSliders();
		});
		window.elementorFrontend.hooks.addAction('frontend/element_ready/progk-testimonials/default', function () {
			document.querySelectorAll('.progk-testi-section').forEach(function (s) {
				s.dataset.initialized = '0';
			});
			initAllTestiSliders();
		});
	}
})();
