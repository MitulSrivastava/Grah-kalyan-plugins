<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GKHS_Widget extends \Elementor\Widget_Base {

	/* ── Identity ─────────────────────────────────────────────────────────── */
	public function get_name()       { return 'gkhs-hero-slider'; }
	public function get_title()      { return 'GK Hero Slider'; }
	public function get_icon()       { return 'eicon-slider-push'; }
	public function get_categories() { return [ 'general' ]; }
	public function get_keywords()   { return [ 'hero', 'slider', 'grah kalyan', 'puja', 'pooja' ]; }

	/* ── Asset dependencies ───────────────────────────────────────────────── */
	public function get_style_depends()  { return [ 'gkhs-style', 'gkhs-fontawesome', 'gkhs-google-fonts' ]; }
	public function get_script_depends() { return [ 'gkhs-script' ]; }

	/* ── Controls ─────────────────────────────────────────────────────────── */
	protected function register_controls() {

		$this->start_controls_section(
			'section_slides',
			[
				'label' => 'Hero Slides',
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control( 'title', [
			'label'       => 'Heading',
			'type'        => \Elementor\Controls_Manager::TEXT,
			'default'     => 'Divine<br>Beginnings',
			'description' => 'Use &lt;br&gt; for a line break.',
			'label_block' => true,
		] );

		$repeater->add_control( 'subtitle', [
			'label'   => 'Subtitle',
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => 'Invoke peace, prosperity, and auspicious energy into your new home with traditional Vedic rituals.',
			'rows'    => 3,
		] );

		$repeater->add_control( 'btn_text', [
			'label'   => 'Button Text',
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'BOOK POOJA',
		] );

		$repeater->add_control( 'btn_link', [
			'label'   => 'Button Link',
			'type'    => \Elementor\Controls_Manager::URL,
			'default' => [ 'url' => '#' ],
		] );

		$repeater->add_control( 'bg_image', [
			'label'   => 'Background Image',
			'type'    => \Elementor\Controls_Manager::MEDIA,
			'default' => [ 'url' => '' ],
		] );

		$repeater->add_control( 'card_image', [
			'label'   => 'Card Photo',
			'type'    => \Elementor\Controls_Manager::MEDIA,
			'default' => [ 'url' => '' ],
		] );

		$repeater->add_control( 'card_label', [
			'label'   => 'Card Label',
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'VASTU SHANTI',
		] );

		$repeater->add_control( 'card_icon', [
			'label'       => 'Card Icon (FontAwesome class)',
			'type'        => \Elementor\Controls_Manager::TEXT,
			'default'     => 'fas fa-map-marker-alt',
			'description' => 'e.g. fas fa-map-marker-alt &nbsp;|&nbsp; fas fa-globe &nbsp;|&nbsp; fas fa-om',
		] );

		$this->add_control( 'slides', [
			'label'       => 'Slides',
			'type'        => \Elementor\Controls_Manager::REPEATER,
			'fields'      => $repeater->get_controls(),
			'default'     => [
				[
					'title'      => 'Divine<br>Beginnings',
					'subtitle'   => 'Invoke peace, prosperity, and auspicious energy into your new home with traditional Vedic rituals.',
					'btn_text'   => 'BOOK POOJA',
					'card_label' => 'VASTU SHANTI',
					'card_icon'  => 'fas fa-map-marker-alt',
				],
				[
					'title'      => 'Ganesh<br>Sthapana',
					'subtitle'   => 'Invoke the remover of obstacles for a blessed beginning to your new journey.',
					'btn_text'   => 'BOOK POOJA',
					'card_label' => 'GANESH STHAPANA',
					'card_icon'  => 'fas fa-map-marker-alt',
				],
				[
					'title'      => 'Griha<br>Pravesh',
					'subtitle'   => 'Step into your new life with eternal peace and divine grace filling every room.',
					'btn_text'   => 'BOOK POOJA',
					'card_label' => 'GRIHA PRAVESH',
					'card_icon'  => 'fas fa-globe',
				],
				[
					'title'      => 'Satyanarayan<br>Katha',
					'subtitle'   => 'Seek the absolute truth and abundant blessings for an upcoming milestone.',
					'btn_text'   => 'BOOK POOJA',
					'card_label' => 'KATHA POOJA',
					'card_icon'  => 'fas fa-map-marker-alt',
				],
			],
			'title_field' => '{{{ card_label }}}',
		] );

		/* Autoplay toggle */
		$this->add_control( 'autoplay', [
			'label'        => 'Auto Play',
			'type'         => \Elementor\Controls_Manager::SWITCHER,
			'label_on'     => 'Yes',
			'label_off'    => 'No',
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->add_control( 'autoplay_delay', [
			'label'      => 'Auto Play Delay (ms)',
			'type'       => \Elementor\Controls_Manager::NUMBER,
			'default'    => 5000,
			'min'        => 1000,
			'max'        => 15000,
			'step'       => 500,
			'condition'  => [ 'autoplay' => 'yes' ],
		] );

		/* Social links */
		$this->add_control( 'fb_url',  [ 'label' => 'Facebook URL',  'type' => \Elementor\Controls_Manager::URL, 'default' => [ 'url' => '#' ] ] );
		$this->add_control( 'yt_url',  [ 'label' => 'YouTube URL',   'type' => \Elementor\Controls_Manager::URL, 'default' => [ 'url' => '#' ] ] );
		$this->add_control( 'ig_url',  [ 'label' => 'Instagram URL', 'type' => \Elementor\Controls_Manager::URL, 'default' => [ 'url' => '#' ] ] );

		$this->end_controls_section();
	}

	/* ── Render ────────────────────────────────────────────────────────────── */
	protected function render() {
		$s = $this->get_settings_for_display();

		if ( empty( $s['slides'] ) ) {
			echo '<p style="padding:20px;color:red;">Please add at least one slide in the widget settings.</p>';
			return;
		}

		/* Build slides array for JS */
		$slides_js = [];
		foreach ( $s['slides'] as $item ) {
			$slides_js[] = [
				'title'   => wp_kses_post( $item['title'] ),
				'sub'     => esc_html( $item['subtitle'] ),
				'btnText' => esc_html( $item['btn_text'] ?? 'BOOK POOJA' ),
				'link'    => ! empty( $item['btn_link']['url'] )   ? esc_url( $item['btn_link']['url'] )   : '#',
				'bgImg'   => ! empty( $item['bg_image']['url'] )   ? esc_url( $item['bg_image']['url'] )   : '',
				'cardImg' => ! empty( $item['card_image']['url'] ) ? esc_url( $item['card_image']['url'] ) : '',
				'label'   => esc_html( $item['card_label'] ),
				'icon'    => esc_attr( $item['card_icon'] ),
			];
		}

		$first        = $slides_js[0];
		$total        = count( $slides_js );
		$autoplay     = ( $s['autoplay'] === 'yes' ) ? 'true' : 'false';
		$delay        = intval( $s['autoplay_delay'] ?? 5000 );
		$fb           = esc_url( $s['fb_url']['url'] ?? '#' );
		$yt           = esc_url( $s['yt_url']['url'] ?? '#' );
		$ig           = esc_url( $s['ig_url']['url'] ?? '#' );

		/* Unique widget ID so multiple instances on the same page work fine */
		$uid = 'gkhs-' . $this->get_id();
		?>

		<div id="<?php echo esc_attr( $uid ); ?>"
			 class="gkhs-hero-wrap"
			 data-slides="<?php echo esc_attr( wp_json_encode( $slides_js ) ); ?>"
			 data-autoplay="<?php echo esc_attr( $autoplay ); ?>"
			 data-delay="<?php echo esc_attr( $delay ); ?>">

			<!-- Background Image -->
			<div class="gkhs-bg-layer" style="background-image: url('<?php echo esc_url( $first['bgImg'] ); ?>');" aria-hidden="true"></div>

			<!-- Left: Text Content -->
			<div class="gkhs-text-content">
				<h2 class="gkhs-title"><?php echo wp_kses_post( $first['title'] ); ?></h2>
				<p  class="gkhs-subtitle"><?php echo esc_html( $first['sub'] ); ?></p>
				<a  class="gkhs-btn" href="<?php echo esc_url( $first['link'] ); ?>"><?php echo esc_html( $first['btnText'] ); ?></a>
			</div>

			<!-- Right: Cards Slider -->
			<div class="gkhs-slider-container">
				<div class="gkhs-cards-track">
					<!-- Cards injected by gk-hero.js -->
				</div>
			</div>

			<!-- Bottom Bar -->
			<div class="gkhs-bottom-bar">
				<div class="gkhs-socials">
					<a href="<?php echo esc_url( $fb ); ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
					<a href="<?php echo esc_url( $yt ); ?>" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
					<a href="<?php echo esc_url( $ig ); ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
				</div>
				<div class="gkhs-controls">
					<span class="gkhs-pagination">01 / <?php echo sprintf( '%02d', $total ); ?></span>
					<div class="gkhs-arrows">
						<button class="gkhs-prev" aria-label="Previous slide"><i class="fas fa-arrow-left"></i></button>
						<button class="gkhs-next" aria-label="Next slide"><i class="fas fa-arrow-right"></i></button>
					</div>
				</div>
			</div>

		</div><!-- /.gkhs-hero-wrap -->

		<?php
	}
}
