<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class GkHome_How_It_Works_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'gkhome-how-it-works';
	}

	public function get_title() {
		return esc_html__( 'GKHome How It Works', 'gk-elementor' );
	}

	public function get_icon() {
		return 'eicon-time-line';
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
				'default' => esc_html__( 'How it works?', 'gk-elementor' ),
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
			'step_title',
			[
				'label' => esc_html__( 'Title', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Step', 'gk-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'step_desc',
			[
				'label' => esc_html__( 'Description', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Description of this step.', 'gk-elementor' ),
			]
		);

		$repeater->add_control(
			'step_icon',
			[
				'label' => esc_html__( 'Icon Image', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
			]
		);

		$this->add_control(
			'steps_list',
			[
				'label' => esc_html__( 'Steps List', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'step_title' => esc_html__( 'Offerings', 'gk-elementor' ),
						'step_desc' => esc_html__( 'Claim your blessing package and choose your Chadhava options', 'gk-elementor' ),
						'step_icon' => [ 'url' => 'https://grahkalyan.com/wp-content/uploads/2026/04/pooja-2.png' ]
					],
					[
						'step_title' => esc_html__( 'Details', 'gk-elementor' ),
						'step_desc' => esc_html__( 'Fill name and gotra and pay dakshina', 'gk-elementor' ),
						'step_icon' => [ 'url' => 'https://grahkalyan.com/wp-content/uploads/2026/04/online-survey.png' ]
					],
					[
						'step_title' => esc_html__( 'Vidhi', 'gk-elementor' ),
						'step_desc' => esc_html__( 'Pandit ji will offer the chadhawa on the said date', 'gk-elementor' ),
						'step_icon' => [ 'url' => 'https://grahkalyan.com/wp-content/uploads/2026/04/priest-1.png' ]
					],
					[
						'step_title' => esc_html__( 'Blessings', 'gk-elementor' ),
						'step_desc' => esc_html__( 'Receive Video on Whatsapp in 2-3 days', 'gk-elementor' ),
						'step_icon' => [ 'url' => 'https://grahkalyan.com/wp-content/uploads/2026/04/clapperboard-1.png' ]
					]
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
		@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap');

		.gk-hiw-custom-section-new {
			font-family: 'Outfit', sans-serif;
			padding: 70px 20px;
			background-color: #FFFFFF;
			max-width: 1200px;
			margin: 0 auto;
		}

		.gk-hiw-custom-section-new h2 {
			text-align: center;
			font-size: 2.5rem;
			font-weight: 700;
			color: #6B1313;
			margin-bottom: 60px;
			font-family: 'Playfair Display', serif;
		}

		.gk-hiw-timeline {
			display: flex;
			justify-content: space-between;
			align-items: flex-start;
		}

		.gk-hiw-step {
			flex: 1;
			position: relative;
			display: flex;
			flex-direction: column;
			align-items: center;
			text-align: center;
			padding: 0 15px;
		}

		.gk-hiw-step:not(:last-child)::after {
			content: '';
			position: absolute;
			height: 2px;
			background-color: #F97316;
			top: 39px;
			left: 50%;
			width: 100%;
			z-index: 1;
		}

		.gk-hiw-icon-container {
			width: 80px;
			height: 80px;
			border-radius: 50%;
			background-color: #FFF9F0;
			border: 3px solid #F97316;
			display: flex;
			justify-content: center;
			align-items: center;
			margin-bottom: 24px;
			position: relative;
			z-index: 2;
			box-shadow: 0 4px 15px rgba(249, 115, 22, 0.15);
		}

		.gk-hiw-icon-container img {
			height: 48px;
			width: auto;
			object-fit: contain;
		}

		.gk-hiw-content h3 {
			font-size: 1.15rem;
			font-weight: 600;
			color: #6B1313;
			margin: 0 0 10px 0;
		}

		.gk-hiw-content p {
			font-size: 1.05rem;
			font-weight: 500;
			color: #333333;
			line-height: 1.5;
			margin: 0;
		}

		@media (max-width: 900px) {
			.gk-hiw-custom-section-new {
				padding: 50px 16px;
			}
			
			.gk-hiw-custom-section-new h2 {
				font-size: 1.8rem;
				margin-bottom: 40px;
			}

			.gk-hiw-timeline {
				flex-direction: column;
				align-items: flex-start;
				max-width: 500px;
				margin: 0 auto;
				padding-left: 10px;
			}

			.gk-hiw-step {
				flex-direction: row;
				text-align: left;
				width: 100%;
				margin-bottom: 40px;
				padding: 0;
			}

			.gk-hiw-step:last-child {
				margin-bottom: 0;
			}

			.gk-hiw-step:not(:last-child)::after {
				width: 2px;
				height: calc(100% - 40px);
				top: 80px;
				left: 39px;
			}

			.gk-hiw-icon-container {
				margin-bottom: 0;
				margin-right: 24px;
				flex-shrink: 0;
			}
			
			.gk-hiw-content h3 {
				font-size: 1.1rem;
				margin-bottom: 6px;
			}
			
			.gk-hiw-content p {
				font-size: 1rem;
			}
		}
		</style>

		<div class="gk-hiw-custom-section-new">
			<h2><?php echo esc_html( $settings['title'] ); ?></h2>
			
			<div class="gk-hiw-timeline">
				<?php foreach ( $settings['steps_list'] as $item ) : ?>
				<div class="gk-hiw-step">
					<div class="gk-hiw-icon-container">
						<?php if(!empty($item['step_icon']['url'])): ?>
							<img src="<?php echo esc_url($item['step_icon']['url']); ?>" alt="<?php echo esc_attr($item['step_title']); ?>">
						<?php endif; ?>
					</div>
					<div class="gk-hiw-content">
						<h3><?php echo esc_html($item['step_title']); ?></h3>
						<p><?php echo esc_html($item['step_desc']); ?></p>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
