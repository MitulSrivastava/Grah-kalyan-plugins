<?php
/**
 * Plugin Name:       Grah Kalyan — Checkout Page Skin
 * Plugin URI:        https://grahkalyan.com/
 * Description:       Transforms the WooCommerce checkout AND order-received (thank-you) pages into a Vaikuntha-style branded experience matching the Grah Kalyan brand kit. Works with any payment gateway — does NOT replace WC submit logic.
 * Version:           1.6.1
 * Author:            Grah Kalyan
 * Text Domain:       gk-checkout-skin
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'GK_CHECKOUT_SKIN_VERSION', '1.6.1' );
define( 'GK_CHECKOUT_SKIN_URL',     plugin_dir_url( __FILE__ ) );

/**
 * Enqueue assets only on the checkout page (not order-received).
 */
function gk_checkout_skin_enqueue() {
    if ( ! function_exists( 'is_checkout' ) ) return;
    if ( ! is_checkout() || is_wc_endpoint_url( 'order-received' ) ) return;

    wp_enqueue_style(
        'gk-checkout-skin-css',
        GK_CHECKOUT_SKIN_URL . 'assets/checkout-skin.css',
        array(),
        GK_CHECKOUT_SKIN_VERSION
    );

    wp_enqueue_script(
        'gk-checkout-skin-js',
        GK_CHECKOUT_SKIN_URL . 'assets/checkout-skin.js',
        array( 'jquery' ),
        GK_CHECKOUT_SKIN_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'gk_checkout_skin_enqueue', 99 );

/**
 * Enqueue Thank-you (order-received) skin assets.
 */
function gk_thankyou_skin_enqueue() {
    if ( ! function_exists( 'is_wc_endpoint_url' ) ) return;
    if ( ! is_wc_endpoint_url( 'order-received' ) ) return;

    wp_enqueue_style(
        'gk-thankyou-skin-css',
        GK_CHECKOUT_SKIN_URL . 'assets/thankyou-skin.css',
        array(),
        GK_CHECKOUT_SKIN_VERSION
    );

    wp_enqueue_script(
        'gk-thankyou-skin-js',
        GK_CHECKOUT_SKIN_URL . 'assets/thankyou-skin.js',
        array( 'jquery' ),
        GK_CHECKOUT_SKIN_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'gk_thankyou_skin_enqueue', 99 );

/**
 * Add body classes for easy CSS targeting.
 */
function gk_checkout_skin_body_class( $classes ) {
    if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) ) {
        $classes[] = 'gk-co-skin-active';
    }
    if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' ) ) {
        $classes[] = 'gk-ty-skin-active';
    }
    return $classes;
}
add_filter( 'body_class', 'gk_checkout_skin_body_class' );

/**
 * Render the Grah Kalyan branded Thank-you hero + summary above the default
 * WooCommerce thank-you content. We then hide the default markup via CSS.
 */
