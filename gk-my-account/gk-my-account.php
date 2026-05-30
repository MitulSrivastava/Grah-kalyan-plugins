<?php
/**
 * Plugin Name: Grah Kalyan My Account
 * Plugin URI:  https://grahkalyan.com
 * Description: Royal & Sacred My Account dashboard — VAMA-style UX with full Grah Kalyan brand identity.
 * Version:     4.0.0
 * Author:      Grah Kalyan
 * Text Domain: gk-my-account
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── Config ────────────────────────────────────────────────────────────────────
define( 'GK_POOJA_CATS',        [ 'pooja' ] );
define( 'GK_CHADAVA_CATS',      [ 'chadava', 'chadava-items' ] );
define( 'GK_GOOGLE_REVIEW_URL', 'https://g.page/r/YOUR_GOOGLE_REVIEW_LINK/review' );

class GK_My_Account_V4 {

    public function __construct() {
        add_filter( 'woocommerce_account_menu_items',           [ $this, 'menu_items' ] );
        add_action( 'init',                                     [ $this, 'register_endpoints' ] );
        add_action( 'woocommerce_account_gk-pooja_endpoint',   [ $this, 'tab_pooja' ] );
        add_action( 'woocommerce_account_gk-chadava_endpoint', [ $this, 'tab_chadava' ] );
        add_action( 'woocommerce_account_gk-profile_endpoint', [ $this, 'tab_profile' ] );
        add_action( 'init',                                     [ $this, 'handle_profile_save' ] );
        add_action( 'woocommerce_account_dashboard',           [ $this, 'dashboard_content' ] );
        add_action( 'wp_enqueue_scripts',                      [ $this, 'enqueue_assets' ], 999 );
        register_activation_hook( __FILE__,                    [ $this, 'flush_on_activate' ] );

        // Order view override — suppress WC default table and inject premium layout
        add_action( 'woocommerce_order_details_before_order_table', [ $this, 'order_view_before' ], 5 );
        add_action( 'woocommerce_order_details_after_order_table',  [ $this, 'order_view_after'  ], 5 );
    }

    // =========================================================================
    // MENU & ENDPOINTS
    // =========================================================================

    public function menu_items( $items ) {
        return [
            'dashboard'       => 'Home',
            'gk-pooja'        => 'Pooja Bookings',
            'gk-chadava'      => 'Chadava Bookings',
            'gk-profile'      => 'My Profile',
            'customer-logout' => 'Logout',
        ];
    }

    public function register_endpoints() {
        add_rewrite_endpoint( 'gk-pooja',   EP_ROOT | EP_PAGES );
        add_rewrite_endpoint( 'gk-chadava', EP_ROOT | EP_PAGES );
        add_rewrite_endpoint( 'gk-profile', EP_ROOT | EP_PAGES );
    }

    public function flush_on_activate() {
        $this->register_endpoints();
        flush_rewrite_rules();
    }

    // =========================================================================
    // NAV ICONS (inline SVG per menu key)
    // =========================================================================

    private function nav_icon( string $key ): string {
        $icons = [
            'dashboard'       => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
            'gk-pooja'        => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
            'gk-chadava'      => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
            'gk-profile'      => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
            'customer-logout' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>',
        ];
        return $icons[ $key ] ?? '';
    }

    // =========================================================================
    // DASHBOARD (Home tab)
    // =========================================================================

    public function dashboard_content() {
        $user        = wp_get_current_user();
        $total_pooja = count( $this->get_orders_by_cats( GK_POOJA_CATS ) );
        $total_chad  = count( $this->get_orders_by_cats( GK_CHADAVA_CATS ) );
        $gotra       = get_user_meta( $user->ID, 'gk_gotra', true );
        $name        = $user->first_name ?: $user->display_name;
        ?>
        <div class="gk-dashboard">

            <!-- Hero Banner -->
            <div class="gk-hero-banner">
                <div class="gk-hero-watermark">ॐ</div>
                <div class="gk-hero-inner">
                    <div class="gk-hero-avatar-wrap">
                        <div class="gk-hero-avatar">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                    </div>
                    <div>
                        <h2 class="gk-hero-title">🙏 Namaste, <?php echo esc_html( $name ); ?></h2>
                        <p class="gk-hero-subtitle">Your sacred space for Pooja &amp; Chadava bookings</p>
                    </div>
                </div>
                <div class="gk-hero-gold-divider"></div>
            </div>

            <!-- Stats Grid -->
            <div class="gk-stats-grid">
                <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'gk-pooja' ) ); ?>" class="gk-stat-tile">
                    <div class="gk-stat-tile-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                    </div>
                    <span class="gk-stat-tile-num"><?php echo $total_pooja; ?></span>
                    <span class="gk-stat-tile-label">Pooja Bookings</span>
                </a>
                <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'gk-chadava' ) ); ?>" class="gk-stat-tile">
                    <div class="gk-stat-tile-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </div>
                    <span class="gk-stat-tile-num"><?php echo $total_chad; ?></span>
                    <span class="gk-stat-tile-label">Chadava Bookings</span>
                </a>
                <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'gk-profile' ) ); ?>" class="gk-stat-tile">
                    <div class="gk-stat-tile-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    </div>
                    <span class="gk-stat-tile-num gk-stat-tile-num--small"><?php echo $gotra ? esc_html( $gotra ) : '—'; ?></span>
                    <span class="gk-stat-tile-label">Your Gotra</span>
                </a>
            </div>

            <!-- Quick CTA -->
            <div class="gk-quick-cta">
                <p class="gk-quick-cta-text">🕉️ &nbsp;Begin your spiritual journey — Book a Puja or make a Chadava Offering</p>
                <div class="gk-quick-cta-btns">
                    <a href="<?php echo esc_url( home_url( '/pooja/' ) ); ?>" class="gk-cta-btn gk-cta-btn--primary">Book a Pooja</a>
                    <a href="<?php echo esc_url( home_url( '/chadava/' ) ); ?>" class="gk-cta-btn gk-cta-btn--outline">Chadava Offering</a>
                </div>
            </div>

        </div>
        <?php
    }

    // =========================================================================
    // TABS
    // =========================================================================

    public function tab_pooja() {
        $orders = $this->get_orders_by_cats( GK_POOJA_CATS );
        $this->render_order_list( $orders, 'pooja' );
    }

    public function tab_chadava() {
        $orders = $this->get_orders_by_cats( GK_CHADAVA_CATS );
        $this->render_order_list( $orders, 'chadava' );
    }

    // =========================================================================
    // ORDER LIST
    // =========================================================================

    private function render_order_list( array $orders, string $type ) {
        $type_label = $type === 'pooja' ? 'Pooja' : 'Chadava';
        if ( empty( $orders ) ) {
            ?>
            <div class="gk-empty-state">
                <div class="gk-empty-state-symbol">🕉️</div>
                <h3 class="gk-empty-state-heading">No <?php echo $type_label; ?> bookings yet</h3>
                <p class="gk-empty-state-sub">Your path to divine blessings begins with your first booking.</p>
                <a href="<?php echo esc_url( home_url( '/' . $type . '/' ) ); ?>" class="gk-btn-primary">Book a <?php echo $type_label; ?></a>
            </div>
            <?php
            return;
        }
        echo '<div class="gk-bookings-list">';
        foreach ( $orders as $order ) {
            $this->render_booking_card( $order, $type );
        }
        echo '</div>';
    }

    private function render_booking_card( WC_Order $order, string $type ) {
        $status       = $order->get_status();
        $status_label = wc_get_order_status_name( $status );
        $date         = $order->get_date_created()->date_i18n( 'j M Y, g:i A' );
        $total        = $order->get_formatted_order_total();
        $proof_url    = $order->get_meta( '_ritual_proof_url', true );
        $items        = $order->get_items();
        $first_item   = reset( $items );
        $product      = $first_item ? $first_item->get_product() : null;
        $img_url      = $product ? wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) : '';
        $puja_name    = $first_item ? $first_item->get_name() : 'Booking #' . $order->get_id();
        $item_count   = count( $items );
        $can_pay      = $order->needs_payment() && $order->get_checkout_payment_url();

        // Status → badge class
        if ( in_array( $status, [ 'completed', 'ritual-completed' ] ) ) {
            $badge_class = 'gk-badge--green';
        } elseif ( $status === 'processing' ) {
            $badge_class = 'gk-badge--blue';
        } elseif ( in_array( $status, [ 'pending', 'on-hold' ] ) ) {
            $badge_class = 'gk-badge--amber';
        } elseif ( in_array( $status, [ 'cancelled', 'failed' ] ) ) {
            $badge_class = 'gk-badge--red';
        } else {
            $badge_class = 'gk-badge--muted';
        }
        ?>
        <div class="gk-booking-card">
            <div class="gk-booking-card-body">

                <!-- Thumbnail -->
                <div class="gk-booking-thumb">
                    <?php if ( $img_url ) : ?>
                        <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $puja_name ); ?>" loading="lazy">
                    <?php else : ?>
                        <span class="gk-thumb-om">🕉️</span>
                    <?php endif; ?>
                </div>

                <!-- Info -->
                <div class="gk-booking-info">
                    <div class="gk-booking-title-row">
                        <h4 class="gk-booking-title"><?php echo esc_html( $puja_name ); ?></h4>
                        <span class="gk-badge <?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $status_label ); ?></span>
                    </div>
                    <div class="gk-booking-meta">
                        <span class="gk-booking-date">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/></svg>
                            <?php echo esc_html( $date ); ?>
                        </span>
                        <span class="gk-booking-price"><?php echo wp_kses_post( $total ); ?></span>
                        <?php if ( $item_count > 1 ) : ?>
                            <span class="gk-booking-more">+<?php echo ( $item_count - 1 ); ?> more</span>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- Actions -->
            <div class="gk-booking-actions">
                <?php if ( $can_pay ) : ?>
                    <a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="gk-action gk-action--pay">Pay Now</a>
                <?php endif; ?>
                <a href="<?php echo esc_url( wc_get_endpoint_url( 'view-order', $order->get_id(), wc_get_page_permalink( 'myaccount' ) ) ); ?>" class="gk-action gk-action--details">View Details</a>
                <a href="<?php echo esc_url( GK_GOOGLE_REVIEW_URL ); ?>" target="_blank" rel="noopener" class="gk-action gk-action--rate">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    Rate Us
                </a>
                <a href="<?php echo esc_url( $this->get_book_again_url( $product ) ); ?>" class="gk-action gk-action--book">Book Again</a>
                <?php if ( $type === 'pooja' && $proof_url && in_array( $status, [ 'completed', 'ritual-completed' ], true ) ) : ?>
                    <a href="<?php echo esc_url( $proof_url ); ?>" target="_blank" rel="noopener" class="gk-action gk-action--video">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        Watch Video
                    </a>
                <?php endif; ?>
            </div>

        </div>
        <?php
    }

    private function get_book_again_url( $product ): string {
        if ( ! $product ) return home_url( '/pooja/' );
        return get_permalink( $product->get_id() ) ?: home_url( '/pooja/' );
    }

    // =========================================================================
    // PROFILE TAB
    // =========================================================================

    public function tab_profile() {
        $user    = wp_get_current_user();
        $editing = isset( $_GET['edit'] ) && $_GET['edit'] === '1';

        $fields = [
            'first_name' => [ 'label' => 'First Name',   'icon' => 'user',     'type' => 'text',   'source' => 'user' ],
            'last_name'  => [ 'label' => 'Last Name',    'icon' => 'user',     'type' => 'text',   'source' => 'user' ],
            'gk_gotra'   => [ 'label' => 'Gotram',       'icon' => 'gotra',    'type' => 'text',   'source' => 'meta' ],
            'gk_rashi'   => [ 'label' => 'Rashi',        'icon' => 'star',     'type' => 'text',   'source' => 'meta' ],
            'gk_gender'  => [ 'label' => 'Gender',       'icon' => 'user',     'type' => 'select', 'source' => 'meta',
                               'options' => [ '' => '— Select —', 'male' => 'Male', 'female' => 'Female', 'other' => 'Other' ] ],
            'gk_dob'     => [ 'label' => 'Date of Birth', 'icon' => 'calendar', 'type' => 'date',   'source' => 'meta' ],
            'gk_tob'     => [ 'label' => 'Time of Birth', 'icon' => 'clock',    'type' => 'time',   'source' => 'meta' ],
        ];

        $values = [];
        foreach ( $fields as $key => $field ) {
            $values[ $key ] = $field['source'] === 'user'
                ? ( $user->$key ?? '' )
                : get_user_meta( $user->ID, $key, true );
        }

        $edit_url   = add_query_arg( 'edit', '1' );
        $cancel_url = remove_query_arg( 'edit' );

        if ( isset( $_GET['saved'] ) ) {
            echo '<div class="gk-notice gk-notice--success">✅ Profile updated successfully.</div>';
        }
        ?>
        <div class="gk-profile-page">

            <!-- Personal Details Card -->
            <div class="gk-card">
                <div class="gk-card-header">
                    <h3 class="gk-card-title">Personal Details</h3>
                    <?php if ( ! $editing ) : ?>
                        <a href="<?php echo esc_url( $edit_url ); ?>" class="gk-edit-btn">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Edit
                        </a>
                    <?php endif; ?>
                </div>

                <?php if ( $editing ) : ?>
                    <form method="post" action="" class="gk-profile-form">
                        <?php wp_nonce_field( 'gk_save_profile', 'gk_profile_nonce' ); ?>
                        <input type="hidden" name="gk_profile_action" value="save">
                        <?php foreach ( $fields as $key => $field ) :
                            $val = esc_attr( $values[ $key ] );
                        ?>
                        <div class="gk-field-row">
                            <label class="gk-field-label">
                                <?php echo $this->field_icon( $field['icon'] ); ?>
                                <?php echo esc_html( $field['label'] ); ?>
                            </label>
                            <?php if ( $field['type'] === 'select' ) : ?>
                                <select name="<?php echo esc_attr( $key ); ?>" class="gk-field-input">
                                    <?php foreach ( $field['options'] as $ov => $ol ) : ?>
                                        <option value="<?php echo esc_attr( $ov ); ?>" <?php selected( $values[ $key ], $ov ); ?>><?php echo esc_html( $ol ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php else : ?>
                                <input type="<?php echo esc_attr( $field['type'] ); ?>"
                                       name="<?php echo esc_attr( $key ); ?>"
                                       value="<?php echo $val; ?>"
                                       class="gk-field-input"
                                       placeholder="<?php echo esc_attr( strtolower( $field['label'] ) ); ?>">
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                        <div class="gk-form-actions">
                            <button type="submit" class="gk-btn-primary">Save Changes</button>
                            <a href="<?php echo esc_url( $cancel_url ); ?>" class="gk-btn-ghost">Cancel</a>
                        </div>
                    </form>

                <?php else : ?>
                    <div class="gk-profile-rows">
                        <?php foreach ( $fields as $key => $field ) :
                            $val = $values[ $key ];
                            if ( $key === 'gk_gender' && isset( $field['options'][ $val ] ) ) {
                                $val = $field['options'][ $val ];
                            }
                        ?>
                        <div class="gk-profile-row">
                            <span class="gk-profile-row-label">
                                <?php echo $this->field_icon( $field['icon'] ); ?>
                                <?php echo esc_html( $field['label'] ); ?>
                            </span>
                            <span class="gk-profile-row-value"><?php echo $val ? esc_html( $val ) : ''; ?></span>
                        </div>
                        <?php endforeach; ?>
                        <div class="gk-profile-row">
                            <span class="gk-profile-row-label">
                                <?php echo $this->field_icon( 'phone' ); ?>
                                Mobile
                            </span>
                            <span class="gk-profile-row-value"><?php echo esc_html( $user->billing_phone ?: $user->user_login ); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>
        <?php
    }

    // =========================================================================
    // SVG ICONS
    // =========================================================================

    private function field_icon( string $icon ): string {
        $map = [
            'user'     => '<svg class="gk-ico" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
            'gotra'    => '<svg class="gk-ico" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>',
            'star'     => '<svg class="gk-ico" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
            'calendar' => '<svg class="gk-ico" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
            'clock'    => '<svg class="gk-ico" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
            'phone'    => '<svg class="gk-ico" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        ];
        return $map[ $icon ] ?? '';
    }

    // =========================================================================
    // PROFILE SAVE
    // =========================================================================

    public function handle_profile_save() {
        if ( ! isset( $_POST['gk_profile_action'] ) || $_POST['gk_profile_action'] !== 'save' ) return;
        if ( ! is_user_logged_in() ) return;
        if ( ! isset( $_POST['gk_profile_nonce'] ) ||
             ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gk_profile_nonce'] ) ), 'gk_save_profile' ) ) return;

        $uid = get_current_user_id();

        $user_data = [ 'ID' => $uid ];
        if ( isset( $_POST['first_name'] ) ) $user_data['first_name'] = sanitize_text_field( wp_unslash( $_POST['first_name'] ) );
        if ( isset( $_POST['last_name'] ) )  $user_data['last_name']  = sanitize_text_field( wp_unslash( $_POST['last_name'] ) );
        wp_update_user( $user_data );

        foreach ( [ 'gk_gotra', 'gk_rashi', 'gk_gender', 'gk_dob', 'gk_tob' ] as $field ) {
            if ( isset( $_POST[ $field ] ) ) {
                update_user_meta( $uid, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
            }
        }

        wp_safe_redirect( add_query_arg( 'saved', '1', wc_get_account_endpoint_url( 'gk-profile' ) ) );
        exit;
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    private function get_orders_by_cats( array $cat_slugs ): array {
        $uid = get_current_user_id();
        if ( ! $uid ) return [];

        $all = wc_get_orders( [
            'customer_id' => $uid,
            'limit'       => 50,
            'orderby'     => 'date',
            'order'       => 'DESC',
        ] );

        $filtered = [];
        foreach ( $all as $order ) {
            foreach ( $order->get_items() as $item ) {
                $product = $item->get_product();
                if ( ! $product ) continue;
                $terms = get_the_terms( $product->get_id(), 'product_cat' );
                if ( ! $terms ) continue;
                foreach ( $terms as $term ) {
                    if ( in_array( $term->slug, $cat_slugs, true ) ) {
                        $filtered[ $order->get_id() ] = $order;
                        break 2;
                    }
                }
            }
        }
        return array_values( $filtered );
    }

    // =========================================================================
    // ORDER VIEW — premium VAMA-style booking detail page
    // =========================================================================

    public function order_view_before( WC_Order $order ) {
        $this->render_order_header( $order );
        ob_start(); // buffer + discard default WC table
    }

    public function order_view_after( WC_Order $order ) {
        ob_end_clean(); // throw away WC default table
        $this->render_order_booking_details( $order );
        $this->render_order_timeline( $order );
        $this->render_order_book_again( $order );
    }

    // ── Order Header ──────────────────────────────────────────────────────────

    private function render_order_header( WC_Order $order ) {
        $status       = $order->get_status();
        $status_label = wc_get_order_status_name( $status );

        if ( in_array( $status, [ 'completed', 'ritual-completed' ] ) ) {
            $badge_class = 'gkvo-badge--green';
            $icon        = '✅';
        } elseif ( $status === 'processing' ) {
            $badge_class = 'gkvo-badge--blue';
            $icon        = '🔵';
        } elseif ( in_array( $status, [ 'pending', 'on-hold' ] ) ) {
            $badge_class = 'gkvo-badge--amber';
            $icon        = '⏳';
        } elseif ( in_array( $status, [ 'cancelled', 'failed' ] ) ) {
            $badge_class = 'gkvo-badge--red';
            $icon        = '❌';
        } else {
            $badge_class = 'gkvo-badge--muted';
            $icon        = '🕉️';
        }

        $back_url     = wc_get_account_endpoint_url( 'gk-pooja' );
        $ritual_date  = $order->get_meta( '_ritual_date', true );
        $ritual_label = '';
        if ( $ritual_date ) {
            $ritual_label = 'Your Puja was performed on ' . date_i18n( 'j M Y, g:i A', strtotime( $ritual_date ) );
        }
        ?>
        <div class="gkvo-wrap">

            <!-- Back + title row -->
            <div class="gkvo-header">
                <a href="<?php echo esc_url( $back_url ); ?>" class="gkvo-back">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
                </a>
                <div class="gkvo-header-text">
                    <h2 class="gkvo-order-title">Booking #<?php echo esc_html( $order->get_id() ); ?></h2>
                    <span class="gkvo-badge <?php echo esc_attr( $badge_class ); ?>"><?php echo $icon; ?> <?php echo esc_html( $status_label ); ?></span>
                </div>
            </div>

            <?php if ( $ritual_label ) : ?>
            <!-- Ritual performed banner -->
            <div class="gkvo-ritual-banner">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <?php echo esc_html( $ritual_label ); ?>
            </div>
            <?php endif; ?>

        <?php
        // Note: gkvo-wrap is closed in render_order_book_again
    }

    // ── Booking Details Card ─────────────────────────────────────────────────

    private function render_order_booking_details( WC_Order $order ) {
        $items       = $order->get_items();
        $first_item  = reset( $items );
        $puja_name   = $first_item ? $first_item->get_name() : 'Booking';
        $item_count  = count( $items );
        $total       = $order->get_formatted_order_total();
        $date        = $order->get_date_created()->date_i18n( 'j M Y, g:i A' );
        $can_pay     = $order->needs_payment() && $order->get_checkout_payment_url();

        // Sankalp details from order meta or user meta
        $user_id     = $order->get_customer_id();
        $gotra       = $order->get_meta( 'gotra', true )
                       ?: $order->get_meta( 'gk_gotra', true )
                       ?: get_user_meta( $user_id, 'gk_gotra', true );
        $rashi       = $order->get_meta( 'rashi', true )
                       ?: $order->get_meta( 'gk_rashi', true )
                       ?: get_user_meta( $user_id, 'gk_rashi', true );
        $b_name      = trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
        $sankalp     = implode( ', ', array_filter( [ $b_name, $gotra, $rashi ] ) );

        $shipping    = trim( $order->get_shipping_address_1() . ' ' . $order->get_shipping_address_2() );
        $invoice_url = $order->get_meta( '_gk_invoice_url', true );
        $proof_url   = $order->get_meta( '_ritual_proof_url', true );

        // Proof video section (above details)
        if ( $proof_url ) :
        ?>
        <div class="gkvo-video-section">
            <?php if ( strpos( $proof_url, 'youtu' ) !== false ) :
                $vid_id = $this->youtube_id( $proof_url );
                $thumb  = "https://img.youtube.com/vi/{$vid_id}/hqdefault.jpg";
            ?>
            <div class="gkvo-video-thumb" onclick="window.open('<?php echo esc_url( $proof_url ); ?>','_blank')">
                <img src="<?php echo esc_url( $thumb ); ?>" alt="Puja Video" loading="lazy">
                <div class="gkvo-play-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                </div>
            </div>
            <?php else : ?>
            <a href="<?php echo esc_url( $proof_url ); ?>" target="_blank" class="gkvo-video-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                Watch Puja Video
            </a>
            <?php endif; ?>
            <a href="<?php echo esc_url( $proof_url ); ?>" target="_blank" class="gkvo-sankalp-skip">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 4 15 12 5 20 5 4"/><line x1="19" y1="5" x2="19" y2="19"/></svg>
                Skip to my Sankalp name
            </a>
        </div>
        <?php endif; ?>

        <!-- Booking Details Card -->
        <div class="gkvo-card">
            <h3 class="gkvo-card-title">Booking Details</h3>

            <!-- Service + price -->
            <div class="gkvo-row gkvo-row--service">
                <div class="gkvo-service-name"><?php echo esc_html( $puja_name ); ?></div>
                <div class="gkvo-service-right">
                    <span class="gkvo-price"><?php echo wp_kses_post( $total ); ?> <span class="gkvo-paid-label">Paid</span></span>
                </div>
            </div>
            <div class="gkvo-row gkvo-row--sub">
                <span class="gkvo-row-date"><?php echo esc_html( $date ); ?></span>
                <?php if ( $can_pay ) : ?>
                    <a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="gkvo-pay-btn">Pay Now</a>
                <?php endif; ?>
            </div>

            <div class="gkvo-divider"></div>

            <!-- Puja Items -->
            <div class="gkvo-row gkvo-row--info">
                <span class="gkvo-row-label">Puja Items</span>
                <span class="gkvo-row-value gkvo-row-value--muted"><?php echo $item_count; ?> item<?php echo $item_count > 1 ? 's' : ''; ?></span>
            </div>

            <div class="gkvo-divider"></div>

            <!-- Sankalp -->
            <div class="gkvo-row gkvo-row--info">
                <span class="gkvo-row-label">Sankalp Details</span>
                <span class="gkvo-row-value"><?php echo $sankalp ? esc_html( $sankalp ) : '<span class="gkvo-not-added">Not Added</span>'; ?></span>
            </div>

            <div class="gkvo-divider"></div>

            <!-- Delivery Address -->
            <div class="gkvo-row gkvo-row--info">
                <span class="gkvo-row-label">Delivery Address</span>
                <span class="gkvo-row-value"><?php echo $shipping ? esc_html( $shipping ) : '<span class="gkvo-not-added">Not Added</span>'; ?></span>
            </div>

            <?php if ( $invoice_url ) : ?>
            <div class="gkvo-divider"></div>
            <div class="gkvo-row gkvo-row--action">
                <a href="<?php echo esc_url( $invoice_url ); ?>" target="_blank" class="gkvo-invoice-link">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Download Invoice
                </a>
            </div>
            <?php endif; ?>
        </div>
        <?php
    }

    // ── Track Updates Timeline ────────────────────────────────────────────────

    private function render_order_timeline( WC_Order $order ) {
        $status      = $order->get_status();
        $created     = $order->get_date_created()->date_i18n( 'j M Y, g:i A' );
        $ritual_date = $order->get_meta( '_ritual_date', true );
        $proof_url   = $order->get_meta( '_ritual_proof_url', true );
        $cert_url    = $order->get_meta( '_sankalp_certificate_url', true );
        $photos_raw  = $order->get_meta( '_ritual_photos', true );
        $photos      = is_array( $photos_raw ) ? $photos_raw : ( $photos_raw ? maybe_unserialize( $photos_raw ) : [] );
        $is_done     = in_array( $status, [ 'completed', 'ritual-completed', 'processing' ] );

        // Customer-facing order notes
        $notes = $order->get_customer_order_notes();

        // Build milestone list
        $milestones = [];

        // Milestone 1: Booking confirmed
        $milestones[] = [
            'done'    => true,
            'date'    => $created,
            'title'   => 'Pooja Booking Confirmed',
            'sub'     => '',
            'cert'    => $cert_url,
            'photos'  => [],
            'video'   => '',
        ];

        // Milestone 2: Puja performed (if ritual date or status implies it)
        if ( $ritual_date || in_array( $status, [ 'completed', 'ritual-completed' ] ) ) {
            $perf_date   = $ritual_date ? date_i18n( 'D, j M Y', strtotime( $ritual_date ) ) : '';
            $milestones[] = [
                'done'   => true,
                'date'   => '',
                'title'  => 'Your Puja has been offered' . ( $perf_date ? ' on ' . $perf_date : '' ),
                'sub'    => 'Selected items have been offered in Mandir',
                'cert'   => '',
                'photos' => is_array( $photos ) ? array_slice( $photos, 0, 3 ) : [],
                'video'  => '',
            ];
        }

        // Milestone 3: Puja video
        if ( $proof_url ) {
            $milestones[] = [
                'done'   => true,
                'date'   => '',
                'title'  => 'Puja Video',
                'sub'    => '',
                'cert'   => '',
                'photos' => [],
                'video'  => $proof_url,
            ];
        }

        // Customer notes as extra milestones
        foreach ( $notes as $note ) {
            $milestones[] = [
                'done'   => true,
                'date'   => date_i18n( 'j M Y, g:i A', strtotime( $note->comment_date ) ),
                'title'  => wp_strip_all_tags( $note->comment_content ),
                'sub'    => '',
                'cert'   => '',
                'photos' => [],
                'video'  => '',
            ];
        }

        ?>
        <div class="gkvo-card gkvo-timeline-card">
            <h3 class="gkvo-card-title">Track Updates</h3>
            <p class="gkvo-timeline-sub">You will see all the activity here</p>

            <div class="gkvo-timeline">
                <?php foreach ( $milestones as $i => $m ) :
                    $is_last = ( $i === count( $milestones ) - 1 );
                ?>
                <div class="gkvo-timeline-item<?php echo $is_last ? ' gkvo-timeline-item--last' : ''; ?>">
                    <div class="gkvo-tl-left">
                        <div class="gkvo-tl-dot<?php echo $m['done'] ? ' gkvo-tl-dot--done' : ''; ?>">
                            <?php if ( $m['done'] ) : ?>
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <?php endif; ?>
                        </div>
                        <?php if ( ! $is_last ) : ?><div class="gkvo-tl-line"></div><?php endif; ?>
                    </div>
                    <div class="gkvo-tl-body">
                        <?php if ( $m['date'] ) : ?>
                        <p class="gkvo-tl-date"><?php echo esc_html( $m['date'] ); ?></p>
                        <?php endif; ?>
                        <p class="gkvo-tl-title"><?php echo esc_html( $m['title'] ); ?></p>
                        <?php if ( $m['sub'] ) : ?>
                        <p class="gkvo-tl-sub"><?php echo esc_html( $m['sub'] ); ?></p>
                        <?php endif; ?>

                        <?php if ( $m['cert'] ) : ?>
                        <div class="gkvo-tl-cert">
                            <img src="<?php echo esc_url( $m['cert'] ); ?>" alt="Sankalp Certificate" loading="lazy">
                        </div>
                        <?php endif; ?>

                        <?php if ( ! empty( $m['photos'] ) ) : ?>
                        <div class="gkvo-tl-photos">
                            <?php foreach ( $m['photos'] as $photo ) : ?>
                            <a href="<?php echo esc_url( $photo ); ?>" target="_blank" class="gkvo-tl-photo-wrap">
                                <img src="<?php echo esc_url( $photo ); ?>" alt="Puja photo" loading="lazy">
                            </a>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <?php if ( $m['video'] ) :
                            $vid_id = $this->youtube_id( $m['video'] );
                            $thumb  = $vid_id ? "https://img.youtube.com/vi/{$vid_id}/hqdefault.jpg" : '';
                        ?>
                        <div class="gkvo-tl-video" onclick="window.open('<?php echo esc_url( $m['video'] ); ?>','_blank')">
                            <?php if ( $thumb ) : ?>
                            <img src="<?php echo esc_url( $thumb ); ?>" alt="Puja Video" loading="lazy">
                            <?php endif; ?>
                            <div class="gkvo-tl-play">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="white"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }

    // ── Book Again button ─────────────────────────────────────────────────────

    private function render_order_book_again( WC_Order $order ) {
        $items      = $order->get_items();
        $first_item = reset( $items );
        $product    = $first_item ? $first_item->get_product() : null;
        $book_url   = $this->get_book_again_url( $product );
        ?>
            <!-- Book Again sticky bar -->
            <a href="<?php echo esc_url( $book_url ); ?>" class="gkvo-book-again">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                Book Again
            </a>

        </div><!-- /.gkvo-wrap -->
        <?php
    }

    // ── Helper: extract YouTube video ID ─────────────────────────────────────

    private function youtube_id( string $url ): string {
        preg_match( '/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([A-Za-z0-9_-]{11})/', $url, $m );
        return $m[1] ?? '';
    }

    // =========================================================================
    // ASSETS
    // =========================================================================

    public function enqueue_assets() {
        if ( ! is_account_page() ) return;

        wp_enqueue_style(
            'gk-account-fonts',
            'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap',
            [],
            null
        );

        wp_register_style( 'gk-account-v4', false );
        wp_enqueue_style( 'gk-account-v4' );
        wp_add_inline_style( 'gk-account-v4', $this->get_css() );

        // Inject SVG icons into WooCommerce nav items via JS
        wp_register_script( 'gk-account-v4-js', false, [], false, true );
        wp_enqueue_script( 'gk-account-v4-js' );
        wp_add_inline_script( 'gk-account-v4-js', $this->get_nav_js() );
    }

    private function get_nav_js(): string {
        return <<<'JS'
(function() {
    var icons = {
        'dashboard':       '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        'gk-pooja':        '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'gk-chadava':      '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
        'gk-profile':      '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'customer-logout': '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>',
    };

    function injectNavIcons() {
        var items = document.querySelectorAll('.woocommerce-MyAccount-navigation li');
        items.forEach(function(li) {
            var link = li.querySelector('a');
            if (!link || link.querySelector('.gk-nav-icon')) return;
            var cls = li.className;
            Object.keys(icons).forEach(function(key) {
                if (cls.indexOf(key) !== -1) {
                    var text = link.textContent.trim();
                    link.innerHTML =
                        '<span class="gk-nav-icon">' + icons[key] + '</span>' +
                        '<span class="gk-nav-label">' + text + '</span>';
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', injectNavIcons);
    } else {
        injectNavIcons();
    }
})();
JS;
    }

    // =========================================================================
    // CSS — Royal & Sacred design system
    // =========================================================================

    private function get_css(): string { return '
/* ===================================================================
   GK MY ACCOUNT v4.0 — Royal & Sacred
   Full override: WooCommerce nav + layout + all components
   =================================================================== */

