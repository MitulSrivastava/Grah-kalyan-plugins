<?php
/**
 * Plugin Name: Grah Kalyan Dispatcher
 * Plugin URI: https://grahkalyan.com
 * Description: Full Pandit dispatch system — assignment, dashboard, proof workflow, admin workload view.
 * Version: 6.1.0
 * Author: Grah Kalyan
 * Text Domain: grah-kalyan-dispatcher
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── Manager WhatsApp (country code + number, digits only) ────────────────────
define( 'GK_MANAGER_WHATSAPP', '919999999999' );

// ── Plugin file path (used by revenue class for activation hook) ─────────────
define( 'GK_DISPATCHER_FILE', __FILE__ );

// ── Load revenue sharing module ──────────────────────────────────────────────
require_once plugin_dir_path( __FILE__ ) . 'includes/class-gk-revenue.php';

// ── Meta key constants ───────────────────────────────────────────────────────
define( 'GK_META_PANDIT',       '_assigned_pandit_id' );
define( 'GK_META_DONE',         '_pooja_done' );
define( 'GK_META_DONE_AT',      '_pooja_done_at' );
define( 'GK_META_PROOF_RECV',   '_proof_received' );
define( 'GK_META_PROOF_RECV_AT','_proof_received_at' );
define( 'GK_META_PUJA_DATE',    'puja_date' );   // checkout field key — adjust if different
define( 'GK_META_PUJA_TIME',    'puja_time' );   // checkout field key — adjust if different
define( 'GK_META_SANKALP_EXTRA','_extra_sankalps' ); // JSON array of additional sankalps

class Grah_Kalyan_Dispatcher {

    public function __construct() {
        // ── Admin meta box ───────────────────────────────────────────────────
        add_action( 'add_meta_boxes',                      [ $this, 'add_assign_meta_box' ] );
        add_action( 'woocommerce_process_shop_order_meta', [ $this, 'save_assigned_pandit' ] );
        add_action( 'woocommerce_after_order_object_save', [ $this, 'save_assigned_pandit_hpos' ], 10, 1 );

        // ── Filter orders by Pandit in WC admin orders list ─────────────────
        add_filter( 'woocommerce_order_list_table_restrict_manage_orders', [ $this, 'render_pandit_filter_dropdown' ], 10, 1 );
        add_filter( 'woocommerce_order_query_args',  [ $this, 'apply_pandit_filter_to_query' ], 10, 1 );
        // Classic orders screen (non-HPOS)
        add_action( 'restrict_manage_posts',         [ $this, 'render_pandit_filter_classic' ] );
        add_filter( 'request',                       [ $this, 'apply_pandit_filter_classic' ] );

        // ── Bulk assignment on WC orders list ────────────────────────────────
        add_filter( 'bulk_actions-edit-shop_order',              [ $this, 'register_bulk_action' ] );
        add_filter( 'bulk_actions-woocommerce_page_wc-orders',   [ $this, 'register_bulk_action' ] );
        add_filter( 'handle_bulk_actions-edit-shop_order',       [ $this, 'handle_bulk_action' ], 10, 3 );
        add_filter( 'handle_bulk_actions-woocommerce_page_wc-orders', [ $this, 'handle_bulk_action' ], 10, 3 );
        add_action( 'admin_notices',                             [ $this, 'bulk_action_admin_notice' ] );
        add_action( 'restrict_manage_posts',                     [ $this, 'render_bulk_pandit_select' ] );
        add_action( 'admin_footer-edit.php',                     [ $this, 'render_bulk_pandit_select_hpos' ] );

        // ── Proof received (admin marks proof sent to customer) ──────────────
        add_action( 'wp_ajax_gk_mark_proof_received', [ $this, 'ajax_mark_proof_received' ] );

        // ── Custom order actions in WC order dropdown ────────────────────────
        add_filter( 'woocommerce_order_actions',        [ $this, 'add_custom_order_actions' ] );
        add_action( 'woocommerce_order_action_gk_mark_proof_sent',    [ $this, 'order_action_mark_proof_sent' ] );
        add_action( 'woocommerce_order_action_gk_video_shared',       [ $this, 'order_action_video_shared' ] );
        add_action( 'woocommerce_order_action_gk_prasad_dispatched',  [ $this, 'order_action_prasad_dispatched' ] );
        add_action( 'woocommerce_order_action_gk_prasad_delivered',   [ $this, 'order_action_prasad_delivered' ] );

        // ── Admin workload page ──────────────────────────────────────────────
        add_action( 'admin_menu', [ $this, 'register_admin_workload_page' ] );

        // ── Custom order status ──────────────────────────────────────────────
        add_action( 'init',              [ $this, 'register_ritual_completed_status' ] );
        add_filter( 'wc_order_statuses', [ $this, 'add_ritual_completed_to_order_statuses' ] );

        // ── AJAX: pandit marks pooja done ────────────────────────────────────
        add_action( 'wp_ajax_gk_mark_pooja_done', [ $this, 'ajax_mark_pooja_done' ] );

        // ── Shortcodes ───────────────────────────────────────────────────────
        add_shortcode( 'pandit_dashboard', [ $this, 'render_pandit_dashboard' ] );
        add_shortcode( 'pandit_task_list', [ $this, 'render_pandit_dashboard' ] );

        // ── Redirect vendors from wp-admin ───────────────────────────────────
        add_action( 'admin_init', [ $this, 'redirect_vendor_from_admin' ] );

        // ── Activation ───────────────────────────────────────────────────────
        register_activation_hook( __FILE__, [ $this, 'create_dashboard_page' ] );
        register_activation_hook( __FILE__, [ $this, 'create_pandit_role' ] );
        register_activation_hook( __FILE__, [ $this, 'register_settlement_cpt_flush' ] );

        // ── Revenue sharing module ────────────────────────────────────────────
        new GK_Revenue();

        // ── Settlement CPT ────────────────────────────────────────────────────
        add_action( 'init', [ $this, 'register_settlement_cpt' ] );

        // ── Assets ───────────────────────────────────────────────────────────
        add_action( 'wp_enqueue_scripts',    [ $this, 'enqueue_frontend_assets' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );

        // ── Privacy ──────────────────────────────────────────────────────────
        add_filter( 'wcfm_allow_customer_billing_details',  '__return_false' );
        add_filter( 'wcfm_allow_customer_shipping_details', '__return_false' );
        add_filter( 'wcfm_is_allow_order_customer_details', '__return_false' );
        add_filter( 'wcfm_allow_view_customer_email',       '__return_false' );
        add_filter( 'wcfm_allow_view_customer_phone',       '__return_false' );
    }

    // =========================================================================
    // REDIRECT VENDOR FROM WP-ADMIN
    // =========================================================================

    public function redirect_vendor_from_admin() {
        if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) return;
        $user = wp_get_current_user();
        if ( ! array_intersect( [ 'wcfm_vendor', 'pandit' ], (array) $user->roles ) ) return;
        $script = isset( $_SERVER['SCRIPT_NAME'] ) ? basename( sanitize_text_field( wp_unslash( $_SERVER['SCRIPT_NAME'] ) ) ) : '';
        if ( in_array( $script, [ 'admin-ajax.php', 'admin-post.php' ], true ) ) return;
        wp_safe_redirect( home_url( '/pandit-dashboard/' ) );
        exit;
    }

    // =========================================================================
    // ADMIN: ASSIGN PANDIT META BOX
    // =========================================================================

    public function add_assign_meta_box() {
        foreach ( [ 'shop_order', 'woocommerce_page_wc-orders' ] as $screen ) {
            add_meta_box( 'gk_assign_pandit', '🕉️ Assign to Pandit', [ $this, 'render_assign_meta_box' ], $screen, 'side', 'high' );
        }
    }

    public function render_assign_meta_box( $post_or_order ) {
        $order = ( $post_or_order instanceof WC_Order ) ? $post_or_order : wc_get_order( $post_or_order->ID );
        if ( ! $order ) return;
        $assigned_id  = (int) $order->get_meta( GK_META_PANDIT, true );
        $done         = $order->get_meta( GK_META_DONE, true );
        $proof_recv   = $order->get_meta( GK_META_PROOF_RECV, true );
        $vendors      = get_users( [ 'role__in' => [ 'wcfm_vendor', 'pandit' ] ] );
        wp_nonce_field( 'gk_assign_pandit_nonce_action', 'gk_assign_pandit_nonce' );
        ?>
        <p><strong>Select Pandit:</strong></p>
        <select name="gk_assigned_pandit" style="width:100%;margin-bottom:8px;">
            <option value="0">— Unassigned —</option>
            <?php foreach ( $vendors as $v ) : ?>
                <option value="<?php echo esc_attr( $v->ID ); ?>" <?php selected( $assigned_id, $v->ID ); ?>>
                    <?php echo esc_html( $v->display_name ); ?> (#<?php echo esc_html( $v->ID ); ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <p style="color:#666;font-size:11px;margin:0 0 8px;">Pandit sees Sankalp details only. No customer contact info.</p>
        <?php if ( $assigned_id ) :
            $done_at     = $order->get_meta( GK_META_DONE_AT, true );
            $recv_at     = $order->get_meta( GK_META_PROOF_RECV_AT, true );
        ?>
        <div style="background:#f9f9f9;border-radius:6px;padding:10px;font-size:12px;line-height:1.8;">
            <strong>Pandit Status:</strong> <?php echo $done ? '✅ Pooja Done' : '⏳ Pending'; ?><br>
            <?php if ( $done_at ) : ?><strong>Done At:</strong> <?php echo esc_html( $this->format_ist( $done_at ) ); ?><br><?php endif; ?>
            <strong>Proof Sent to Customer:</strong> <?php echo $proof_recv ? '✅ Yes' : '❌ Not yet'; ?><br>
            <?php if ( $recv_at ) : ?><strong>Sent At:</strong> <?php echo esc_html( $this->format_ist( $recv_at ) ); ?><?php endif; ?>
        </div>
        <?php if ( $done && ! $proof_recv ) : ?>
        <button type="button" id="gk-mark-proof-recv"
            data-order-id="<?php echo esc_attr( $order->get_id() ); ?>"
            data-nonce="<?php echo esc_attr( wp_create_nonce( 'gk_proof_received_nonce' ) ); ?>"
            style="margin-top:10px;background:#059669;color:#fff;border:none;padding:8px 16px;border-radius:6px;cursor:pointer;width:100%;font-weight:600;">
            ✅ Mark Proof Sent to Customer
        </button>
        <?php endif; ?>
        <?php endif; ?>
        <?php
    }

    public function save_assigned_pandit( $order_id ) {
        if ( ! isset( $_POST['gk_assign_pandit_nonce'] ) ) return;
        if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gk_assign_pandit_nonce'] ) ), 'gk_assign_pandit_nonce_action' ) ) return;
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
        $order = wc_get_order( absint( $order_id ) );
        if ( ! $order ) return;
        $this->do_assign( $order, absint( $_POST['gk_assigned_pandit'] ?? 0 ) );
    }

    public function save_assigned_pandit_hpos( WC_Order $order ) {
        if ( ! is_admin() || ! isset( $_POST['gk_assign_pandit_nonce'] ) ) return;
        if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gk_assign_pandit_nonce'] ) ), 'gk_assign_pandit_nonce_action' ) ) return;
        remove_action( 'woocommerce_after_order_object_save', [ $this, 'save_assigned_pandit_hpos' ], 10 );
        $this->do_assign( $order, absint( $_POST['gk_assigned_pandit'] ?? 0 ) );
        add_action( 'woocommerce_after_order_object_save', [ $this, 'save_assigned_pandit_hpos' ], 10, 1 );
    }

    private function do_assign( WC_Order $order, int $pandit_id ) {
        if ( $pandit_id > 0 ) {
            $pandit = get_userdata( $pandit_id );
            $order->update_meta_data( GK_META_PANDIT, $pandit_id );
            $order->add_order_note( sprintf( 'Assigned to Pandit: %s (ID #%d)', $pandit ? $pandit->display_name : 'Unknown', $pandit_id ) );
        } else {
            $order->delete_meta_data( GK_META_PANDIT );
            $order->add_order_note( 'Pandit assignment removed.' );
        }
        $order->save();
    }

    // =========================================================================
    // FILTER ORDERS BY PANDIT (HPOS + Classic)
    // =========================================================================

    /**
     * HPOS: Renders the "Filter by Pandit" dropdown in the orders list toolbar.
     * Hook: woocommerce_order_list_table_restrict_manage_orders
     */
    public function render_pandit_filter_dropdown( $order_type ) {
        $vendors     = get_users( [ 'role__in' => [ 'wcfm_vendor', 'pandit' ] ] );
        $selected    = isset( $_GET['gk_filter_pandit'] ) ? absint( $_GET['gk_filter_pandit'] ) : 0;
        ?>
        <select name="gk_filter_pandit" id="gk_filter_pandit">
            <option value="0">🕉️ Filter by Pandit</option>
            <?php foreach ( $vendors as $v ) : ?>
                <option value="<?php echo esc_attr( $v->ID ); ?>" <?php selected( $selected, $v->ID ); ?>>
                    <?php echo esc_html( $v->display_name ); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php
    }

    /**
     * HPOS: Applies the pandit filter to the WC order query.
     * Hook: woocommerce_order_query_args
     */
    public function apply_pandit_filter_to_query( $query_args ) {
        $pandit_id = isset( $_GET['gk_filter_pandit'] ) ? absint( $_GET['gk_filter_pandit'] ) : 0;
        if ( ! $pandit_id ) return $query_args;

        if ( ! isset( $query_args['meta_query'] ) ) {
            $query_args['meta_query'] = [];
        }
        $query_args['meta_query'][] = [
            'key'     => GK_META_PANDIT,
            'value'   => $pandit_id,
            'compare' => '=',
            'type'    => 'NUMERIC',
        ];
        return $query_args;
    }

    /**
     * Classic orders (non-HPOS): Renders the dropdown above the orders table.
     * Hook: restrict_manage_posts
     */
    public function render_pandit_filter_classic() {
        global $post_type;
        if ( 'shop_order' !== $post_type ) return;
        $vendors  = get_users( [ 'role__in' => [ 'wcfm_vendor', 'pandit' ] ] );
        $selected = isset( $_GET['gk_filter_pandit'] ) ? absint( $_GET['gk_filter_pandit'] ) : 0;
        ?>
        <select name="gk_filter_pandit">
            <option value="0">🕉️ Filter by Pandit</option>
            <?php foreach ( $vendors as $v ) : ?>
                <option value="<?php echo esc_attr( $v->ID ); ?>" <?php selected( $selected, $v->ID ); ?>>
                    <?php echo esc_html( $v->display_name ); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php
    }

    /**
     * Classic orders (non-HPOS): Modifies the WP_Query to filter by pandit meta.
     * Hook: request
     */
    public function apply_pandit_filter_classic( $vars ) {
        global $pagenow, $post_type;
        if ( 'edit.php' !== $pagenow || 'shop_order' !== ( $vars['post_type'] ?? '' ) ) return $vars;
        $pandit_id = isset( $_GET['gk_filter_pandit'] ) ? absint( $_GET['gk_filter_pandit'] ) : 0;
        if ( ! $pandit_id ) return $vars;

        $vars['meta_key']   = GK_META_PANDIT;
        $vars['meta_value'] = $pandit_id;
        return $vars;
    }

    // =========================================================================
    // BULK ASSIGNMENT
    // =========================================================================

    public function register_bulk_action( $actions ) {
        $vendors = get_users( [ 'role__in' => [ 'wcfm_vendor', 'pandit' ] ] );
        foreach ( $vendors as $v ) {
            $actions[ 'gk_assign_' . $v->ID ] = '🕉️ Assign to: ' . $v->display_name;
        }
        return $actions;
    }

    /** Dropdown rendered above the orders table for classic orders screen */
    public function render_bulk_pandit_select() {
        global $post_type;
        if ( 'shop_order' !== $post_type ) return;
        $vendors = get_users( [ 'role__in' => [ 'wcfm_vendor', 'pandit' ] ] );
        if ( empty( $vendors ) ) return;
        ?>
        <select name="gk_bulk_pandit_id" id="gk_bulk_pandit_id" style="margin-left:4px;">
            <option value="0">— Select Pandit for Bulk Assign —</option>
            <?php foreach ( $vendors as $v ) : ?>
                <option value="<?php echo esc_attr( $v->ID ); ?>"><?php echo esc_html( $v->display_name ); ?></option>
            <?php endforeach; ?>
        </select>
        <?php
    }

    /** Same dropdown for HPOS orders screen (injected via footer JS) */
    public function render_bulk_pandit_select_hpos() {
        $screen = get_current_screen();
        if ( ! $screen || $screen->id !== 'woocommerce_page_wc-orders' ) return;
        $vendors = get_users( [ 'role__in' => [ 'wcfm_vendor', 'pandit' ] ] );
        if ( empty( $vendors ) ) return;
        $options = '<option value="0">— Select Pandit for Bulk Assign —</option>';
        foreach ( $vendors as $v ) {
            $options .= '<option value="' . esc_attr( $v->ID ) . '">' . esc_html( $v->display_name ) . '</option>';
        }
        echo '<script>
        jQuery(function($){
            var sel = $("<select name=\"gk_bulk_pandit_id\" id=\"gk_bulk_pandit_id\" style=\"margin-left:4px;\">' . esc_js( $options ) . '</select>");
            $(".wc-actions-button, .bulkactions").first().after(sel);
        });
        </script>';
    }

    public function handle_bulk_action( $redirect_url, $action, $order_ids ) {
        if ( strpos( $action, 'gk_assign_' ) !== 0 ) return $redirect_url;
        $pandit_id = (int) str_replace( 'gk_assign_', '', $action );
        if ( ! $pandit_id ) return $redirect_url;
        $count = 0;
        foreach ( $order_ids as $order_id ) {
            $order = wc_get_order( absint( $order_id ) );
            if ( $order ) {
                $this->do_assign( $order, $pandit_id );
                $count++;
            }
        }
        return add_query_arg( [ 'gk_bulk_assigned' => $count, 'gk_pandit_id' => $pandit_id ], $redirect_url );
    }

    public function bulk_action_admin_notice() {
        if ( empty( $_GET['gk_bulk_assigned'] ) ) return;
        $count     = absint( $_GET['gk_bulk_assigned'] );
        $pandit_id = absint( $_GET['gk_pandit_id'] ?? 0 );
        $pandit    = $pandit_id ? get_userdata( $pandit_id ) : null;
        printf(
            '<div class="notice notice-success is-dismissible"><p>✅ <strong>%d order(s)</strong> assigned to <strong>%s</strong>.</p></div>',
            $count,
            $pandit ? esc_html( $pandit->display_name ) : 'Pandit'
        );
    }

    // =========================================================================
    // AJAX: PROOF RECEIVED (admin marks proof sent to customer)
    // =========================================================================

    public function ajax_mark_proof_received() {
        check_ajax_referer( 'gk_proof_received_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_woocommerce' ) ) wp_send_json_error( 'Unauthorized.' );
        $order_id = absint( $_POST['order_id'] ?? 0 );
        $order    = wc_get_order( $order_id );
        if ( ! $order ) wp_send_json_error( 'Order not found.' );
        $order->update_meta_data( GK_META_PROOF_RECV,    '1' );
        $order->update_meta_data( GK_META_PROOF_RECV_AT, current_time( 'mysql' ) );
        $order->add_order_note( 'Manager confirmed: ritual proof sent to customer via WhatsApp.' );
        $order->update_status( 'completed', 'Order completed after proof delivery.' );
        $order->save();
        // Fire earning calculation
        do_action( 'gk_proof_received', $order );
        wp_send_json_success( [ 'message' => 'Proof marked as received and order completed.' ] );
    }

    // =========================================================================
    // CUSTOM ORDER ACTIONS (appear in "Order Actions" dropdown on order edit page)
    // =========================================================================

    public function add_custom_order_actions( $actions ) {
        global $theorder;
        if ( ! $theorder ) return $actions;

        $done       = $theorder->get_meta( GK_META_DONE, true );
        $proof_recv = $theorder->get_meta( GK_META_PROOF_RECV, true );

        if ( $done && ! $proof_recv ) {
            $actions['gk_mark_proof_sent'] = '✅ GK: Mark Proof Sent to Customer';
        }

        // ── Communication actions — always visible ─────────────────────────────
        $actions['gk_video_shared']      = '📹 GK: Video Shared via WhatsApp';
        $actions['gk_prasad_dispatched'] = '📦 GK: Prasad Box Dispatched';
        $actions['gk_prasad_delivered']  = '🎁 GK: Prasad Box Delivered';

        return $actions;
    }

    public function order_action_mark_proof_sent( WC_Order $order ) {
        $order->update_meta_data( GK_META_PROOF_RECV,    '1' );
        $order->update_meta_data( GK_META_PROOF_RECV_AT, current_time( 'mysql' ) );
        $order->add_order_note( 'Manager confirmed: ritual proof sent to customer via WhatsApp. [via Order Action]' );
        $order->update_status( 'completed', 'Order completed after proof delivery.' );
        $order->save();
        do_action( 'gk_proof_received', $order );
    }

    // =========================================================================
    // CUSTOM ORDER ACTIONS — COMMUNICATION (Video / Prasad)
    // =========================================================================

    /**
     * Admin triggered: Video has been shared with customer via WhatsApp.
     * Adds a customer-visible note (triggers WC customer note email) + sends admin copy.
     */
    public function order_action_video_shared( WC_Order $order ) {
        $msg = '📹 Your pooja video has been shared with you via WhatsApp. Please check your WhatsApp messages. 🙏 — Team Grah Kalyan';
        $order->add_order_note( $msg, 1 ); // 1 = customer-visible → triggers WC customer note email
        $this->gk_send_admin_action_email(
            $order,
            '📹 Video Shared via WhatsApp — Order #' . $order->get_id(),
            $msg
        );
    }

    /**
     * Admin triggered: Prasad box has been dispatched.
     * Adds a customer-visible note (triggers WC customer note email) + sends admin copy.
     */
    public function order_action_prasad_dispatched( WC_Order $order ) {
        $msg = '📦 Your Prasad box has been dispatched and is on its way to you! You will receive it soon. 🙏 — Team Grah Kalyan';
        $order->add_order_note( $msg, 1 );
        $this->gk_send_admin_action_email(
            $order,
            '📦 Prasad Box Dispatched — Order #' . $order->get_id(),
            $msg
        );
    }

    /**
     * Admin triggered: Prasad box has been delivered.
     * Adds a customer-visible note (triggers WC customer note email) + sends admin copy.
     */
    public function order_action_prasad_delivered( WC_Order $order ) {
        $msg = '🎁 Your Prasad box has been delivered. We hope you received it safely and the blessings of the pooja fill your home with peace and prosperity. 🙏 — Team Grah Kalyan';
        $order->add_order_note( $msg, 1 );
        $this->gk_send_admin_action_email(
            $order,
            '🎁 Prasad Box Delivered — Order #' . $order->get_id(),
            $msg
        );
    }

    /**
     * Send a confirmation email to the admin after a custom order action is triggered.
     * The customer email is handled by WooCommerce via the customer-visible note.
     *
     * @param WC_Order $order
     * @param string   $subject
     * @param string   $note_text
     */
    private function gk_send_admin_action_email( WC_Order $order, string $subject, string $note_text ) {
        $admin_email  = get_option( 'admin_email' ); // Uses WP Settings → General → Administration Email Address
        $order_id     = $order->get_id();
        $order_url    = admin_url( 'admin.php?page=wc-orders&action=edit&id=' . $order_id );
        $customer     = $order->get_formatted_billing_full_name() ?: $order->get_billing_email();
        $puja         = implode( ', ', array_map( fn( $i ) => $i->get_name(), $order->get_items() ) );
        $billing_name = $order->get_billing_full_name();

        $body = '
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><style>
body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:#f4f4f4;margin:0;padding:20px;}
.wrap{background:#fff;max-width:560px;margin:0 auto;border-radius:10px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.1);}
.hdr{background:linear-gradient(135deg,#6B1313,#8B1A1A);padding:24px 28px;}
.hdr h2{color:#F4A623;margin:0 0 4px;font-size:1.1em;}
.hdr p{color:rgba(255,255,255,.7);margin:0;font-size:.85em;}
.body{padding:24px 28px;}
.info-row{display:flex;justify-content:space-between;border-bottom:1px solid #F3F4F6;padding:8px 0;font-size:.9em;}
.info-row:last-child{border-bottom:none;}
.label{color:#6B7280;}
.value{font-weight:600;color:#1F2937;}
.note-box{background:#FFF9F1;border-left:4px solid #F4A623;padding:12px 16px;border-radius:0 6px 6px 0;margin:16px 0;font-size:.9em;color:#3D2020;}
.btn{display:inline-block;background:#6B1313;color:#fff;padding:11px 22px;border-radius:6px;text-decoration:none;font-weight:600;font-size:.88em;margin-top:16px;}
.footer{background:#FAFAF8;padding:14px 28px;text-align:center;font-size:.78em;color:#9CA3AF;}
</style></head>
<body>
<div class="wrap">
  <div class="hdr">
    <h2>🕉️ Grah Kalyan — Order Action Triggered</h2>
    <p>' . esc_html( $subject ) . '</p>
  </div>
  <div class="body">
    <div class="info-row"><span class="label">Order</span><span class="value">#' . esc_html( $order_id ) . '</span></div>
    <div class="info-row"><span class="label">Puja</span><span class="value">' . esc_html( $puja ) . '</span></div>
    <div class="info-row"><span class="label">Customer</span><span class="value">' . esc_html( $billing_name ) . '</span></div>
    <div class="info-row"><span class="label">Customer Email</span><span class="value">' . esc_html( $order->get_billing_email() ) . '</span></div>
    <div class="note-box"><strong>Note sent to customer:</strong><br>' . esc_html( $note_text ) . '</div>
    <a href="' . esc_url( $order_url ) . '" class="btn">View Order in Admin</a>
  </div>
  <div class="footer">This is an automated notification from Grah Kalyan WooCommerce.</div>
</div>
</body></html>';

        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            'From: Grah Kalyan <noreply@grahkalyan.com>',
        ];

        wp_mail( $admin_email, $subject, $body, $headers );
    }

    // =========================================================================
    // ADMIN WORKLOAD PAGE
    // =========================================================================

    public function register_admin_workload_page() {
        add_submenu_page(
            'woocommerce',
            'Pandit Workload',
            '🕉️ Pandit Workload',
            'manage_woocommerce',
            'gk-pandit-workload',
            [ $this, 'render_admin_workload_page' ]
        );
    }

    public function render_admin_workload_page() {
        $vendors = get_users( [ 'role__in' => [ 'wcfm_vendor', 'pandit' ] ] );

        // Collect all data first
        $pandit_data = [];
        $total_pending_all = 0;
        $total_done_all    = 0;
        $total_completed_all = 0;

        foreach ( $vendors as $v ) {
            $meta_q = [ [ 'key' => GK_META_PANDIT, 'value' => $v->ID, 'compare' => '=', 'type' => 'NUMERIC' ] ];
            $active     = wc_get_orders( [ 'limit' => -1, 'status' => [ 'processing', 'on-hold', 'ritual-completed' ], 'meta_query' => $meta_q ] );
            $completed  = wc_get_orders( [ 'limit' => -1, 'status' => [ 'completed' ], 'meta_query' => $meta_q ] );
            $pending    = array_filter( $active, fn( $o ) => ! $o->get_meta( GK_META_DONE, true ) );
            $done_ns    = array_filter( $active, fn( $o ) => $o->get_meta( GK_META_DONE, true ) && ! $o->get_meta( GK_META_PROOF_RECV, true ) );
            $total      = count( $pending ) + count( $done_ns ) + count( $completed );
            $total_pending_all   += count( $pending );
            $total_done_all      += count( $done_ns );
            $total_completed_all += count( $completed );

            // Recent orders (last 3)
            $recent = array_slice( array_merge( array_values( $active ), $completed ), 0, 3 );

            $pandit_data[] = [
                'user'      => $v,
                'pending'   => count( $pending ),
                'done_ns'   => count( $done_ns ),
                'completed' => count( $completed ),
                'total'     => $total,
                'recent'    => $recent,
            ];
        }

        // Sort by pending desc
        usort( $pandit_data, fn( $a, $b ) => $b['pending'] - $a['pending'] );

        ?>
        <div class="wrap gk-admin-wrap">
        <style>
        .gk-admin-wrap{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;max-width:1100px;}
        .gk-admin-header{background:linear-gradient(135deg,#6B1313,#8B1A1A);border-radius:12px;padding:24px 28px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;}
        .gk-admin-header h1{color:#fff;margin:0;font-size:1.5em;display:flex;align-items:center;gap:10px;}
        .gk-admin-header p{color:rgba(255,255,255,.7);margin:4px 0 0;font-size:.9em;}
        .gk-summary-bar{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px;}
        .gk-sum-card{background:#fff;border-radius:10px;padding:18px 16px;text-align:center;border:1px solid #E5E7EB;box-shadow:0 1px 4px rgba(0,0,0,.06);}
        .gk-sum-num{display:block;font-size:2em;font-weight:700;line-height:1;}
        .gk-sum-lbl{display:block;font-size:.75em;color:#6B7280;margin-top:4px;text-transform:uppercase;letter-spacing:.05em;}
        .gk-sum-orange .gk-sum-num{color:#C2410C;}
        .gk-sum-blue .gk-sum-num{color:#1D4ED8;}
        .gk-sum-green .gk-sum-num{color:#15803D;}
        .gk-sum-maroon .gk-sum-num{color:#6B1313;}
        .gk-pandit-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:18px;}
        .gk-pandit-card{background:#fff;border-radius:12px;border:1px solid #E5E7EB;box-shadow:0 2px 8px rgba(0,0,0,.06);overflow:hidden;}
        .gk-pc-header{background:linear-gradient(to right,#FFF9F1,#fff);padding:16px 18px;border-bottom:1px solid #F3F4F6;display:flex;align-items:center;gap:12px;}
        .gk-pc-avatar{width:42px;height:42px;border-radius:50%;background:#6B1313;color:#F4A623;display:flex;align-items:center;justify-content:center;font-size:1.2em;font-weight:700;flex-shrink:0;}
        .gk-pc-name{font-weight:700;color:#1F2937;font-size:1em;}
        .gk-pc-email{font-size:.78em;color:#9CA3AF;}
        .gk-pc-stats{display:grid;grid-template-columns:repeat(3,1fr);border-bottom:1px solid #F3F4F6;}
        .gk-pc-stat{padding:12px 8px;text-align:center;border-right:1px solid #F3F4F6;}
        .gk-pc-stat:last-child{border-right:none;}
        .gk-pc-stat-num{display:block;font-size:1.5em;font-weight:700;line-height:1;}
        .gk-pc-stat-lbl{display:block;font-size:.68em;color:#9CA3AF;margin-top:3px;text-transform:uppercase;letter-spacing:.04em;}
        .gk-pc-stat-pending .gk-pc-stat-num{color:#C2410C;}
        .gk-pc-stat-done .gk-pc-stat-num{color:#1D4ED8;}
        .gk-pc-stat-comp .gk-pc-stat-num{color:#15803D;}
        .gk-pc-recent{padding:12px 18px;}
        .gk-pc-recent-title{font-size:.72em;font-weight:600;color:#9CA3AF;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;}
        .gk-pc-order-row{display:flex;align-items:center;justify-content:space-between;padding:6px 0;border-bottom:1px solid #F9FAFB;font-size:.82em;}
        .gk-pc-order-row:last-child{border-bottom:none;}
        .gk-pc-order-id{font-weight:600;color:#374151;}
        .gk-pc-order-puja{color:#6B7280;flex:1;padding:0 8px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:140px;}
        .gk-pc-order-status{padding:2px 8px;border-radius:50px;font-size:.75em;font-weight:600;}
        .gk-status-pending{background:#FEF3C7;color:#92400E;}
        .gk-status-done{background:#DBEAFE;color:#1E40AF;}
        .gk-status-completed{background:#DCFCE7;color:#166534;}
        .gk-pc-actions{padding:12px 18px;background:#FAFAF8;display:flex;gap:8px;flex-wrap:wrap;}
        .gk-pc-btn{display:inline-block;padding:7px 14px;border-radius:6px;font-size:.8em;font-weight:600;text-decoration:none;border:none;cursor:pointer;}
        .gk-pc-btn-primary{background:#6B1313;color:#fff;}
        .gk-pc-btn-primary:hover{background:#8B1A1A;color:#fff;}
        .gk-pc-btn-outline{background:#fff;color:#6B1313;border:1.5px solid #6B1313;}
        .gk-pc-btn-outline:hover{background:#FFF9F1;color:#6B1313;}
        .gk-no-pandits{background:#fff;border-radius:12px;padding:40px;text-align:center;color:#9CA3AF;border:1px solid #E5E7EB;}
        @media(max-width:700px){.gk-summary-bar{grid-template-columns:1fr 1fr;}.gk-pandit-grid{grid-template-columns:1fr;}}
        </style>

        <!-- Header -->
        <div class="gk-admin-header">
            <div>
                <h1>🕉️ Pandit Workload Overview</h1>
                <p>Live view of all Pandits' assignments — <?php echo date_i18n( 'd M Y, g:i a' ); ?> IST</p>
            </div>
            <a href="<?php echo esc_url( admin_url( 'user-new.php' ) ); ?>" class="button button-primary">+ Add New Pandit</a>
        </div>

        <!-- Summary Bar -->
        <div class="gk-summary-bar">
            <div class="gk-sum-card gk-sum-maroon">
                <span class="gk-sum-num"><?php echo count( $vendors ); ?></span>
                <span class="gk-sum-lbl">Total Pandits</span>
            </div>
            <div class="gk-sum-card gk-sum-orange">
                <span class="gk-sum-num"><?php echo $total_pending_all; ?></span>
                <span class="gk-sum-lbl">Total Pending</span>
            </div>
            <div class="gk-sum-card gk-sum-blue">
                <span class="gk-sum-num"><?php echo $total_done_all; ?></span>
                <span class="gk-sum-lbl">Done, Proof Pending</span>
            </div>
            <div class="gk-sum-card gk-sum-green">
                <span class="gk-sum-num"><?php echo $total_completed_all; ?></span>
                <span class="gk-sum-lbl">Fully Completed</span>
            </div>
        </div>

        <?php if ( empty( $pandit_data ) ) : ?>
            <div class="gk-no-pandits">
                <p style="font-size:2em;margin:0 0 10px;">🕉️</p>
                <p>No Pandits found. Add users with the <strong>wcfm_vendor</strong> or <strong>pandit</strong> role.</p>
                <a href="<?php echo esc_url( admin_url( 'user-new.php' ) ); ?>" class="button button-primary" style="margin-top:12px;">Add Pandit</a>
            </div>
        <?php else : ?>
        <div class="gk-pandit-grid">
        <?php foreach ( $pandit_data as $pd ) :
            $v = $pd['user'];
            $initials = strtoupper( substr( $v->display_name, 0, 1 ) );

            // FIX: Use our registered gk_filter_pandit param — works with both HPOS and classic
            $view_url = admin_url( 'admin.php?page=wc-orders&gk_filter_pandit=' . $v->ID );
            // Fallback for classic orders
            $view_url_classic = admin_url( 'edit.php?post_type=shop_order&gk_filter_pandit=' . $v->ID );
        ?>
        <div class="gk-pandit-card">
            <div class="gk-pc-header">
                <div class="gk-pc-avatar"><?php echo esc_html( $initials ); ?></div>
                <div>
                    <div class="gk-pc-name"><?php echo esc_html( $v->display_name ); ?></div>
                    <div class="gk-pc-email"><?php echo esc_html( $v->user_email ); ?></div>
                </div>
                <?php if ( $pd['pending'] > 0 ) : ?>
                    <span style="margin-left:auto;background:#FEF3C7;color:#92400E;padding:3px 10px;border-radius:50px;font-size:.75em;font-weight:700;"><?php echo $pd['pending']; ?> pending</span>
                <?php endif; ?>
            </div>

            <div class="gk-pc-stats">
                <div class="gk-pc-stat gk-pc-stat-pending">
                    <span class="gk-pc-stat-num"><?php echo $pd['pending']; ?></span>
                    <span class="gk-pc-stat-lbl">⏳ Pending</span>
                </div>
                <div class="gk-pc-stat gk-pc-stat-done">
                    <span class="gk-pc-stat-num"><?php echo $pd['done_ns']; ?></span>
                    <span class="gk-pc-stat-lbl">📹 Proof Due</span>
                </div>
                <div class="gk-pc-stat gk-pc-stat-comp">
                    <span class="gk-pc-stat-num"><?php echo $pd['completed']; ?></span>
                    <span class="gk-pc-stat-lbl">✅ Done</span>
                </div>
            </div>

            <?php if ( ! empty( $pd['recent'] ) ) : ?>
            <div class="gk-pc-recent">
                <div class="gk-pc-recent-title">Recent Orders</div>
                <?php foreach ( $pd['recent'] as $ro ) :
                    $ro_done  = $ro->get_meta( GK_META_DONE, true );
                    $ro_proof = $ro->get_meta( GK_META_PROOF_RECV, true );
                    $ro_puja  = implode( ', ', array_map( fn( $i ) => $i->get_name(), $ro->get_items() ) );
                    if ( $ro_proof ) { $s_class = 'gk-status-completed'; $s_label = '✅ Done'; }
                    elseif ( $ro_done ) { $s_class = 'gk-status-done'; $s_label = '📹 Proof Due'; }
                    else { $s_class = 'gk-status-pending'; $s_label = '⏳ Pending'; }
                ?>
                <div class="gk-pc-order-row">
                    <span class="gk-pc-order-id">#<?php echo esc_html( $ro->get_id() ); ?></span>
                    <span class="gk-pc-order-puja" title="<?php echo esc_attr( $ro_puja ); ?>"><?php echo esc_html( $ro_puja ); ?></span>
                    <span class="gk-pc-order-status <?php echo $s_class; ?>"><?php echo $s_label; ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="gk-pc-actions">
                <a href="<?php echo esc_url( $view_url ); ?>" class="gk-pc-btn gk-pc-btn-primary">View All Orders</a>
                <a href="<?php echo esc_url( admin_url( 'user-edit.php?user_id=' . $v->ID ) ); ?>" class="gk-pc-btn gk-pc-btn-outline">Edit Profile</a>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
        <?php endif; ?>
        </div>
        <?php
    }

    // =========================================================================
    // CUSTOM ORDER STATUS
    // =========================================================================

    public function register_ritual_completed_status() {
        register_post_status( 'wc-ritual-completed', [
            'label'                     => _x( 'Ritual Completed', 'Order status', 'grah-kalyan-dispatcher' ),
            'public'                    => true,
            'show_in_admin_all_list'    => true,
            'show_in_admin_status_list' => true,
            'label_count'               => _n_noop( 'Ritual Completed <span class="count">(%s)</span>', 'Ritual Completed <span class="count">(%s)</span>', 'grah-kalyan-dispatcher' ),
        ] );
    }

    public function add_ritual_completed_to_order_statuses( $statuses ) {
        $new = [];
        foreach ( $statuses as $key => $label ) {
            $new[ $key ] = $label;
            if ( 'wc-processing' === $key ) {
                $new['wc-ritual-completed'] = _x( 'Ritual Completed', 'Order status', 'grah-kalyan-dispatcher' );
            }
        }
        return $new;
    }

    // =========================================================================
    // AJAX: PANDIT MARKS POOJA DONE
    // =========================================================================

    public function ajax_mark_pooja_done() {
        check_ajax_referer( 'gk_pandit_nonce', 'nonce' );
        $order_id = absint( $_POST['order_id'] ?? 0 );
        $user_id  = get_current_user_id();
        if ( ! $order_id || ! $user_id ) wp_send_json_error( 'Invalid request.' );
        $order = wc_get_order( $order_id );
        if ( ! $order ) wp_send_json_error( 'Order not found.' );
        if ( (int) $order->get_meta( GK_META_PANDIT, true ) !== $user_id ) wp_send_json_error( 'Not your assignment.' );

        $order->update_meta_data( GK_META_DONE,    '1' );
        $order->update_meta_data( '_pooja_done_by', $user_id );
        $order->update_meta_data( GK_META_DONE_AT,  current_time( 'mysql' ) );
        $order->update_status( 'ritual-completed', 'Pandit marked pooja as completed.' );
        $order->save();

        $pandit  = get_userdata( $user_id );
        $name    = $order->get_meta( 'sankalp_name' ) ?: $order->get_meta( 'billing_full_name' ) ?: $order->get_billing_first_name();
        $gotra   = $order->get_meta( 'sankalp_gotra' ) ?: $order->get_meta( 'gotra' ) ?: '';
        $rashi   = $order->get_meta( 'sankalp_rashi' ) ?: $order->get_meta( 'rashi' ) ?: '';
        $puja    = implode( ', ', array_map( fn( $i ) => $i->get_name(), $order->get_items() ) );
        $pdate   = $order->get_meta( GK_META_PUJA_DATE, true );
        $ptime   = $order->get_meta( GK_META_PUJA_TIME, true );

        $msg = "🕉️ Pooja Completed — Grah Kalyan\n\n" .
               "Order #" . $order->get_id() . "\n" .
               "Puja: " . $puja . "\n" .
               ( $pdate ? "Date: " . $pdate . "\n" : '' ) .
               ( $ptime ? "Time: " . $ptime . "\n" : '' ) .
               "Sankalp: " . $name . "\n" .
               ( $gotra ? "Gotra: " . $gotra . "\n" : '' ) .
               ( $rashi ? "Rashi: " . $rashi . "\n" : '' ) .
               "Pandit: " . ( $pandit ? $pandit->display_name : 'Unknown' ) . "\n\n" .
               "Please send the video proof to the customer. 🙏";

        wp_send_json_success( [ 'wa_url' => 'https://wa.me/' . GK_MANAGER_WHATSAPP . '?text=' . rawurlencode( $msg ) ] );
    }

    // =========================================================================
    // HELPER: GET SANKALP DATA FROM ORDER
    // Returns array of sankalp entries — primary + any extras
    // =========================================================================

    private function get_sankalps( WC_Order $order ): array {
        $primary = [
            'name'   => $order->get_meta( 'sankalp_name' ) ?: $order->get_meta( 'billing_full_name' ) ?: trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ),
            'gotra'  => $order->get_meta( 'sankalp_gotra' ) ?: $order->get_meta( 'gotra' ) ?: '—',
            'rashi'  => $order->get_meta( 'sankalp_rashi' ) ?: $order->get_meta( 'rashi' ) ?: '—',
            'wishes' => $order->get_meta( 'sankalp_wishes' ) ?: $order->get_meta( 'wishes' ) ?: $order->get_meta( 'special_wishes' ) ?: '—',
        ];

        $extras_raw = $order->get_meta( GK_META_SANKALP_EXTRA, true );
        $extras     = $extras_raw ? json_decode( $extras_raw, true ) : [];
        if ( ! is_array( $extras ) ) $extras = [];

        return array_merge( [ $primary ], $extras );
    }

    // =========================================================================
    // HELPER: GET PUJA DATE/TIME
    // =========================================================================

    private function get_puja_datetime( WC_Order $order ): array {
        // Try dedicated meta keys first, then fall back to common field names
        $date = $order->get_meta( GK_META_PUJA_DATE, true )
             ?: $order->get_meta( 'pooja_date', true )
             ?: $order->get_meta( 'puja_schedule_date', true )
             ?: '';
        $time = $order->get_meta( GK_META_PUJA_TIME, true )
             ?: $order->get_meta( 'pooja_time', true )
             ?: $order->get_meta( 'puja_muhurat', true )
             ?: $order->get_meta( 'muhurat', true )
             ?: '';
        return [ 'date' => $date, 'time' => $time ];
    }

    // =========================================================================
    // HELPER: FORMAT DATE IN IST
    // =========================================================================

    private function format_ist( string $mysql_datetime ): string {
        if ( ! $mysql_datetime ) return '';
        try {
            // WordPress stores current_time('mysql') in local timezone (set in WP Settings).
            // We explicitly convert to IST to guarantee correct display regardless of server TZ.
            $dt = new DateTime( $mysql_datetime, new DateTimeZone( 'Asia/Kolkata' ) );
            return $dt->format( 'd M Y, g:i a' ) . ' IST';
        } catch ( Exception $e ) {
            return $mysql_datetime;
        }
    }
    private function is_today( string $date_str ): bool {
        if ( ! $date_str ) return false;
        try {
            $d = new DateTime( $date_str );
            return $d->format( 'Y-m-d' ) === ( new DateTime() )->format( 'Y-m-d' );
        } catch ( Exception $e ) {
            return false;
        }
    }

    private function is_overdue( string $date_str ): bool {
        if ( ! $date_str ) return false;
        try {
            $d = new DateTime( $date_str );
            return $d->format( 'Y-m-d' ) < ( new DateTime() )->format( 'Y-m-d' );
        } catch ( Exception $e ) {
            return false;
        }
    }

    // =========================================================================
    // PANDIT DASHBOARD SHORTCODE
    // =========================================================================

    public function render_pandit_dashboard() {
        if ( ! is_user_logged_in() ) {
            return '<div class="gk-login-prompt"><p>Please <a href="' . esc_url( wp_login_url( get_permalink() ) ) . '">log in</a> to view your dashboard.</p></div>';
        }
        $user = wp_get_current_user();
        if ( ! array_intersect( [ 'wcfm_vendor', 'pandit', 'administrator' ], (array) $user->roles ) ) {
            return '<div class="gk-login-prompt"><p>You do not have permission to view this page.</p></div>';
        }

        $meta_q = [ [ 'key' => GK_META_PANDIT, 'value' => $user->ID, 'compare' => '=', 'type' => 'NUMERIC' ] ];

        $all_active = wc_get_orders( [ 'limit' => 500, 'status' => [ 'processing', 'on-hold', 'ritual-completed' ], 'orderby' => 'date', 'order' => 'DESC', 'meta_query' => $meta_q ] );
        $completed  = wc_get_orders( [ 'limit' => 500, 'status' => [ 'completed' ], 'orderby' => 'date', 'order' => 'DESC', 'meta_query' => $meta_q ] );

        $pending   = array_values( array_filter( $all_active, fn( $o ) => ! $o->get_meta( GK_META_DONE, true ) ) );
        $done_list = array_merge( array_values( array_filter( $all_active, fn( $o ) => $o->get_meta( GK_META_DONE, true ) ) ), $completed );

        // Today's poojas (from pending, matched by puja_date)
        $today_poojas = array_values( array_filter( $pending, function( $o ) {
            $dt = $this->get_puja_datetime( $o );
            return $this->is_today( $dt['date'] );
        } ) );

        // Puja breakdown for completed filter
        $puja_counts = [];
        foreach ( $done_list as $o ) {
            foreach ( $o->get_items() as $item ) {
                $n = $item->get_name();
                $puja_counts[ $n ] = ( $puja_counts[ $n ] ?? 0 ) + 1;
            }
        }
        arsort( $puja_counts );

        // Puja breakdown for pending filter
        $puja_counts_pending = [];
        foreach ( $pending as $o ) {
            foreach ( $o->get_items() as $item ) {
                $n = $item->get_name();
                $puja_counts_pending[ $n ] = ( $puja_counts_pending[ $n ] ?? 0 ) + 1;
            }
        }
        arsort( $puja_counts_pending );

        $logout_url = wp_logout_url( home_url() );

        // Active tab: 'pending' or 'completed'
        $active_tab    = isset( $_GET['gk_tab'] ) && $_GET['gk_tab'] === 'completed' ? 'completed' : ( isset( $_GET['gk_tab'] ) && $_GET['gk_tab'] === 'earnings' ? 'earnings' : 'pending' );
        $active_filter = isset( $_GET['gk_puja'] ) ? sanitize_text_field( wp_unslash( $_GET['gk_puja'] ) ) : '';
        $active_filter_pending = isset( $_GET['gk_puja_p'] ) ? sanitize_text_field( wp_unslash( $_GET['gk_puja_p'] ) ) : '';

        $tab_pending_url   = esc_url( remove_query_arg( [ 'gk_tab', 'gk_puja', 'gk_puja_p' ] ) );
        $tab_completed_url = esc_url( add_query_arg( 'gk_tab', 'completed', remove_query_arg( [ 'gk_puja', 'gk_puja_p' ] ) ) );
        $tab_earnings_url  = esc_url( add_query_arg( 'gk_tab', 'earnings',  remove_query_arg( [ 'gk_puja', 'gk_puja_p' ] ) ) );

        // Apply pending filter
        $filtered_pending = $active_filter_pending
            ? array_values( array_filter( $pending, function( $o ) use ( $active_filter_pending ) {
                foreach ( $o->get_items() as $item ) { if ( $item->get_name() === $active_filter_pending ) return true; }
                return false;
              } ) )
            : $pending;

        // Apply completed filter
        $filtered_done = $active_filter
            ? array_values( array_filter( $done_list, function( $o ) use ( $active_filter ) {
                foreach ( $o->get_items() as $item ) { if ( $item->get_name() === $active_filter ) return true; }
                return false;
              } ) )
            : $done_list;

        ob_start();
        ?>
        <div class="gk-db-outer">
        <div class="gk-db">

            <!-- Header -->
            <div class="gk-db-header">
                <div class="gk-db-header-inner">
                    <div class="gk-db-brand">
                        <div class="gk-db-om-wrap">
                            <svg class="gk-om-svg" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
                                <text x="50%" y="62%" dominant-baseline="middle" text-anchor="middle" font-size="52" font-family="serif" fill="#F4A623">ॐ</text>
                            </svg>
                        </div>
                        <div>
                            <p class="gk-db-eyebrow">Grah Kalyan</p>
                            <h1 class="gk-db-title">Pandit Ji Dashboard</h1>
                            <p class="gk-db-sub">Namaste, <?php echo esc_html( $user->display_name ); ?> 🙏</p>
                        </div>
                    </div>
                    <a href="<?php echo esc_url( $logout_url ); ?>" class="gk-logout-btn">⏻ Logout</a>
                </div>
            </div>

            <!-- Stats -->
            <div class="gk-stats-row">
                <div class="gk-stat-box gk-stat-maroon">
                    <span class="gk-stat-icon">⏳</span>
                    <span class="gk-stat-num"><?php echo count( $pending ); ?></span>
                    <span class="gk-stat-lbl">Poojas Remaining</span>
                </div>
                <div class="gk-stat-box gk-stat-today">
                    <span class="gk-stat-icon">📅</span>
                    <span class="gk-stat-num"><?php echo count( $today_poojas ); ?></span>
                    <span class="gk-stat-lbl">Today's Poojas</span>
                </div>
                <div class="gk-stat-box gk-stat-gold">
                    <span class="gk-stat-icon">✅</span>
                    <span class="gk-stat-num"><?php echo count( $done_list ); ?></span>
                    <span class="gk-stat-lbl">Poojas Completed</span>
                </div>
            </div>

            <!-- Filter Tabs -->
            <div class="gk-tabs">
                <a href="<?php echo $tab_pending_url; ?>" class="gk-tab <?php echo $active_tab === 'pending' ? 'gk-tab-active' : ''; ?>">
                    ⏳ Pending Poojas <span class="gk-tab-count"><?php echo count( $pending ); ?></span>
                </a>
                <a href="<?php echo $tab_completed_url; ?>" class="gk-tab <?php echo $active_tab === 'completed' ? 'gk-tab-active' : ''; ?>">
                    ✅ Completed Poojas <span class="gk-tab-count"><?php echo count( $done_list ); ?></span>
                </a>
                <a href="<?php echo $tab_earnings_url; ?>" class="gk-tab <?php echo $active_tab === 'earnings' ? 'gk-tab-active' : ''; ?>">
                    💰 My Earnings
                </a>
            </div>

            <?php if ( $active_tab === 'pending' ) : ?>
            <div class="gk-tab-content">

                <!-- Today's Poojas -->
                <?php if ( ! empty( $today_poojas ) ) : ?>
                <div class="gk-today-section">
                    <h2 class="gk-section-title gk-today-title">📅 Today's Poojas</h2>
                    <?php foreach ( $today_poojas as $order ) : $this->render_card( $order, false ); endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Pending Filter Chips -->
                <?php if ( count( $puja_counts_pending ) > 1 ) : ?>
                <div class="gk-filter-bar">
                    <div class="gk-filter-bar-label">Filter by Puja Type</div>
                    <div class="gk-breakdown-chips">
                        <a href="<?php echo esc_url( remove_query_arg( 'gk_puja_p' ) ); ?>"
                           class="gk-chip <?php echo ! $active_filter_pending ? 'gk-chip-active' : ''; ?>">
                            All <span class="gk-chip-count"><?php echo count( $pending ); ?></span>
                        </a>
                        <?php foreach ( $puja_counts_pending as $pn => $cnt ) : ?>
                            <a href="<?php echo esc_url( add_query_arg( 'gk_puja_p', urlencode( $pn ) ) ); ?>"
                               class="gk-chip <?php echo ( $active_filter_pending === $pn ) ? 'gk-chip-active' : ''; ?>">
                                <?php echo esc_html( $pn ); ?> <span class="gk-chip-count"><?php echo $cnt; ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- All Pending -->
                <h2 class="gk-section-title">
                    ⏳ Pending Poojas
                    <?php if ( $active_filter_pending ) : ?>
                        <span class="gk-filter-tag"><?php echo esc_html( $active_filter_pending ); ?> <a href="<?php echo esc_url( remove_query_arg( 'gk_puja_p' ) ); ?>" class="gk-filter-clear">✕</a></span>
                    <?php endif; ?>
                </h2>
                <?php if ( empty( $filtered_pending ) ) : ?>
                    <div class="gk-empty-state"><span class="gk-empty-icon">🙏</span><p>All caught up! No pending poojas.</p></div>
                <?php else : ?>
                    <?php foreach ( $filtered_pending as $order ) : $this->render_card( $order, false ); endforeach; ?>
                <?php endif; ?>

            </div><!-- .gk-tab-content -->

            <?php else : ?>
            <div class="gk-tab-content">

                <!-- Puja Breakdown Filter -->
                <?php if ( ! empty( $puja_counts ) ) : ?>
                <div class="gk-filter-bar">
                    <div class="gk-filter-bar-label">Filter by Puja Type</div>
                    <div class="gk-breakdown-chips">
                        <a href="<?php echo esc_url( remove_query_arg( 'gk_puja' ) ); ?>" class="gk-chip <?php echo ! $active_filter ? 'gk-chip-active' : ''; ?>">All <span class="gk-chip-count"><?php echo count( $done_list ); ?></span></a>
                        <?php foreach ( $puja_counts as $pn => $cnt ) : ?>
                            <a href="<?php echo esc_url( add_query_arg( [ 'gk_puja' => urlencode( $pn ), 'gk_tab' => 'completed' ] ) ); ?>"
                               class="gk-chip <?php echo ( $active_filter === $pn ) ? 'gk-chip-active' : ''; ?>">
                                <?php echo esc_html( $pn ); ?> <span class="gk-chip-count"><?php echo $cnt; ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Completed List -->
                <h2 class="gk-section-title">
                    ✅ Completed Poojas
                    <?php if ( $active_filter ) : ?>
                        <span class="gk-filter-tag"><?php echo esc_html( $active_filter ); ?> <a href="<?php echo esc_url( add_query_arg( 'gk_tab', 'completed', remove_query_arg( 'gk_puja' ) ) ); ?>" class="gk-filter-clear">✕</a></span>
                    <?php endif; ?>
                </h2>
                <?php if ( empty( $filtered_done ) ) : ?>
                    <div class="gk-empty-state"><p>No completed poojas yet.</p></div>
                <?php else : ?>
                    <?php foreach ( $filtered_done as $order ) : $this->render_card( $order, true ); endforeach; ?>
                <?php endif; ?>

            </div><!-- .gk-tab-content -->
            <?php endif; ?>

            <?php if ( $active_tab === 'earnings' ) : ?>
                <?php $this->render_earnings_tab( $user->ID ); ?>
            <?php endif; ?>

        </div><!-- .gk-db -->
        </div><!-- .gk-db-outer -->
        <?php
        return ob_get_clean();
    }

    // =========================================================================
    // POOJA CARD
    // =========================================================================

    private function render_card( WC_Order $order, bool $is_done ) {
        $sankalps = $this->get_sankalps( $order );
        $puja     = implode( ', ', array_map( fn( $i ) => $i->get_name(), $order->get_items() ) );
        $dt       = $this->get_puja_datetime( $order );
        $done_at  = $order->get_meta( GK_META_DONE_AT, true );
        $overdue  = ! $is_done && $this->is_overdue( $dt['date'] );
        $today    = ! $is_done && $this->is_today( $dt['date'] );
        ?>
        <div class="gk-card <?php echo $is_done ? 'gk-card-done' : ( $overdue ? 'gk-card-overdue' : ( $today ? 'gk-card-today' : 'gk-card-pending' ) ); ?>"
             id="gk-order-<?php echo esc_attr( $order->get_id() ); ?>">

            <!-- Card Top -->
            <div class="gk-card-top">
                <div class="gk-card-top-left">
                    <span class="gk-card-order">Order #<?php echo esc_html( $order->get_id() ); ?></span>
                    <span class="gk-card-puja"><?php echo esc_html( $puja ); ?></span>
                </div>
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;">
                    <span class="gk-badge <?php echo $is_done ? 'gk-badge-done' : ( $overdue ? 'gk-badge-overdue' : ( $today ? 'gk-badge-today' : 'gk-badge-pending' ) ); ?>">
                        <?php echo $is_done ? '✅ Done' : ( $overdue ? '🔴 Overdue' : ( $today ? '📅 Today' : '⏳ Pending' ) ); ?>
                    </span>
                </div>
            </div>

            <!-- Puja Date / Time — prominent banner -->
            <?php if ( $dt['date'] || $dt['time'] ) : ?>
            <div class="gk-datetime-banner <?php echo $overdue ? 'gk-dt-overdue' : ( $today ? 'gk-dt-today' : 'gk-dt-normal' ); ?>">
                <span class="gk-dt-icon"><?php echo $overdue ? '🔴' : ( $today ? '📅' : '🗓️' ); ?></span>
                <div class="gk-dt-content">
                    <?php if ( $dt['date'] ) : ?>
                        <span class="gk-dt-main">
                            <?php echo $overdue ? 'OVERDUE — ' : ( $today ? 'TODAY — ' : '' ); ?>
                            <?php echo esc_html( date_i18n( 'l, d F Y', strtotime( $dt['date'] ) ) ); ?>
                        </span>
                    <?php endif; ?>
                    <?php if ( $dt['time'] ) : ?>
                        <span class="gk-dt-time">🕐 Muhurat: <strong><?php echo esc_html( $dt['time'] ); ?></strong></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Sankalp Details (supports multiple) -->
            <?php foreach ( $sankalps as $idx => $s ) : ?>
            <div class="gk-sankalp-block <?php echo $idx > 0 ? 'gk-sankalp-extra' : ''; ?>">
                <?php if ( count( $sankalps ) > 1 ) : ?>
                    <div class="gk-sankalp-header">
                        <?php echo $idx === 0 ? '🙏 Primary Sankalp' : '🙏 Sankalp ' . ( $idx + 1 ); ?>
                    </div>
                <?php endif; ?>
                <div class="gk-sankalp-row">
                    <div class="gk-sf"><span class="gk-sf-label">🙏 Name for Puja</span><span class="gk-sf-val"><?php echo esc_html( $s['name'] ); ?></span></div>
                    <div class="gk-sf"><span class="gk-sf-label">🌿 Gotra</span><span class="gk-sf-val"><?php echo esc_html( $s['gotra'] ); ?></span></div>
                </div>
                <div class="gk-sankalp-row">
                    <div class="gk-sf"><span class="gk-sf-label">⭐ Rashi</span><span class="gk-sf-val"><?php echo esc_html( $s['rashi'] ); ?></span></div>
                    <div class="gk-sf"><span class="gk-sf-label">💫 Special Wishes</span><span class="gk-sf-val"><?php echo esc_html( $s['wishes'] ); ?></span></div>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Footer -->
            <div class="gk-card-foot">
                <span class="gk-foot-date">📅 Booked: <?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></span>
                <?php if ( $is_done && $done_at ) : ?>
                    <span class="gk-foot-date gk-done-date">✅ Completed: <?php echo esc_html( $this->format_ist( $done_at ) ); ?></span>
                <?php endif; ?>
                <?php if ( ! $is_done ) : ?>
                    <button class="gk-btn-done"
                        data-order-id="<?php echo esc_attr( $order->get_id() ); ?>"
                        data-nonce="<?php echo esc_attr( wp_create_nonce( 'gk_pandit_nonce' ) ); ?>">
                        🕉️ Mark Done &amp; Notify Manager
                    </button>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    // =========================================================================
    // FRONTEND ASSETS
    // =========================================================================

    public function enqueue_frontend_assets() {
        global $post;
        if ( ! is_a( $post, 'WP_Post' ) ) return;
        if ( ! has_shortcode( $post->post_content, 'pandit_dashboard' ) && ! has_shortcode( $post->post_content, 'pandit_task_list' ) ) return;
        wp_enqueue_script( 'jquery' );
        wp_enqueue_style( 'gk-fonts', 'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Playfair+Display:wght@500;600&display=swap', [], null );

        $css = '
        :root{--maroon:#6B1313;--maroon-dark:#4A0D0D;--gold:#F4A623;--orange:#F97316;--cream:#FFF9F1;--white:#FFFFFF;--dark:#1A0A0A;--body:#3D2020;--muted:#8B6060;--border:#E8D5C4;--border-light:#F3E8DC;}
        .gk-db-outer{position:relative;left:50%;right:50%;margin-left:-50vw;margin-right:-50vw;width:100vw;background:var(--cream);min-height:100vh;font-family:"Outfit",sans-serif;color:var(--dark);}
        .gk-db{max-width:1100px;margin:0 auto;padding:0 0 80px;}
        .gk-db-header{background:linear-gradient(135deg,var(--maroon-dark) 0%,var(--maroon) 60%,#8B1A1A 100%);padding:0;position:relative;overflow:hidden;}
        .gk-db-header::before{content:"ॐ";position:absolute;right:-20px;top:-30px;font-size:220px;color:rgba(244,166,35,.06);font-family:serif;line-height:1;pointer-events:none;user-select:none;}
        .gk-db-header-inner{display:flex;align-items:center;justify-content:space-between;padding:28px 40px;gap:20px;position:relative;z-index:1;}
        .gk-db-brand{display:flex;align-items:center;gap:20px;}
        .gk-db-om-wrap{width:68px;height:68px;background:rgba(244,166,35,.12);border:2px solid rgba(244,166,35,.35);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
        .gk-om-svg{width:54px;height:54px;display:block;}
        .gk-db-eyebrow{font-size:.68em;font-weight:600;color:var(--gold);text-transform:uppercase;letter-spacing:.15em;margin:0 0 4px;}
        .gk-db-title{font-family:"Playfair Display",serif;font-size:1.9em;font-weight:600;color:#fff;margin:0 0 4px;line-height:1.15;}
        .gk-db-sub{color:rgba(255,255,255,.6);font-size:.88em;margin:0;}
        .gk-logout-btn{background:rgba(255,255,255,.1);color:rgba(255,255,255,.85);border:1px solid rgba(255,255,255,.2);padding:10px 20px;border-radius:50px;text-decoration:none;font-size:.82em;font-weight:600;white-space:nowrap;transition:all .2s;flex-shrink:0;}
        .gk-logout-btn:hover{background:rgba(255,255,255,.2);color:#fff;}
        .gk-stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:0;background:var(--maroon-dark);}
        .gk-stat-box{padding:28px 20px;text-align:center;position:relative;color:#fff;}
        .gk-stat-box+.gk-stat-box::before{content:"";position:absolute;left:0;top:20%;height:60%;width:1px;background:rgba(255,255,255,.1);}
        .gk-stat-icon{display:block;font-size:1.4em;margin-bottom:8px;opacity:.8;}
        .gk-stat-num{display:block;font-family:"Playfair Display",serif;font-size:2.6em;font-weight:600;line-height:1;}
        .gk-stat-lbl{display:block;font-size:.68em;font-weight:500;margin-top:6px;text-transform:uppercase;letter-spacing:.1em;color:rgba(255,255,255,.55);}
        .gk-stat-maroon .gk-stat-num{color:var(--gold);}
        .gk-stat-today .gk-stat-num{color:#93C5FD;}
        .gk-stat-gold .gk-stat-num{color:#86EFAC;}
        .gk-tabs{display:flex;background:var(--white);border-bottom:1px solid var(--border);}
        .gk-tab{flex:1;text-align:center;padding:16px 20px;text-decoration:none;font-weight:600;font-size:.9em;color:var(--muted);border-bottom:3px solid transparent;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:8px;}
        .gk-tab:hover{color:var(--maroon);background:var(--cream);}
        .gk-tab-active{color:var(--maroon);border-bottom-color:var(--maroon);background:var(--cream);}
        .gk-tab-count{background:var(--maroon);color:#fff;border-radius:50px;padding:2px 9px;font-size:.75em;font-weight:700;}
        .gk-tab-active .gk-tab-count{background:var(--gold);}
        .gk-tab-content{padding:28px 40px;}
        .gk-section-title{font-family:"Playfair Display",serif;font-size:1.15em;font-weight:600;color:var(--maroon);display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin:0 0 16px;}
        .gk-filter-bar{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:16px 20px;margin-bottom:24px;}
        .gk-filter-bar-label{font-size:.72em;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:10px;}
        .gk-breakdown-chips{display:flex;flex-wrap:wrap;gap:8px;}
        .gk-chip{display:inline-flex;align-items:center;gap:6px;padding:7px 16px;border-radius:50px;border:1.5px solid var(--border);font-size:.82em;font-weight:500;color:var(--body);text-decoration:none;background:var(--cream);transition:all .2s;}
        .gk-chip:hover{border-color:var(--maroon);color:var(--maroon);}
        .gk-chip-active{background:var(--maroon);color:#fff;border-color:var(--maroon);}
        .gk-chip-count{background:rgba(107,19,19,.12);color:var(--maroon);border-radius:50px;padding:1px 7px;font-size:.82em;font-weight:700;}
        .gk-chip-active .gk-chip-count{background:rgba(255,255,255,.2);color:#fff;}
        .gk-filter-tag{font-size:.68em;background:var(--gold);color:#fff;padding:3px 10px;border-radius:50px;font-weight:500;}
        .gk-filter-clear{color:#fff;text-decoration:none;margin-left:4px;font-weight:700;}
        .gk-today-section{background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border:1px solid #BFDBFE;border-radius:12px;padding:20px;margin-bottom:24px;}
        .gk-today-title{color:#1D4ED8;}
        .gk-card{background:var(--white);border-radius:14px;margin-bottom:16px;overflow:hidden;box-shadow:0 2px 12px rgba(42,27,27,.06);border:1px solid var(--border-light);transition:box-shadow .2s,transform .15s;}
        .gk-card:hover{box-shadow:0 6px 24px rgba(107,19,19,.1);transform:translateY(-1px);}
        .gk-card-pending{border-left:5px solid var(--orange);}
        .gk-card-today{border-left:5px solid #2563EB;}
        .gk-card-overdue{border-left:5px solid #DC2626;}
        .gk-card-done{border-left:5px solid #16A34A;}
        .gk-card-top{display:flex;align-items:flex-start;justify-content:space-between;padding:16px 20px 12px;gap:12px;}
        .gk-card-top-left{display:flex;flex-direction:column;gap:4px;flex:1;}
        .gk-card-order{font-size:.72em;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;}
        .gk-card-puja{font-family:"Playfair Display",serif;font-size:1.05em;font-weight:600;color:var(--maroon);line-height:1.3;}
        .gk-badge{padding:5px 14px;border-radius:50px;font-size:.72em;font-weight:700;text-transform:uppercase;letter-spacing:.05em;white-space:nowrap;flex-shrink:0;}
        .gk-badge-pending{background:#FEF3C7;color:#92400E;}
        .gk-badge-today{background:#DBEAFE;color:#1E40AF;}
        .gk-badge-overdue{background:#FEE2E2;color:#991B1B;}
        .gk-badge-done{background:#DCFCE7;color:#166534;}
        .gk-datetime-banner{display:flex;align-items:center;gap:14px;padding:12px 20px;border-top:1px solid var(--border-light);border-bottom:1px solid var(--border-light);}
        .gk-dt-normal{background:#F0FDF4;}
        .gk-dt-today{background:#EFF6FF;}
        .gk-dt-overdue{background:#FFF1F2;}
        .gk-dt-icon{font-size:1.4em;flex-shrink:0;}
        .gk-dt-content{display:flex;align-items:center;gap:16px;flex-wrap:wrap;}
        .gk-dt-main{font-weight:700;font-size:.9em;color:var(--dark);}
        .gk-dt-today .gk-dt-main{color:#1D4ED8;}
        .gk-dt-overdue .gk-dt-main{color:#DC2626;}
        .gk-dt-time{font-size:.85em;color:var(--muted);background:rgba(107,19,19,.06);padding:3px 10px;border-radius:50px;font-weight:500;}
        .gk-dt-time strong{color:var(--maroon);}
        .gk-sankalp-block{border-top:1px solid var(--border-light);}
        .gk-sankalp-extra{background:#FFFBEB;}
        .gk-sankalp-header{padding:8px 20px;font-size:.72em;font-weight:700;color:var(--maroon);background:rgba(244,166,35,.08);border-bottom:1px solid var(--border-light);text-transform:uppercase;letter-spacing:.06em;}
        .gk-sankalp-row{display:grid;grid-template-columns:1fr 1fr;}
        .gk-sf{padding:12px 20px;border-right:1px solid var(--border-light);border-bottom:1px solid var(--border-light);}
        .gk-sf:last-child{border-right:none;}
        .gk-sankalp-row:last-child .gk-sf{border-bottom:none;}
        .gk-sf-label{display:block;font-size:.68em;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:5px;}
        .gk-sf-val{display:block;font-size:.97em;font-weight:600;color:var(--dark);}
        .gk-card-foot{display:flex;align-items:center;justify-content:space-between;padding:12px 20px;background:#FAFAF8;border-top:1px solid var(--border-light);flex-wrap:wrap;gap:10px;}
        .gk-foot-date{font-size:.78em;color:var(--muted);}
        .gk-done-date{color:#166534;font-weight:500;}
        .gk-btn-done{background:var(--maroon);color:#fff;border:none;padding:11px 24px;border-radius:50px;font-family:"Outfit",sans-serif;font-weight:700;font-size:.85em;cursor:pointer;letter-spacing:.04em;transition:all .2s;box-shadow:0 3px 12px rgba(107,19,19,.35);}
        .gk-btn-done:hover{background:var(--maroon-dark);transform:translateY(-1px);}
        .gk-btn-done:disabled{background:#C4A8A8;cursor:not-allowed;box-shadow:none;transform:none;}
        .gk-empty-state{text-align:center;padding:60px 20px;color:var(--muted);}
        .gk-empty-icon{display:block;font-size:2.5em;margin-bottom:12px;}
        .gk-login-prompt{padding:60px;text-align:center;font-family:"Outfit",sans-serif;}
        .gk-login-prompt a{color:var(--maroon);font-weight:600;}
        /* Earnings Tab */
        .gk-earn-current{background:linear-gradient(135deg,var(--maroon-dark),var(--maroon));border-radius:16px;padding:28px;margin-bottom:8px;color:#fff;}
        .gk-earn-current-inner{max-width:700px;}
        .gk-earn-cycle-label{font-size:.72em;font-weight:600;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.1em;margin-bottom:4px;}
        .gk-earn-cycle-period{font-family:"Playfair Display",serif;font-size:1.3em;font-weight:600;color:var(--gold);margin-bottom:20px;}
        .gk-earn-row{display:flex;align-items:center;gap:0;background:rgba(255,255,255,.08);border-radius:12px;overflow:hidden;margin-bottom:16px;}
        .gk-earn-stat{flex:1;padding:20px 16px;text-align:center;}
        .gk-earn-divider{width:1px;height:60px;background:rgba(255,255,255,.15);flex-shrink:0;}
        .gk-earn-num{display:block;font-family:"Playfair Display",serif;font-size:2em;font-weight:600;color:#fff;line-height:1;}
        .gk-earn-rupee{color:#86EFAC;}
        .gk-earn-date{font-size:1.2em;color:#93C5FD;}
        .gk-earn-lbl{display:block;font-size:.68em;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:.08em;margin-top:5px;}
        .gk-earn-note{font-size:.82em;color:rgba(255,255,255,.55);margin:0;}
        /* Settlement list */
        .gk-settle-list{display:flex;flex-direction:column;gap:10px;}
        .gk-settle-row{background:var(--white);border:1px solid var(--border-light);border-radius:12px;padding:16px 20px;display:flex;align-items:center;gap:16px;flex-wrap:wrap;}
        .gk-settle-paid{border-left:4px solid #16A34A;}
        .gk-settle-open{border-left:4px solid var(--gold);}
        .gk-settle-row-left{flex:1;min-width:180px;}
        .gk-settle-name{display:block;font-weight:600;color:var(--dark);font-size:.95em;}
        .gk-settle-period{display:block;font-size:.78em;color:var(--muted);margin-top:2px;}
        .gk-settle-row-mid{text-align:center;min-width:80px;}
        .gk-settle-count{font-size:.85em;color:var(--muted);}
        .gk-settle-row-right{text-align:right;min-width:140px;}
        .gk-settle-amount{display:block;font-family:"Playfair Display",serif;font-size:1.2em;font-weight:600;color:var(--maroon);}
        .gk-settle-badge{display:inline-block;margin-top:4px;padding:3px 10px;border-radius:50px;font-size:.72em;font-weight:700;}
        .gk-settle-badge-paid{background:#DCFCE7;color:#166534;}
        .gk-settle-badge-open{background:#FEF3C7;color:#92400E;}
        @media(max-width:768px){.gk-db-header-inner{padding:20px;}.gk-db-title{font-size:1.45em;}.gk-tab-content{padding:20px;}}
        @media(max-width:540px){.gk-db-header-inner{flex-wrap:wrap;}.gk-sankalp-row{grid-template-columns:1fr;}.gk-sf{border-right:none;}.gk-card-foot{flex-direction:column;align-items:flex-start;}.gk-dt-content{flex-direction:column;align-items:flex-start;gap:6px;}.gk-stats-row{grid-template-columns:1fr;}.gk-stat-box+.gk-stat-box::before{display:none;}}
        ';
        $ajax_url = esc_url( admin_url( 'admin-ajax.php' ) );
        $js = <<<JS
jQuery(function($){
    $(document).on('click','.gk-btn-done',function(){
        var btn=\$(this),oid=btn.data('order-id'),nonce=btn.data('nonce');
        if(!confirm('Mark this pooja as done and open WhatsApp to notify the manager?')) return;
        btn.prop('disabled',true).text('Sending…');
        \$.post('{$ajax_url}',{action:'gk_mark_pooja_done',order_id:oid,nonce:nonce},function(res){
            if(res.success){
                var card=\$('#gk-order-'+oid);
                card.removeClass('gk-card-pending gk-card-today gk-card-overdue').addClass('gk-card-done');
                card.find('.gk-badge').attr('class','gk-badge gk-badge-done').text('✅ Done');
                btn.closest('.gk-card-foot').append('<span class="gk-foot-date gk-done-date">✅ Marked done just now</span>');
                btn.remove();
                window.open(res.data.wa_url,'_blank');
            } else {
                alert('Error: '+res.data);
                btn.prop('disabled',false).text('🕉️ Mark Done & Notify Manager');
            }
        });
    });
});
JS;

        wp_register_style( 'gk-db-style', false, [ 'gk-fonts' ] );
        wp_enqueue_style( 'gk-db-style' );
        wp_add_inline_style( 'gk-db-style', $css );
        wp_register_script( 'gk-db-script', false, [ 'jquery' ], null, true );
        wp_enqueue_script( 'gk-db-script' );
        wp_add_inline_script( 'gk-db-script', $js );
    }

    // =========================================================================
    // ADMIN ASSETS (proof received button JS)
    // =========================================================================

    public function enqueue_admin_assets( $hook ) {
        if ( ! in_array( $hook, [ 'post.php', 'post-new.php', 'woocommerce_page_wc-orders' ], true ) ) return;
        $ajax_url = esc_url( admin_url( 'admin-ajax.php' ) );
        $js = <<<JS
jQuery(function($){
    $(document).on('click','#gk-mark-proof-recv',function(){
        var btn=\$(this),oid=btn.data('order-id'),nonce=btn.data('nonce');
        if(!confirm('Mark proof as sent to customer and complete this order?')) return;
        btn.prop('disabled',true).text('Saving…');
        \$.post('{$ajax_url}',{action:'gk_mark_proof_received',order_id:oid,nonce:nonce},function(res){
            if(res.success){ location.reload(); }
            else { alert('Error: '+res.data); btn.prop('disabled',false).text('✅ Mark Proof Sent to Customer'); }
        });
    });
});
JS;
        wp_add_inline_script( 'jquery', $js );
    }

    // =========================================================================
    // AUTO-CREATE PANDIT DASHBOARD PAGE
    // =========================================================================

    public function create_dashboard_page() {
        if ( get_page_by_path( 'pandit-dashboard' ) ) return;
        wp_insert_post( [
            'post_title'   => 'Pandit Dashboard',
            'post_name'    => 'pandit-dashboard',
            'post_content' => '[pandit_dashboard]',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_author'  => 1,
        ] );
    }

    /**
     * Create a proper 'pandit' WordPress role so the plugin works
     * independently of WCFM. Pandits get subscriber-level capabilities
     * plus the ability to read orders (no admin access).
     */
    public function create_pandit_role() {
        if ( get_role( 'pandit' ) ) return;
        add_role( 'pandit', 'Pandit', [
            'read'         => true,
            'edit_posts'   => false,
            'delete_posts' => false,
        ] );
    }

    // =========================================================================
    // SETTLEMENT CPT REGISTRATION
    // =========================================================================

    public function register_settlement_cpt() {
        register_post_type( 'gk_settlement', [
            'labels'              => [ 'name' => 'Settlements', 'singular_name' => 'Settlement' ],
            'public'              => false,
            'show_ui'             => false,
            'show_in_menu'        => false,
            'supports'            => [ 'title' ],
            'capability_type'     => 'post',
            'map_meta_cap'        => true,
        ] );
    }

    public function register_settlement_cpt_flush() {
        $this->register_settlement_cpt();
        flush_rewrite_rules();
    }

    // =========================================================================
    // EARNINGS TAB — rendered inside render_pandit_dashboard()
    // =========================================================================

    /**
     * Render the Earnings tab content.
     * Called from render_pandit_dashboard() when gk_tab=earnings.
     */
    public function render_earnings_tab( int $user_id ) {
        $revenue  = new GK_Revenue();
        $current  = $revenue->get_current_earnings( $user_id );
        $past     = $revenue->get_past_settlements( $user_id );
        $end_fmt  = $current['period_end']
            ? date_i18n( 'd M Y', strtotime( $current['period_end'] ) )
            : '—';
        ?>
        <div class="gk-tab-content">

            <!-- Current Cycle -->
            <div class="gk-earn-current">
                <div class="gk-earn-current-inner">
                    <div class="gk-earn-cycle-label">Current Settlement Cycle</div>
                    <div class="gk-earn-cycle-period"><?php echo esc_html( $current['period_label'] ); ?></div>
                    <div class="gk-earn-row">
                        <div class="gk-earn-stat">
                            <span class="gk-earn-num"><?php echo esc_html( $current['orders'] ); ?></span>
                            <span class="gk-earn-lbl">Poojas Completed</span>
                        </div>
                        <div class="gk-earn-divider"></div>
                        <div class="gk-earn-stat">
                            <span class="gk-earn-num gk-earn-rupee">₹<?php echo number_format( $current['total'], 2 ); ?></span>
                            <span class="gk-earn-lbl">Your Earnings</span>
                        </div>
                        <div class="gk-earn-divider"></div>
                        <div class="gk-earn-stat">
                            <span class="gk-earn-num gk-earn-date"><?php echo esc_html( $end_fmt ); ?></span>
                            <span class="gk-earn-lbl">Cycle Closes</span>
                        </div>
                    </div>
                    <p class="gk-earn-note">💡 Your earnings will be settled by your manager after the cycle closes.</p>
                </div>
            </div>

            <!-- Past Settlements -->
            <h2 class="gk-section-title" style="margin-top:32px;">📋 Past Settlements</h2>

            <?php if ( empty( $past ) ) : ?>
                <div class="gk-empty-state">
                    <span class="gk-empty-icon">💰</span>
                    <p>No past settlements yet. Your first settlement will appear here after the cycle closes.</p>
                </div>
            <?php else : ?>
                <div class="gk-settle-list">
                    <?php foreach ( $past as $s ) :
                        $is_paid = $s['status'] === 'paid';
                    ?>
                    <div class="gk-settle-row <?php echo $is_paid ? 'gk-settle-paid' : 'gk-settle-open'; ?>">
                        <div class="gk-settle-row-left">
                            <span class="gk-settle-name"><?php echo esc_html( $s['label'] ); ?></span>
                            <span class="gk-settle-period">
                                <?php echo esc_html( date_i18n( 'd M Y', strtotime( $s['start'] ) ) ); ?>
                                → <?php echo esc_html( date_i18n( 'd M Y', strtotime( $s['end'] ) ) ); ?>
                            </span>
                        </div>
                        <div class="gk-settle-row-mid">
                            <span class="gk-settle-count"><?php echo esc_html( $s['order_count'] ); ?> poojas</span>
                        </div>
                        <div class="gk-settle-row-right">
                            <span class="gk-settle-amount">₹<?php echo number_format( $s['total'], 2 ); ?></span>
                            <?php if ( $is_paid ) : ?>
                                <span class="gk-settle-badge gk-settle-badge-paid">
                                    ✅ Paid<?php echo $s['paid_at'] ? ' · ' . esc_html( date_i18n( 'd M Y', strtotime( $s['paid_at'] ) ) ) : ''; ?>
                                </span>
                            <?php else : ?>
                                <span class="gk-settle-badge gk-settle-badge-open">⏳ Pending</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
        <?php
    }
}

new Grah_Kalyan_Dispatcher();
