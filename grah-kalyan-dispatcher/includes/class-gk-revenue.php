<?php
/**
 * Grah Kalyan Revenue Sharing System
 *
 * Handles:
 * - Per-product default rate (% or flat ₹)
 * - Per-Pandit rate override per product
 * - Earning calculation on order completion
 * - 15-day settlement cycles
 * - Admin settlement management
 * - Pandit earnings view on dashboard
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class GK_Revenue {

    // ── DB table name ────────────────────────────────────────────────────────
    const TABLE = 'gk_settlement_items';

    public function __construct() {
        // Product rate meta box
        add_action( 'add_meta_boxes',        [ $this, 'add_product_rate_meta_box' ] );
        add_action( 'save_post_product',     [ $this, 'save_product_rate' ] );

        // Pandit rate override on user profile
        add_action( 'show_user_profile',     [ $this, 'render_pandit_rate_fields' ] );
        add_action( 'edit_user_profile',     [ $this, 'render_pandit_rate_fields' ] );
        add_action( 'personal_options_update',  [ $this, 'save_pandit_rate_fields' ] );
        add_action( 'edit_user_profile_update', [ $this, 'save_pandit_rate_fields' ] );

        // Calculate earning when proof is marked received
        add_action( 'gk_proof_received',     [ $this, 'calculate_and_store_earning' ], 10, 1 );

        // Admin settlement pages
        add_action( 'admin_menu',            [ $this, 'register_settlement_pages' ] );
        add_action( 'admin_post_gk_create_settlement',  [ $this, 'handle_create_settlement' ] );
        add_action( 'admin_post_gk_mark_settlement_paid', [ $this, 'handle_mark_paid' ] );

        // DB table on activation
        register_activation_hook( GK_DISPATCHER_FILE, [ $this, 'create_db_table' ] );
    }

    // =========================================================================
    // DB TABLE
    // =========================================================================

    public function create_db_table() {
        global $wpdb;
        $table   = $wpdb->prefix . self::TABLE;
        $charset = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE IF NOT EXISTS {$table} (
            id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            settlement_id BIGINT UNSIGNED NOT NULL,
            pandit_id   BIGINT UNSIGNED NOT NULL,
            order_id    BIGINT UNSIGNED NOT NULL,
            product_name VARCHAR(255) NOT NULL DEFAULT '',
            order_total DECIMAL(10,2) NOT NULL DEFAULT 0,
            rate_type   VARCHAR(10)  NOT NULL DEFAULT 'percent',
            rate_value  DECIMAL(10,2) NOT NULL DEFAULT 0,
            earning     DECIMAL(10,2) NOT NULL DEFAULT 0,
            done_at     DATETIME,
            PRIMARY KEY (id),
            KEY settlement_id (settlement_id),
            KEY pandit_id (pandit_id)
        ) {$charset};";
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    // =========================================================================
    // PRODUCT RATE META BOX
    // =========================================================================

    public function add_product_rate_meta_box() {
        add_meta_box(
            'gk_product_rate',
            '🕉️ Grah Kalyan — Default Pandit Rate',
            [ $this, 'render_product_rate_meta_box' ],
            'product',
            'side',
            'default'
        );
    }

    public function render_product_rate_meta_box( $post ) {
        $rate_type  = get_post_meta( $post->ID, '_gk_rate_type',  true ) ?: 'percent';
        $rate_value = get_post_meta( $post->ID, '_gk_rate_value', true ) ?: '';
        wp_nonce_field( 'gk_product_rate_nonce', 'gk_product_rate_nonce' );
        ?>
        <p style="margin-bottom:8px;"><strong>Default rate for all Pandits:</strong></p>
        <p style="font-size:12px;color:#666;margin-bottom:12px;">
            Individual Pandits can override this on their profile.
        </p>
        <label style="display:block;margin-bottom:6px;">
            <input type="radio" name="gk_rate_type" value="percent" <?php checked( $rate_type, 'percent' ); ?>>
            Percentage of order total (%)
        </label>
        <label style="display:block;margin-bottom:6px;">
            <input type="radio" name="gk_rate_type" value="flat" <?php checked( $rate_type, 'flat' ); ?>>
            Flat amount per ritual (₹)
        </label>
        <label style="display:block;margin-bottom:12px;">
            <input type="radio" name="gk_rate_type" value="fixed_pooja" <?php checked( $rate_type, 'fixed_pooja' ); ?>>
            Fixed Pooja Fee (₹) — One price, all devotees
        </label>
        <p style="font-size:11px;color:#666;background:#FFF9F1;border-left:3px solid #F4A623;padding:6px 8px;margin:0 0 10px;border-radius:0 4px 4px 0;<?php echo $rate_type === 'fixed_pooja' ? '' : 'display:none;'; ?>" id="gk-fixed-pooja-hint">
            🕉️ Pandit does the entire pooja at a single fixed price (e.g. ₹2100) — all names are read, any number of devotees.
        </p>
        <input type="number" name="gk_rate_value" value="<?php echo esc_attr( $rate_value ); ?>"
               min="0" step="0.01" style="width:100%;"
               placeholder="<?php echo $rate_type === 'percent' ? 'e.g. 30' : ( $rate_type === 'fixed_pooja' ? 'e.g. 2100' : 'e.g. 500' ); ?>">
        <p style="font-size:11px;color:#999;margin-top:6px;" id="gk-rate-hint">
            <?php
            if ( $rate_type === 'percent' )         echo 'Enter 30 for 30%';
            elseif ( $rate_type === 'fixed_pooja' )  echo 'Pandit receives this fixed amount for the full pooja.';
            else                                     echo 'Enter 500 for ₹500 flat per ritual';
            ?>
        </p>
        <script>
        (function(){
            var radios = document.querySelectorAll('input[name="gk_rate_type"]');
            var hint   = document.getElementById('gk-rate-hint');
            var fpHint = document.getElementById('gk-fixed-pooja-hint');
            var input  = document.querySelector('input[name="gk_rate_value"]');
            function update(val){
                if(val==='percent'){hint.textContent='Enter 30 for 30%';input.placeholder='e.g. 30';if(fpHint)fpHint.style.display='none';}
                else if(val==='fixed_pooja'){hint.textContent='Pandit receives this fixed amount for the full pooja.';input.placeholder='e.g. 2100';if(fpHint)fpHint.style.display='block';}
                else{hint.textContent='Enter 500 for ₹500 flat per ritual';input.placeholder='e.g. 500';if(fpHint)fpHint.style.display='none';}
            }
            radios.forEach(function(r){r.addEventListener('change',function(){update(this.value);});});
        })();
        </script>
        <?php
    }

    public function save_product_rate( $post_id ) {
        if ( ! isset( $_POST['gk_product_rate_nonce'] ) ) return;
        if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gk_product_rate_nonce'] ) ), 'gk_product_rate_nonce' ) ) return;
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
        if ( isset( $_POST['gk_rate_type'] ) ) {
            update_post_meta( $post_id, '_gk_rate_type',  sanitize_text_field( $_POST['gk_rate_type'] ) );
        }
        if ( isset( $_POST['gk_rate_value'] ) ) {
            update_post_meta( $post_id, '_gk_rate_value', (float) $_POST['gk_rate_value'] );
        }
    }

    // =========================================================================
    // PANDIT RATE OVERRIDE (on user profile)
    // =========================================================================

    public function render_pandit_rate_fields( $user ) {
        if ( ! array_intersect( [ 'pandit', 'wcfm_vendor' ], (array) $user->roles ) ) return;
        if ( ! current_user_can( 'manage_woocommerce' ) && get_current_user_id() !== $user->ID ) return;

        $overrides = get_user_meta( $user->ID, '_gk_rate_overrides', true );
        $overrides = is_array( $overrides ) ? $overrides : [];

        // Get all products
        $products = wc_get_products( [ 'limit' => -1, 'status' => 'publish' ] );
        wp_nonce_field( 'gk_pandit_rate_nonce', 'gk_pandit_rate_nonce' );
        ?>
        <h2>🕉️ Grah Kalyan — Pandit Rate Overrides</h2>
        <p>Set a custom rate for this Pandit per puja. Leave blank to use the product's default rate.</p>
        <table class="form-table">
            <thead>
                <tr>
                    <th>Puja / Product</th>
                    <th>Rate Type</th>
                    <th>Rate Value</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ( $products as $product ) :
                $pid       = $product->get_id();
                $override  = $overrides[ $pid ] ?? [];
                $def_type  = get_post_meta( $pid, '_gk_rate_type',  true ) ?: 'percent';
                $def_val   = get_post_meta( $pid, '_gk_rate_value', true ) ?: '—';
                $ov_type   = $override['type']  ?? '';
                $ov_val    = $override['value'] ?? '';
            ?>
            <tr>
                <td>
                    <strong><?php echo esc_html( $product->get_name() ); ?></strong><br>
                    <span style="color:#999;font-size:12px;">Default: <?php echo esc_html( $def_val ); ?> (<?php echo esc_html( $def_type ); ?>)</span>
                </td>
                <td>
                    <select name="gk_rate_override[<?php echo esc_attr( $pid ); ?>][type]">
                        <option value="">— Use default —</option>
                        <option value="percent"     <?php selected( $ov_type, 'percent' ); ?>>%</option>
                        <option value="flat"         <?php selected( $ov_type, 'flat' ); ?>>₹ Flat per ritual</option>
                        <option value="fixed_pooja" <?php selected( $ov_type, 'fixed_pooja' ); ?>>₹ Fixed Pooja Fee (all devotees)</option>
                    </select>
                </td>
                <td>
                    <input type="number" name="gk_rate_override[<?php echo esc_attr( $pid ); ?>][value]"
                           value="<?php echo esc_attr( $ov_val ); ?>" min="0" step="0.01" style="width:100px;">
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    }

    public function save_pandit_rate_fields( $user_id ) {
        if ( ! isset( $_POST['gk_pandit_rate_nonce'] ) ) return;
        if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gk_pandit_rate_nonce'] ) ), 'gk_pandit_rate_nonce' ) ) return;
        if ( ! current_user_can( 'manage_woocommerce' ) ) return;

        $raw       = $_POST['gk_rate_override'] ?? [];
        $overrides = [];
        foreach ( $raw as $pid => $data ) {
            $type  = sanitize_text_field( $data['type'] ?? '' );
            $value = (float) ( $data['value'] ?? 0 );
            if ( $type && $value > 0 ) {
                $overrides[ absint( $pid ) ] = [ 'type' => $type, 'value' => $value ];
            }
        }
        update_user_meta( $user_id, '_gk_rate_overrides', $overrides );
    }

    // =========================================================================
    // EARNING CALCULATION
    // =========================================================================

    /**
     * Get the effective rate for a Pandit on a specific product.
     * Returns [ 'type' => 'percent'|'flat', 'value' => float ]
     */
    public function get_effective_rate( int $pandit_id, int $product_id ): array {
        // Check Pandit-specific override first
        $overrides = get_user_meta( $pandit_id, '_gk_rate_overrides', true );
        if ( is_array( $overrides ) && isset( $overrides[ $product_id ] ) ) {
            return $overrides[ $product_id ];
        }
        // Fall back to product default
        $type  = get_post_meta( $product_id, '_gk_rate_type',  true ) ?: 'percent';
        $value = (float) get_post_meta( $product_id, '_gk_rate_value', true );
        return [ 'type' => $type, 'value' => $value ];
    }

    /**
     * Calculate earning for one order item.
     */
    public function calculate_earning( float $order_total, array $rate ): float {
        if ( $rate['value'] <= 0 ) return 0.0;
        // Both 'flat' (flat per ritual) and 'fixed_pooja' (one price for all devotees) return the value directly.
        if ( $rate['type'] === 'flat' || $rate['type'] === 'fixed_pooja' ) {
            return round( $rate['value'], 2 );
        }
        return round( $order_total * $rate['value'] / 100, 2 );
    }

    /**
     * Called when admin marks proof received.
     * Calculates and stores the Pandit's earning on the order.
     */
    public function calculate_and_store_earning( WC_Order $order ) {
        $pandit_id = (int) $order->get_meta( '_assigned_pandit_id', true );
        if ( ! $pandit_id ) return;

        $order_total = (float) $order->get_total();
        $total_earning = 0.0;
        $rate_used = null;

        // Use the first product's rate (most orders have one puja)
        foreach ( $order->get_items() as $item ) {
            $product_id = $item->get_product_id();
            $rate       = $this->get_effective_rate( $pandit_id, $product_id );
            $earning    = $this->calculate_earning( $order_total, $rate );
            $total_earning += $earning;
            $rate_used = $rate;
            break; // One puja per order
        }

        $order->update_meta_data( '_pandit_earning',    $total_earning );
        $order->update_meta_data( '_pandit_rate_type',  $rate_used['type'] ?? '' );
        $order->update_meta_data( '_pandit_rate_value', $rate_used['value'] ?? 0 );
        $order->save();
    }

    // =========================================================================
    // SETTLEMENT CYCLES
    // =========================================================================

    /**
     * Generate the two 15-day periods for a given month.
     * Period 1: 1st – 15th
     * Period 2: 16th – last day of month
     */
    public static function get_periods_for_month( int $year, int $month ): array {
        $last_day = (int) date( 't', mktime( 0, 0, 0, $month, 1, $year ) );
        return [
            [
                'label' => date( 'M Y', mktime( 0, 0, 0, $month, 1, $year ) ) . ' (1–15)',
                'start' => sprintf( '%04d-%02d-01', $year, $month ),
                'end'   => sprintf( '%04d-%02d-15', $year, $month ),
            ],
            [
                'label' => date( 'M Y', mktime( 0, 0, 0, $month, 1, $year ) ) . ' (16–' . $last_day . ')',
                'start' => sprintf( '%04d-%02d-16', $year, $month ),
                'end'   => sprintf( '%04d-%02d-%02d', $year, $month, $last_day ),
            ],
        ];
    }

    /**
     * Get all completed orders for a Pandit within a date range.
     * Returns array of order objects.
     */
    public function get_pandit_orders_in_range( int $pandit_id, string $date_start, string $date_end ): array {
        return wc_get_orders( [
            'limit'        => -1,
            'status'       => [ 'completed', 'ritual-completed' ],
            'date_created' => $date_start . '...' . $date_end . ' 23:59:59',
            'meta_query'   => [
                [
                    'key'     => '_assigned_pandit_id',
                    'value'   => $pandit_id,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ],
                [
                    'key'     => '_pooja_done',
                    'value'   => '1',
                    'compare' => '=',
                ],
            ],
        ] );
    }

    // =========================================================================
    // ADMIN SETTLEMENT PAGES
    // =========================================================================

    public function register_settlement_pages() {
        add_submenu_page(
            'woocommerce',
            'Pandit Settlements',
            '💰 Settlements',
            'manage_woocommerce',
            'gk-settlements',
            [ $this, 'render_settlements_page' ]
        );
    }

    public function render_settlements_page() {
        $action = $_GET['gk_action'] ?? 'list';

        if ( $action === 'view' && isset( $_GET['settlement_id'] ) ) {
            $this->render_settlement_detail( absint( $_GET['settlement_id'] ) );
            return;
        }
        if ( $action === 'new' ) {
            $this->render_new_settlement_form();
            return;
        }
        $this->render_settlements_list();
    }

    private function render_settlements_list() {
        // Get all settlements (stored as custom post type)
        $settlements = get_posts( [
            'post_type'      => 'gk_settlement',
            'posts_per_page' => -1,
            'post_status'    => [ 'publish', 'draft' ],
            'orderby'        => 'date',
            'order'          => 'DESC',
        ] );

        // Suggest current period
        $now    = new DateTime( 'now', new DateTimeZone( 'Asia/Kolkata' ) );
        $day    = (int) $now->format( 'j' );
        $month  = (int) $now->format( 'n' );
        $year   = (int) $now->format( 'Y' );
        $periods = self::get_periods_for_month( $year, $month );
        $suggested = $day <= 15 ? $periods[0] : $periods[1];
        ?>
        <div class="wrap">
        <style>
        .gk-settle-wrap{font-family:-apple-system,sans-serif;max-width:1000px;}
        .gk-settle-header{background:linear-gradient(135deg,#6B1313,#8B1A1A);border-radius:10px;padding:20px 24px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;}
        .gk-settle-header h1{color:#fff;margin:0;font-size:1.3em;}
        .gk-settle-table{width:100%;border-collapse:collapse;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.08);}
        .gk-settle-table th{background:#6B1313;color:#fff;padding:12px 16px;text-align:left;font-size:.82em;text-transform:uppercase;letter-spacing:.05em;}
        .gk-settle-table td{padding:12px 16px;border-bottom:1px solid #F3F4F6;font-size:.9em;}
        .gk-settle-table tr:last-child td{border-bottom:none;}
        .gk-badge-paid{background:#DCFCE7;color:#166534;padding:3px 10px;border-radius:50px;font-size:.78em;font-weight:700;}
        .gk-badge-open{background:#FEF3C7;color:#92400E;padding:3px 10px;border-radius:50px;font-size:.78em;font-weight:700;}
        .gk-suggest-box{background:#EFF6FF;border:1px solid #BFDBFE;border-radius:8px;padding:16px 20px;margin-bottom:20px;}
        </style>
        <div class="gk-settle-wrap">
        <div class="gk-settle-header">
            <h1>💰 Pandit Settlements</h1>
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=gk-settlements&gk_action=new' ) ); ?>" class="button button-primary">+ New Settlement</a>
        </div>

        <div class="gk-suggest-box">
            <strong>📅 Current Period:</strong> <?php echo esc_html( $suggested['label'] ); ?>
            (<?php echo esc_html( $suggested['start'] ); ?> to <?php echo esc_html( $suggested['end'] ); ?>)
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=gk-settlements&gk_action=new&preset_start=' . $suggested['start'] . '&preset_end=' . $suggested['end'] . '&preset_label=' . urlencode( $suggested['label'] ) ) ); ?>"
               class="button button-small" style="margin-left:12px;">Generate This Period</a>
        </div>

        <?php if ( empty( $settlements ) ) : ?>
            <p>No settlements yet. Create your first one above.</p>
        <?php else : ?>
        <table class="gk-settle-table">
            <thead>
                <tr>
                    <th>Settlement</th>
                    <th>Period</th>
                    <th>Pandits</th>
                    <th>Total Payable</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ( $settlements as $s ) :
                $start      = get_post_meta( $s->ID, '_gk_period_start', true );
                $end        = get_post_meta( $s->ID, '_gk_period_end',   true );
                $status     = get_post_meta( $s->ID, '_gk_status',       true ) ?: 'open';
                $total      = (float) get_post_meta( $s->ID, '_gk_total_payable', true );
                $pandit_cnt = (int) get_post_meta( $s->ID, '_gk_pandit_count',    true );
                $paid_at    = get_post_meta( $s->ID, '_gk_paid_at', true );
            ?>
            <tr>
                <td><strong><?php echo esc_html( $s->post_title ); ?></strong></td>
                <td><?php echo esc_html( $start ); ?> → <?php echo esc_html( $end ); ?></td>
                <td><?php echo esc_html( $pandit_cnt ); ?> Pandits</td>
                <td><strong>₹<?php echo number_format( $total, 2 ); ?></strong></td>
                <td>
                    <?php if ( $status === 'paid' ) : ?>
                        <span class="gk-badge-paid">✅ Paid <?php echo $paid_at ? esc_html( date_i18n( 'd M Y', strtotime( $paid_at ) ) ) : ''; ?></span>
                    <?php else : ?>
                        <span class="gk-badge-open">⏳ Open</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=gk-settlements&gk_action=view&settlement_id=' . $s->ID ) ); ?>" class="button button-small">View</a>
                    <?php if ( $status !== 'paid' ) : ?>
                    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline;">
                        <input type="hidden" name="action" value="gk_mark_settlement_paid">
                        <input type="hidden" name="settlement_id" value="<?php echo esc_attr( $s->ID ); ?>">
                        <?php wp_nonce_field( 'gk_mark_settlement_paid_nonce', 'gk_settle_nonce' ); ?>
                        <button type="submit" class="button button-small" style="background:#059669;color:#fff;border-color:#059669;"
                            onclick="return confirm('Mark this entire settlement as paid?')">✅ Mark Paid</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
        </div>
        </div>
        <?php
    }

    private function render_new_settlement_form() {
        $preset_start = sanitize_text_field( $_GET['preset_start'] ?? '' );
        $preset_end   = sanitize_text_field( $_GET['preset_end']   ?? '' );
        $preset_label = sanitize_text_field( $_GET['preset_label'] ?? '' );
        $vendors      = get_users( [ 'role__in' => [ 'pandit', 'wcfm_vendor' ] ] );
        ?>
        <div class="wrap">
        <h1>New Settlement Period</h1>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="gk_create_settlement">
            <?php wp_nonce_field( 'gk_create_settlement_nonce', 'gk_settle_nonce' ); ?>
            <table class="form-table">
                <tr>
                    <th>Settlement Name</th>
                    <td><input type="text" name="settlement_name" value="<?php echo esc_attr( $preset_label ); ?>" class="regular-text" required placeholder="e.g. Kalashtami May 2026 (1–15)"></td>
                </tr>
                <tr>
                    <th>Period Start</th>
                    <td><input type="date" name="period_start" value="<?php echo esc_attr( $preset_start ); ?>" required></td>
                </tr>
                <tr>
                    <th>Period End</th>
                    <td><input type="date" name="period_end" value="<?php echo esc_attr( $preset_end ); ?>" required></td>
                </tr>
                <tr>
                    <th>Include Pandits</th>
                    <td>
                        <?php foreach ( $vendors as $v ) : ?>
                        <label style="display:block;margin-bottom:4px;">
                            <input type="checkbox" name="pandit_ids[]" value="<?php echo esc_attr( $v->ID ); ?>" checked>
                            <?php echo esc_html( $v->display_name ); ?> (<?php echo esc_html( $v->user_email ); ?>)
                        </label>
                        <?php endforeach; ?>
                    </td>
                </tr>
            </table>
            <p class="submit">
                <button type="submit" class="button button-primary">Generate Settlement Report</button>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=gk-settlements' ) ); ?>" class="button">Cancel</a>
            </p>
        </form>
        </div>
        <?php
    }

    private function render_settlement_detail( int $settlement_id ) {
        global $wpdb;
        $table   = $wpdb->prefix . self::TABLE;
        $post    = get_post( $settlement_id );
        if ( ! $post || $post->post_type !== 'gk_settlement' ) {
            echo '<div class="wrap"><p>Settlement not found.</p></div>';
            return;
        }

        $start   = get_post_meta( $settlement_id, '_gk_period_start', true );
        $end     = get_post_meta( $settlement_id, '_gk_period_end',   true );
        $status  = get_post_meta( $settlement_id, '_gk_status',       true ) ?: 'open';

        // Get all line items for this settlement
        $items = $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$table} WHERE settlement_id = %d ORDER BY pandit_id, done_at",
            $settlement_id
        ) );

        // Group by pandit
        $by_pandit = [];
        foreach ( $items as $item ) {
            $by_pandit[ $item->pandit_id ][] = $item;
        }
        ?>
        <div class="wrap">
        <h1><?php echo esc_html( $post->post_title ); ?></h1>
        <p>
            <strong>Period:</strong> <?php echo esc_html( $start ); ?> to <?php echo esc_html( $end ); ?> &nbsp;|&nbsp;
            <strong>Status:</strong> <?php echo $status === 'paid' ? '✅ Paid' : '⏳ Open'; ?>
            &nbsp;|&nbsp;
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=gk-settlements' ) ); ?>">← Back to Settlements</a>
        </p>

        <?php foreach ( $by_pandit as $pandit_id => $pandit_items ) :
            $pandit      = get_userdata( $pandit_id );
            $pandit_name = $pandit ? $pandit->display_name : 'Unknown';
            $pandit_total = array_sum( array_column( $pandit_items, 'earning' ) );
        ?>
        <div style="background:#fff;border:1px solid #E5E7EB;border-radius:10px;margin-bottom:24px;overflow:hidden;">
            <div style="background:#6B1313;color:#fff;padding:12px 18px;display:flex;justify-content:space-between;align-items:center;">
                <strong><?php echo esc_html( $pandit_name ); ?></strong>
                <span>Total: <strong>₹<?php echo number_format( $pandit_total, 2 ); ?></strong></span>
            </div>
            <table style="width:100%;border-collapse:collapse;font-size:.88em;">
                <thead>
                    <tr style="background:#FFF9F1;">
                        <th style="padding:10px 14px;text-align:left;border-bottom:1px solid #E5E7EB;">Order #</th>
                        <th style="padding:10px 14px;text-align:left;border-bottom:1px solid #E5E7EB;">Puja</th>
                        <th style="padding:10px 14px;text-align:left;border-bottom:1px solid #E5E7EB;">Order Total</th>
                        <th style="padding:10px 14px;text-align:left;border-bottom:1px solid #E5E7EB;">Rate</th>
                        <th style="padding:10px 14px;text-align:left;border-bottom:1px solid #E5E7EB;">Pandit Earning</th>
                        <th style="padding:10px 14px;text-align:left;border-bottom:1px solid #E5E7EB;">Completed</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ( $pandit_items as $item ) : ?>
                <tr style="border-bottom:1px solid #F3F4F6;">
                    <td style="padding:10px 14px;"><a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-orders&action=edit&id=' . $item->order_id ) ); ?>">#<?php echo esc_html( $item->order_id ); ?></a></td>
                    <td style="padding:10px 14px;"><?php echo esc_html( $item->product_name ); ?></td>
                    <td style="padding:10px 14px;">₹<?php echo number_format( $item->order_total, 2 ); ?></td>
                    <td style="padding:10px 14px;">
                        <?php if ( $item->rate_type === 'flat' ) : ?>
                            ₹<?php echo number_format( $item->rate_value, 2 ); ?> flat
                        <?php elseif ( $item->rate_type === 'fixed_pooja' ) : ?>
                            ₹<?php echo number_format( $item->rate_value, 2 ); ?> fixed pooja fee
                        <?php else : ?>
                            <?php echo number_format( $item->rate_value, 1 ); ?>%
                        <?php endif; ?>
                    </td>
                    <td style="padding:10px 14px;"><strong style="color:#059669;">₹<?php echo number_format( $item->earning, 2 ); ?></strong></td>
                    <td style="padding:10px 14px;color:#6B7280;font-size:.85em;"><?php echo $item->done_at ? esc_html( date_i18n( 'd M Y, g:i a', strtotime( $item->done_at ) ) ) : '—'; ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background:#F9FAFB;">
                        <td colspan="4" style="padding:10px 14px;font-weight:700;text-align:right;">Total for <?php echo esc_html( $pandit_name ); ?>:</td>
                        <td style="padding:10px 14px;font-weight:700;color:#059669;font-size:1.1em;">₹<?php echo number_format( $pandit_total, 2 ); ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php endforeach; ?>

        <?php if ( $status !== 'paid' ) : ?>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="gk_mark_settlement_paid">
            <input type="hidden" name="settlement_id" value="<?php echo esc_attr( $settlement_id ); ?>">
            <?php wp_nonce_field( 'gk_mark_settlement_paid_nonce', 'gk_settle_nonce' ); ?>
            <button type="submit" class="button button-primary" style="background:#059669;border-color:#059669;"
                onclick="return confirm('Mark this entire settlement as paid? Pandits will see it as settled.')">
                ✅ Mark Entire Settlement as Paid
            </button>
        </form>
        <?php endif; ?>
        </div>
        <?php
    }

    // =========================================================================
    // FORM HANDLERS
    // =========================================================================

    public function handle_create_settlement() {
        if ( ! isset( $_POST['gk_settle_nonce'] ) ||
             ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gk_settle_nonce'] ) ), 'gk_create_settlement_nonce' ) ) {
            wp_die( 'Security check failed.' );
        }
        if ( ! current_user_can( 'manage_woocommerce' ) ) wp_die( 'Unauthorized.' );

        global $wpdb;
        $table       = $wpdb->prefix . self::TABLE;
        $name        = sanitize_text_field( $_POST['settlement_name'] ?? '' );
        $start       = sanitize_text_field( $_POST['period_start'] ?? '' );
        $end         = sanitize_text_field( $_POST['period_end']   ?? '' );
        $pandit_ids  = array_map( 'absint', $_POST['pandit_ids'] ?? [] );

        if ( ! $name || ! $start || ! $end || empty( $pandit_ids ) ) {
            wp_die( 'Please fill all fields and select at least one Pandit.' );
        }

        // Create the settlement post
        $post_id = wp_insert_post( [
            'post_title'  => $name,
            'post_type'   => 'gk_settlement',
            'post_status' => 'publish',
        ] );

        update_post_meta( $post_id, '_gk_period_start', $start );
        update_post_meta( $post_id, '_gk_period_end',   $end );
        update_post_meta( $post_id, '_gk_status',       'open' );

        $grand_total   = 0.0;
        $pandit_count  = 0;

        foreach ( $pandit_ids as $pandit_id ) {
            $orders = $this->get_pandit_orders_in_range( $pandit_id, $start, $end );
            if ( empty( $orders ) ) continue;
            $pandit_count++;

            foreach ( $orders as $order ) {
                $earning    = (float) $order->get_meta( '_pandit_earning', true );
                $rate_type  = $order->get_meta( '_pandit_rate_type',  true ) ?: 'percent';
                $rate_value = (float) $order->get_meta( '_pandit_rate_value', true );
                $done_at    = $order->get_meta( '_pooja_done_at', true );
                $puja_name  = implode( ', ', array_map( fn( $i ) => $i->get_name(), $order->get_items() ) );

                // If earning wasn't pre-calculated, calculate now
                if ( $earning <= 0 ) {
                    foreach ( $order->get_items() as $item ) {
                        $rate    = $this->get_effective_rate( $pandit_id, $item->get_product_id() );
                        $earning = $this->calculate_earning( (float) $order->get_total(), $rate );
                        $rate_type  = $rate['type'];
                        $rate_value = $rate['value'];
                        break;
                    }
                }

                $wpdb->insert( $table, [
                    'settlement_id' => $post_id,
                    'pandit_id'     => $pandit_id,
                    'order_id'      => $order->get_id(),
                    'product_name'  => $puja_name,
                    'order_total'   => (float) $order->get_total(),
                    'rate_type'     => $rate_type,
                    'rate_value'    => $rate_value,
                    'earning'       => $earning,
                    'done_at'       => $done_at ?: null,
                ], [ '%d', '%d', '%d', '%s', '%f', '%s', '%f', '%f', '%s' ] );

                $grand_total += $earning;
            }
        }

        update_post_meta( $post_id, '_gk_total_payable', $grand_total );
        update_post_meta( $post_id, '_gk_pandit_count',  $pandit_count );

        wp_safe_redirect( admin_url( 'admin.php?page=gk-settlements&gk_action=view&settlement_id=' . $post_id ) );
        exit;
    }

    public function handle_mark_paid() {
        if ( ! isset( $_POST['gk_settle_nonce'] ) ||
             ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gk_settle_nonce'] ) ), 'gk_mark_settlement_paid_nonce' ) ) {
            wp_die( 'Security check failed.' );
        }
        if ( ! current_user_can( 'manage_woocommerce' ) ) wp_die( 'Unauthorized.' );

        $settlement_id = absint( $_POST['settlement_id'] ?? 0 );
        if ( ! $settlement_id ) wp_die( 'Invalid settlement.' );

        update_post_meta( $settlement_id, '_gk_status',  'paid' );
        update_post_meta( $settlement_id, '_gk_paid_at', current_time( 'mysql' ) );

        wp_safe_redirect( admin_url( 'admin.php?page=gk-settlements&gk_action=view&settlement_id=' . $settlement_id . '&marked_paid=1' ) );
        exit;
    }

    // =========================================================================
    // PANDIT EARNINGS DATA (used by dashboard shortcode)
    // =========================================================================

    /**
     * Get current unsettled earnings for a Pandit.
     * Returns [ 'orders' => int, 'total' => float, 'period_label' => string ]
     */
    public function get_current_earnings( int $pandit_id ): array {
        $now    = new DateTime( 'now', new DateTimeZone( 'Asia/Kolkata' ) );
        $day    = (int) $now->format( 'j' );
        $month  = (int) $now->format( 'n' );
        $year   = (int) $now->format( 'Y' );
        $periods = self::get_periods_for_month( $year, $month );
        $period  = $day <= 15 ? $periods[0] : $periods[1];

        $orders = $this->get_pandit_orders_in_range( $pandit_id, $period['start'], $period['end'] );
        $total  = 0.0;
        foreach ( $orders as $o ) {
            $earning = (float) $o->get_meta( '_pandit_earning', true );
            if ( $earning <= 0 ) {
                foreach ( $o->get_items() as $item ) {
                    $rate    = $this->get_effective_rate( $pandit_id, $item->get_product_id() );
                    $earning = $this->calculate_earning( (float) $o->get_total(), $rate );
                    break;
                }
            }
            $total += $earning;
        }

        return [
            'orders'       => count( $orders ),
            'total'        => $total,
            'period_label' => $period['label'],
            'period_end'   => $period['end'],
        ];
    }

    /**
     * Get past settlements for a Pandit.
     */
    public function get_past_settlements( int $pandit_id ): array {
        global $wpdb;
        $table = $wpdb->prefix . self::TABLE;

        $rows = $wpdb->get_results( $wpdb->prepare(
            "SELECT si.settlement_id, SUM(si.earning) as total, COUNT(*) as order_count
             FROM {$table} si
             WHERE si.pandit_id = %d
             GROUP BY si.settlement_id
             ORDER BY si.settlement_id DESC
             LIMIT 10",
            $pandit_id
        ) );

        $result = [];
        foreach ( $rows as $row ) {
            $post   = get_post( $row->settlement_id );
            $status = get_post_meta( $row->settlement_id, '_gk_status',       true ) ?: 'open';
            $start  = get_post_meta( $row->settlement_id, '_gk_period_start', true );
            $end    = get_post_meta( $row->settlement_id, '_gk_period_end',   true );
            $paid_at = get_post_meta( $row->settlement_id, '_gk_paid_at',     true );
            $result[] = [
                'label'       => $post ? $post->post_title : 'Settlement #' . $row->settlement_id,
                'start'       => $start,
                'end'         => $end,
                'order_count' => (int) $row->order_count,
                'total'       => (float) $row->total,
                'status'      => $status,
                'paid_at'     => $paid_at,
            ];
        }
        return $result;
    }
}