/* ── Design Tokens ── */
.woocommerce-account {
    --gk-maroon:       #6B1313;
    --gk-maroon-dark:  #4A0D0D;
    --gk-maroon-light: #8B2020;
    --gk-gold:         #F4A623;
    --gk-gold-light:   #FEF3C7;
    --gk-gold-faint:   rgba(244,166,35,0.08);
    --gk-orange:       #F97316;
    --gk-cream:        #FFF9F1;
    --gk-white:        #FFFFFF;
    --gk-surface-alt:  #F7F2EB;
    --gk-text:         #2A1B1B;
    --gk-text-muted:   #7A6565;
    --gk-text-light:   #A89090;
    --gk-border:       #EDE4DA;
    --gk-border-light: #F5EDE3;
    --gk-shadow-xs:    0 1px 3px rgba(42,27,27,0.05);
    --gk-shadow-sm:    0 2px 8px rgba(42,27,27,0.07);
    --gk-shadow-md:    0 6px 20px rgba(42,27,27,0.10);
    --gk-shadow-lg:    0 12px 32px rgba(42,27,27,0.14);
    --gk-green:  #16A34A;
    --gk-blue:   #2563EB;
    --gk-amber:  #D97706;
    --gk-red:    #DC2626;
    --gk-r:      16px;
    --gk-r-sm:   10px;
    --gk-r-pill: 50px;
}

