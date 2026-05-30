<?php
/**
 * ProgK Kit — Floating CTA Widget
 *
 * - Mobile-only sticky bottom bar: "Book Pooja Now" button
 * - WhatsApp floating bubble (bottom-right)
 * - Live booking indicator badge above sticky bar
 * - Desktop: hidden (optional toggle)
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class ProgK_Floating_CTA_Widget extends \Elementor\Widget_Base {

	public function get_name()       { return 'progk-floating-cta'; }
	public function get_title()      { return esc_html__( 'ProgK — Floating CTA', 'progk-kit' ); }
	public function get_icon()       { return 'eicon-call-to-action'; }
	public function get_categories() { return [ 'general' ]; }
	public function get_keywords()   { return [ 'floating', 'cta', 'sticky', 'whatsapp', 'grah kalyan' ]; }

	protected function register_controls() {

		/* ── Sticky Bar ── */
		$this->start_controls_section( 'section_sticky', [
			'label' => esc_html__( 'Sticky Bottom Bar', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );
		$this->add_control( 'cta_text', [
			'label'   => esc_html__( 'CTA Button Text', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '🙏  Book Pooja Now',
		] );
		$this->add_control( 'cta_url', [
			'label'   => esc_html__( 'CTA URL', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::URL,
			'default' => [ 'url' => '#' ],
		] );
		$this->add_control( 'booking_badge_text', [
			'label'       => esc_html__( 'Live Booking Badge Text', 'progk-kit' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'default'     => '🔥 12 people booked today',
			'description' => 'Leave blank to hide the badge.',
		] );
		$this->add_control( 'show_on_desktop', [
			'label'        => esc_html__( 'Show on Desktop?', 'progk-kit' ),
			'type'         => \Elementor\Controls_Manager::SWITCHER,
			'label_on'     => esc_html__( 'Yes', 'progk-kit' ),
			'label_off'    => esc_html__( 'No (Mobile Only)', 'progk-kit' ),
			'return_value' => 'yes',
			'default'      => '',
		] );
		$this->end_controls_section();

		/* ── WhatsApp Bubble ── */
		$this->start_controls_section( 'section_whatsapp', [
			'label' => esc_html__( 'WhatsApp Bubble', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );
		$this->add_control( 'show_whatsapp', [
			'label'        => esc_html__( 'Show WhatsApp Bubble?', 'progk-kit' ),
			'type'         => \Elementor\Controls_Manager::SWITCHER,
			'label_on'     => esc_html__( 'Yes', 'progk-kit' ),
			'label_off'    => esc_html__( 'No', 'progk-kit' ),
			'return_value' => 'yes',
			'default'      => 'yes',
		] );
		$this->add_control( 'whatsapp_number', [
			'label'       => esc_html__( 'WhatsApp Phone Number', 'progk-kit' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'description' => esc_html__( 'With country code, no spaces. E.g. 919876543210', 'progk-kit' ),
			'default'     => '',
			'condition'   => [ 'show_whatsapp' => 'yes' ],
		] );
		$this->add_control( 'whatsapp_message', [
			'label'     => esc_html__( 'Pre-filled Message', 'progk-kit' ),
			'type'      => \Elementor\Controls_Manager::TEXT,
			'default'   => 'Hello, I want to book a Pooja.',
			'condition' => [ 'show_whatsapp' => 'yes' ],
		] );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = 'progk-fcta-' . $this->get_id();

		$cta_url        = esc_url( $s['cta_url']['url'] ?? '#' );
		$show_desktop   = ( 'yes' === $s['show_on_desktop'] );
		$show_wa        = ( 'yes' === $s['show_whatsapp'] );
		$wa_number      = preg_replace( '/[^0-9]/', '', $s['whatsapp_number'] ?? '' );
		$wa_message     = urlencode( $s['whatsapp_message'] ?? 'Hello, I want to book a Pooja.' );
		$wa_url         = $wa_number ? 'https://wa.me/' . $wa_number . '?text=' . $wa_message : '#';
		$badge_text     = trim( $s['booking_badge_text'] ?? '' );
		$desktop_class  = $show_desktop ? 'progk-fcta-show-desktop' : '';
		?>
<style>
/* ── Floating CTA: sticky bottom bar ── */
#<?php echo $id; ?>.progk-fcta-wrap {
	position: fixed;
	bottom: 0;
	left: 0;
	width: 100%;
	z-index: 9999;
	pointer-events: none; /* children re-enable */
	display: none; /* shown only on mobile by default */
}

/* Show whole thing on mobile always */
@media (max-width: 768px) {
	#<?php echo $id; ?>.progk-fcta-wrap {
		display: flex;
		flex-direction: column;
		align-items: center;
	}
}
/* If show_on_desktop is enabled, show on all screens */
#<?php echo $id; ?>.progk-fcta-wrap.progk-fcta-show-desktop {
	display: flex;
	flex-direction: column;
	align-items: center;
}

/* Badge above bar */
#<?php echo $id; ?> .progk-fcta-badge {
	pointer-events: auto;
	background: var(--progk-maroon);
	color: var(--progk-white);
	font-size: 0.82rem;
	font-weight: 600;
	padding: 7px 18px;
	border-radius: 50px 50px 0 0;
	margin-bottom: 0;
	letter-spacing: 0.4px;
	opacity: 0.95;
	animation: progkFadeUp 0.5s ease-out both;
}

/* Sticky bar itself */
#<?php echo $id; ?> .progk-fcta-bar {
	pointer-events: auto;
	width: 100%;
	background: var(--progk-white);
	padding: 14px 20px;
	box-shadow: 0 -6px 30px rgba(0,0,0,0.12);
	display: flex;
	justify-content: center;
	border-top: 3px solid var(--progk-orange);
}
#<?php echo $id; ?> .progk-fcta-btn {
	background: var(--progk-orange);
	color: var(--progk-white);
	padding: 0 40px;
	min-height: var(--progk-btn-height);
	border-radius: var(--progk-radius-btn);
	font-size: 1rem;
	font-weight: 700;
	text-decoration: none;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 10px;
	width: 100%;
	max-width: 480px;
	box-shadow: 0 8px 24px rgba(249,115,22,0.35);
	transition: background 0.25s, transform 0.2s;
	letter-spacing: 0.5px;
}
#<?php echo $id; ?> .progk-fcta-btn:hover {
	background: var(--progk-maroon);
	transform: translateY(-2px);
}
#<?php echo $id; ?> .progk-fcta-btn:active {
	transform: scale(0.97);
}

