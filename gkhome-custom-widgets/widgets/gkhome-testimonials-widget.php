<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class GkHome_Testimonials_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'gkhome-testimonials';
	}

	public function get_title() {
		return esc_html__( 'GKHome Testimonials', 'gk-elementor' );
	}

	public function get_icon() {
		return 'eicon-testimonial-carousel';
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
				'default' => esc_html__( 'What Devotees Say', 'gk-elementor' ),
			]
		);

		$this->add_control(
			'show_divider',
			[
				'label' => esc_html__( 'Show Divider', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'gk-elementor' ),
				'label_off' => esc_html__( 'Hide', 'gk-elementor' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'testimonials_section',
			[
				'label' => esc_html__( 'Testimonials', 'gk-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'author_name',
			[
				'label' => esc_html__( 'Author Name', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Rohit Sharma', 'gk-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'feedback',
			[
				'label' => esc_html__( 'Feedback', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( '“The pooja was performed perfectly and we received prasad within 3 days. Our family felt truly blessed.”', 'gk-elementor' ),
			]
		);

		$repeater->add_control(
			'avatar',
			[
				'label' => esc_html__( 'Avatar Image', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => 'https://randomuser.me/api/portraits/men/32.jpg',
				],
			]
		);

		$repeater->add_control(
			'rating',
			[
				'label' => esc_html__( 'Rating (1-5)', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 5,
				'step' => 1,
				'default' => 5,
			]
		);

		$this->add_control(
			'testimonials_list',
			[
				'label' => esc_html__( 'Testimonial List', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'author_name' => 'Rohit Sharma',
						'feedback' => '“The pooja was performed perfectly and we received prasad within 3 days. Our family felt truly blessed.”',
						'avatar' => ['url' => 'https://randomuser.me/api/portraits/men/32.jpg'],
						'rating' => 5,
					],
					[
						'author_name' => 'Anita Verma',
						'feedback' => '“Very easy booking process and live streaming was clear. Highly recommended for online rituals.”',
						'avatar' => ['url' => 'https://randomuser.me/api/portraits/women/44.jpg'],
						'rating' => 5,
					],
					[
						'author_name' => 'Vikram Gupta',
						'feedback' => '“Authentic pandits and proper muhurat selection. It felt like we were present at the temple.”',
						'avatar' => ['url' => 'https://randomuser.me/api/portraits/men/62.jpg'],
						'rating' => 5,
					],
				],
				'title_field' => '{{{ author_name }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		if ( empty( $settings['testimonials_list'] ) ) { return; }
		$id = 'gkhome-testi-' . $this->get_id();
		?>
		<style>
			@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap');

			.gkhome-testi-section { 
				width: 100vw !important;
				position: relative !important;
				left: 50% !important;
				right: 50% !important;
				margin-left: -50vw !important;
				margin-right: -50vw !important;
				padding: 90px 20px; 
				background-color: #FFFFFF; 
				font-family: 'Outfit', sans-serif; 
				text-align: center; 
				box-sizing: border-box;
				z-index: 3;
			}
			.gkhome-testi-container {
				max-width: 1200px;
				margin: 0 auto;
			}
			.gkhome-testi-title { font-size: 3.2rem; font-family: 'Playfair Display', serif; font-weight: 700; color: #6B1313; margin-bottom: 20px; letter-spacing: -0.5px; }
			.gkhome-testi-divider { width: 80px; height: 4px; background-color: #F97316; margin: 0 auto 50px; border-radius: 2px; }
			
			.gkhome-testi-slider-wrapper { position: relative; max-width: 1000px; margin: 0 auto; padding: 0 80px; box-sizing: border-box; }
			.gkhome-testi-viewport { overflow: hidden; width: 100%; border-radius: 24px; box-shadow: 0 15px 50px rgba(107, 19, 19, 0.05); border: 1px solid rgba(107, 19, 19, 0.05); }
			.gkhome-testi-track { display: flex; transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1); gap: 0; }
			
			.gkhome-testi-card { min-width: 100%; background: #FFF9F0; padding: 50px 60px; border-top: 5px solid #F4A623; box-sizing: border-box; text-align: left; display: flex; flex-direction: column; }
			.gkhome-testi-quote-icon { font-size: 3rem; color: rgba(249, 115, 22, 0.15); margin-bottom: 25px; }
			.gkhome-testi-text { font-size: 1.25rem; color: #4A4A4A; line-height: 1.6; font-style: italic; margin-bottom: 30px; flex-grow: 1; min-height: 100px; }
			.gkhome-testi-author-wrapper { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(107, 19, 19, 0.1); padding-top: 25px; }
			.gkhome-testi-author-info { display: flex; align-items: center; gap: 15px; }
			.gkhome-testi-avatar { width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 2px solid #F97316; }
			.gkhome-testi-author { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: #6B1313; margin: 0; }
			.gkhome-testi-stars { color: #f59e0b; font-size: 1.1rem; letter-spacing: 2px; }
			
			.gkhome-testi-dots {
				display: flex;
				justify-content: center;
				gap: 12px;
				margin-top: 35px;
			}
			.gkhome-testi-dot {
				width: 10px;
				height: 10px;
				border-radius: 50%;
				background: rgba(249, 115, 22, 0.3);
				cursor: pointer;
				transition: all 0.3s ease;
			}
			.gkhome-testi-dot:hover {
				background: rgba(249, 115, 22, 0.7);
			}
			.gkhome-testi-dot.active {
				background: #F97316;
				transform: scale(1.3);
			}
			
			/* ── Mobile: move arrows BELOW the card ── */
			@media (max-width: 768px) {
				/* Rounded top — slides over poojas section */
				.gkhome-testi-section {
					padding: 44px 16px 48px;
					border-radius: 28px 28px 0 0;
					margin-top: -24px;
				}
				.gkhome-testi-title { font-size: 2rem; margin-bottom: 16px; }

				/* Wrapper becomes column flex */
				.gkhome-testi-slider-wrapper {
					padding: 0;
					display: flex;
					flex-direction: column;
					align-items: center;
					gap: 20px;
				}

				/* Viewport takes full width */
				.gkhome-testi-viewport { border-radius: 16px; }

				/* Card: comfortable padding, full width */
				.gkhome-testi-card {
					padding: 28px 22px 24px;
					border-top-width: 4px;
				}
				.gkhome-testi-text {
					font-size: 1rem;
					min-height: auto;
					margin-bottom: 20px;
					line-height: 1.55;
				}
				.gkhome-testi-author-wrapper {
					flex-direction: row;
					flex-wrap: wrap;
					gap: 10px;
					align-items: center;
					justify-content: space-between;
					padding-top: 16px;
				}
				.gkhome-testi-quote-icon { font-size: 2rem; margin-bottom: 16px; }

				/* Reduced gap for smaller size, dots placed comfortably below */
				.gkhome-testi-dots { margin-top: 25px; }

			@media (max-width: 480px) {
				.gkhome-testi-card { padding: 22px 18px; }
				.gkhome-testi-text { font-size: 0.93rem; }
				.gkhome-testi-title { font-size: 1.75rem; }
				.gkhome-testi-avatar { width: 42px; height: 42px; }
				.gkhome-testi-author { font-size: 1.05rem; }
			}
		</style>

		<section class="gkhome-testi-section" id="<?php echo esc_attr($id); ?>">
			<div class="gkhome-testi-container">
				<h2 class="gkhome-testi-title"><?php echo esc_html( $settings['title'] ); ?></h2>
				<?php if ( 'yes' === $settings['show_divider'] ) : ?>
					<div class="gkhome-testi-divider"></div>
				<?php endif; ?>

				<div class="gkhome-testi-slider-wrapper">

					<div class="gkhome-testi-viewport">
						<div class="gkhome-testi-track">
							<?php foreach ( $settings['testimonials_list'] as $item ) : ?>
							<div class="gkhome-testi-card">
								<i class="fas fa-quote-left gkhome-testi-quote-icon"></i>
								<p class="gkhome-testi-text"><?php echo esc_html( $item['feedback'] ); ?></p>
								<div class="gkhome-testi-author-wrapper">
									<div class="gkhome-testi-author-info">
										<?php if ( ! empty( $item['avatar']['url'] ) ) : ?>
											<img src="<?php echo esc_url( $item['avatar']['url'] ); ?>" alt="<?php echo esc_attr( $item['author_name'] ); ?>" class="gkhome-testi-avatar">
										<?php endif; ?>
										<h4 class="gkhome-testi-author"><?php echo esc_html( $item['author_name'] ); ?></h4>
									</div>
									<div class="gkhome-testi-stars">
										<?php for($i=0; $i<$item['rating']; $i++) echo '★'; ?>
									</div>
								</div>
							</div>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="gkhome-testi-dots">
						<?php for ( $i = 0; $i < count( $settings['testimonials_list'] ); $i++ ) : ?>
							<div class="gkhome-testi-dot <?php echo $i === 0 ? 'active' : ''; ?>" data-index="<?php echo $i; ?>"></div>
						<?php endfor; ?>
					</div>

				</div>
			</div>
		</section>

		<script>
		(function() {
			const container = document.getElementById('<?php echo $id; ?>');
			if(!container) return;
			const track = container.querySelector('.gkhome-testi-track');
			const dots = container.querySelectorAll('.gkhome-testi-dot');
			let current = 0;
			const total = <?php echo count($settings['testimonials_list']); ?>;

			let autoPlayInterval;

			function goToSlide(index) {
				current = index;
				track.style.transform = `translateX(-${current * 100}%)`;
				dots.forEach((dot, i) => {
					if (i === current) {
						dot.classList.add('active');
					} else {
						dot.classList.remove('active');
					}
				});
			}

			function nextSlide() {
				let next = (current + 1) % total;
				goToSlide(next);
			}

			function startAutoPlay() {
				autoPlayInterval = setInterval(nextSlide, 5000);
			}

			function stopAutoPlay() {
				clearInterval(autoPlayInterval);
			}

			dots.forEach((dot, index) => {
				dot.addEventListener('click', () => {
					goToSlide(index);
					stopAutoPlay();
					startAutoPlay();
				});
			});

			container.addEventListener('mouseenter', stopAutoPlay);
			container.addEventListener('mouseleave', startAutoPlay);
			container.addEventListener('touchstart', stopAutoPlay, {passive: true});
			container.addEventListener('touchend', startAutoPlay, {passive: true});

			startAutoPlay();
		})();
		</script>
		<?php
	}
}