/* ── Global account page background ── */
.woocommerce-account,
.woocommerce-account body {
    background: var(--gk-cream) !important;
}
.woocommerce-account .entry-content,
.woocommerce-account .site-main {
    background: var(--gk-cream) !important;
}

/* ── Kill default WC notices / breadcrumbs ── */
.woocommerce-account .woocommerce-breadcrumb,
.woocommerce-account .woocommerce-MyAccount-content > p:first-of-type,
.woocommerce-account .woocommerce-MyAccount-content > .woocommerce-notices-wrapper {
    display: none !important;
}

/* ── Page title override ── */
.woocommerce-account .entry-title,
.woocommerce-account h1.entry-title {
    font-family: "Playfair Display", Georgia, serif !important;
    font-size: 1.6rem !important;
    color: var(--gk-maroon) !important;
    font-weight: 600 !important;
    margin-bottom: 24px !important;
}

/* =====================================================================
   NAVIGATION SIDEBAR — complete WooCommerce override
   ===================================================================== */

.woocommerce-MyAccount-navigation {
    background: var(--gk-white) !important;
    border: 1px solid var(--gk-border) !important;
    border-radius: var(--gk-r) !important;
    box-shadow: var(--gk-shadow-sm) !important;
    overflow: visible !important;
    border-top: 3px solid var(--gk-gold) !important;
    margin-bottom: 20px !important;
    padding: 0 !important;
}

