<?php
/**
 * ============================================================
 *  Grah Kalyan — Chadava Items Shortcode + AJAX Handlers
 *  Paste into: functions.php (at the bottom)
 *
 *  KEY FIX: Uses wc_ajax_* hooks (not wp_ajax_*) so that
 *  WooCommerce cart/session is ALWAYS properly loaded.
 * ============================================================
 */

// ============================================================
// 1. SHORTCODE — [chadava_items]
// ============================================================
function gk_chadava_items() {
    ob_start();

    $products = wc_get_products([
        'limit'    => -1,
        'category' => ['chadava-items'],
        'status'   => 'publish',
    ]);

    echo '<div class="gk-chadava-wrapper">';
    echo '<h3 class="gk-chadava-heading">Select Chadava Items</h3>';

    if ( ! empty( $products ) ) {
        foreach ( $products as $product ) {
            $id    = $product->get_id();
            $name  = $product->get_name();
            $price = floatval( $product->get_price() );
            $image = wp_get_attachment_image_url( $product->get_image_id(), 'medium' );
            $desc  = $product->get_short_description();
            if ( ! $desc ) $desc = $product->get_description();
            ?>
            <div class="gk-chadava-card" data-id="<?php echo esc_attr($id); ?>">
                <div class="gk-card-left">
                    <div class="gk-card-name"><?php echo esc_html($name); ?></div>
                    <div class="gk-card-desc"><?php echo wp_trim_words($desc, 20); ?></div>
                    <div class="gk-card-price">₹<?php echo esc_html($price); ?></div>
                </div>
                <div class="gk-card-right">
                    <?php if ($image) { ?>
                        <img src="<?php echo esc_url($image); ?>" class="gk-card-img" alt="<?php echo esc_attr($name); ?>" />
                    <?php } ?>
                    <button
                        class="gk-add-btn"
                        data-id="<?php echo esc_attr($id); ?>"
                        data-name="<?php echo esc_attr($name); ?>"
                        data-price="<?php echo esc_attr($price); ?>"
                    >ADD +</button>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<p>No Chadava items found.</p>';
    }

    echo '</div>';
    ?>
    <div id="gk-total-bar">
        <span id="gk-bar-info">0 items • ₹0</span>
        <button id="gk-bar-btn" onclick="gkGoCheckout()">Make Offering 🙏</button>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('chadava_items', 'gk_chadava_items');


// ============================================================
// 2. PRINT AJAX CONFIG TO PAGE FOOTER
//    Gives JS the correct WC AJAX URL
// ============================================================
add_action('wp_footer', function() {
    if (!is_singular('product')) return;
    ?>
    <script>
        var gkAjax = {
            // ✅ Uses WooCommerce's own AJAX endpoint (not admin-ajax.php)
            wcAjaxUrl: "/?wc-ajax=%%endpoint%%"
        };
    </script>
    <?php
});


// ============================================================
// 3. CART UPDATE HANDLER — Registered on WC's own AJAX system
//    wc_ajax_* ensures WooCommerce cart + session is loaded first
//
//    Called via: /?wc-ajax=gk_update_cart
// ============================================================
add_action('wc_ajax_gk_update_cart',        'gk_update_cart_handler');
add_action('wc_ajax_nopriv_gk_update_cart', 'gk_update_cart_handler'); // for guests

function gk_update_cart_handler() {

    $product_id = intval($_POST['product_id'] ?? 0);
    $quantity   = intval($_POST['quantity']   ?? 0);

    if (!$product_id) {
        wp_send_json_error(['message' => 'Invalid product ID']);
        return;
    }

    $found = false;

    // WC cart is guaranteed to be loaded here (wc_ajax_* hook)
    foreach (WC()->cart->get_cart() as $cart_key => $cart_item) {
        if ((int)$cart_item['product_id'] === $product_id) {
            $found = true;

            if ($quantity <= 0) {
                // ✅ Remove item completely
                WC()->cart->remove_cart_item($cart_key);
            } else {
                // ✅ Set to new quantity
                WC()->cart->set_quantity($cart_key, $quantity, true);
            }
            break;
        }
    }

    WC()->cart->calculate_totals();

    if ($found) {
        wp_send_json_success([
            'updated'     => true,
            'qty'         => $quantity,
            'cart_count'  => WC()->cart->get_cart_contents_count(),
            'cart_total'  => WC()->cart->get_cart_total(),
        ]);
    } else {
        wp_send_json_error(['message' => 'Item not found in cart — cart may be empty']);
    }
}
