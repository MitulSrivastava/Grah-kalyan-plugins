/**
 * Pooja Countdown — vanilla JS timer (no jQuery).
 * Reads the date string from #countdown-date (set by wp_footer inline script)
 * and updates the #days / #hours / #minutes / #seconds spans every second.
 *
 * Handles two ACF return formats:
 *   • Y-m-d H:i:s  e.g.  "2025-12-31 18:00:00"
 *   • d/m/Y g:i a  e.g.  "31/12/2025 6:00 pm"
 * Also accepts a raw Unix timestamp (numeric string).
 */
(function () {
    'use strict';

    /**
     * Parse a date string from ACF into a JS Date object.
     * Tries multiple formats so the timer works regardless of ACF return_format.
     *
     * @param  {string} str
     * @return {Date|null}
     */
    function parseDate(str) {
        if (!str) return null;
        str = str.trim();

        // Raw Unix timestamp (numeric string or number)
        if (/^\d{9,11}$/.test(str)) {
            return new Date(parseInt(str, 10) * 1000);
        }

        // Y-m-d H:i:s  →  "2025-12-31 18:00:00"
        if (/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/.test(str)) {
            return new Date(str.replace(' ', 'T'));
        }

        // d/m/Y g:i a  →  "31/12/2025 6:00 pm"
        var dmyMatch = str.match(
            /^(\d{2})\/(\d{2})\/(\d{4})\s+(\d{1,2}):(\d{2})\s*(am|pm)$/i
        );
        if (dmyMatch) {
            var d  = parseInt(dmyMatch[1], 10);
            var mo = parseInt(dmyMatch[2], 10) - 1;
            var y  = parseInt(dmyMatch[3], 10);
            var h  = parseInt(dmyMatch[4], 10);
            var mi = parseInt(dmyMatch[5], 10);
            var ap = dmyMatch[6].toLowerCase();
            if (ap === 'pm' && h !== 12) h += 12;
            if (ap === 'am' && h === 12) h = 0;
            return new Date(y, mo, d, h, mi, 0);
        }

        // ISO 8601 / any other format the browser can handle natively
        var native = new Date(str);
        return isNaN(native.getTime()) ? null : native;
    }

    /**
     * Zero-pad a number to at least 2 digits.
     * @param  {number} n
     * @return {string}
     */
    function pad(n) {
        return n < 10 ? '0' + n : String(n);
    }

    /**
     * Main countdown logic.
     */
    function startCountdown() {
        var dateEl    = document.getElementById('countdown-date');
        var daysEl    = document.getElementById('days');
        var hoursEl   = document.getElementById('hours');
        var minutesEl = document.getElementById('minutes');
        var secondsEl = document.getElementById('seconds');

        // All four display elements must be present
        if (!daysEl || !hoursEl || !minutesEl || !secondsEl) {
            return;
        }

        // Get the date string: prefer data-countdown attribute, fallback to textContent
        var raw = '';
        if (dateEl) {
            raw = dateEl.getAttribute('data-countdown') || dateEl.textContent || '';
        }

        var target = parseDate(raw.trim());

        if (!raw.trim()) {
            console.warn('[Pooja Countdown] #countdown-date is empty. Make sure the ACF "Countdown Date & Time" field is filled in for this product/post.');
            return;
        }

        if (!target || isNaN(target.getTime())) {
            console.warn('[Pooja Countdown] Could not parse date string:', JSON.stringify(raw));
            return;
        }

        console.info('[Pooja Countdown] Counting down to:', target.toString());

        function tick() {
            var now  = Date.now();
            var diff = target.getTime() - now;

            if (diff <= 0) {
                daysEl.textContent    = '00';
                hoursEl.textContent   = '00';
                minutesEl.textContent = '00';
                secondsEl.textContent = '00';
                return; // Timer finished — stop ticking
            }

            var totalSeconds = Math.floor(diff / 1000);
            var days         = Math.floor(totalSeconds / 86400);
            var hours        = Math.floor((totalSeconds % 86400) / 3600);
            var minutes      = Math.floor((totalSeconds % 3600) / 60);
            var seconds      = totalSeconds % 60;

            daysEl.textContent    = pad(days);
            hoursEl.textContent   = pad(hours);
            minutesEl.textContent = pad(minutes);
            secondsEl.textContent = pad(seconds);

            setTimeout(tick, 1000);
        }

        tick();
    }

    // Boot after DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startCountdown);
    } else {
        startCountdown();
    }
})();
