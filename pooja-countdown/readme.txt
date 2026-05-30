=== Pooja Countdown ===
Contributors:      grahkalyan
Tags:              countdown, timer, pooja, acf, elementor
Requires at least: 5.8
Tested up to:      6.5
Requires PHP:      7.4
Stable tag:        1.0.0
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Per-post countdown timer for Pooja bookings. Registers an ACF date field and renders a live countdown via static Elementor HTML widgets.

== Description ==

Pooja Countdown provides a per-post countdown timer for WooCommerce / Elementor-based Pooja booking websites.

**What it does:**
* Registers an ACF field group "Puja Content" with a Date Time Picker field (`countdown_datetime`) on all posts of type `pooja` (falls back to `post` if the CPT doesn't exist).
* Injects the stored ACF date into a hidden `#countdown-date` div via `wp_footer`, so Elementor HTML widgets only need plain static HTML.
* Runs a vanilla JS live countdown updating every second.
* Enqueues scoped CSS with an amber/orange color scheme.

**Requirements:**
* Advanced Custom Fields (free or Pro) must be installed and active.
* Elementor (any version) — or any page builder / custom template.

== Installation ==

1. Upload the `pooja-countdown` folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Make sure **Advanced Custom Fields** (free or Pro) is also active.
4. Edit any `pooja` post (or `post` if the CPT doesn't exist) — you will see a **Puja Content** meta box with a **Countdown Date & Time** picker.
5. In your Elementor page for that post, add an **HTML widget** and paste the following markup:

```html
<div class="pooja-timer-wrapper">
    <p class="pooja-timer-heading">Starts in</p>
    <div id="countdown-date" style="display:none;"></div>
    <div class="pooja-timer">
        <div class="timer-box"><span id="days">00</span><p>Days</p></div>
        <div class="timer-box"><span id="hours">00</span><p>Hours</p></div>
        <div class="timer-box"><span id="minutes">00</span><p>Mins</p></div>
        <div class="timer-box"><span id="seconds">00</span><p>Secs</p></div>
    </div>
</div>
```

6. Save/publish the page. The countdown will start automatically.

== Frequently Asked Questions ==

= Does this work with ACF Free? =
Yes. Both ACF Free and ACF Pro are supported.

= What post types does the field appear on? =
The plugin looks for a custom post type named `pooja`. If that type is not registered, it attaches to the built-in `post` type instead.

= The timer shows 00:00:00:00 — what's wrong? =
Check that the ACF **Countdown Date & Time** field is filled in for the current post and that the date is in the future.

= Can I use this without Elementor? =
Yes. Add the HTML markup to any custom template or theme template file. The plugin injects the date value regardless of page builder.

== Changelog ==

= 1.0.0 =
* Initial release.
