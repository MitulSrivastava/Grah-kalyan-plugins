<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class GkHome_Services_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'gkhome-services';
	}

	public function get_title() {
		return esc_html__( 'GKHome Services', 'gk-elementor' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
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
				'default' => esc_html__( 'Our Services', 'gk-elementor' ),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'services_section',
			[
				'label' => esc_html__( 'Services', 'gk-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'service_title',
			[
				'label' => esc_html__( 'Title', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Online Pujas', 'gk-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Book authentic pujas anytime and receive prasad at your home.', 'gk-elementor' ),
			]
		);

		$repeater->add_control(
			'icon_image',
			[
				'label' => esc_html__( 'Icon Image', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
			]
		);

		$repeater->add_control(
			'service_link',
			[
				'label' => esc_html__( 'Link', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [
					'url' => '#',
				],
			]
		);

		$repeater->add_control(
			'link_text',
			[
				'label' => esc_html__( 'Link Text', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Book Now', 'gk-elementor' ),
			]
		);

		$this->add_control(
			'services_list',
			[
				'label' => esc_html__( 'Services List', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'service_title' => 'Online Pujas',
						'description' => 'Book authentic pujas anytime and receive prasad at your home.',
						'link_text' => 'Book Now',
					],
					[
						'service_title' => 'Temple Chadhava',
						'description' => 'Offer chadhava at sacred temples and receive divine blessings.',
						'link_text' => 'Offer Now',
					],
					[
						'service_title' => 'Offline Mandir Visit',
						'description' => 'Book your physical temple visit with personalized rituals and guidance.',
						'link_text' => 'Contact Now',
					],
					[
						'service_title' => 'Know Your Mandir',
						'description' => 'Explore sacred temples, their history, significance, and the deities enshrined within.',
						'link_text' => 'Explore Now',
					],
				],
				'title_field' => '{{{ service_title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		if ( empty( $settings['services_list'] ) ) { return; }
		?>
		<style>
			@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap');

			.gkhome-services-section { padding: 90px 5%; background-color: #FFFFFF; font-family: 'Outfit', sans-serif; width: 100%; box-sizing: border-box; }
			.gkhome-services-container { width: 100%; }
			.gkhome-services-title { text-align: center; font-size: 3.2rem; font-family: 'Playfair Display', serif; font-weight: 700; color: #6B1313; margin-bottom: 60px; letter-spacing: -0.5px; }
			
			.gkhome-services-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 28px; }
			
			.gkhome-service-card { background: #FFF9F0; padding: 40px 28px; border-radius: 24px; border-top: 5px solid #F4A623; position: relative; box-shadow: 0 15px 45px rgba(107, 19, 19, 0.04); transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); display: flex; flex-direction: column; align-items: flex-start; overflow: hidden; }
			.gkhome-service-card:hover { transform: translateY(-10px); box-shadow: 0 25px 60px rgba(107, 19, 19, 0.1); }
			.gkhome-service-decor { position: absolute; top: 0; right: 0; width: 110px; height: 110px; background: rgba(255, 255, 255, 0.6); border-bottom-left-radius: 110px; z-index: 1; }
			.gkhome-service-icon { width: 75px; height: 75px; object-fit: contain; margin-bottom: 25px; position: relative; z-index: 2; }
			.gkhome-service-title { font-size: 1.8rem; font-family: 'Playfair Display', serif; margin-bottom: 15px; color: #6B1313; font-weight: 700; position: relative; z-index: 2; }
			.gkhome-service-desc { font-size: 1.05rem; font-weight: 500; color: #333333; margin-bottom: 30px; line-height: 1.6; flex-grow: 1; position: relative; z-index: 2; }
			.gkhome-service-link { color: #F97316; font-weight: 700; text-decoration: none; font-size: 1.05rem; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 8px; transition: color 0.3s; position: relative; z-index: 2; }
			.gkhome-service-link:hover { color: #6B1313; }
			@media (max-width: 768px) {
				/* Rounded top — section slides over previous */
				/* Rounded top — section slides over previous */
				.gkhome-services-section {
					padding: 44px 16px 48px;
					border-radius: 28px 28px 0 0;
					margin-top: -24px;
					z-index: 2;
				}
				.gkhome-services-title { font-size: 1.75rem !important; margin-bottom: 28px !important; text-align: left !important; }
				/* 2-column grid instead of single stack */
				.gkhome-services-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 13px !important; }
				.gkhome-service-card { padding: 24px 16px !important; }
				.gkhome-service-icon { width: 48px !important; height: 48px !important; margin-bottom: 14px !important; }
				.gkhome-service-title { font-size: 1.05rem !important; }
				.gkhome-service-desc {
					font-size: 0.9rem !important;
					font-weight: 500 !important;
					color: #333333 !important;
					/* Clip to 2 lines */
					display: -webkit-box;
					-webkit-line-clamp: 2;
					-webkit-box-orient: vertical;
					overflow: hidden;
					margin-bottom: 14px !important;
				}
				.gkhome-service-link { font-size: 0.82rem !important; }
			}
		</style>

		<section class="gkhome-services-section">
			<div class="gkhome-services-container">
				<h2 class="gkhome-services-title"><?php echo esc_html( $settings['title'] ); ?></h2>
				<div class="gkhome-services-grid">
					<?php foreach ( $settings['services_list'] as $item ) : ?>
					<div class="gkhome-service-card">
						<div class="gkhome-service-decor"></div>
						<?php if ( ! empty( $item['icon_image']['url'] ) ) : ?>
							<img class="gkhome-service-icon" src="<?php echo esc_url( $item['icon_image']['url'] ); ?>" alt="<?php echo esc_attr( $item['service_title'] ); ?>">
						<?php else: ?>
							<div class="gkhome-service-icon" style="background: rgba(107, 19, 19, 0.05); border-radius:15px; display:flex; align-items:center; justify-content:center;"><i class="fas fa-om" style="color:#6B1313; font-size:1.5rem;"></i></div>
						<?php endif; ?>
						<h3 class="gkhome-service-title"><?php echo esc_html( $item['service_title'] ); ?></h3>
						<p class="gkhome-service-desc"><?php echo esc_html( $item['description'] ); ?></p>
						<a href="<?php echo esc_url( $item['service_link']['url'] ); ?>" class="gkhome-service-link">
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
