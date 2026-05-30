<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class GkHome_Latest_Poojas_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'gkhome-latest-poojas';
	}

	public function get_title() {
		return esc_html__( 'GKHome Latest Poojas', 'gk-elementor' );
	}

	public function get_icon() {
		return 'eicon-post-list';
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
				'default' => esc_html__( 'Latest Poojas & Offerings', 'gk-elementor' ),
			]
		);

		$this->add_control(
			'view_all_link',
			[
				'label' => esc_html__( 'View All Link', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'gk-elementor' ),
				'default' => [
					'url' => '#',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'poojas_section',
			[
				'label' => esc_html__( 'Poojas', 'gk-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'pooja_title',
			[
				'label' => esc_html__( 'Pooja Name', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Mahalakshmi Kuber Vyapar Vriddhi Puja', 'gk-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'category',
			[
				'label' => esc_html__( 'Category Badge', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Pooja', 'gk-elementor' ),
			]
		);

		$repeater->add_control(
			'card_image',
			[
				'label' => esc_html__( 'Card Image', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
			]
		);

		$repeater->add_control(
			'button_link',
			[
				'label' => esc_html__( 'Button Link', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'gk-elementor' ),
				'default' => [
					'url' => '#',
				],
			]
		);

		$this->add_control(
			'poojas_list',
			[
				'label' => esc_html__( 'Poojas List', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'pooja_title' => 'Mahalakshmi Kuber Vyapar Vriddhi Puja',
						'category' => 'Pooja',
						'button_link' => ['url' => '#'],
					],
					[
						'pooja_title' => 'Jaya Ekadashi Vishesh: Khatu Shyam Chadhava',
						'category' => 'Chadava',
						'button_link' => ['url' => '#'],
					],
					[
						'pooja_title' => 'Gupt Navratri Navmi Vishesh: Maa Matangi evam Mahadev Chadhava',
						'category' => 'Chadava',
						'button_link' => ['url' => '#'],
					],
				],
				'title_field' => '{{{ pooja_title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		if ( empty( $settings['poojas_list'] ) ) { return; }
		
		// Get plugin base URL for local assets
		$plugin_url = plugin_dir_url( __FILE__ ) . '../';
		$toran_url = $plugin_url . 'assets/images/toran-border.webp';
		?>
		<style>
			@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap');

			.gkhome-latest-section { 
				padding: 100px 20px 90px; 
				background-color: #FFF9F0; 
				font-family: 'Outfit', sans-serif; 
				position: relative; 
				width: 100%;
				box-sizing: border-box;
				z-index: 2;
			}
			.gkhome-latest-container {
				max-width: 1200px;
				margin: 0 auto;
			}
			.gkhome-toran-border { 
				width: 100vw !important; 
				height: 35px; 
				background-image: url('<?php echo esc_url($toran_url); ?>'); 
				background-size: contain; 
				background-repeat: repeat-x; 
				opacity: 0.95; 
				position: absolute !important; 
				top: 0 !important; 
				left: 50% !important; 
				right: 50% !important; 
				margin-left: -50vw !important; 
				margin-right: -50vw !important; 
				z-index: 5; 
			}
			.gkhome-latest-header { text-align: center; margin-bottom: 60px; }
			.gkhome-latest-title { font-size: 3.2rem; font-family: 'Playfair Display', serif; font-weight: 700; color: #6B1313; margin: 0; letter-spacing: -0.5px; }
			
			.gkhome-latest-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 35px; margin-bottom: 50px; }
			
			.gkhome-latest-card { background: #FFFFFF; border-radius: 20px; border-top: 4px solid #F4A623; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); display: flex; flex-direction: column; }
			.gkhome-latest-card:hover { transform: translateY(-8px); box-shadow: 0 15px 40px rgba(107, 19, 19, 0.08); }
			.gkhome-latest-img { height: 230px; background-size: cover; background-position: center; position: relative; background-color: #eee; }
			.gkhome-badge-cat { position: absolute; top: 15px; left: 15px; background: #FFFFFF; color: #6B1313; padding: 6px 14px; border-radius: 50px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
			.gkhome-latest-content { padding: 30px; display: flex; flex-direction: column; flex-grow: 1; justify-content: space-between; }
			.gkhome-latest-card-title { font-size: 1.4rem; font-family: 'Playfair Display', serif; color: #6B1313; margin-bottom: 25px; line-height: 1.35; font-weight: 700; height: 2.7em; overflow: hidden; }
			.gkhome-latest-link { 
				background-color: #F97316; 
				color: #FFFFFF !important; 
				padding: 14px 25px; 
				border-radius: 50px; 
				text-align: center; 
				font-weight: 600; 
				text-decoration: none; 
				font-size: 0.95rem; 
				text-transform: uppercase; 
				letter-spacing: 1px; 
				display: flex; 
				align-items: center; 
				justify-content: center; 
				gap: 10px; 
				transition: all 0.3s; 
				box-shadow: 0 4px 15px rgba(249, 115, 22, 0.15);
				border: none;
			}
			.gkhome-latest-link:hover { 
				background-color: #6B1313 !important; 
				color: #FFFFFF !important;
				transform: translateY(-3px); 
				box-shadow: 0 8px 25px rgba(107, 19, 19, 0.25); 
			}
			.gkhome-view-all-wrapper { text-align: center; }
			.gkhome-view-all-link { color: #F97316; font-weight: 700; text-decoration: none; font-size: 1.15rem; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; }
			.gkhome-view-all-link:hover { color: #6B1313; transform: translateX(5px); }
			
			@media (max-width: 768px) {
				/* Rounded top — section slides over previous like an app */
				.gkhome-latest-section {
					padding: 44px 0 52px;
					border-radius: 28px 28px 0 0;
					margin-top: -24px;
				}
				.gkhome-latest-container { padding: 0; }
				.gkhome-latest-header { padding: 0 16px; text-align: left; margin-bottom: 24px; }
				.gkhome-latest-title { font-size: 1.75rem; }

				/* Rounded top — section slides over previous like an app */
				.gkhome-latest-section {
					padding: 44px 0 52px;
					border-radius: 28px 28px 0 0;
					margin-top: -24px;
				}
				.gkhome-latest-container { padding: 0; }
				.gkhome-latest-header { padding: 0 16px; text-align: left; margin-bottom: 24px; }
				.gkhome-latest-title { font-size: 1.75rem; }

				/* Horizontal scroll instead of vertical stacking */
				.gkhome-latest-grid {
					display: flex !important;
					flex-wrap: nowrap !important;
					overflow-x: auto !important;
					scroll-snap-type: x mandatory !important;
					-webkit-overflow-scrolling: touch !important;
					gap: 14px !important;
					padding: 4px 16px 20px !important;
					grid-template-columns: none !important;
					margin-bottom: 24px !important;
					/* Visible scrollbar for mouse users */
				}

				/* Peek card — 80vw so next card shows at edge */
				.gkhome-latest-card {
					min-width: 80vw !important;
					max-width: 300px !important;
					flex-shrink: 0 !important;
					scroll-snap-align: start !important;
					border-radius: 18px !important;
				}
				.gkhome-latest-img { height: 180px !important; }
				.gkhome-latest-card-title { font-size: 1.05rem; height: auto; margin-bottom: 14px; }
				.gkhome-latest-content { padding: 18px 16px 20px; }
				.gkhome-latest-link { padding: 11px 18px; font-size: 0.85rem; }
				.gkhome-view-all-wrapper { padding: 0 16px; }

				/* Right-edge fade hints at horizontal scroll */
				.gkhome-latest-section::after {
					content: '';
					position: absolute;
					right: 0; top: 0;
					width: 44px; height: 100%;
					background: linear-gradient(to left, rgba(255,249,240,0.9), transparent);
					pointer-events: none;
					z-index: 10;
				}
			}
		</style>

		<section class="gkhome-latest-section">
			<div class="gkhome-toran-border"></div>
			<div class="gkhome-latest-container">
				<div class="gkhome-latest-header">
					<h2 class="gkhome-latest-title"><?php echo esc_html( $settings['title'] ); ?></h2>
				</div>

				<div class="gkhome-latest-grid">
					<?php foreach ( $settings['poojas_list'] as $item ) : ?>
					<div class="gkhome-latest-card">
						<div class="gkhome-latest-img" style="background-image: url('<?php echo esc_url($item['card_image']['url']); ?>');">
							<?php if(!empty($item['category'])): ?>
								<span class="gkhome-badge-cat"><?php echo esc_html($item['category']); ?></span>
							<?php endif; ?>
						</div>
						<div class="gkhome-latest-content">
							<h3 class="gkhome-latest-card-title"><?php echo esc_html($item['pooja_title']); ?></h3>
							<a href="<?php echo esc_url($item['button_link']['url']); ?>" class="gkhome-latest-link">Participate Now <i class="fas fa-arrow-right"></i></a>
						</div>
					</div>
					<?php endforeach; ?>
				</div>

				<?php if(!empty($settings['view_all_link']['url'])): ?>
				<div class="gkhome-view-all-wrapper">
					<a href="<?php echo esc_url($settings['view_all_link']['url']); ?>" class="gkhome-view-all-link">View All Pujas <i class="fas fa-arrow-right"></i></a>
				</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
