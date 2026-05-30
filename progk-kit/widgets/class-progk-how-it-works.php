<?php
/**
 * ProgK Kit — How It Works Widget
 *
 * Desktop: 4-column grid with arrow connectors between steps
 * Mobile: vertical timeline flow with connecting line & ↓ arrows (guided/app-like)
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class ProgK_How_It_Works_Widget extends \Elementor\Widget_Base {

	public function get_name()       { return 'progk-how-it-works'; }
	public function get_title()      { return esc_html__( 'ProgK — How It Works', 'progk-kit' ); }
	public function get_icon()       { return 'eicon-flow'; }
	public function get_categories() { return [ 'general' ]; }
	public function get_keywords()   { return [ 'how it works', 'steps', 'timeline', 'grah kalyan' ]; }

	protected function register_controls() {

		$this->start_controls_section( 'section_header', [
			'label' => esc_html__( 'Section Header', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );
		$this->add_control( 'title', [
			'label'   => esc_html__( 'Title', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'How It Works',
		] );
		$this->add_control( 'subtitle', [
			'label'   => esc_html__( 'Subtitle', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Simple steps to book your divine ritual online',
		] );
		$this->end_controls_section();

		$this->start_controls_section( 'section_steps', [
			'label' => esc_html__( 'Steps', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'step_title', [
			'label'       => esc_html__( 'Step Title', 'progk-kit' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'default'     => 'Choose Your Pooja',
			'label_block' => true,
		] );
		$repeater->add_control( 'step_desc', [
			'label'   => esc_html__( 'Description', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => 'Select from a wide range of authentic rituals that match your intention.',
		] );
		$repeater->add_control( 'step_icon', [
			'label' => esc_html__( 'Icon Image', 'progk-kit' ),
			'type'  => \Elementor\Controls_Manager::MEDIA,
		] );
		$repeater->add_control( 'step_emoji', [
			'label'   => esc_html__( 'Emoji fallback', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '🙏',
		] );

		$this->add_control( 'steps_list', [
			'label'   => esc_html__( 'Steps', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::REPEATER,
			'fields'  => $repeater->get_controls(),
			'default' => [
				[ 'step_title' => 'Choose Pooja',       'step_desc' => 'Select from a wide range of authentic rituals that match your intention.',            'step_emoji' => '🪔' ],
				[ 'step_title' => 'Enter Your Details',  'step_desc' => 'Provide name, gotra, and wishes for personalized rituals.',                           'step_emoji' => '📝' ],
				[ 'step_title' => 'Pandit Performs Ritual','step_desc' => 'Verified priests conduct pooja at the auspicious muhurat.',                        'step_emoji' => '🕉️' ],
				[ 'step_title' => 'Receive Prasad',      'step_desc' => 'Get prasad delivered along with ritual photos or video proof to your doorstep.',      'step_emoji' => '🎁' ],
			],
			'title_field' => '{{{ step_title }}}',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['steps_list'] ) ) { return; }

		$plugin_url = PROGK_KIT_URL;
		$fallback_icons = [
			$plugin_url . 'assets/images/pooja-1.png',
			$plugin_url . 'assets/images/profile.png',
			$plugin_url . 'assets/images/priest.png',
			$plugin_url . 'assets/images/clapperboard.png',
		];
		$total = count( $s['steps_list'] );
		?>
<style>
.progk-hiw-section {
	padding: 80px 5%;
	background: #F8F5F0;
	position: relative;
}
.progk-hiw-bg-block {
	background: linear-gradient(135deg, var(--progk-orange) 0%, #E85D04 100%);
	border-radius: 26px;
	padding: 60px 24px 140px;
	max-width: 1300px;
	margin: 0 auto;
	text-align: center;
	box-shadow: 0 20px 40px rgba(249,115,22,0.18);
}
.progk-hiw-title {
	font-family: var(--progk-font-serif);
	font-size: 2.8rem;
	color: var(--progk-white);
	margin: 0 0 12px;
	font-weight: 700;
}
.progk-hiw-subtitle {
	font-size: 1.1rem;
	color: rgba(255,255,255,0.92);
	margin: 0;
}

/* Desktop: 4-col grid */
.progk-hiw-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
	gap: 28px;
	max-width: 1200px;
	margin: -100px auto 0;
	padding: 0 8px;
	position: relative;
	z-index: 10;
}
.progk-hiw-step {
	background: var(--progk-white);
	padding: 48px 28px 38px;
	border-radius: var(--progk-radius-card);
	text-align: center;
	box-shadow: 0 20px 40px rgba(0,0,0,0.06);
	position: relative;
	transition: transform 0.3s ease;
}
.progk-hiw-step:hover { transform: translateY(-7px); }