/* "My Account" label header inside the nav card */
.woocommerce-MyAccount-navigation::before {
    content: "My Account" !important;
    display: block !important;
    font-family: "Playfair Display", Georgia, serif !important;
    font-size: 0.82rem !important;
    font-weight: 600 !important;
    color: var(--gk-text-muted) !important;
    letter-spacing: 0.1em !important;
    text-transform: uppercase !important;
    padding: 14px 18px 10px !important;
    border-bottom: 1px solid var(--gk-border-light) !important;
}

.woocommerce-MyAccount-navigation ul {
    list-style: none !important;
    margin: 0 !important;
    padding: 8px 8px !important;
}

.woocommerce-MyAccount-navigation ul li {
    margin: 2px 0 !important;
    padding: 0 !important;
    border-bottom: none !important;
    border-radius: 10px !important;
    overflow: hidden !important;
}

.woocommerce-MyAccount-navigation ul li:last-child {
    border-bottom: none !important;
}

/* Kill WooCommerce default ::before icons (bar chart, door, etc.) */
.woocommerce-MyAccount-navigation ul li::before,
.woocommerce-MyAccount-navigation ul li a::before,
.woocommerce-MyAccount-navigation ul li::after {
    display: none !important;
    content: none !important;
}

/* Nav links */
.woocommerce-MyAccount-navigation ul li a {
    display: flex !important;
    align-items: center !important;
    gap: 11px !important;
    padding: 10px 12px !important;
    font-family: "Outfit", sans-serif !important;
    font-size: 0.88rem !important;
    font-weight: 500 !important;
    color: var(--gk-text) !important;
    text-decoration: none !important;
    transition: background 0.18s, color 0.18s !important;
    border-radius: 10px !important;
    border-left: none !important;
    position: relative !important;
}