function gk_thankyou_render_hero( $order_id ) {
    if ( ! $order_id ) return;
    $order = wc_get_order( $order_id );
    if ( ! $order ) return;

    // Try a list of meta keys (with and without leading underscore) and return
    // the first non-empty value, or '' if none match.
    $first_meta = function( $order, $keys ) {
        foreach ( (array) $keys as $key ) {
            $val = $order->get_meta( $key );
            if ( is_string( $val ) && trim( $val ) !== '' ) return trim( $val );
            $val = $order->get_meta( '_' . ltrim( $key, '_' ) );
            if ( is_string( $val ) && trim( $val ) !== '' ) return trim( $val );
        }
        return '';
    };

    // Resolve devotee name — Checkout Field Editor saves `billing_full_name`.
    $name_candidates = array(
        trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ),
        $order->get_billing_first_name(),
        $first_meta( $order, array( 'billing_full_name', 'full_name', 'devotee_name', 'gk_full_name' ) ),
    );
    $name = '';
    foreach ( $name_candidates as $candidate ) {
        $candidate = trim( (string) $candidate );
        if ( $candidate !== '' ) { $name = $candidate; break; }
    }
    if ( $name === '' ) $name = __( 'Devotee', 'gk-checkout-skin' );

    // First name only for the greeting line — feels personal & fits on one line.
    $first_name = preg_split( '/\s+/', $name )[0];
    $first_name = ucfirst( strtolower( $first_name ) );

    $email       = $order->get_billing_email();
    $phone       = $first_meta( $order, array( 'billing_phone' ) ) ?: $order->get_billing_phone();
    $order_num   = $order->get_order_number();
    $date        = wc_format_datetime( $order->get_date_created() );
    $total_html  = $order->get_formatted_order_total();
    // Brand the payment label as "Razorpay" (covers UPI, Cards, NetBanking,
    // Wallets) instead of the verbose default WC string.
    $raw_payment_method = $order->get_payment_method();
    $raw_payment_title  = $order->get_payment_method_title();
    if ( $raw_payment_method && stripos( $raw_payment_method, 'razorpay' ) !== false ) {
        $payment = 'Razorpay';
    } elseif ( stripos( $raw_payment_title, 'upi' ) !== false || stripos( $raw_payment_title, 'card' ) !== false || stripos( $raw_payment_title, 'netbanking' ) !== false ) {
        $payment = 'Razorpay';
    } else {
        $payment = $raw_payment_title;
    }
    $whatsapp    = 'https://wa.me/917500300011';

    // Custom devotee meta — covers both `gotra`/`rashi` and `_billing_gotra` variants.
    $gotra       = $first_meta( $order, array( 'gotra', 'billing_gotra' ) );
    $rashi       = $first_meta( $order, array( 'rashi', 'billing_rashi' ) );
    $sankalp_msg = $first_meta( $order, array( 'special_sankalp_message', 'sankalp_message', 'billing_special_sankalp_message' ) );

    $items = $order->get_items();
    ?>
    <div class="gk-ty-shell">
        <div class="gk-ty-hero">
            <div class="gk-ty-hero-om" aria-hidden="true">ॐ</div>

            <div class="gk-ty-hero-tag">
                <span class="gk-ty-tag-dot"></span>
                Sankalp Confirmed
            </div>

            <h1 class="gk-ty-hero-title">
                <span class="gk-ty-hero-greeting">Radhe Radhe</span>
                <span class="gk-ty-hero-name"><?php echo esc_html( $first_name ); ?> ji 🙏</span>
            </h1>

            <div class="gk-ty-hero-divider" aria-hidden="true">
                <span></span>
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.39 6.95H22l-6.19 4.5 2.36 6.95L12 16.9l-6.17 3.5 2.36-6.95L2 8.95h7.61z"/></svg>
                <span></span>
            </div>

            <p class="gk-ty-hero-sub">Your sacred booking has been received. Pandit Ji will perform your puja with full Vedic vidhi and share photos &amp; videos on WhatsApp.</p>

            <div class="gk-ty-hero-meta">
                <div class="gk-ty-hero-meta-item">
                    <span class="gk-ty-meta-label">Order</span>
                    <span class="gk-ty-meta-value">#<?php echo esc_html( $order_num ); ?></span>
                </div>
                <div class="gk-ty-hero-meta-item">
                    <span class="gk-ty-meta-label">Date</span>
                    <span class="gk-ty-meta-value"><?php echo esc_html( $date ); ?></span>
                </div>
                <div class="gk-ty-hero-meta-item">
                    <span class="gk-ty-meta-label">Total Paid</span>
                    <span class="gk-ty-meta-value gk-ty-meta-total"><?php echo wp_kses_post( $total_html ); ?></span>
                </div>
            </div>
        </div>

        <?php if ( $items ) : ?>
        <div class="gk-ty-card">
            <div class="gk-ty-card-head">
                <h2>Your Pooja Booking<?php echo count( $items ) > 1 ? 's' : ''; ?></h2>
            </div>
            <ul class="gk-ty-pooja-list">
                <?php foreach ( $items as $item ) :
                    $product = $item->get_product();
                    $img = $product ? wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) : '';
                    ?>
                    <li class="gk-ty-pooja-item">
                        <?php if ( $img ) : ?>
                            <div class="gk-ty-pooja-thumb"><img src="<?php echo esc_url( $img ); ?>" alt=""></div>
                        <?php else : ?>
                            <div class="gk-ty-pooja-thumb gk-ty-pooja-thumb--placeholder">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2v4M5 12H1M23 12h-4M12 22v-4M19.07 4.93l-2.83 2.83M7.76 16.24l-2.83 2.83M19.07 19.07l-2.83-2.83M7.76 7.76L4.93 4.93"/><circle cx="12" cy="12" r="4"/></svg>
                            </div>
                        <?php endif; ?>
                        <div class="gk-ty-pooja-body">
                            <div class="gk-ty-pooja-name"><?php echo esc_html( $item->get_name() ); ?></div>
                            <div class="gk-ty-pooja-meta">
                                <span>Qty: <?php echo (int) $item->get_quantity(); ?></span>
                                <span class="gk-ty-pooja-price"><?php echo wp_kses_post( wc_price( $item->get_total() ) ); ?></span>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="gk-ty-grid">
            <div class="gk-ty-card">
                <div class="gk-ty-card-head"><h2>Devotee Details</h2></div>
                <dl class="gk-ty-dl">
                    <dt>Full Name</dt><dd><?php echo esc_html( $name ); ?></dd>
                    <?php if ( $gotra ) : ?><dt>Gotra</dt><dd><?php echo esc_html( $gotra ); ?></dd><?php endif; ?>
                    <?php if ( $rashi ) : ?><dt>Rashi</dt><dd><?php echo esc_html( $rashi ); ?></dd><?php endif; ?>
                    <?php if ( $phone ) : ?><dt>WhatsApp</dt><dd><?php echo esc_html( $phone ); ?></dd><?php endif; ?>
                    <?php if ( $email ) : ?><dt>Email</dt><dd><?php echo esc_html( $email ); ?></dd><?php endif; ?>
                    <dt>Payment</dt><dd><?php echo esc_html( $payment ); ?></dd>
                </dl>
                <?php if ( $sankalp_msg ) : ?>
                    <div class="gk-ty-sankalp">
                        <span class="gk-ty-sankalp-label">Your Sankalp</span>
                        <p>"<?php echo esc_html( $sankalp_msg ); ?>"</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="gk-ty-card gk-ty-card--steps">
                <div class="gk-ty-card-head"><h2>What happens next</h2></div>
                <ol class="gk-ty-steps">
                    <li>
                        <span class="gk-ty-step-num">1</span>
                        <div>
                            <strong>Confirmation on WhatsApp</strong>
                            <p>You'll receive a confirmation message with your puja schedule shortly.</p>
                        </div>
                    </li>
                    <li>
                        <span class="gk-ty-step-num">2</span>
                        <div>
                            <strong>Pandit Ji prepares your sankalp</strong>
                            <p>Your name &amp; gotra will be chanted during the rituals at the temple.</p>
                        </div>
                    </li>
                    <li>
                        <span class="gk-ty-step-num">3</span>
                        <div>
                            <strong>Photos &amp; videos on WhatsApp</strong>
                            <p>Live updates and recordings of your puja delivered straight to your phone.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>

        <div class="gk-ty-cta-row">
            <a class="gk-ty-cta gk-ty-cta--primary" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0 0 12 0C5.37 0 0 5.37 0 12a11.9 11.9 0 0 0 1.64 6L0 24l6.18-1.62A11.94 11.94 0 0 0 12 24c6.63 0 12-5.37 12-12 0-3.2-1.25-6.21-3.48-8.52zM12 21.82c-1.93 0-3.82-.52-5.47-1.5l-.39-.23-3.66.96.98-3.57-.25-.41A9.78 9.78 0 0 1 2.18 12C2.18 6.59 6.59 2.18 12 2.18S21.82 6.59 21.82 12 17.41 21.82 12 21.82zm5.36-7.32c-.29-.15-1.74-.86-2.01-.96-.27-.1-.47-.15-.66.15s-.76.96-.93 1.16c-.17.2-.34.22-.63.07-.29-.15-1.24-.46-2.36-1.46a8.86 8.86 0 0 1-1.63-2.02c-.17-.29-.02-.45.13-.6.13-.13.29-.34.44-.51.15-.17.2-.29.29-.49.1-.2.05-.37-.02-.51-.07-.15-.66-1.6-.91-2.19-.24-.58-.49-.5-.66-.51l-.56-.01a1.07 1.07 0 0 0-.78.37c-.27.29-1.03 1.01-1.03 2.46s1.05 2.86 1.2 3.06c.15.2 2.07 3.16 5.02 4.43.7.3 1.25.48 1.68.62.7.22 1.34.19 1.85.12.56-.08 1.74-.71 1.99-1.4.24-.69.24-1.27.17-1.4-.07-.13-.27-.2-.56-.34z"/></svg>
                Chat with us on WhatsApp
            </a>
            <a class="gk-ty-cta gk-ty-cta--ghost" href="<?php echo esc_url( home_url( '/my-account/orders/' ) ); ?>">
                View My Bookings
            </a>
        </div>
    </div>
    <?php
}
add_action( 'woocommerce_before_thankyou', 'gk_thankyou_render_hero', 5 );

