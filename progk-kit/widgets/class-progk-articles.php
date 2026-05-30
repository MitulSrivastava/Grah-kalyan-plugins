<?php
/**
 * ProgK Kit — Sanatan Dharma Articles Widget
 *
 * Desktop: 4-col grid
 * Mobile: horizontal scroll with snap, 75vw cards
 * Each card has colour accent, hover image scale, lift animation
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class ProgK_Articles_Widget extends \Elementor\Widget_Base {

	public function get_name()       { return 'progk-articles'; }
	public function get_title()      { return esc_html__( 'ProgK — Articles / Dharma', 'progk-kit' ); }
	public function get_icon()       { return 'eicon-post-content'; }
	public function get_categories() { return [ 'general' ]; }
	public function get_keywords()   { return [ 'articles', 'dharma', 'blog', 'chalisa', 'grah kalyan' ]; }

	protected function register_controls() {

		$this->start_controls_section( 'section_header', [
			'label' => esc_html__( 'Section Header', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );
		$this->add_control( 'title', [
			'label'   => esc_html__( 'Title', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Read interesting articles about upcoming fasts, festivals, and everything around Sanatan Dharma.',
		] );
		$this->add_control( 'read_all_text', [
			'label'   => esc_html__( '"Read All" Link Text', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Read All',
		] );
		$this->add_control( 'read_all_link', [
			'label'   => esc_html__( '"Read All" URL', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::URL,
			'default' => [ 'url' => '#' ],
		] );
		$this->end_controls_section();

		$this->start_controls_section( 'section_articles', [
			'label' => esc_html__( 'Article Cards', 'progk-kit' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );

		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'article_title', [
			'label'       => esc_html__( 'Title', 'progk-kit' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'default'     => 'Aarti',
			'label_block' => true,
		] );
		$repeater->add_control( 'article_desc', [
			'label'   => esc_html__( 'Description', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'default' => 'Find complete lyrics of all the famous Aartis and easily worship your beloved God.',
		] );
		$repeater->add_control( 'article_image', [
			'label' => esc_html__( 'Card Image', 'progk-kit' ),
			'type'  => \Elementor\Controls_Manager::MEDIA,
		] );
		$repeater->add_control( 'accent_color', [
			'label'   => esc_html__( 'Accent Colour', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => '#FF9800',
		] );
		$repeater->add_control( 'article_link', [
			'label'   => esc_html__( 'Link', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::URL,
			'default' => [ 'url' => '#' ],
		] );

		$this->add_control( 'articles_list', [
			'label'   => esc_html__( 'Articles', 'progk-kit' ),
			'type'    => \Elementor\Controls_Manager::REPEATER,
			'fields'  => $repeater->get_controls(),
			'default' => [
				[ 'article_title' => 'Aarti',                   'article_desc' => 'Find complete lyrics of all the famous Aartis and easily worship your beloved God.',                               'accent_color' => '#FF9800' ],
				[ 'article_title' => 'Chalisa',                  'article_desc' => 'You will get complete Chalisa of all the deities. Read Chalisa during the Pooja of your beloved deities.',          'accent_color' => '#795548' ],
				[ 'article_title' => 'Mantra',                   'article_desc' => 'Here you will find all the powerful mantras for peace of mind. Chant these mantras and remove all obstacles.',       'accent_color' => '#2196F3' ],
				[ 'article_title' => 'Ayurvedic & Home Remedies','article_desc' => 'We have brought the precious knowledge of Ayurveda for you — these remedies will help you lead a healthy life.',    'accent_color' => '#4CAF50' ],
			],
			'title_field' => '{{{ article_title }}}',
		] );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['articles_list'] ) ) { return; }

		$plugin_url = PROGK_KIT_URL;
		$fallbacks  = [
			$plugin_url . 'assets/images/aarti_art.png',
			$plugin_url . 'assets/images/chalisa_art.png',
			$plugin_url . 'assets/images/mantra_art.png',
			$plugin_url . 'assets/images/ayurveda_art.png',
		];
		?>
<style>
.progk-articles-section {
	padding: 100px 5%;
	background: radial-gradient(circle at top left, #FFF9F1, #FFFFFF);
	border-top: 1px solid rgba(107,19,19,0.05);
}
.progk-articles-header {
	text-align: center;
	margin-bottom: 65px;
}
.progk-articles-main-title {
	font-family: var(--progk-font-serif);
	font-size: 2.5rem;
	color: var(--progk-maroon);
	line-height: 1.3;
	margin: 0 0 18px;
	max-width: 800px;
	margin-left: auto;
	margin-right: auto;
}
.progk-read-all-link {
	color: var(--progk-orange);
	font-weight: 700;
	text-decoration: none;
	font-size: 1rem;
	display: inline-flex;
	align-items: center;
	gap: 6px;
	transition: transform 0.25s;
}
.progk-read-all-link:hover { transform: translateX(4px); }

/* Desktop: 4-col grid */
.progk-articles-grid {
	display: grid;
	grid-template-columns: repeat(4, 1fr);
	gap: 28px;
	max-width: 1300px;
	margin: 0 auto;
}
.progk-article-card {
	background: var(--progk-white);
	border-radius: 22px;
	overflow: hidden;
	box-shadow: 0 14px 32px rgba(107,19,19,0.05);
	transition: transform 0.4s cubic-bezier(0.165,0.84,0.44,1), box-shadow 0.4s ease;
	display: flex;
	flex-direction: column;
}
.progk-article-card:hover {
	transform: translateY(-12px);
	box-shadow: 0 30px 60px rgba(107,19,19,0.12);
}
.progk-article-img-wrap {
	height: 210px;
	overflow: hidden;
	position: relative;
	display: flex;
	align-items: center;
	justify-content: center;
}
.progk-article-img-wrap img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	transition: transform 0.55s ease;
}
.progk-article-card:hover .progk-article-img-wrap img {
	transform: scale(1.08);
}
.progk-article-content {
	padding: 26px 26px 28px;
	flex-grow: 1;
	display: flex;
	flex-direction: column;
}
.progk-article-content h3 {
	font-family: var(--progk-font-serif);
	font-size: 1.45rem;
	color: var(--progk-maroon);
	margin: 0 0 12px;
	font-weight: 700;
}
.progk-article-content p {
	font-size: 0.96rem;
	color: var(--progk-text);
	line-height: 1.6;
	flex-grow: 1;
	margin: 0 0 20px;
}
.progk-article-read-link {
	color: var(--progk-orange);
	font-weight: 700;
	text-decoration: none;
	font-size: 0.85rem;
	text-transform: uppercase;
	letter-spacing: 1.4px;
	display: inline-flex;
	align-items: center;
	gap: 6px;
}
.progk-article-read-link:hover { text-decoration: underline; }

