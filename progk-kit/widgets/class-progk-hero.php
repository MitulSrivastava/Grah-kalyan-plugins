<?php
/**
 * ProgK Kit — Hero Slider Widget
 *
 * Features:
 * - Full-bleed background image with left gradient wash
 * - Left text panel: headline, subtitle, trust strip, CTA
 * - Right peek carousel: auto-play, hover-pause, prev/next
 * - Mobile: stacked, peek carousel (80vw cards)
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class ProgK_Hero_Widget extends \Elementor\Widget_Base {

	public function get_name()       { return 'progk-hero'; }
	public function get_title()      { return esc_html__( 'ProgK — Hero Slider', 'progk-kit' ); }
	public function get_icon()       { return 'eicon-slides'; }
	public function get_categories() { return [ 'general' ]; }
	public function get_keywords()   { return [ 'hero', 'slider', 'pooja', 'grah kalyan' ]; }

	protected function register_controls() {

		/* ── Content Tab ─────────────────────────────────── */
		$this->start_controls_section( 'section_content', [
			'label' => esc_html__( 'Hero Content', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'section_headline', [
			'label'   => esc_html__( 'Headline', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Book Trusted Pandits<br>for Pooja at Home',
		] );
		$this->add_control( 'section_subtitle', [
			'label'   => esc_html__( 'Sub-headline', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => 'Verified Pandits • Same Day Booking • Pan India',
		] );
		$this->add_control( 'btn_text', [
			'label'   => esc_html__( 'Button Text', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Book Pooja Now',
		] );
		$this->add_control( 'btn_link', [
			'label'   => esc_html__( 'Button URL', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::URL,
			'default' => [ 'url' => '#' ],
		] );

		/* Trust strip items */
		$this->add_control( 'trust_1', [
			'label'   => esc_html__( 'Trust Item 1', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '⭐ 4.8 Rating',
		] );
		$this->add_control( 'trust_2', [
			'label'   => esc_html__( 'Trust Item 2', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '👥 10,000+ Bookings',
		] );
		$this->add_control( 'trust_3', [
			'label'   => esc_html__( 'Trust Item 3', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '🛕 500+ Pandits',
		] );

		$this->end_controls_section();

		/* ── Slider Cards ─────────────────────────────────── */
		$this->start_controls_section( 'section_cards', [
			'label' => esc_html__( 'Slider Cards', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'card_title', [
			'label'       => esc_html__( 'Title', 'progk-kit' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'default'     => 'Divine Beginnings',
			'label_block' => true,
		] );
		$repeater->add_control( 'card_subtitle', [
			'label'   => esc_html__( 'Sub-label (e.g. VASTU SHANTI)', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'VASTU SHANTI',
		] );
		$repeater->add_control( 'card_description', [
			'label'   => esc_html__( 'Slide subtitle text', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => 'Invoke peace, prosperity, and auspicious energy into your new home.',
		] );
		$repeater->add_control( 'card_image', [
			'label' => esc_html__( 'Card Image', 'progk-kit' ),
			'type'  => \Elementor\Controls_Manager::MEDIA,
		] );
		$repeater->add_control( 'card_link', [
			'label'   => esc_html__( 'Card Link URL', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::URL,
			'default' => [ 'url' => '#' ],
		] );

		$this->add_control( 'cards_list', [
			'label'   => esc_html__( 'Cards', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::REPEATER,
			'fields'  => $repeater->get_controls(),
			'default' => [
				[ 'card_title' => 'Divine Beginnings',    'card_subtitle' => 'VASTU SHANTI',     'card_description' => 'Invoke peace, prosperity, and auspicious energy into your new home with traditional Vedic rituals.' ],
				[ 'card_title' => 'Ganesh Sthapana',      'card_subtitle' => 'GANESH STHAPANA',  'card_description' => 'Invoke the remover of obstacles for a blessed beginning to your new journey.' ],
				[ 'card_title' => 'Griha Pravesh',        'card_subtitle' => 'GRIHA PRAVESH',    'card_description' => 'Step into your new life with eternal peace and divine grace filling every room.' ],
				[ 'card_title' => 'Satyanarayan Katha',   'card_subtitle' => 'KATHA POOJA',      'card_description' => 'Seek the absolute truth and abundant blessings for an upcoming milestone.' ],
			],
			'title_field' => '{{{ card_title }}}',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = 'progk-hero-' . $this->get_id();

		$plugin_url = PROGK_KIT_URL;
		$fallback_imgs = [
			$plugin_url . 'assets/images/vastu_shanti.png',
			$plugin_url . 'assets/images/ganesh_sthapana.png',
			$plugin_url . 'assets/images/griha_pravesh.png',
			$plugin_url . 'assets/images/satyanarayan.png',
		];

		/* Build slides data for JS */
		$slides_js = [];
		foreach ( $s['cards_list'] as $i => $item ) {
			$img = ! empty( $item['card_image']['url'] ) ? $item['card_image']['url'] : ( $fallback_imgs[ $i % count( $fallback_imgs ) ] ?? '' );
			$slides_js[] = [
				'title'  => wp_kses_post( $item['card_title'] ),
				'sub'    => esc_html( $item['card_description'] ),
				'label'  => esc_html( $item['card_subtitle'] ),
				'link'   => esc_url( $item['card_link']['url'] ?? '#' ),
				'bgImg'  => esc_url( $img ),
			];
		}
		?>
<style>
/* ── Hero Widget Scoped ─── */
#<?php echo $id; ?>.progk-hero-section {
	position: relative;
	width: 100%;
	height: 88vh;
	min-height: 640px;
	display: flex;
	align-items: center;
	overflow: hidden;
	background-color: #FFF9F0;
	font-family: var(--progk-font-sans);
}
#<?php echo $id; ?> .progk-hero-bg {
	position: absolute;
	inset: 0;
	background-size: cover;
	background-position: center;
	z-index: 1;
	transition: background-image 1.2s ease-in-out;
}
/* Left cream-to-transparent wash */
#<?php echo $id; ?> .progk-hero-bg::after {
	content: '';
	position: absolute;
	inset: 0;
	background: linear-gradient(to right, rgba(255,249,240,0.97) 0%, rgba(255,249,240,0.72) 42%, rgba(255,249,240,0) 100%);
	z-index: 2;
}
/* Bottom dark gradient for arrow/pagination */
#<?php echo $id; ?> .progk-hero-bg::before {
	content: '';
	position: absolute;
	bottom: 0; left: 0;
	width: 100%; height: 28%;
	background: linear-gradient(to top, rgba(0,0,0,0.55), transparent);
	z-index: 3;
}

#<?php echo $id; ?> .progk-hero-container {
	position: relative;
	z-index: 10;
	width: 100%;
	max-width: 1260px;
	margin: 0 auto;
	padding: 0 5%;
	display: flex;
	align-items: center;
	justify-content: space-between;
}

/* ── Left Text ── */
#<?php echo $id; ?> .progk-hero-text {
	width: 40%;
	flex-shrink: 0;
	transition: opacity 0.5s ease, transform 0.5s ease;
}
#<?php echo $id; ?> .progk-hero-text.progk-slide-out {
	opacity: 0;
	transform: translateY(18px);
}
#<?php echo $id; ?> .progk-hero-text.progk-slide-in {
	opacity: 1;
	transform: translateY(0);
}
#<?php echo $id; ?> .progk-hero-title {
	font-family: var(--progk-font-serif);
	font-size: 3.8rem;
	color: var(--progk-maroon);
	line-height: 1.08;
	margin: 0 0 18px 0;
	letter-spacing: -1.5px;
	font-weight: 700;
}
#<?php echo $id; ?> .progk-hero-sub {
	font-size: 1.1rem;
	color: var(--progk-text);
	line-height: 1.6;
	margin: 0 0 28px 0;
	max-width: 440px;
}

/* trust strip */
#<?php echo $id; ?> .progk-trust-strip {
	margin-bottom: 32px;
}

/* ── Right Slider ── */
#<?php echo $id; ?> .progk-hero-slider {
	position: absolute;
	right: -24px;
	top: 50%;
	transform: translateY(-50%);
	width: 56%;
	z-index: 40;
	overflow: visible;
}
#<?php echo $id; ?> .progk-hero-track {
	display: flex;
	gap: 25px;
	transition: transform 0.8s cubic-bezier(0.23,1,0.32,1);
}
#<?php echo $id; ?> .progk-hero-card {
	width: 310px;
	height: 480px;
	border-radius: 24px;
	background: #fff;
	flex-shrink: 0;
	box-shadow: 0 16px 42px rgba(0,0,0,0.14);
	display: flex;
	flex-direction: column;
	overflow: hidden;
	cursor: pointer;
	transition: transform 0.4s ease;
}
#<?php echo $id; ?> .progk-hero-card:hover {
	transform: translateY(-10px);
	box-shadow: 0 26px 52px rgba(107,19,19,0.18);
}
#<?php echo $id; ?> .progk-hero-card-img {
	flex: 1;
	background-size: cover;
	background-position: center;
}
#<?php echo $id; ?> .progk-hero-card-info {
	padding: 16px 20px;
	display: flex;
	align-items: center;
	gap: 10px;
	font-weight: 700;
	font-size: 0.9rem;
	letter-spacing: 1.2px;
	text-transform: uppercase;
	color: var(--progk-maroon);
	background: #fff;
}
#<?php echo $id; ?> .progk-hero-card-info i { color: var(--progk-orange); }

/* ── Bottom controls ── */
#<?php echo $id; ?> .progk-hero-footer {
	position: absolute;
	bottom: 36px;
	width: 100%;
	padding: 0 5%;
	display: flex;
	justify-content: flex-end;
	align-items: center;
	z-index: 50;
}
#<?php echo $id; ?> .progk-hero-controls { display: flex; align-items: center; gap: 30px; }
#<?php echo $id; ?> .progk-hero-pagination {
	color: #fff;
	font-size: 1rem;
	letter-spacing: 2.5px;
}
#<?php echo $id; ?> .progk-hero-arrows { display: flex; gap: 12px; }
#<?php echo $id; ?> .progk-hero-arrows button {
	width: 48px; height: 48px;
	border-radius: 50%;
	background: transparent;
	border: 1.5px solid rgba(255,255,255,0.55);
	color: #fff;
	cursor: pointer;
	display: flex; align-items: center; justify-content: center;
	font-size: 1rem;
	transition: background 0.25s, color 0.25s;
}
#<?php echo $id; ?> .progk-hero-arrows button:hover {
	background: #fff;
	color: #222;
}