/* WhatsApp bubble */
#<?php echo $id; ?> .progk-wa-bubble {
	pointer-events: auto;
	position: fixed;
	bottom: 90px;
	right: 20px;
	width: 58px;
	height: 58px;
	border-radius: 50%;
	background: #25D366;
	color: var(--progk-white);
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 1.7rem;
	box-shadow: 0 8px 24px rgba(37,211,102,0.4);
	text-decoration: none;
	transition: transform 0.25s ease, box-shadow 0.25s ease;
	z-index: 10000;
	animation: progkFadeUp 0.7s ease-out 0.3s both;
}
#<?php echo $id; ?> .progk-wa-bubble:hover {
	transform: scale(1.1) translateY(-3px);
	box-shadow: 0 14px 34px rgba(37,211,102,0.5);
}
/* WhatsApp pulse ring */
#<?php echo $id; ?> .progk-wa-bubble::before {
	content: '';
	position: absolute;
	inset: -4px;
	border-radius: 50%;
	border: 2px solid rgba(37,211,102,0.5);
	animation: progkWaPulse 2s ease-out infinite;
}
@keyframes progkWaPulse {
	0%   { transform: scale(1); opacity: 0.8; }
	100% { transform: scale(1.55); opacity: 0; }
}
/* On desktop, pin to bottom-right if not in sticky bar flow */
@media (min-width: 769px) {
	#<?php echo $id; ?> .progk-wa-bubble {
		bottom: 30px;
		right: 30px;
	}
}
</style>

<div id="<?php echo esc_attr( $id ); ?>" class="progk-widget progk-fcta-wrap <?php echo esc_attr( $desktop_class ); ?>">

	<?php if ( $badge_text ) : ?>
	<div class="progk-fcta-badge"><?php echo esc_html( $badge_text ); ?></div>
	<?php endif; ?>

	<div class="progk-fcta-bar">
		<a href="<?php echo esc_url( $cta_url ); ?>" class="progk-fcta-btn">
			<?php echo esc_html( $s['cta_text'] ); ?>
		</a>
	</div>

	<?php if ( $show_wa ) : ?>
	<a href="<?php echo esc_url( $wa_url ); ?>" class="progk-wa-bubble" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
		<i class="fab fa-whatsapp"></i>
	</a>
	<?php endif; ?>

</div>

<!-- Body spacer so content doesn't sit behind sticky bar on mobile -->
<style>
@media (max-width: 768px) {
	body { padding-bottom: <?php echo $badge_text ? '90px' : '74px'; ?>; }
}
<?php if ( $show_desktop ) : ?>
body { padding-bottom: <?php echo $badge_text ? '90px' : '74px'; ?>; }
<?php endif; ?>
</style>
		<?php
	}
}