/* Injected icon pill */
.gk-nav-icon {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 34px !important;
    height: 34px !important;
    border-radius: 9px !important;
    background: var(--gk-surface-alt) !important;
    color: var(--gk-text-muted) !important;
    flex-shrink: 0 !important;
    transition: background 0.18s, color 0.18s !important;
}

.gk-nav-label {
    flex: 1 !important;
    line-height: 1 !important;
}

.woocommerce-MyAccount-navigation ul li a:hover {
    background: var(--gk-cream) !important;
    color: var(--gk-maroon) !important;
    padding-left: 12px !important;
}

.woocommerce-MyAccount-navigation ul li a:hover .gk-nav-icon {
    background: var(--gk-gold-light) !important;
    color: var(--gk-maroon) !important;
}

/* Active nav item */
.woocommerce-MyAccount-navigation ul li.is-active a,
.woocommerce-MyAccount-navigation ul li.woocommerce-MyAccount-navigation-link--active a {
    background: var(--gk-maroon) !important;
    color: var(--gk-white) !important;
    font-weight: 600 !important;
    padding-left: 12px !important;
}

.woocommerce-MyAccount-navigation ul li.is-active .gk-nav-icon,
.woocommerce-MyAccount-navigation ul li.woocommerce-MyAccount-navigation-link--active .gk-nav-icon {
    background: rgba(244,166,35,0.2) !important;
    color: var(--gk-gold) !important;
}

/* Separator + logout */
.woocommerce-MyAccount-navigation ul li.woocommerce-MyAccount-navigation-link--customer-logout {
    margin-top: 4px !important;
    padding-top: 8px !important;
    border-top: 1px solid var(--gk-border-light) !important;
    border-radius: 0 !important;
    overflow: visible !important;
}

.woocommerce-MyAccount-navigation ul li.woocommerce-MyAccount-navigation-link--customer-logout a {
    color: var(--gk-text-muted) !important;
    font-size: 0.85rem !important;
    border-radius: 10px !important;
}
.woocommerce-MyAccount-navigation ul li.woocommerce-MyAccount-navigation-link--customer-logout .gk-nav-icon {
    color: var(--gk-text-light) !important;
}
.woocommerce-MyAccount-navigation ul li.woocommerce-MyAccount-navigation-link--customer-logout a:hover {
    background: #FFF5F5 !important;
    color: var(--gk-red) !important;
}
.woocommerce-MyAccount-navigation ul li.woocommerce-MyAccount-navigation-link--customer-logout a:hover .gk-nav-icon {
    background: #FEE2E2 !important;
    color: var(--gk-red) !important;
}

/* =====================================================================
   CONTENT AREA
   ===================================================================== */

.woocommerce-MyAccount-content {
    padding-top: 0 !important;
    min-height: 50vh !important;
    font-family: "Outfit", sans-serif !important;
}

/* =====================================================================
   DASHBOARD
   ===================================================================== */

/* Hero Banner */
.gk-hero-banner {
    background: linear-gradient(135deg, var(--gk-maroon-dark) 0%, var(--gk-maroon) 55%, var(--gk-maroon-light) 100%);
    border-radius: var(--gk-r) !important;
    padding: 30px 26px 0 !important;
    margin-bottom: 20px !important;
    position: relative !important;
    overflow: hidden !important;
    box-shadow: var(--gk-shadow-md) !important;
}

.gk-hero-watermark {
    position: absolute !important;
    right: -12px !important;
    top: -30px !important;
    font-size: 160px !important;
    font-family: serif !important;
    color: rgba(244,166,35,0.07) !important;
    pointer-events: none !important;
    user-select: none !important;
    line-height: 1 !important;
}

.gk-hero-inner {
    display: flex !important;
    align-items: center !important;
    gap: 16px !important;
    position: relative !important;
    z-index: 1 !important;
    padding-bottom: 24px !important;
}

.gk-hero-avatar-wrap {
    flex-shrink: 0 !important;
}

.gk-hero-avatar {
    width: 54px !important;
    height: 54px !important;
    border-radius: 50% !important;
    background: rgba(244,166,35,0.13) !important;
    border: 2px solid rgba(244,166,35,0.35) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: var(--gk-gold) !important;
}

.gk-hero-title {
    font-family: "Playfair Display", Georgia, serif !important;
    font-size: 1.3rem !important;
    font-weight: 600 !important;
    color: #fff !important;
    margin: 0 0 4px !important;
    line-height: 1.25 !important;
}

.gk-hero-subtitle {
    font-family: "Outfit", sans-serif !important;
    font-size: 0.82rem !important;
    color: rgba(255,255,255,0.55) !important;
    margin: 0 !important;
    font-weight: 300 !important;
}

.gk-hero-gold-divider {
    height: 3px !important;
    background: linear-gradient(90deg, transparent, var(--gk-gold), transparent) !important;
    margin: 0 -26px !important;
}

/* Stats Grid */
.gk-stats-grid {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 12px !important;
    margin-bottom: 18px !important;
}

.gk-stat-tile {
    background: var(--gk-white) !important;
    border: 1px solid var(--gk-border) !important;
    border-top: 2px solid var(--gk-gold) !important;
    border-radius: var(--gk-r-sm) !important;
    padding: 20px 12px !important;
    text-align: center !important;
    text-decoration: none !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    gap: 7px !important;
    box-shadow: var(--gk-shadow-xs) !important;
    transition: box-shadow 0.2s, transform 0.18s !important;
}

.gk-stat-tile:hover {
    box-shadow: var(--gk-shadow-md) !important;
    transform: translateY(-3px) !important;
}

.gk-stat-tile-icon {
    width: 38px !important;
    height: 38px !important;
    border-radius: 50% !important;
    background: var(--gk-gold-light) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: var(--gk-maroon) !important;
}

.gk-stat-tile-num {
    font-family: "Playfair Display", Georgia, serif !important;
    font-size: 1.9rem !important;
    font-weight: 700 !important;
    color: var(--gk-maroon) !important;
    line-height: 1 !important;
    display: block !important;
}

.gk-stat-tile-num--small {
    font-size: 1.1rem !important;
}

.gk-stat-tile-label {
    font-size: 0.66rem !important;
    color: var(--gk-text-muted) !important;
    text-transform: uppercase !important;
    letter-spacing: 0.09em !important;
    font-weight: 500 !important;
    line-height: 1.3 !important;
    display: block !important;
}

/* Quick CTA */
.gk-quick-cta {
    background: var(--gk-white) !important;
    border: 1px solid var(--gk-border) !important;
    border-radius: var(--gk-r-sm) !important;
    padding: 20px !important;
    text-align: center !important;
    box-shadow: var(--gk-shadow-xs) !important;
}

