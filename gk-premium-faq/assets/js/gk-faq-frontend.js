/* Global toggle function — called via onclick on the button */
function gkFaqToggle(btn) {
    var row = btn.closest('.gk-faq-row');
    if (!row) return;

    var allRows = document.querySelectorAll('.gk-faq-row');
    var wasOpen = row.classList.contains('is-open');

    // Close all
    allRows.forEach(function(r) {
        r.classList.remove('is-open');
        var b = r.querySelector('.gk-faq-q');
        if (b) b.setAttribute('aria-expanded', 'false');
    });

    // Toggle current
    if (!wasOpen) {
        row.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
    }
}

/* Also bind on DOMContentLoaded as backup */
document.addEventListener('DOMContentLoaded', function() {
    var rows = document.querySelectorAll('.gk-faq-row');
    rows.forEach(function(row) {
        var btn = row.querySelector('.gk-faq-q');
        if (!btn) return;
        btn.addEventListener('click', function() {
            gkFaqToggle(btn);
        });
    });
});
