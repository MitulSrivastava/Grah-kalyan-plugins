<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class GkHome_Articles_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'gkhome-articles';
	}

	public function get_title() {
		return esc_html__( 'GKHome Articles', 'gk-elementor' );
	}

	public function get_icon() {
		return 'eicon-inner-section';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Header', 'gk-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Read interesting articles about upcoming fasts, festivals, and everything around Sanatan Dharma.', 'gk-elementor' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label' => esc_html__( 'Subtitle Text', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Read interesting articles about upcoming fasts, festivals, and everything around Sanatan Dharma.', 'gk-elementor' ),
			]
		);

		$this->add_control(
			'read_all_link',
			[
				'label' => esc_html__( 'Read All Link', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [
					'url' => '#',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'articles_section',
			[
				'label' => esc_html__( 'Articles', 'gk-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'article_title',
			[
				'label' => esc_html__( 'Title', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Aarti', 'gk-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Find complete lyrics of all the famous Aartis and easily worship your beloved God.', 'gk-elementor' ),
			]
		);

		$repeater->add_control(
			'image',
			[
				'label' => esc_html__( 'Image', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
			]
		);

		$repeater->add_control(
			'accent_color',
			[
				'label' => esc_html__( 'Accent Color', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#FF9800',
			]
		);

		$repeater->add_control(
			'article_link',
			[
				'label' => esc_html__( 'Link', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [
					'url' => '#',
				],
			]
		);

		$this->add_control(
			'articles_list',
			[
				'label' => esc_html__( 'Articles List', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'article_title' => 'Aarti',
						'description' => 'Find complete lyrics of all the famous Aartis and easily worship your beloved God.',
						'accent_color' => '#FF9800',
					],
					[
						'article_title' => 'Chalisa',
						'description' => 'You will get complete Chalisa of all the deities. Read Chalisa during the Pooja of your beloved deities and seek their grace.',
						'accent_color' => '#795548',
					],
					[
						'article_title' => 'Mantra',
						'description' => 'Here you will find all the powerful mantras for peace of mind. Chant these mantras and remove all the obstacles from life.',
						'accent_color' => '#2196F3',
					],
					[
						'article_title' => 'Ayurvedic & Home Remedies',
						'description' => 'We have brought the precious knowledge of Ayurveda for you, these remedies will help you lead a healthy life.',
						'accent_color' => '#4CAF50',
					],
				],
				'title_field' => '{{{ article_title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		if ( empty( $settings['articles_list'] ) ) { return; }
		?>
		<style>
			@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap');

			/* Full-width Breakout for Section */
			.gkhome-articles-section { 
				width: 100vw !important;
				position: relative !important;
				left: 50% !important;
				right: 50% !important;
				margin-left: -50vw !important;
				margin-right: -50vw !important;
				padding: 100px 20px; 
				background: radial-gradient(circle at top left, #FFF9F1, #FFFFFF); 
				font-family: 'Outfit', sans-serif; 
				box-sizing: border-box;
				z-index: 4;
			}
			.gkhome-articles-container {
				max-width: 1400px;
				margin: 0 auto;
			}
			.gkhome-articles-header { text-align: center; margin-bottom: 70px; max-width: 1000px; margin-left: auto; margin-right: auto; }
			.gkhome-articles-title { font-family: 'Playfair Display', serif; font-size: 2.8rem; color: #6B1313; margin-bottom: 25px; line-height: 1.25; letter-spacing: -0.5px; font-weight: 700; }
			.gkhome-articles-subtitle { font-size: 1.15rem; color: #4A4A4A; line-height: 1.6; max-width: 800px; margin: 0 auto; }
			.gkhome-read-all { color: #F97316; font-weight: 700; text-decoration: none; margin-left: 10px; display: inline-flex; align-items: center; gap: 8px; transition: transform 0.3s ease; }
			.gkhome-read-all:hover { transform: translateX(5px); }
			
			.gkhome-articles-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; }
			
			.gkhome-article-card { background: #FFFFFF; border-radius: 24px; overflow: hidden; box-shadow: 0 15px 35px rgba(107, 19, 19, 0.05); transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); display: flex; flex-direction: column; height: 100%; border: 1px solid rgba(107, 19, 19, 0.05); }
			.gkhome-article-card:hover { transform: translateY(-12px); box-shadow: 0 30px 60px rgba(107, 19, 19, 0.12); }
			.gkhome-article-img-wrapper { height: 220px; background-color: var(--card-accent); display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; }
			.gkhome-article-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
			.gkhome-article-card:hover .gkhome-article-img-wrapper img { transform: scale(1.1); }
			.gkhome-article-content { padding: 30px; flex-grow: 1; display: flex; flex-direction: column; }
			.gkhome-article-content h3 { font-family: 'Playfair Display', serif; font-size: 1.6rem; color: #6B1313; margin-bottom: 15px; font-weight: 700; }
			.gkhome-article-content p { font-size: 1.05rem; font-weight: 500; color: #333333; line-height: 1.6; margin-bottom: 25px; flex-grow: 1; }
			.gkhome-article-link { color: #F97316; font-weight: 700; text-decoration: none; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1.5px; display: inline-flex; align-items: center; }
			.gkhome-article-link:hover { text-decoration: underline; }

			@media (max-width: 1100px) {
				.gkhome-articles-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
			}
			@media (max-width: 768px) {
				/* Rounded top — slides over testimonials */
				.gkhome-articles-section {
					padding: 44px 0 52px;
					border-radius: 28px 28px 0 0;
				}
				.gkhome-articles-container { padding: 0; }
				.gkhome-articles-header { padding: 0 16px; text-align: left; margin-bottom: 28px; }
				.gkhome-articles-title { font-size: 1.75rem; margin-bottom: 12px; }
				.gkhome-articles-subtitle { font-size: 0.9rem; }

				/* Horizontal scroll instead of vertical stacking */
				.gkhome-articles-grid {
					display: flex !important;
					flex-wrap: nowrap !important;
					overflow-x: auto !important;
					scroll-snap-type: x mandatory !important;
					-webkit-overflow-scrolling: touch !important;
					gap: 14px !important;
					padding: 4px 16px 20px !important;
					grid-template-columns: none !important;
					margin-bottom: 24px !important;
				}

				/* Peek card — 80vw so next card shows at edge */
				.gkhome-article-card {
					min-width: 80vw !important;
					max-width: 300px !important;
					flex-shrink: 0 !important;
					scroll-snap-align: start !important;
					border-radius: 18px !important;
				}

				/* Right-edge fade hints at horizontal scroll */
				.gkhome-articles-section::after {
					content: '';
					position: absolute;
					right: 0; top: 0;
					width: 44px; height: 100%;
					background: linear-gradient(to left, rgba(255,255,255,0.9), transparent);
					pointer-events: none;
					z-index: 10;
				}
				.gkhome-article-img-wrapper { height: 170px !important; }
				.gkhome-article-content { padding: 22px 20px; }
				.gkhome-article-content h3 { font-size: 1.3rem; margin-bottom: 10px; }
				.gkhome-article-content p { font-size: 1rem; font-weight: 500; color: #333333; margin-bottom: 16px; }
			}
		</style>

		<section class="gkhome-articles-section">
			<div class="gkhome-articles-container">
				<div class="gkhome-articles-header">
					<h2 class="gkhome-articles-title"><?php echo esc_html( $settings['title'] ); ?></h2>
					<p class="gkhome-articles-subtitle">
						<?php echo esc_html( $settings['subtitle'] ); ?>
						<?php if(!empty($settings['read_all_link']['url'])): ?>
							<a href="<?php echo esc_url($settings['read_all_link']['url']); ?>" class="gkhome-read-all">Read All <i class="fas fa-arrow-right"></i></a>
						<?php endif; ?>
					</p>
				</div>

				<div class="gkhome-articles-grid">
					<?php foreach ( $settings['articles_list'] as $item ) : ?>
					<div class="gkhome-article-card">
						<div class="gkhome-article-img-wrapper" style="--card-accent: <?php echo esc_attr($item['accent_color']); ?>;">
							<?php if(!empty($item['image']['url'])): ?>
								<img src="<?php echo esc_url($item['image']['url']); ?>" alt="<?php echo esc_attr($item['article_title']); ?>">
							<?php endif; ?>
						</div>
						<div class="gkhome-article-content">
							<h3><?php echo esc_html($item['article_title']); ?></h3>
							<p><?php echo esc_html($item['description']); ?></p>
							<a href="<?php echo esc_url($item['article_link']['url']); ?>" class="gkhome-article-link">Read All</a>
						</div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
