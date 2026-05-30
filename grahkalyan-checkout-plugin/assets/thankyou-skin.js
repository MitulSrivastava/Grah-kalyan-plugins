/**
 * Grah Kalyan — Thank-you Skin JS
 * Defensive cleanup: removes leftover headings/notices that themes inject
 * above our hero, and re-applies on late renders.
 */
(function() {
    'use strict';

    function cleanup() {
        if (!document.body.classList.contains('gk-ty-skin-active')) return;

        // Hide any leftover "Order received" headings or notices that Astra/WC
        // may render outside our hero.
        var noiseSelectors = [
            '.entry-title',
            '.page-title',
            '.ast-archive-description',
            '.woocommerce-breadcrumb',
            '.woocommerce-thankyou-order-received',
            '.woocommerce > .woocommerce-notice',
            '.woocommerce-order > p:first-child'
        ];
        document.querySelectorAll(noiseSelectors.join(',')).forEach(function(el) {
            // Don't accidentally hide something inside our shell
            if (el.closest('.gk-ty-shell')) return;
            el.style.setProperty('display', 'none', 'important');
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', cleanup);
    } else {
        cleanup();
    }
    [200, 600, 1500].forEach(function(d) { setTimeout(cleanup, d); });
})();