/* ── Mobile: horizontal scroll ── */
@media (max-width: 1200px) {
	.progk-articles-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) {
	.progk-articles-section { padding: var(--progk-section-pad-mobile); padding-top: 60px; padding-bottom: 60px; }
	.progk-articles-main-title { font-size: 1.75rem; }
	.progk-articles-grid {
		display: flex;
		flex-wrap: nowrap;
		overflow-x: auto;
		scroll-snap-type: x mandatory;
		-webkit-overflow-scrolling: touch;
		gap: var(--progk-card-gap-mobile);
		grid-template-columns: none;
		padding-bottom: 12px;
		scrollbar-width: none;
	}
	.progk-articles-grid::-webkit-scrollbar { display: none; }
	.progk-article-card {
		min-width: 76vw;
		max-width: 300px;
		scroll-snap-align: start;
		flex-shrink: 0;
	}
	.progk-article-img-wrap { height: 170px; }
}
</style>

<section class="progk-widget progk-articles-section">
	<div class="progk-articles-header">
		<h2 class="progk-articles-main-title"><?php echo esc_html( $s['title'] ); ?></h2>
		<a href="<?php echo esc_url( $s['read_all_link']['url'] ?? '#' ); ?>" class="progk-read-all-link">
			<?php echo esc_html( $s['read_all_text'] ); ?> <i class="fas fa-arrow-right"></i>
		</a>
	</div>

	<div class="progk-articles-grid">
		<?php foreach ( $s['articles_list'] as $i => $item ) :
			$img = ! empty( $item['article_image']['url'] ) ? $item['article_image']['url'] : ( $fallbacks[ $i % count( $fallbacks ) ] ?? '' );
			$accent = ! empty( $item['accent_color'] ) ? $item['accent_color'] : '#FF9800';
		?>
		<div class="progk-article-card progk-fade-in progk-fade-in-delay-<?php echo min( $i + 1, 3 ); ?>">
			<div class="progk-article-img-wrap" style="background-color: <?php echo esc_attr( $accent ); ?>;">
				<?php if ( $img ) : ?>
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $item['article_title'] ); ?>">
				<?php endif; ?>
			</div>
			<div class="progk-article-content" style="border-top: 4px solid <?php echo esc_attr( $accent ); ?>;">
				<h3><?php echo esc_html( $item['article_title'] ); ?></h3>
				<p><?php echo esc_html( $item['article_desc'] ); ?></p>
				<a href="<?php echo esc_url( $item['article_link']['url'] ?? '#' ); ?>" class="progk-article-read-link">
					Read All <i class="fas fa-arrow-right"></i>
				</a>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
</section>
		<?php
	}
}