/* Arrow connector between steps (desktop) */
@media (min-width: 992px) {
	.progk-hiw-step:not(:last-child)::after {
		content: '\f178';
		font-family: 'Font Awesome 6 Free';
		font-weight: 900;
		position: absolute;
		top: 50%;
		right: -22px;
		transform: translateY(-50%);
		font-size: 1.4rem;
		color: rgba(249,115,22,0.45);
		z-index: 15;
		pointer-events: none;
	}
}

.progk-hiw-number {
	position: absolute;
	top: -24px;
	left: 50%;
	transform: translateX(-50%);
	width: 48px; height: 48px;
	background: var(--progk-orange);
	color: var(--progk-white);
	font-size: 1.2rem;
	font-weight: 700;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	border: 5px solid var(--progk-white);
	box-shadow: 0 5px 14px rgba(249,115,22,0.28);
}
.progk-hiw-icon-wrap {
	margin: 16px auto 22px;
	width: 72px; height: 72px;
	display: flex;
	align-items: center;
	justify-content: center;
}
.progk-hiw-icon-img {
	width: 72px; height: 72px;
	object-fit: contain;
}
.progk-hiw-emoji {
	font-size: 2.8rem;
	line-height: 1;
}
.progk-hiw-step-title {
	font-family: var(--progk-font-serif);
	font-size: 1.3rem;
	color: var(--progk-maroon);
	margin: 0 0 12px;
	font-weight: 700;
}
.progk-hiw-step-desc {
	font-size: 0.97rem;
	color: var(--progk-text);
	line-height: 1.6;
	margin: 0;
}

/* ── Mobile: 2x2 Grid to save scrolling space ── */
@media (max-width: 768px) {
	.progk-hiw-section { padding: var(--progk-section-pad-mobile); padding-top: 60px; padding-bottom: 60px; }
	.progk-hiw-bg-block { padding: 48px 18px 80px; }
	.progk-hiw-title { font-size: 2rem; }
	.progk-hiw-grid {
		grid-template-columns: 1fr 1fr;
		gap: 16px;
		margin-top: -50px;
		max-width: 100%;
	}
	/* Compact step cards */
	.progk-hiw-step {
		padding: 32px 14px 20px;
		position: relative;
	}
	/* Number badge */
	.progk-hiw-number {
		top: -18px;
		width: 36px; height: 36px;
		font-size: 1rem;
		border-width: 3px;
	}
	.progk-hiw-icon-wrap {
		width: 50px; height: 50px;
		margin: 8px auto 14px;
	}
	.progk-hiw-icon-img { width: 50px; height: 50px; }
	.progk-hiw-emoji { font-size: 2rem; }
	.progk-hiw-step-title { font-size: 1.05rem; margin-bottom: 8px; }
	.progk-hiw-step-desc { font-size: 0.85rem; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

	/* Remove all connectors in 2x2 grid */
	.progk-hiw-step:not(:last-child)::after { content: none !important; }
	.progk-hiw-connector { display: none !important; }
}
@media (min-width: 769px) {
	.progk-hiw-connector { display: none; }
}
</style>

<section class="progk-widget progk-hiw-section">
	<div class="progk-hiw-bg-block">
		<h2 class="progk-hiw-title"><?php echo esc_html( $s['title'] ); ?></h2>
		<p class="progk-hiw-subtitle"><?php echo esc_html( $s['subtitle'] ); ?></p>
	</div>

	<div class="progk-hiw-grid">
		<?php foreach ( $s['steps_list'] as $i => $step ) :
			$icon_url = ! empty( $step['step_icon']['url'] ) ? $step['step_icon']['url'] : ( $fallback_icons[ $i % count( $fallback_icons ) ] ?? '' );
			$is_last  = ( $i === $total - 1 );
		?>
		<div class="progk-hiw-step progk-fade-in progk-fade-in-delay-<?php echo min( $i + 1, 3 ); ?>">
			<div class="progk-hiw-number"><?php echo esc_html( $i + 1 ); ?></div>
			<div class="progk-hiw-icon-wrap">
				<?php if ( $icon_url ) : ?>
					<img class="progk-hiw-icon-img" src="<?php echo esc_url( $icon_url ); ?>" alt="<?php echo esc_attr( $step['step_title'] ); ?>">
				<?php else : ?>
					<span class="progk-hiw-emoji"><?php echo esc_html( $step['step_emoji'] ); ?></span>
				<?php endif; ?>
			</div>
			<h3 class="progk-hiw-step-title"><?php echo esc_html( $step['step_title'] ); ?></h3>
			<p class="progk-hiw-step-desc"><?php echo esc_html( $step['step_desc'] ); ?></p>
		</div>
		<?php if ( ! $is_last ) : ?>
		<div class="progk-hiw-connector" aria-hidden="true">
			<i class="fas fa-chevron-down"></i>
		</div>
		<?php endif; ?>
		<?php endforeach; ?>
	</div>
</section>
		<?php
	}
}
