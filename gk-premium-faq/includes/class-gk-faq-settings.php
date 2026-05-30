<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class GK_FAQ_Settings {

    private $default_faqs = [
        [ 'q' => 'Why book this pooja online?', 'a' => 'Book sacred temple poojas from anywhere and receive divine blessings through authentic Vedic rituals performed by verified pandits.' ],
        [ 'q' => 'Will I receive pooja updates?', 'a' => 'Yes. Devotees receive pooja photos, videos, or ritual updates after completion for complete transparency.' ],
        [ 'q' => 'How is the pooja performed?', 'a' => 'Temple pandits perform the pooja using your submitted name and sankalp details according to Vedic traditions.' ],
        [ 'q' => 'What should I do on the day of the pooja?', 'a' => 'Maintain a peaceful and devotional mindset. You may join the ritual spiritually through prayer and meditation from home.' ],
        [ 'q' => 'Is prasad included?', 'a' => 'Selected poojas may include prasad delivery depending on the temple and package selected.' ],
        [ 'q' => 'Are the pandits verified?', 'a' => 'Yes. All poojas are conducted by experienced and verified temple pandits.' ],
        [ 'q' => 'How long does the pooja take?', 'a' => 'Most poojas are completed within the scheduled temple muhurat and updates are usually shared shortly after.' ],
        [ 'q' => 'Will I receive a recording of the pooja?', 'a' => 'Many poojas include photos or video recordings based on temple availability.' ],
        [ 'q' => 'What will be done in this pooja?', 'a' => 'The ritual may include mantra chanting, sankalp, aarti, offerings, and prayers dedicated to the deity.' ],
        [ 'q' => 'How many devotees have booked poojas?', 'a' => 'Thousands of devotees trust online pooja services to participate in sacred temple rituals across India.' ]
    ];

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_scripts' ] );
    }

    public function enqueue_admin_scripts( $hook ) {
        if ( 'toplevel_page_gk-faq-settings' !== $hook ) {
            return;
        }
        wp_enqueue_style( 'gk-faq-admin-css', GK_FAQ_URL . 'assets/css/gk-faq-admin.css', [], GK_FAQ_VERSION );
        wp_enqueue_script( 'gk-faq-admin-js', GK_FAQ_URL . 'assets/js/gk-faq-admin.js', ['jquery', 'jquery-ui-sortable'], GK_FAQ_VERSION, true );
    }

    public function add_settings_page() {
        add_menu_page(
            __( 'GK FAQ Settings', 'gk-premium-faq' ),
            __( 'GK FAQ Settings', 'gk-premium-faq' ),
            'manage_options',
            'gk-faq-settings',
            [ $this, 'render_settings_page' ],
            'dashicons-format-chat',
            58
        );
    }

    public function render_settings_page() {
        if ( isset( $_POST['gk_faq_save_nonce'] ) && wp_verify_nonce( $_POST['gk_faq_save_nonce'], 'gk_faq_save_action' ) ) {
            $this->save_settings();
            echo '<div class="updated"><p>Settings saved.</p></div>';
        }

        $items_json = get_option( 'gk_global_faqs', '' );
        $items = json_decode( $items_json, true );
        if ( ! is_array( $items ) || empty( $items ) ) {
            $items = $this->default_faqs;
        }

        $default_open = get_option( 'gk_global_faq_default_open', '-1' );
        ?>
        <div class="wrap">
            <h1><?php _e( 'Global FAQ Settings', 'gk-premium-faq' ); ?></h1>
            <p><?php _e( 'Manage the FAQs that will appear globally across all products using the GK Premium FAQ widget.', 'gk-premium-faq' ); ?></p>

            <form method="post">
                <?php wp_nonce_field( 'gk_faq_save_action', 'gk_faq_save_nonce' ); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e( 'Default Open Item', 'gk-premium-faq' ); ?></th>
                        <td>
                            <select name="gk_global_faq_default_open">
                                <option value="-1" <?php selected( $default_open, '-1' ); ?>><?php _e( 'None (All Closed)', 'gk-premium-faq' ); ?></option>
                                <option value="0" <?php selected( $default_open, '0' ); ?>><?php _e( 'First Item', 'gk-premium-faq' ); ?></option>
                                <option value="1" <?php selected( $default_open, '1' ); ?>><?php _e( 'Second Item', 'gk-premium-faq' ); ?></option>
                            </select>
                        </td>
                    </tr>
                </table>

                <div class="gk-faq-repeater-wrapper" style="background: #fff; padding: 20px; border: 1px solid #ccd0d4; margin-top: 20px;">
                    <h3><?php _e( 'FAQ Items', 'gk-premium-faq' ); ?></h3>
                    <p class="description"><?php _e( 'Drag to reorder. Leave Question empty to remove an item upon saving.', 'gk-premium-faq' ); ?></p>
                    
                    <ul id="gk-faq-items-list">
                        <?php foreach ( $items as $index => $item ) : ?>
                            <li class="gk-faq-item">
                                <span class="gk-faq-drag-handle">☰</span>
                                <div class="gk-faq-inputs">
                                    <input type="text" name="_gk_faq_q[]" value="<?php echo esc_attr( $item['q'] ); ?>" placeholder="Question" class="gk-faq-q-input" />
                                    <textarea name="_gk_faq_a[]" placeholder="Answer" rows="2"><?php echo esc_textarea( $item['a'] ); ?></textarea>
                                </div>
                                <button type="button" class="button gk-faq-remove-btn">Remove</button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="button" id="gk-faq-add-btn"><?php _e( '+ Add FAQ', 'gk-premium-faq' ); ?></button>
                </div>

                <p class="submit">
                    <input type="submit" name="submit" id="submit" class="button button-primary" value="<?php _e( 'Save Global FAQs', 'gk-premium-faq' ); ?>">
                </p>
            </form>
        </div>
        <?php
    }

    private function save_settings() {
        if ( isset( $_POST['gk_global_faq_default_open'] ) ) {
            update_option( 'gk_global_faq_default_open', sanitize_text_field( $_POST['gk_global_faq_default_open'] ) );
        }

        if ( isset( $_POST['_gk_faq_q'] ) && is_array( $_POST['_gk_faq_q'] ) ) {
            $faqs = [];
            $qs = $_POST['_gk_faq_q'];
            $as = isset( $_POST['_gk_faq_a'] ) ? $_POST['_gk_faq_a'] : [];

            for ( $i = 0; $i < count( $qs ); $i++ ) {
                $q = sanitize_text_field( wp_unslash( $qs[$i] ) );
                $a = sanitize_textarea_field( wp_unslash( $as[$i] ?? '' ) );
                if ( ! empty( $q ) ) {
                    $faqs[] = [ 'q' => $q, 'a' => $a ];
                }
            }
            update_option( 'gk_global_faqs', wp_json_encode( $faqs ) );
        }
    }
}