/* socials */
#<?php echo $id; ?> .progk-hero-socials { display: flex; gap: 18px; }
#<?php echo $id; ?> .progk-hero-socials a { color: var(--progk-orange); font-size: 1.25rem; text-decoration: none; transition: 0.25s; }
#<?php echo $id; ?> .progk-hero-socials a:hover { color: #fff; }

/* ── Responsive ── */
@media (max-width: 1100px) {
	#<?php echo $id; ?> .progk-hero-title { font-size: 3rem; }
	#<?php echo $id; ?> .progk-hero-card { width: 270px; height: 410px; }
}
@media (max-width: 900px) {
	#<?php echo $id; ?>.progk-hero-section {
		height: auto;
		min-height: unset;
		padding: 80px 0 100px;
		flex-direction: column;
	}
	#<?php echo $id; ?> .progk-hero-container {
		flex-direction: column;
		text-align: center;
		padding: 0 5%;
	}
	#<?php echo $id; ?> .progk-hero-text {
		width: 100%;
		margin-bottom: 60px;
		padding-right: 0;
	}
	#<?php echo $id; ?> .progk-hero-sub { margin-left: auto; margin-right: auto; }
	#<?php echo $id; ?> .progk-trust-strip { justify-content: center; }
	#<?php echo $id; ?> .progk-hero-slider {
		position: relative;
		right: auto; top: auto;
		transform: none;
		width: 100%;
		padding-left: 5%;
		overflow: hidden;
	}
	#<?php echo $id; ?> .progk-hero-track { gap: 16px; }
	#<?php echo $id; ?> .progk-hero-card { width: 78vw; max-width: 320px; height: 380px; }
	#<?php echo $id; ?> .progk-hero-footer {
		position: relative;
		bottom: auto;
		justify-content: center;
		margin-top: 24px;
		padding: 0 5%;
	}
}
@media (max-width: 480px) {
	#<?php echo $id; ?> .progk-hero-title { font-size: 2.2rem; letter-spacing: -0.5px; }
	#<?php echo $id; ?> .progk-hero-sub { font-size: 0.95rem; }
	#<?php echo $id; ?> .progk-hero-card { width: 80vw; height: 340px; }
}
</style>