.gk-quick-cta-text {
    font-family: "Outfit", sans-serif !important;
    font-size: 0.88rem !important;
    color: var(--gk-text-muted) !important;
    margin: 0 0 16px !important;
    font-style: italic !important;
}

.gk-quick-cta-btns {
    display: flex !important;
    gap: 10px !important;
    justify-content: center !important;
    flex-wrap: wrap !important;
}

/* =====================================================================
   SHARED BUTTON STYLES
   ===================================================================== */

.gk-btn-primary,
button.gk-btn-primary,
input[type="submit"].gk-btn-primary {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 11px 26px !important;
    background: var(--gk-maroon) !important;
    color: #fff !important;
    border: none !important;
    border-radius: var(--gk-r-sm) !important;
    font-family: "Outfit", sans-serif !important;
    font-size: 0.88rem !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    cursor: pointer !important;
    transition: background 0.2s, box-shadow 0.2s !important;
    letter-spacing: 0.01em !important;
}
.gk-btn-primary:hover,
button.gk-btn-primary:hover {
    background: var(--gk-maroon-dark) !important;
    color: #fff !important;
    box-shadow: 0 4px 14px rgba(107,19,19,0.3) !important;
}

.gk-btn-ghost {
    display: inline-flex !important;
    align-items: center !important;
    padding: 11px 20px !important;
    background: var(--gk-surface-alt) !important;
    color: var(--gk-text-muted) !important;
    border: none !important;
    border-radius: var(--gk-r-sm) !important;
    font-family: "Outfit", sans-serif !important;
    font-size: 0.88rem !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    cursor: pointer !important;
    transition: all 0.2s !important;
}
.gk-btn-ghost:hover {
    background: var(--gk-border) !important;
    color: var(--gk-text) !important;
}

.gk-cta-btn {
    display: inline-flex !important;
    align-items: center !important;
    padding: 10px 22px !important;
    border-radius: var(--gk-r-pill) !important;
    font-family: "Outfit", sans-serif !important;
    font-size: 0.84rem !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    transition: all 0.2s !important;
    cursor: pointer !important;
}
.gk-cta-btn--primary {
    background: var(--gk-maroon) !important;
    color: #fff !important;
}
.gk-cta-btn--primary:hover {
    background: var(--gk-maroon-dark) !important;
    color: #fff !important;
    box-shadow: 0 4px 14px rgba(107,19,19,0.28) !important;
}
.gk-cta-btn--outline {
    background: transparent !important;
    color: var(--gk-maroon) !important;
    border: 1.5px solid var(--gk-maroon) !important;
}
.gk-cta-btn--outline:hover {
    background: var(--gk-maroon) !important;
    color: #fff !important;
}

/* =====================================================================
   BOOKING CARDS
   ===================================================================== */

.gk-bookings-list {
    display: flex !important;
    flex-direction: column !important;
    gap: 14px !important;
}

.gk-booking-card {
    background: var(--gk-white) !important;
    border: 1px solid var(--gk-border) !important;
    border-top: 3px solid var(--gk-gold) !important;
    border-radius: var(--gk-r) !important;
    box-shadow: var(--gk-shadow-xs) !important;
    overflow: hidden !important;
    transition: box-shadow 0.2s, transform 0.18s !important;
}

.gk-booking-card:hover {
    box-shadow: var(--gk-shadow-md) !important;
    transform: translateY(-2px) !important;
}

.gk-booking-card-body {
    display: flex !important;
    align-items: flex-start !important;
    gap: 14px !important;
    padding: 18px 20px !important;
}

/* Thumbnail */
.gk-booking-thumb {
    width: 62px !important;
    height: 62px !important;
    flex-shrink: 0 !important;
    border-radius: 10px !important;
    overflow: hidden !important;
    background: var(--gk-surface-alt) !important;
    border: 1px solid var(--gk-border-light) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.gk-booking-thumb img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
}

.gk-thumb-om {
    font-size: 1.6rem !important;
}

/* Info */
.gk-booking-info {
    flex: 1 !important;
    min-width: 0 !important;
}

.gk-booking-title-row {
    display: flex !important;
    align-items: flex-start !important;
    justify-content: space-between !important;
    gap: 10px !important;
    margin-bottom: 8px !important;
}

.gk-booking-title {
    font-family: "Outfit", sans-serif !important;
    font-size: 0.94rem !important;
    font-weight: 600 !important;
    color: var(--gk-text) !important;
    margin: 0 !important;
    line-height: 1.35 !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
}

.gk-booking-meta {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    flex-wrap: wrap !important;
}

.gk-booking-date {
    display: inline-flex !important;
    align-items: center !important;
    gap: 4px !important;
    font-size: 0.75rem !important;
    color: var(--gk-text-light) !important;
}

.gk-booking-price {
    font-size: 0.9rem !important;
    font-weight: 700 !important;
    color: var(--gk-text) !important;
}

.gk-booking-more {
    font-size: 0.72rem !important;
    color: var(--gk-orange) !important;
    font-weight: 500 !important;
}

/* Status Badges */
.gk-badge {
    display: inline-flex !important;
    align-items: center !important;
    padding: 3px 10px !important;
    border-radius: var(--gk-r-pill) !important;
    font-size: 0.7rem !important;
    font-weight: 700 !important;
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    letter-spacing: 0.02em !important;
    text-transform: capitalize !important;
}

