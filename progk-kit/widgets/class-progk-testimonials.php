<?php
/**
 * ProgK Kit — Testimonials Widget
 *
 * Slider with prev/next arrows.
 * Desktop: arrows on sides.
 * Mobile: arrows rendered BELOW the card (not overlapping).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class ProgK_Testimonials_Widget extends \Elementor\Widget_Base {

	public function get_name()       { return 'progk-testimonials'; }
	public function get_title()      { return esc_html__( 'ProgK — Testimonials', 'progk-kit' ); }
	public function get_icon()       { return 'eicon-testimonial-carousel'; }
	public function get_categories() { return [ 'general' ]; }
	public function get_keywords()   { return [ 'testimonials', 'reviews', 'slider', 'grah kalyan' ]; }

	protected function register_controls() {

		$this->start_controls_section( 'section_header', [
			'label' => esc_html__( 'Section Header', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );
		$this->add_control( 'title', [
			'label'   => esc_html__( 'Title', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'What Devotees Say',
		] );
		$this->end_controls_section();

		$this->start_controls_section( 'section_testimonials', [
			'label' => esc_html__( 'Testimonials', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'quote', [
			'label'       => esc_html__( 'Quote Text', 'progk-kit' ),
			'type'        => \Elementor\Controls_Manager::TEXTAREA,
			'default'     => '"The pooja was performed perfectly and we received prasad within 3 days. Our family felt truly blessed."',
			'label_block' => true,
		] );
		$repeater->add_control( 'author_name', [
			'label'   => esc_html__( 'Author Name', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Rohit Sharma',
		] );
		$repeater->add_control( 'author_photo', [
			'label' => esc_html__( 'Author Photo', 'progk-kit' ),
			'type'  => \Elementor\Controls_Manager::MEDIA,
		] );
		$repeater->add_control( 'stars', [
			'label'   => esc_html__( 'Stars (1–5)', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::NUMBER,
			'min'     => 1,
			'max'     => 5,
			'default' => 5,
		] );

		$this->add_control( 'testimonials_list', [
			'label'   => esc_html__( 'Testimonials', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::REPEATER,
			'fields'  => $repeater->get_controls(),
			'default' => [
				[ 'quote' => '"The pooja was performed perfectly and we received prasad within 3 days. Our family felt truly blessed."',                          'author_name' => 'Rohit Sharma',  'stars' => 5 ],
				[ 'quote' => '"Very easy booking process and live streaming was clear. Highly recommended for online rituals."',                                  'author_name' => 'Anita Verma',   'stars' => 5 ],
				[ 'quote' => '"Authentic pandits and proper muhurat selection. It felt like we were present at the temple."',                                     'author_name' => 'Vikram Gupta',  'stars' => 5 ],
			],
			'title_field' => '{{{ author_name }}}',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		if ( empty( $s['testimonials_list'] ) ) { return; }
		$id    = 'progk-testi-' . $this->get_id();
		$total = count( $s['testimonials_list'] );
		?>
<style>
.progk-testi-section {
	padding: 90px 5%;
	background: var(--progk-white);
	text-align: center;
}
.progk-testi-header { margin-bottom: 50px; }

/* Desktop slider */
.progk-testi-outer {
	position: relative;
	max-width: 860px;
	margin: 0 auto;
}
.progk-testi-viewport {
	overflow: hidden;
	border-radius: 22px;
}
.progk-testi-track {
	display: flex;
	width: <?php echo ( $total * 100 ); ?>%;
	transition: transform 0.52s cubic-bezier(0.25,1,0.5,1);
}
.progk-testi-card {
	min-width: calc(100% / <?php echo $total; ?>);
	background: var(--progk-cream);
	border-top: 4px solid var(--progk-gold);
	padding: 50px 55px;
	text-align: left;
	display: flex;
	flex-direction: column;
	box-sizing: border-box;
}
.progk-testi-quote-icon {
	font-size: 2.8rem;
	color: rgba(249,115,22,0.14);
	margin-bottom: 22px;
}
.progk-testi-text {
	font-size: 1.18rem;
	color: var(--progk-text);
	line-height: 1.65;
	font-style: italic;
	flex-grow: 1;
	margin: 0 0 28px;
}
.progk-testi-author-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	border-top: 1px solid rgba(107,19,19,0.1);
	padding-top: 20px;
}
.progk-testi-author-info { display: flex; align-items: center; gap: 14px; }
.progk-testi-avatar {
	width: 50px; height: 50px;
	border-radius: 50%;
	object-fit: cover;
	border: 2px solid var(--progk-orange);
}
.progk-testi-avatar-placeholder {
	width: 50px; height: 50px;
	border-radius: 50%;
	background: var(--progk-orange);
	display: flex;
	align-items: center;
	justify-content: center;
	color: var(--progk-white);
	font-weight: 700;
	font-size: 1.2rem;
	border: 2px solid var(--progk-orange);
}
.progk-testi-author-name {
	font-family: var(--progk-font-serif);
	font-size: 1.2rem;
	font-weight: 700;
	color: var(--progk-maroon);
	margin: 0;
}
.progk-testi-stars {
	color: #f59e0b;
	font-size: 1.1rem;
	letter-spacing: 2px;
}