<section
	class="progk-widget progk-hero-section"
	id="<?php echo esc_attr( $id ); ?>"
	data-initialized="0"
	data-slides="<?php echo esc_attr( wp_json_encode( $slides_js ) ); ?>"
>
	<div class="progk-hero-bg"></div>

	<div class="progk-hero-container">
		<!-- LEFT: Text -->
		<div class="progk-hero-text progk-fade-in" id="text-<?php echo esc_attr( $id ); ?>">
			<h1 class="progk-hero-title"><?php echo wp_kses_post( $s['section_headline'] ); ?></h1>
			<p class="progk-hero-sub"><?php echo esc_html( $s['section_subtitle'] ); ?></p>

			<!-- Trust Strip -->
			<div class="progk-trust-strip">
				<?php foreach ( [ $s['trust_1'], $s['trust_2'], $s['trust_3'] ] as $trust ) : ?>
					<?php if ( $trust ) : ?>
						<span class="progk-trust-item"><?php echo esc_html( $trust ); ?></span>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>

			<a href="<?php echo esc_url( $s['btn_link']['url'] ?? '#' ); ?>" class="progk-btn progk-hero-btn">
				<?php echo esc_html( $s['btn_text'] ); ?>
			</a>
		</div>

		<!-- RIGHT: Slider -->
		<div class="progk-hero-slider">
			<div class="progk-hero-track">
				<?php foreach ( $s['cards_list'] as $i => $item ) :
					$img = ! empty( $item['card_image']['url'] ) ? $item['card_image']['url'] : ( $fallback_imgs[ $i % count( $fallback_imgs ) ] ?? '' );
				?>
				<div class="progk-hero-card" data-idx="<?php echo esc_attr( $i ); ?>">
					<div class="progk-hero-card-img" style="background-image:url('<?php echo esc_url( $img ); ?>')"></div>
					<div class="progk-hero-card-info">
						<i class="fas fa-map-marker-alt"></i>
						<?php echo esc_html( $item['card_subtitle'] ); ?>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<!-- Footer: socials + controls -->
	<div class="progk-hero-footer">
		<div class="progk-hero-controls">
			<div class="progk-hero-pagination">01 / <?php printf( '%02d', count( $s['cards_list'] ) ); ?></div>
			<div class="progk-hero-arrows">
				<button class="progk-hero-prev" aria-label="Previous"><i class="fas fa-arrow-left"></i></button>
				<button class="progk-hero-next" aria-label="Next"><i class="fas fa-arrow-right"></i></button>
			</div>
		</div>
	</div>
</section>
		<?php
	}
}