.gk-badge--green  { background: #DCFCE7 !important; color: var(--gk-green) !important; }
.gk-badge--blue   { background: #DBEAFE !important; color: var(--gk-blue) !important; }
.gk-badge--amber  { background: #FEF3C7 !important; color: var(--gk-amber) !important; }
.gk-badge--red    { background: #FEE2E2 !important; color: var(--gk-red) !important; }
.gk-badge--muted  { background: var(--gk-surface-alt) !important; color: var(--gk-text-muted) !important; }

/* Action Row */
.gk-booking-actions {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 11px 20px 15px !important;
    flex-wrap: wrap !important;
    border-top: 1px solid var(--gk-border-light) !important;
    background: var(--gk-cream) !important;
}

.gk-action {
    display: inline-flex !important;
    align-items: center !important;
    gap: 4px !important;
    padding: 6px 15px !important;
    border-radius: var(--gk-r-pill) !important;
    font-family: "Outfit", sans-serif !important;
    font-size: 0.75rem !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    cursor: pointer !important;
    white-space: nowrap !important;
    border: 1.5px solid transparent !important;
    transition: all 0.18s !important;
    line-height: 1.3 !important;
}

.gk-action--pay {
    background: var(--gk-green) !important;
    color: #fff !important;
    border-color: var(--gk-green) !important;
}
.gk-action--pay:hover { filter: brightness(0.9) !important; color: #fff !important; }

.gk-action--details {
    background: var(--gk-maroon) !important;
    color: #fff !important;
    border-color: var(--gk-maroon) !important;
}
.gk-action--details:hover { background: var(--gk-maroon-dark) !important; color: #fff !important; }

.gk-action--rate {
    background: var(--gk-white) !important;
    color: var(--gk-text) !important;
    border-color: var(--gk-border) !important;
}
.gk-action--rate:hover { border-color: var(--gk-gold) !important; color: var(--gk-maroon) !important; }

.gk-action--book {
    background: transparent !important;
    color: var(--gk-maroon) !important;
    border-color: var(--gk-maroon) !important;
}
.gk-action--book:hover { background: var(--gk-maroon) !important; color: #fff !important; }

.gk-action--video {
    background: transparent !important;
    color: var(--gk-red) !important;
    border-color: transparent !important;
    padding-left: 4px !important;
    padding-right: 4px !important;
}
.gk-action--video:hover { color: var(--gk-maroon-dark) !important; }

/* Empty State */
.gk-empty-state {
    background: var(--gk-white) !important;
    border: 1px solid var(--gk-border) !important;
    border-top: 3px solid var(--gk-gold) !important;
    border-radius: var(--gk-r) !important;
    padding: 56px 24px !important;
    text-align: center !important;
    box-shadow: var(--gk-shadow-xs) !important;
}

.gk-empty-state-symbol {
    font-size: 2.8rem !important;
    margin-bottom: 14px !important;
    display: block !important;
}

.gk-empty-state-heading {
    font-family: "Playfair Display", Georgia, serif !important;
    font-size: 1.15rem !important;
    font-weight: 600 !important;
    color: var(--gk-maroon) !important;
    margin: 0 0 8px !important;
}

.gk-empty-state-sub {
    font-size: 0.85rem !important;
    color: var(--gk-text-muted) !important;
    margin: 0 0 22px !important;
}

/* =====================================================================
   PROFILE PAGE
   ===================================================================== */

.gk-profile-page {
    display: flex !important;
    flex-direction: column !important;
    gap: 16px !important;
}

/* Shared Card */
.gk-card {
    background: var(--gk-white) !important;
    border: 1px solid var(--gk-border) !important;
    border-top: 3px solid var(--gk-gold) !important;
    border-radius: var(--gk-r) !important;
    box-shadow: var(--gk-shadow-xs) !important;
    overflow: hidden !important;
}

.gk-card-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 18px 22px !important;
    border-bottom: 1px solid var(--gk-border-light) !important;
}

.gk-card-title {
    font-family: "Playfair Display", Georgia, serif !important;
    font-size: 1.05rem !important;
    font-weight: 600 !important;
    color: var(--gk-maroon) !important;
    margin: 0 !important;
}

.gk-edit-btn {
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    background: var(--gk-maroon) !important;
    color: #fff !important;
    padding: 7px 16px !important;
    border-radius: 8px !important;
    text-decoration: none !important;
    font-family: "Outfit", sans-serif !important;
    font-size: 0.8rem !important;
    font-weight: 600 !important;
    transition: background 0.2s !important;
}
.gk-edit-btn:hover { background: var(--gk-maroon-dark) !important; color: #fff !important; }

/* Profile rows */
.gk-profile-rows {
    display: flex !important;
    flex-direction: column !important;
}

.gk-profile-row {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 14px 22px !important;
    border-bottom: 1px solid var(--gk-border-light) !important;
    gap: 12px !important;
}
.gk-profile-row:last-child { border-bottom: none !important; }

.gk-profile-row-label {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    font-family: "Outfit", sans-serif !important;
    font-size: 0.87rem !important;
    font-weight: 600 !important;
    color: var(--gk-text) !important;
    min-width: 140px !important;
    flex-shrink: 0 !important;
}

.gk-ico {
    color: var(--gk-text-muted) !important;
    flex-shrink: 0 !important;
}

.gk-profile-row-value {
    font-family: "Outfit", sans-serif !important;
    font-size: 0.87rem !important;
    color: var(--gk-text-muted) !important;
    text-align: right !important;
    flex: 1 !important;
}

/* Edit form */
.gk-profile-form {}

.gk-field-row {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 11px 22px !important;
    border-bottom: 1px solid var(--gk-border-light) !important;
    gap: 12px !important;
}

.gk-field-label {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    font-family: "Outfit", sans-serif !important;
    font-size: 0.85rem !important;
    font-weight: 600 !important;
    color: var(--gk-text) !important;
    min-width: 140px !important;
    flex-shrink: 0 !important;
}

.gk-field-input {
    flex: 1 !important;
    max-width: 250px !important;
    padding: 9px 13px !important;
    border: 1.5px solid var(--gk-border) !important;
    border-radius: 8px !important;
    font-family: "Outfit", sans-serif !important;
    font-size: 0.86rem !important;
    color: var(--gk-text) !important;
    background: var(--gk-cream) !important;
    transition: border-color 0.2s, box-shadow 0.2s !important;
    text-align: right !important;
}
.gk-field-input:focus {
    outline: none !important;
    border-color: var(--gk-maroon) !important;
    background: #fff !important;
    box-shadow: 0 0 0 3px rgba(107,19,19,0.07) !important;
}

.gk-form-actions {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    padding: 18px 22px !important;
    justify-content: flex-end !important;
    background: var(--gk-cream) !important;
    border-top: 1px solid var(--gk-border-light) !important;
}

/* Notice */
.gk-notice {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 13px 18px !important;
    border-radius: var(--gk-r-sm) !important;
    margin-bottom: 16px !important;
    font-family: "Outfit", sans-serif !important;
    font-size: 0.87rem !important;
    font-weight: 500 !important;
}
.gk-notice--success {
    background: #F0FDF4 !important;
    color: var(--gk-green) !important;
    border: 1px solid #BBF7D0 !important;
}

/* =====================================================================
   RESPONSIVE — MOBILE
   ===================================================================== */

@media (max-width: 768px) {
    .woocommerce-account .woocommerce {
        padding: 0 14px !important;
    }

    .woocommerce-MyAccount-navigation {
        margin-bottom: 16px !important;
    }

    .woocommerce-MyAccount-navigation ul li a {
        padding: 12px 16px !important;
        font-size: 0.86rem !important;
    }

    .gk-hero-banner {
        padding: 24px 20px 0 !important;
        border-radius: 12px !important;
    }
    .gk-hero-watermark { font-size: 110px !important; }
    .gk-hero-title { font-size: 1.15rem !important; }

    .gk-stats-grid {
        grid-template-columns: 1fr 1fr !important;
    }
    .gk-stats-grid .gk-stat-tile:last-child {
        grid-column: 1 / -1 !important;
    }

    .gk-booking-card-body {
        padding: 14px 16px !important;
        gap: 10px !important;
    }
    .gk-booking-thumb {
        width: 52px !important;
        height: 52px !important;
    }
    .gk-booking-actions {
        padding: 9px 16px 13px !important;
        gap: 6px !important;
    }
    .gk-action {
        padding: 5px 12px !important;
        font-size: 0.72rem !important;
    }

    .gk-card-header {
        padding: 14px 16px !important;
    }
    .gk-profile-row {
        padding: 12px 16px !important;
    }
    .gk-profile-row-label {
        min-width: 110px !important;
        font-size: 0.82rem !important;
    }
    .gk-profile-row-value { font-size: 0.82rem !important; }

    .gk-field-row {
        flex-direction: column !important;
        align-items: stretch !important;
        padding: 10px 16px !important;
        gap: 6px !important;
    }
    .gk-field-input {
        max-width: 100% !important;
        text-align: left !important;
    }
    .gk-form-actions {
        padding: 14px 16px !important;
    }
}

@media (max-width: 420px) {
    .gk-hero-inner {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 10px !important;
    }
    .gk-booking-title-row {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 5px !important;
    }
    .gk-quick-cta-btns {
        flex-direction: column !important;
        align-items: stretch !important;
    }
    .gk-cta-btn {
        justify-content: center !important;
    }
}

/* =====================================================================
   ORDER VIEW — Premium Booking Detail Page
   ===================================================================== */

.gkvo-wrap {
    display: flex !important;
    flex-direction: column !important;
    gap: 16px !important;
    padding-bottom: 90px !important; /* space for sticky Book Again */
    font-family: "Outfit", sans-serif !important;
}

/* ── Header ── */
.gkvo-header {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    margin-bottom: 4px !important;
}

.gkvo-back {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 36px !important;
    height: 36px !important;
    border-radius: 50% !important;
    background: var(--gk-white) !important;
    border: 1px solid var(--gk-border) !important;
    color: var(--gk-text) !important;
    text-decoration: none !important;
    flex-shrink: 0 !important;
    transition: all 0.18s !important;
}
.gkvo-back:hover {
    background: var(--gk-maroon) !important;
    color: #fff !important;
    border-color: var(--gk-maroon) !important;
}

.gkvo-header-text {
    display: flex !important;
    flex-direction: column !important;
    gap: 5px !important;
}

.gkvo-order-title {
    font-family: "Playfair Display", Georgia, serif !important;
    font-size: 1.25rem !important;
    font-weight: 600 !important;
    color: var(--gk-maroon) !important;
    margin: 0 !important;
    line-height: 1 !important;
}

/* ── Status badges (reuse in order view) ── */
.gkvo-badge {
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    padding: 4px 12px !important;
    border-radius: var(--gk-r-pill) !important;
    font-size: 0.75rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.02em !important;
    width: fit-content !important;
}
.gkvo-badge--green  { background: #DCFCE7 !important; color: var(--gk-green) !important; }
.gkvo-badge--blue   { background: #DBEAFE !important; color: var(--gk-blue) !important; }
.gkvo-badge--amber  { background: #FEF3C7 !important; color: var(--gk-amber) !important; }
.gkvo-badge--red    { background: #FEE2E2 !important; color: var(--gk-red) !important; }
.gkvo-badge--muted  { background: var(--gk-surface-alt) !important; color: var(--gk-text-muted) !important; }

/* ── Ritual Performed Banner ── */
.gkvo-ritual-banner {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    background: var(--gk-white) !important;
    border: 1px solid var(--gk-border) !important;
    border-left: 4px solid var(--gk-green) !important;
    border-radius: var(--gk-r-sm) !important;
    padding: 13px 18px !important;
    font-size: 0.88rem !important;
    font-weight: 500 !important;
    color: var(--gk-text) !important;
    box-shadow: var(--gk-shadow-xs) !important;
}

/* ── Video Section ── */
.gkvo-video-section {
    background: var(--gk-white) !important;
    border: 1px solid var(--gk-border) !important;
    border-top: 3px solid var(--gk-gold) !important;
    border-radius: var(--gk-r) !important;
    overflow: hidden !important;
    box-shadow: var(--gk-shadow-xs) !important;
}

.gkvo-video-thumb {
    position: relative !important;
    cursor: pointer !important;
    aspect-ratio: 16 / 9 !important;
    overflow: hidden !important;
    background: #000 !important;
}

.gkvo-video-thumb img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
    transition: opacity 0.2s !important;
}
.gkvo-video-thumb:hover img { opacity: 0.8 !important; }

.gkvo-play-btn {
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    width: 56px !important;
    height: 56px !important;
    background: rgba(0,0,0,0.65) !important;
    border-radius: 50% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: background 0.2s !important;
}
.gkvo-video-thumb:hover .gkvo-play-btn { background: var(--gk-maroon) !important; }

.gkvo-video-link {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 14px 18px !important;
    color: var(--gk-maroon) !important;
    text-decoration: none !important;
    font-weight: 600 !important;
    font-size: 0.9rem !important;
}

.gkvo-sankalp-skip {
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 10px 18px 14px !important;
    color: var(--gk-maroon) !important;
    text-decoration: none !important;
    font-size: 0.82rem !important;
    font-weight: 500 !important;
    border-top: 1px solid var(--gk-border-light) !important;
}
.gkvo-sankalp-skip:hover { color: var(--gk-maroon-dark) !important; }

/* ── Cards (shared) ── */
.gkvo-card {
    background: var(--gk-white) !important;
    border: 1px solid var(--gk-border) !important;
    border-top: 3px solid var(--gk-gold) !important;
    border-radius: var(--gk-r) !important;
    box-shadow: var(--gk-shadow-xs) !important;
    overflow: hidden !important;
}

.gkvo-card-title {
    font-family: "Playfair Display", Georgia, serif !important;
    font-size: 1.05rem !important;
    font-weight: 600 !important;
    color: var(--gk-maroon) !important;
    margin: 0 !important;
    padding: 18px 20px 0 !important;
}

/* ── Booking Details rows ── */
.gkvo-row {
    padding: 14px 20px !important;
}

.gkvo-row--service {
    display: flex !important;
    align-items: flex-start !important;
    justify-content: space-between !important;
    gap: 12px !important;
    padding-top: 16px !important;
}

.gkvo-service-name {
    font-size: 0.97rem !important;
    font-weight: 600 !important;
    color: var(--gk-text) !important;
    line-height: 1.4 !important;
    flex: 1 !important;
}

.gkvo-service-right {
    flex-shrink: 0 !important;
    text-align: right !important;
}

.gkvo-price {
    font-size: 1rem !important;
    font-weight: 700 !important;
    color: var(--gk-text) !important;
}

.gkvo-paid-label {
    font-size: 0.75rem !important;
    font-weight: 600 !important;
    color: var(--gk-green) !important;
    margin-left: 4px !important;
}

.gkvo-row--sub {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding-top: 0 !important;
}

.gkvo-row-date {
    font-size: 0.76rem !important;
    color: var(--gk-text-light) !important;
}

.gkvo-pay-btn {
    display: inline-flex !important;
    align-items: center !important;
    padding: 6px 16px !important;
    background: var(--gk-green) !important;
    color: #fff !important;
    border-radius: var(--gk-r-pill) !important;
    font-size: 0.78rem !important;
    font-weight: 600 !important;
    text-decoration: none !important;
}

.gkvo-row--info {
    display: flex !important;
    align-items: flex-start !important;
    justify-content: space-between !important;
    gap: 12px !important;
}

.gkvo-row-label {
    font-size: 0.87rem !important;
    font-weight: 600 !important;
    color: var(--gk-text) !important;
    flex-shrink: 0 !important;
    min-width: 120px !important;
}

.gkvo-row-value {
    font-size: 0.87rem !important;
    color: var(--gk-text-muted) !important;
    text-align: right !important;
    flex: 1 !important;
}

.gkvo-not-added {
    color: var(--gk-text-light) !important;
    font-style: italic !important;
}

.gkvo-divider {
    height: 1px !important;
    background: var(--gk-border-light) !important;
    margin: 0 !important;
}

.gkvo-row--action {
    background: var(--gk-cream) !important;
    padding: 12px 20px !important;
}

.gkvo-invoice-link {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    color: var(--gk-maroon) !important;
    font-size: 0.87rem !important;
    font-weight: 600 !important;
    text-decoration: none !important;
}
.gkvo-invoice-link:hover { color: var(--gk-maroon-dark) !important; }

/* ── Timeline ── */
.gkvo-timeline-card .gkvo-card-title {
    padding-bottom: 4px !important;
}

.gkvo-timeline-sub {
    font-size: 0.78rem !important;
    color: var(--gk-text-muted) !important;
    margin: 0 !important;
    padding: 0 20px 14px !important;
}

.gkvo-timeline {
    padding: 6px 0 18px !important;
}

.gkvo-timeline-item {
    display: flex !important;
    gap: 0 !important;
    padding: 0 20px !important;
}

.gkvo-tl-left {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    margin-right: 14px !important;
    flex-shrink: 0 !important;
    padding-top: 2px !important;
}

.gkvo-tl-dot {
    width: 28px !important;
    height: 28px !important;
    border-radius: 50% !important;
    background: var(--gk-surface-alt) !important;
    border: 2px solid var(--gk-border) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
    z-index: 1 !important;
}

.gkvo-tl-dot--done {
    background: var(--gk-green) !important;
    border-color: var(--gk-green) !important;
}

.gkvo-tl-line {
    flex: 1 !important;
    width: 2px !important;
    background: var(--gk-green) !important;
    min-height: 24px !important;
    margin: 4px 0 !important;
    opacity: 0.35 !important;
}

.gkvo-tl-body {
    flex: 1 !important;
    padding-bottom: 22px !important;
    min-width: 0 !important;
}

.gkvo-timeline-item--last .gkvo-tl-body {
    padding-bottom: 0 !important;
}

.gkvo-tl-date {
    font-size: 0.87rem !important;
    font-weight: 700 !important;
    color: var(--gk-text) !important;
    margin: 0 0 3px !important;
}

.gkvo-tl-title {
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    color: var(--gk-text) !important;
    margin: 0 0 3px !important;
    line-height: 1.35 !important;
}

.gkvo-tl-sub {
    font-size: 0.78rem !important;
    color: var(--gk-text-muted) !important;
    margin: 0 0 8px !important;
}

/* Certificate thumbnail */
.gkvo-tl-cert {
    margin-top: 10px !important;
    border-radius: 8px !important;
    overflow: hidden !important;
    width: 140px !important;
    border: 1px solid var(--gk-border) !important;
}
.gkvo-tl-cert img {
    width: 100% !important;
    display: block !important;
}

/* Photo grid */
.gkvo-tl-photos {
    display: flex !important;
    gap: 8px !important;
    margin-top: 10px !important;
    flex-wrap: wrap !important;
}

.gkvo-tl-photo-wrap {
    width: 72px !important;
    height: 72px !important;
    border-radius: 8px !important;
    overflow: hidden !important;
    flex-shrink: 0 !important;
    border: 1px solid var(--gk-border) !important;
    display: block !important;
}
.gkvo-tl-photo-wrap img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
}

/* Video thumbnail in timeline */
.gkvo-tl-video {
    position: relative !important;
    margin-top: 10px !important;
    border-radius: 10px !important;
    overflow: hidden !important;
    cursor: pointer !important;
    background: #000 !important;
    aspect-ratio: 16 / 9 !important;
    max-width: 320px !important;
}
.gkvo-tl-video img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
    transition: opacity 0.2s !important;
}
.gkvo-tl-video:hover img { opacity: 0.8 !important; }

.gkvo-tl-play {
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    width: 44px !important;
    height: 44px !important;
    background: rgba(0,0,0,0.6) !important;
    border-radius: 50% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}
.gkvo-tl-video:hover .gkvo-tl-play { background: var(--gk-maroon) !important; }

/* ── Book Again — static card on desktop, sticky on mobile ── */
.gkvo-book-again {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px !important;
    padding: 16px 24px !important;
    background: var(--gk-maroon) !important;
    color: #fff !important;
    font-family: "Outfit", sans-serif !important;
    font-size: 1rem !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    letter-spacing: 0.02em !important;
    transition: background 0.2s, box-shadow 0.2s !important;
    /* Desktop: looks like a card button */
    border-radius: var(--gk-r) !important;
    box-shadow: var(--gk-shadow-md) !important;
    margin-top: 4px !important;
}
.gkvo-book-again:hover {
    background: var(--gk-maroon-dark) !important;
    color: #fff !important;
    box-shadow: 0 8px 28px rgba(107,19,19,0.35) !important;
}

/* Desktop: wrap needs no bottom padding */
@media (min-width: 769px) {
    .gkvo-wrap {
        padding-bottom: 0 !important;
    }
}

/* Mobile only: fix it to the bottom of the screen */
@media (max-width: 768px) {
    .gkvo-book-again {
        position: fixed !important;
        bottom: 0 !important;
        left: 0 !important;
        right: 0 !important;
        z-index: 9999 !important;
        border-radius: 0 !important;
        box-shadow: 0 -4px 20px rgba(107,19,19,0.25) !important;
        margin-top: 0 !important;
    }
}

/* ── Responsive ── */
@media (max-width: 600px) {
    .gkvo-row--service { flex-direction: column !important; gap: 6px !important; }
    .gkvo-service-right { text-align: left !important; }
    .gkvo-tl-video { max-width: 100% !important; }
    .gkvo-tl-photo-wrap { width: 64px !important; height: 64px !important; }
}
'; }
}

new GK_My_Account_V4();
