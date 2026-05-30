<?php
/**
 * ProgK Kit — Services Widget
 *
 * 2-column grid on mobile, icon + title + 1-line benefit + CTA arrow.
 * Micro-animations on hover.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class ProgK_Services_Widget extends \Elementor\Widget_Base {

	public function get_name()       { return 'progk-services'; }
	public function get_title()      { return esc_html__( 'ProgK — Services', 'progk-kit' ); }
	public function get_icon()       { return 'eicon-gallery-grid'; }
	public function get_categories() { return [ 'general' ]; }
	public function get_keywords()   { return [ 'services', 'cards', 'pooja', 'grah kalyan' ]; }

	protected function register_controls() {

		$this->start_controls_section( 'section_header', [
			'label' => esc_html__( 'Section Header', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );
		$this->add_control( 'title', [
			'label'   => esc_html__( 'Section Title', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Our Services',
		] );
		$this->end_controls_section();

		$this->start_controls_section( 'section_services', [
			'label' => esc_html__( 'Services', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'service_emoji', [
			'label'   => esc_html__( 'Emoji (optional)', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '🪔',
		] );
		$repeater->add_control( 'icon_image', [
			'label' => esc_html__( 'Icon Image (overrides emoji)', 'progk-kit' ),
			'type'  => \Elementor\Controls_Manager::MEDIA,
		] );
		$repeater->add_control( 'service_title', [
			'label'       => esc_html__( 'Title', 'progk-kit' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'default'     => 'Online Pujas',
			'label_block' => true,
		] );
		$repeater->add_control( 'description', [
			'label'   => esc_html__( 'One-line benefit', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Book verified pandits at home',
		] );
		$repeater->add_control( 'service_link', [
			'label'   => esc_html__( 'Link', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::URL,
			'default' => [ 'url' => '#' ],
		] );
		$repeater->add_control( 'link_text', [
			'label'   => esc_html__( 'CTA Text', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Book Now',
		] );

		$this->add_control( 'services_list', [
			'label'   => esc_html__( 'Services', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::REPEATER,
			'fields'  => $repeater->get_controls(),
			'default' => [
				[ 'service_emoji' => '🪔', 'service_title' => 'Online Pujas',        'description' => 'Book verified pandits at home',             'link_text' => 'Book Now →' ],
				[ 'service_emoji' => '🛕', 'service_title' => 'Temple Chadhava',     'description' => 'Offer chadhava at sacred temples',          'link_text' => 'Offer Now →' ],
				[ 'service_emoji' => '🚶', 'service_title' => 'Offline Mandir Visit','description' => 'Physical visit with personalized rituals', 'link_text' => 'Contact Now →' ],
			],
			'title_field' => '{{{ service_title }}}',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['services_list'] ) ) { return; }
		?>
<style>
.progk-services-section {
	padding: 90px 5%;
	background: var(--progk-white);
}
.progk-services-container {
	max-width: 1200px;
	margin: 0 auto;
}
.progk-services-heading {
	text-align: center;
	margin-bottom: 60px;
}
.progk-services-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
	gap: 32px;
}
.progk-service-card {
	background: var(--progk-cream);
	padding: 44px 32px;
	border-radius: 22px;
	border-top: 5px solid var(--progk-gold);
	position: relative;
	overflow: hidden;
	box-shadow: 0 12px 36px rgba(107,19,19,0.04);
	transition: transform 0.3s ease, box-shadow 0.3s ease;
	display: flex;
	flex-direction: column;
}
.progk-service-card:hover {
	transform: translateY(-7px);
	box-shadow: 0 22px 55px rgba(107,19,19,0.09);
}
.progk-service-decor {
	position: absolute;
	top: 0; right: 0;
	width: 100px; height: 100px;
	background: rgba(255,255,255,0.6);
	border-bottom-left-radius: 100px;
	pointer-events: none;
}
.progk-service-icon-wrap {
	width: 68px;
	height: 68px;
	margin-bottom: 22px;
	display: flex;
	align-items: center;
	justify-content: center;
	position: relative;
	z-index: 2;
}
.progk-service-emoji {
	font-size: 2.4rem;
	line-height: 1;
}
.progk-service-icon-img {
	width: 68px;
	height: 68px;
	object-fit: contain;
}
.progk-service-title-text {
	font-family: var(--progk-font-serif);
	font-size: 1.65rem;
	color: var(--progk-maroon);
	margin: 0 0 10px;
	font-weight: 700;
}
.progk-service-desc {
	font-size: 1rem;
	color: var(--progk-text);
	line-height: 1.55;
	flex-grow: 1;
	margin: 0 0 24px;
}
.progk-service-link {
	color: var(--progk-orange);
	font-weight: 700;
	text-decoration: none;
	font-size: 0.98rem;
	letter-spacing: 0.4px;
	display: inline-flex;
	align-items: center;
	gap: 6px;
	transition: color 0.25s, transform 0.25s;
}
.progk-service-link:hover {
	color: var(--progk-maroon);
	transform: translateX(4px);
}
/* Mobile: 2-col grid */
@media (max-width: 768px) {
	.progk-services-section { padding: var(--progk-section-pad-mobile); padding-top: 60px; padding-bottom: 60px; }
	.progk-services-grid { grid-template-columns: repeat(2, 1fr); gap: var(--progk-card-gap-mobile); }
	.progk-service-card { padding: 28px 20px; }
	.progk-service-title-text { font-size: 1.25rem; }
	.progk-service-desc { font-size: 0.9rem; }
}
@media (max-width: 420px) {
	.progk-services-grid { grid-template-columns: 1fr; }
}
</style>

<section class="progk-widget progk-services-section">
	<div class="progk-services-container">
		<div class="progk-services-heading">
			<h2 class="progk-section-title"><?php echo esc_html( $s['title'] ); ?></h2>
			<div class="progk-divider"></div>
		</div>
		<div class="progk-services-grid">
			<?php foreach ( $s['services_list'] as $item ) : ?>
			<div class="progk-service-card progk-fade-in">
				<div class="progk-service-decor"></div>
				<div class="progk-service-icon-wrap">
					<?php if ( ! empty( $item['icon_image']['url'] ) ) : ?>
						<img class="progk-service-icon-img" src="<?php echo esc_url( $item['icon_image']['url'] ); ?>" alt="<?php echo esc_attr( $item['service_title'] ); ?>">
					<?php else : ?>
						<span class="progk-service-emoji"><?php echo esc_html( $item['service_emoji'] ); ?></span>
					<?php endif; ?>
				</div>
				<h3 class="progk-service-title-text"><?php echo esc_html( $item['service_title'] ); ?></h3>
				<p class="progk-service-desc"><?php echo esc_html( $item['description'] ); ?></p>
				<a href="<?php echo esc_url( $item['service_link']['url'] ?? '#' ); ?>" class="progk-service-link">
					<?php echo esc_html( $item['link_text'] ); ?> <i class="fas fa-arrow-right"></i>
				</a>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
		<?php
	}
}