/**
 * Strip checkout fields we don't want devotees to see:
 *  - "Create an account" username / password
 *  - Order notes
 * Applied before WC renders the form so they never appear (including for
 * guests), regardless of the "Allow account creation during checkout" setting.
 */
function gk_checkout_strip_unwanted_fields( $fields ) {
    if ( isset( $fields['account'] ) ) {
        unset( $fields['account'] );
    }
    if ( isset( $fields['order']['order_comments'] ) ) {
        unset( $fields['order']['order_comments'] );
    }
    return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'gk_checkout_strip_unwanted_fields', 99 );

/**
 * Hide the "Create an account?" checkbox and signup section for guests.
 * Forces guest checkout to behave like a clean one-step form.
 */
add_filter( 'woocommerce_enable_signup_and_login_from_checkout', '__return_false', 99 );
add_filter( 'woocommerce_checkout_registration_enabled',           '__return_false', 99 );
add_filter( 'woocommerce_enable_signup_from_checkout_for_subscriptions', '__return_false', 99 );

/**
 * Also hide any leftover "additional information" heading / order_comments
 * wrapper that some WC builds still render after the field is unset.
 */
function gk_checkout_hide_order_comments_css() {
    if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) return;
    echo '<style id="gk-co-extra-hide">'
        . '#order_comments_field, .woocommerce-additional-fields, '
        . '.woocommerce-account-fields, #account_password_field, #account_username_field, '
        . '.create-account { display: none !important; }'
        . '</style>';
}
add_action( 'wp_head', 'gk_checkout_hide_order_comments_css', 100 );

