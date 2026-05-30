<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class GK_How_It_Works_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'gk_how_it_works';
	}

	public function get_title() {
		return esc_html__( 'GK How It Works', 'gk-elementor' );
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Section Header', 'gk-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'How it works?', 'gk-elementor' ),
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label' => esc_html__( 'Subtitle', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Your journey from devotion to divine blessings in three simple steps.', 'gk-elementor' ),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'steps_section',
			[
				'label' => esc_html__( 'Steps', 'gk-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'step_label',
			[
				'label' => esc_html__( 'Step Label (e.g. Phase 01)', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Phase 01', 'gk-elementor' ),
			]
		);

		$repeater->add_control(
			'step_title',
			[
				'label' => esc_html__( 'Title', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Step Title', 'gk-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'step_description',
			[
				'label' => esc_html__( 'Description', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Step description goes here.', 'gk-elementor' ),
			]
		);

		$repeater->add_control(
			'step_image',
			[
				'label' => esc_html__( 'Image', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
			]
		);

		$base_url = plugins_url( '../assets/images/', __FILE__ );

		$this->add_control(
			'steps_list',
			[
				'label' => esc_html__( 'Steps List', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'step_label' => 'Phase 01',
						'step_title' => 'Choose Your Puja',
						'step_description' => 'Select the puja you wish to perform and seek divine blessings. Every Puja consists of Vedic Name chant, Mantras, Aarti, Bhog as applicable.',
						'step_image' => [ 'url' => $base_url . 'temple_puja_step1.png' ],
					],
					[
						'step_label' => 'Phase 02',
						'step_title' => 'Offer Dakshina and Sankalp',
						'step_description' => 'Offer Dakshina, Bhog/Seva, and share your sankalp with name and gotra. Your personal intent is the soul of the ceremony.',
						'step_image' => [ 'url' => $base_url . 'dakshina_thali_step2.png' ],
					],
					[
						'step_label' => 'Phase 03',
						'step_title' => 'Receive Blessings & Puja Video',
						'step_description' => 'Pandit Ji performs the sacred puja in your name and gotra, and shares a video of the ceremony as a divine blessing.',
						'step_image' => [ 'url' => $base_url . 'priest_puja_step3.png' ],
					],
				],
				'title_field' => '{{{ step_title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<style>
			@keyframes gkFadeInUp {
				from { opacity: 0; transform: translateY(20px); }
				to { opacity: 1; transform: translateY(0); }
			}

			.gk-how-it-works-wrapper {
				--primary-maroon: #6B1313;
				--sacred-gold: #F4A623;
				--spirituality-dark: #2A1B1B;
				--text-grey: #5A4A4A;
				--temple-cream: #FFF9F1;
				--purity-white: #FFFFFF;
				
				max-width: 1200px;
				margin: 40px auto;
				background: radial-gradient(circle at top left, var(--temple-cream), #ffffff);
				padding: 40px 30px;
				border-radius: 40px;
				box-shadow: 0 40px 100px rgba(107, 19, 19, 0.05);
			}

			.gk-section-header { 
				text-align: center; 
				margin-bottom: 45px; 
				animation: gkFadeInUp 0.8s ease backwards;
			}

			.gk-section-header h2 {
				font-family: 'Playfair Display', serif;
				font-size: 32px;
				font-weight: 700;
				color: var(--primary-maroon);
				margin: 0;
				letter-spacing: -1px;
				position: relative;
				display: inline-block;
			}

			.gk-section-header h2::after {
				content: 'ॐ';
				position: absolute;
				top: -15px;
				right: -25px;
				font-size: 18px;
				color: var(--sacred-gold);
				opacity: 0.5;
			}

			.gk-section-header p {
				font-family: 'Outfit', sans-serif;
				font-size: 16px;
				color: var(--text-grey);
				margin-top: 10px;
				font-weight: 300;
				max-width: 500px;
				margin-left: auto;
				margin-right: auto;
			}

			.gk-steps-stack { 
				display: grid;
				grid-template-columns: repeat(3, 1fr);
				gap: 20px;
			}

			.gk-step-card {
				display: flex;
				flex-direction: column;
				align-items: center;
				text-align: center;
				padding: 30px 20px;
				background: #ffffff;
				border-radius: 32px;
				border: 1px solid rgba(244, 166, 35, 0.15);
				box-shadow: 0 15px 40px rgba(107, 19, 19, 0.05);
				transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
				position: relative;
				overflow: hidden;
				animation: gkFadeInUp 1s ease backwards;
			}

			.gk-step-card::before {
				content: '';
				position: absolute;
				top: 0; left: 0; width: 100%; height: 5px;
				background: linear-gradient(to right, var(--sacred-gold), var(--primary-maroon));
				transition: all 0.4s ease;
			}

			.gk-step-card:hover {
				transform: translateY(-10px);
				box-shadow: 0 30px 60px rgba(107, 19, 19, 0.1);
				border-color: var(--sacred-gold);
				background: #fffcfa;
			}

			.gk-step-thumb-container {
				width: 100px;
				height: 100px;
				position: relative;
				margin-bottom: 24px;
				flex-shrink: 0;
			}

			.gk-thumb-glow {
				position: absolute;
				top: 50%; left: 50%; transform: translate(-50%, -50%);
				width: 110%; height: 110%;
				background: var(--sacred-gold);
				filter: blur(30px);
				opacity: 0.1;
				transition: opacity 0.5s ease;
				border-radius: 50%;
			}

			.gk-step-card:hover .gk-thumb-glow {
				opacity: 0.2;
			}

			.gk-step-thumb {
				position: relative;
				z-index: 1;
				width: 100%; height: 100%;
				border-radius: 20px;
				overflow: hidden;
				box-shadow: 0 10px 25px rgba(0,0,0,0.1);
			}

			.gk-step-thumb img { 
				width: 100%; height: 100%; 
				object-fit: cover; 
				transition: transform 0.8s ease;
			}

			.gk-step-card:hover .gk-step-thumb img {
				transform: scale(1.1);
			}

			.gk-step-info h3 {
				font-family: 'Playfair Display', serif;
				font-size: 20px;
				font-weight: 700;
				margin: 12px 0 10px 0;
				color: var(--primary-maroon);
			}

			.gk-step-number {
				font-size: 11px;
				font-family: 'Outfit', sans-serif;
				color: var(--sacred-gold);
				text-transform: uppercase;
				letter-spacing: 2px;
				font-weight: 700;
				opacity: 0.8;
			}

			.gk-step-info p {
				font-family: 'Outfit', sans-serif;
				font-size: 14px;
				line-height: 1.6;
				margin: 0;
				color: var(--text-grey);
			}

			@media (max-width: 991px) {
				.gk-how-it-works-wrapper { padding: 28px 16px; margin: 24px auto; border-radius: 24px; }
				.gk-steps-stack { grid-template-columns: 1fr; gap: 16px; }
				.gk-step-card { flex-direction: row; text-align: left; padding: 22px 20px; }
				.gk-step-thumb-container { margin: 0 20px 0 0; width: 80px; height: 80px; flex-shrink: 0; }
				.gk-step-card::before { width: 5px; height: 100%; top: 0; left: 0; }
				.gk-section-header { margin-bottom: 30px; }
				.gk-section-header h2 { font-size: 24px; }
				.gk-step-info h3 { font-size: 17px; margin: 8px 0 6px; }
				.gk-step-info p { font-size: 13px; }
			}
			@media (max-width: 767px) {
				.gk-how-it-works-wrapper { padding: 10px 16px; margin: 0 auto 10px; background: transparent; box-shadow: none; border-radius: 0; }
				.gk-section-header { text-align: left; margin-bottom: 16px; }
				.gk-section-header h2 { font-size: 18px; font-family: 'Outfit', sans-serif; color: #2A1B1B; }
				.gk-section-header h2::after { display: none; }
				.gk-section-header p { display: none; } /* Clean header */
				
				.gk-steps-stack { gap: 16px; counter-reset: gk-step-counter; }
				
				.gk-step-card { 
					flex-direction: row; 
					align-items: flex-start;
					text-align: left; 
					padding: 0 0 16px 0; 
					background: transparent; 
					border: none; 
					box-shadow: none; 
					border-radius: 0;
					border-bottom: 1px solid rgba(0,0,0,0.04); 
				}
				.gk-step-card:last-child { border-bottom: none; padding-bottom: 0; }
				.gk-step-card::before { display: none; }
				.gk-step-card:hover { transform: none; box-shadow: none; background: transparent; }
				
				.gk-step-thumb-container { margin: 0 14px 0 0; width: 60px; height: 60px; flex-shrink: 0; }
				.gk-step-thumb { border-radius: 10px; box-shadow: none; }
				.gk-thumb-glow { display: none; }
				
				.gk-step-info { flex: 1; }
				.gk-step-number { display: none; } /* Hide 'Phase 01' */
				
				.gk-step-info h3::before {
					counter-increment: gk-step-counter;
					content: counter(gk-step-counter) ". ";
				}
				.gk-step-info h3 { 
					font-size: 14.5px; 
					margin: 0 0 4px 0; 
					font-family: 'Outfit', sans-serif;
					font-weight: 600;
					color: #2A1B1B;
				}
				.gk-step-info p { 
					font-size: 12.5px; 
					line-height: 1.4; 
					color: #5A4A4A; 
				}
			}
		</style>

		<section class="gk-how-it-works-wrapper">
			<header class="gk-section-header">
				<h2><?php echo esc_html( $settings['title'] ); ?></h2>
				<p><?php echo esc_html( $settings['subtitle'] ); ?></p>
			</header>
			
			<div class="gk-steps-stack">
				<?php 
				$delay = 0.2;
				foreach ( $settings['steps_list'] as $index => $item ) : 
				?>
				<div class="gk-step-card" style="animation-delay: <?php echo $delay; ?>s;">
					<div class="gk-step-thumb-container">
						<div class="gk-thumb-glow"></div>
						<div class="gk-step-thumb">
							<?php if ( ! empty( $item['step_image']['url'] ) ) : ?>
								<img src="<?php echo esc_url( $item['step_image']['url'] ); ?>" alt="<?php echo esc_attr( $item['step_title'] ); ?>">
							<?php endif; ?>
						</div>
					</div>
					<div class="gk-step-info">
						<span class="gk-step-number"><?php echo esc_html( $item['step_label'] ); ?></span>
						<h3><?php echo esc_html( $item['step_title'] ); ?></h3>
						<p><?php echo esc_html( $item['step_description'] ); ?></p>
					</div>
				</div>
				<?php 
				$delay += 0.2;
				endforeach; 
				?>
			</div>
		</section>
		<?php
	}
}