/* Desktop arrows */
.progk-testi-arrow {
	position: absolute;
	top: 50%;
	transform: translateY(-50%);
	background: var(--progk-white);
	border: 2px solid var(--progk-orange);
	color: var(--progk-orange);
	width: 46px; height: 46px;
	border-radius: 50%;
	font-size: 1.1rem;
	cursor: pointer;
	z-index: 10;
	display: flex;
	align-items: center;
	justify-content: center;
	transition: background 0.25s, color 0.25s;
	box-shadow: 0 4px 12px rgba(249,115,22,0.15);
}
.progk-testi-arrow:hover { background: var(--progk-orange); color: var(--progk-white); }
.progk-testi-prev { left: -60px; }
.progk-testi-next { right: -60px; }

/* Mobile arrow controls — below card */
.progk-testi-mobile-controls {
	display: none;
	justify-content: center;
	gap: 18px;
	margin-top: 24px;
}
.progk-testi-mobile-controls button {
	background: var(--progk-white);
	border: 2px solid var(--progk-orange);
	color: var(--progk-orange);
	width: 46px; height: var(--progk-btn-height);
	border-radius: 50%;
	font-size: 1.1rem;
	cursor: pointer;
	display: flex;
	align-items: center;
	justify-content: center;
	transition: background 0.25s, color 0.25s;
}
.progk-testi-mobile-controls button:hover { background: var(--progk-orange); color: var(--progk-white); }

@media (max-width: 768px) {
	.progk-testi-section { padding: var(--progk-section-pad-mobile); padding-top: 60px; padding-bottom: 60px; }
	.progk-testi-outer { max-width: 100%; }
	/* Hide desktop arrows */
	.progk-testi-arrow { display: none; }
	/* Show mobile controls below card */
	.progk-testi-mobile-controls { display: flex; }
	.progk-testi-card { padding: 34px 26px; }
	.progk-testi-text { font-size: 1.05rem; }
	.progk-testi-author-row { flex-direction: column; gap: 12px; align-items: flex-start; }
}
</style>

<section class="progk-widget progk-testi-section" id="<?php echo esc_attr( $id ); ?>" data-initialized="0">
	<div class="progk-testi-header">
		<h2 class="progk-section-title"><?php echo esc_html( $s['title'] ); ?></h2>
		<div class="progk-divider"></div>
	</div>

	<div class="progk-testi-outer">
		<!-- Desktop prev arrow -->
		<button class="progk-testi-arrow progk-testi-prev" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>

		<div class="progk-testi-viewport">
			<div class="progk-testi-track">
				<?php foreach ( $s['testimonials_list'] as $item ) :
					$stars = max( 1, min( 5, intval( $item['stars'] ) ) );
					$initials = strtoupper( substr( $item['author_name'], 0, 1 ) );
				?>
				<div class="progk-testi-card">
					<i class="fas fa-quote-left progk-testi-quote-icon"></i>
					<p class="progk-testi-text"><?php echo esc_html( $item['quote'] ); ?></p>
					<div class="progk-testi-author-row">
						<div class="progk-testi-author-info">
							<?php if ( ! empty( $item['author_photo']['url'] ) ) : ?>
								<img src="<?php echo esc_url( $item['author_photo']['url'] ); ?>" alt="<?php echo esc_attr( $item['author_name'] ); ?>" class="progk-testi-avatar">
							<?php else : ?>
								<div class="progk-testi-avatar-placeholder"><?php echo esc_html( $initials ); ?></div>
							<?php endif; ?>
							<h4 class="progk-testi-author-name"><?php echo esc_html( $item['author_name'] ); ?></h4>
						</div>
						<div class="progk-testi-stars"><?php echo str_repeat( '★', $stars ) . str_repeat( '☆', 5 - $stars ); ?></div>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Desktop next arrow -->
		<button class="progk-testi-arrow progk-testi-next" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
	</div>

	<!-- Mobile controls below card -->
	<div class="progk-testi-mobile-controls">
		<button class="progk-testi-prev" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
		<button class="progk-testi-next" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
	</div>
</section>
		<?php
	}
}