/* ────────────────────────────────────────────────────────────────
 * FORCE LOGIN BEFORE CHECKOUT
 * Guests with items in cart are bounced to My Account with a notice.
 * After login/registration they are returned to the checkout page.
 * ──────────────────────────────────────────────────────────────── */
function gk_force_login_before_checkout() {
    if ( ! function_exists( 'is_checkout' ) || ! function_exists( 'is_wc_endpoint_url' ) ) return;
    if ( ! is_checkout() ) return;
    if ( is_wc_endpoint_url( 'order-received' ) ) return; // Thank-you page is fine.
    if ( is_wc_endpoint_url( 'order-pay' ) ) return;      // Pay-for-order page is fine.
    if ( is_user_logged_in() ) return;
    if ( ! WC()->cart || WC()->cart->is_empty() ) return;

    wc_add_notice(
        __( 'Please register or sign in with your WhatsApp number to complete your sacred booking. 🙏', 'gk-checkout-skin' ),
        'notice'
    );

    $login_url = add_query_arg(
        'redirect_to',
        rawurlencode( wc_get_checkout_url() ),
        wc_get_page_permalink( 'myaccount' )
    );
    wp_safe_redirect( $login_url );
    exit;
}
add_action( 'template_redirect', 'gk_force_login_before_checkout' );

/**
 * After successful login, return the user to the page they were trying to
 * reach (typically /checkout/). Falls back to default WC behaviour.
 */
function gk_login_redirect_after_auth( $redirect, $user = null ) {
    if ( ! empty( $_REQUEST['redirect_to'] ) ) {
        $target = wp_unslash( $_REQUEST['redirect_to'] );
        if ( wp_validate_redirect( $target, '' ) ) {
            return esc_url_raw( $target );
        }
    }
    return $redirect;
}
add_filter( 'woocommerce_login_redirect',         'gk_login_redirect_after_auth', 10, 2 );
add_filter( 'woocommerce_registration_redirect',  'gk_login_redirect_after_auth', 10, 1 );
add_filter( 'login_redirect',                     'gk_login_redirect_after_auth', 10, 2 );

/**
 * COOKIE FALLBACK — catches XooWL OTP (and other AJAX logins)
 * that bypass the woocommerce_login_redirect filter.
 *
 * When a guest lands on the login page with ?redirect_to=… we
 * store it in a short-lived cookie. After ANY login, if the user
 * lands on My Account with that cookie pending, we redirect them
 * and clear the cookie so it doesn't loop.
 */

/* 1. Store redirect target when guest first hits the login page */
function gk_set_redirect_cookie_for_otp() {
    if ( ! function_exists( 'is_account_page' ) || ! is_account_page() ) return;
    if ( is_user_logged_in() ) return;
    if ( empty( $_GET['redirect_to'] ) ) return;

    $target = wp_unslash( $_GET['redirect_to'] );
    if ( ! wp_validate_redirect( $target, '' ) ) return;

    setcookie(
        'gk_login_redirect',
        esc_url_raw( $target ),
        time() + 120,
        COOKIEPATH,
        COOKIE_DOMAIN,
        is_ssl(),
        true
    );
}
add_action( 'template_redirect', 'gk_set_redirect_cookie_for_otp', 1 );

/* 2. On next page load after login, read cookie and redirect */
function gk_redirect_from_cookie_after_login() {
    if ( ! function_exists( 'is_account_page' ) || ! is_account_page() ) return;
    if ( ! is_user_logged_in() ) return;
    if ( empty( $_COOKIE['gk_login_redirect'] ) ) return;

    $target = wp_unslash( $_COOKIE['gk_login_redirect'] );
    if ( ! wp_validate_redirect( $target, '' ) ) {
        setcookie( 'gk_login_redirect', '', time() - YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
        unset( $_COOKIE['gk_login_redirect'] );
        return;
    }

    // Clear cookie BEFORE redirect so we don't loop
    setcookie( 'gk_login_redirect', '', time() - YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
    unset( $_COOKIE['gk_login_redirect'] );

    wp_safe_redirect( esc_url_raw( $target ) );
    exit;
}
add_action( 'template_redirect', 'gk_redirect_from_cookie_after_login', 5 );
