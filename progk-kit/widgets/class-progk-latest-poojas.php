<?php
/**
 * ProgK Kit — Latest Poojas & Offerings Widget
 *
 * Desktop: 3-column grid
 * Mobile: horizontal scroll with snap, 80vw cards
 * Each card: image + category badge + title + CTA button
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class ProgK_Latest_Poojas_Widget extends \Elementor\Widget_Base {

	public function get_name()       { return 'progk-latest-poojas'; }
	public function get_title()      { return esc_html__( 'ProgK — Latest Poojas', 'progk-kit' ); }
	public function get_icon()       { return 'eicon-post-list'; }
	public function get_categories() { return [ 'general' ]; }
	public function get_keywords()   { return [ 'poojas', 'offerings', 'cards', 'grah kalyan' ]; }

	protected function register_controls() {

		$this->start_controls_section( 'section_header', [
			'label' => esc_html__( 'Section Header', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );
		$this->add_control( 'title', [
			'label'   => esc_html__( 'Title', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Latest Poojas & Offerings',
		] );
		$this->add_control( 'view_all_text', [
			'label'   => esc_html__( 'View All Text', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'View All Pujas',
		] );
		$this->add_control( 'view_all_link', [
			'label'   => esc_html__( 'View All URL', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::URL,
			'default' => [ 'url' => '#' ],
		] );
		$this->end_controls_section();

		$this->start_controls_section( 'section_cards', [
			'label' => esc_html__( 'Pooja Cards', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'card_title', [
			'label'       => esc_html__( 'Pooja Title', 'progk-kit' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'default'     => 'Mahalakshmi Kuber Vyapar Vriddhi Puja',
			'label_block' => true,
		] );
		$repeater->add_control( 'category_badge', [
			'label'   => esc_html__( 'Category Badge', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Pooja',
		] );
		$repeater->add_control( 'card_image', [
			'label' => esc_html__( 'Card Image', 'progk-kit' ),
			'type'  => \Elementor\Controls_Manager::MEDIA,
		] );
		$repeater->add_control( 'card_link', [
			'label'   => esc_html__( 'Participate Link', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::URL,
			'default' => [ 'url' => '#' ],
		] );
		$repeater->add_control( 'cta_text', [
			'label'   => esc_html__( 'CTA Text', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Participate Now',
		] );

		$this->add_control( 'cards_list', [
			'label'   => esc_html__( 'Cards', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::REPEATER,
			'fields'  => $repeater->get_controls(),
			'default' => [
				[ 'card_title' => 'Mahalakshmi Kuber Vyapar Vriddhi Puja',                       'category_badge' => 'Pooja',   'cta_text' => 'Participate Now' ],
				[ 'card_title' => 'Jaya Ekadashi Vishesh: Khatu Shyam Chadhava',                 'category_badge' => 'Chadava', 'cta_text' => 'Participate Now' ],
				[ 'card_title' => 'Gupt Navratri Navmi Vishesh: Maa Matangi evam Mahadev Chadhava', 'category_badge' => 'Chadava', 'cta_text' => 'Participate Now' ],
			],
			'title_field' => '{{{ card_title }}}',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['cards_list'] ) ) { return; }

		$plugin_url = PROGK_KIT_URL;
		$fallbacks  = [
			$plugin_url . 'assets/images/mahalakshmi_puja.png',
			$plugin_url . 'assets/images/khatu_shyam.png',
			$plugin_url . 'assets/images/maa_matangi.png',
		];
		?>
<style>
.progk-latest-section {
	padding: 90px 5%;
	background: var(--progk-cream);
	position: relative;
}
.progk-latest-header {
	text-align: center;
	margin-bottom: 60px;
}
/* Desktop: 3-column grid */
.progk-latest-grid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
	gap: 32px;
	max-width: 1200px;
	margin: 0 auto 50px;
}
.progk-latest-card {
	background: var(--progk-white);
	border-radius: var(--progk-radius-card);
	border-top: 4px solid var(--progk-gold);
	overflow: hidden;
	box-shadow: 0 10px 30px rgba(0,0,0,0.05);
	display: flex;
	flex-direction: column;
	transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.progk-latest-card:hover {
	transform: translateY(-7px);
	box-shadow: 0 20px 45px rgba(107,19,19,0.09);
}
.progk-latest-img {
	height: 220px;
	background-size: cover;
	background-position: center;
	position: relative;
}
.progk-latest-badge {
	position: absolute;
	top: 18px; left: 18px;
	background: var(--progk-white);
	color: var(--progk-maroon);
	padding: 6px 16px;
	border-radius: 50px;
	font-size: 0.75rem;
	font-weight: 800;
	text-transform: uppercase;
	letter-spacing: 1.5px;
	box-shadow: 0 4px 16px rgba(0,0,0,0.08);
}
.progk-latest-content {
	padding: 28px 28px 32px;
	display: flex;
	flex-direction: column;
	flex-grow: 1;
}
.progk-latest-card-title {
	font-family: var(--progk-font-serif);
	font-size: 1.45rem;
	color: var(--progk-maroon);
	margin: 0 0 24px;
	line-height: 1.35;
	font-weight: 700;
	flex-grow: 1;
}
.progk-latest-cta {
	margin-top: auto;
	background: var(--progk-orange);
	color: var(--progk-white);
	padding: 0 28px;
	min-height: var(--progk-btn-height);
	border-radius: var(--progk-radius-btn);
	text-align: center;
	justify-content: center;
	font-weight: 600;
	text-decoration: none;
	font-size: 0.92rem;
	text-transform: uppercase;
	letter-spacing: 1px;
	display: flex;
	align-items: center;
	gap: 8px;
	transition: background 0.3s, transform 0.3s;
	box-shadow: 0 4px 16px rgba(249,115,22,0.2);
}
.progk-latest-cta:hover {
	background: var(--progk-maroon);
	color: var(--progk-white);
	transform: translateY(-3px);
}
.progk-view-all-wrapper { text-align: center; }
.progk-view-all-link {
	color: var(--progk-orange);
	font-weight: 700;
	text-decoration: none;
	font-size: 1.1rem;
	display: inline-flex;
	align-items: center;
	gap: 8px;
	transition: color 0.25s, transform 0.25s;
}
.progk-view-all-link:hover { color: var(--progk-maroon); transform: translateX(5px); }

/* ── Mobile: horizontal scroll ── */
@media (max-width: 768px) {
	.progk-latest-section { padding: var(--progk-section-pad-mobile); padding-top: 60px; padding-bottom: 60px; }
	.progk-latest-header { margin-bottom: 36px; }
	.progk-latest-grid {
		display: flex;
		flex-wrap: nowrap;
		overflow-x: auto;
		scroll-snap-type: x mandatory;
		-webkit-overflow-scrolling: touch;
		gap: var(--progk-card-gap-mobile);
		grid-template-columns: none;
		padding-bottom: 12px;
		scrollbar-width: none;
		margin: 0 0 32px;
	}
	.progk-latest-grid::-webkit-scrollbar { display: none; }
	.progk-latest-card {
		min-width: 80vw;
		max-width: 300px;
		scroll-snap-align: start;
		flex-shrink: 0;
	}
	.progk-latest-img { height: 180px; }
	.progk-latest-card-title { font-size: 1.15rem; }
}
</style>

<section class="progk-widget progk-latest-section">
	<div class="progk-latest-header">
		<h2 class="progk-section-title"><?php echo wp_kses_post( $s['title'] ); ?></h2>
		<div class="progk-divider"></div>
	</div>

	<div class="progk-latest-grid">
		<?php foreach ( $s['cards_list'] as $i => $item ) :
			$img = ! empty( $item['card_image']['url'] ) ? $item['card_image']['url'] : ( $fallbacks[ $i % count( $fallbacks ) ] ?? '' );
		?>
		<div class="progk-latest-card progk-fade-in progk-fade-in-delay-<?php echo min( $i + 1, 3 ); ?>">
			<div class="progk-latest-img" style="background-image:url('<?php echo esc_url( $img ); ?>')">
				<span class="progk-latest-badge"><?php echo esc_html( $item['category_badge'] ); ?></span>
			</div>
			<div class="progk-latest-content">
				<h3 class="progk-latest-card-title"><?php echo esc_html( $item['card_title'] ); ?></h3>
				<a href="<?php echo esc_url( $item['card_link']['url'] ?? '#' ); ?>" class="progk-latest-cta">
					<?php echo esc_html( $item['cta_text'] ); ?> <i class="fas fa-arrow-right"></i>
				</a>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

	<div class="progk-view-all-wrapper">
		<a href="<?php echo esc_url( $s['view_all_link']['url'] ?? '#' ); ?>" class="progk-view-all-link">
			<?php echo esc_html( $s['view_all_text'] ); ?> <i class="fas fa-arrow-right"></i>
		</a>
	</div>
</section>
		<?php
	}
}
