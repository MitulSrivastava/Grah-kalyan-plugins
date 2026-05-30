<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class GkHome_Hero_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'gkhome-hero';
	}

	public function get_title() {
		return esc_html__( 'GKHome Hero', 'gk-elementor' );
	}

	public function get_icon() {
		return 'eicon-heading';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Content', 'gk-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Divine Beginnings', 'gk-elementor' ),
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label' => esc_html__( 'Subtitle', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Invoke peace, prosperity, and auspicious energy into your new home with traditional Vedic rituals.', 'gk-elementor' ),
			]
		);

		$this->add_control(
			'button_text',
			[
				'label' => esc_html__( 'Button Text', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'BOOK POOJA', 'gk-elementor' ),
			]
		);

		$this->add_control(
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

		$this->end_controls_section();

		$this->start_controls_section(
			'slider_section',
			[
				'label' => esc_html__( 'Slider Cards', 'gk-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'card_title',
			[
				'label' => esc_html__( 'Card Title', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Ganesh Pooja', 'gk-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'card_subtitle',
			[
				'label' => esc_html__( 'Card Subtitle', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Prosperity', 'gk-elementor' ),
			]
		);

		$repeater->add_control(
			'card_image',
			[
				'label' => esc_html__( 'Card Image', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
			]
		);

		$this->add_control(
			'cards_list',
			[
				'label' => esc_html__( 'Cards List', 'gk-elementor' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'card_title' => 'Ganesh Pooja',
						'card_subtitle' => 'Prosperity',
					],
					[
						'card_title' => 'Hanuman Chalisa',
						'card_subtitle' => 'Protection',
					],
					[
						'card_title' => 'Shiva Aarti',
						'card_subtitle' => 'Devotion',
					],
				],
				'title_field' => '{{{ card_title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		if ( empty( $settings['cards_list'] ) ) { return; }
		$id = 'gkhome-hero-' . $this->get_id();
		
		$plugin_url = plugin_dir_url( __FILE__ ) . '../';
		$default_images = [
			$plugin_url . 'assets/images/temple_puja_step1.png',
			$plugin_url . 'assets/images/dakshina_thali_step2.png',
			$plugin_url . 'assets/images/priest_puja_step3.png',
		];
		?>
		<style>
			@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap');

			#<?php echo $id; ?>.gkhome-hero-section {
				width: 100% !important;
				height: 100vh !important;
				min-height: 800px !important;
				overflow: hidden !important;
				position: relative !important;
				display: flex !important;
				align-items: center !important;
				background-color: #FFF9F0 !important;
				font-family: 'Outfit', sans-serif !important;
				margin: 0 !important;
				padding: 0 !important;
			}
			
			#<?php echo $id; ?> .gkhome-hero-bg {
				position: absolute !important;
				top: 0 !important; left: 0 !important; width: 100% !important; height: 100% !important;
				background-image: url('https://lightgoldenrodyellow-tarsier-768722.hostingersite.com/wp-content/uploads/2026/01/hero_bg.webp') !important;
				background-size: cover !important;
				background-position: center !important;
				opacity: 0.15 !important;
				z-index: 1 !important;
			}

			#<?php echo $id; ?> .gkhome-hero-container {
				max-width: 1200px !important;
				margin: 0 auto !important;
				width: 100% !important;
				padding: 0 40px !important;
				display: flex !important;
				justify-content: space-between !important;
				align-items: center !important;
				position: relative !important;
				z-index: 10 !important;
			}

			#<?php echo $id; ?> .gkhome-hero-text {
				width: 45% !important;
				animation: fadeInUp 1s ease-out !important;
				text-align: left !important;
				padding-right: 20px !important;
			}

			#<?php echo $id; ?> .gkhome-hero-text h1 {
				font-family: 'Playfair Display', serif !important;
				font-size: 5.2rem !important;
				color: #6B1313 !important;
				line-height: 1.05 !important;
				margin: 0 0 30px 0 !important;
				font-weight: 700 !important;
				letter-spacing: -1.5px !important;
			}

			#<?php echo $id; ?> .gkhome-hero-text p {
				font-size: 1.2rem !important;
				color: #4A4A4A !important;
				line-height: 1.6 !important;
				margin: 0 0 45px 0 !important;
				max-width: 480px !important;
			}

			#<?php echo $id; ?> .gkhome-hero-btn {
				background-color: #F97316 !important;
				color: #FFFFFF !important;
				padding: 18px 40px !important;
				border-radius: 50px !important;
				text-decoration: none !important;
				font-weight: 600 !important;
				font-size: 1rem !important;
				text-transform: uppercase !important;
				letter-spacing: 1.5px !important;
				transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1) !important;
				display: inline-block !important;
				box-shadow: 0 10px 25px rgba(249, 115, 22, 0.3) !important;
				border: none !important;
			}

			#<?php echo $id; ?> .gkhome-hero-btn:hover {
				background-color: #6B1313 !important;
				transform: translateY(-5px) !important;
				box-shadow: 0 15px 35px rgba(107, 19, 19, 0.4) !important;
			}

			#<?php echo $id; ?> .gkhome-hero-slider {
				width: 55% !important;
				position: absolute !important;
				right: -20px !important;
				top: 50% !important;
				transform: translateY(-50%) !important;
				z-index: 40 !important;
				overflow: visible !important;
			}
			#<?php echo $id; ?> .gkhome-hero-cards-track {
				display: flex !important;
				gap: 25px !important;
			}

			#<?php echo $id; ?> .gkhome-hero-card {
				width: 330px !important;
				height: 500px !important;
				border-radius: 24px !important;
				background: #FFFFFF !important;
				flex-shrink: 0 !important;
				box-shadow: 0 15px 40px rgba(0,0,0,0.15) !important;
				display: flex !important;
				flex-direction: column !important;
				overflow: hidden !important;
				cursor: pointer !important;
				transition: transform 0.5s ease !important;
				margin: 0 !important;
				padding: 0 !important;
				border: none !important;
			}

			#<?php echo $id; ?> .gkhome-hero-card:hover {
				transform: translateY(-10px) !important;
				box-shadow: 0 25px 50px rgba(107, 19, 19, 0.2) !important;
			}

			#<?php echo $id; ?> .gkhome-hero-card img {
				display: none; /* We will use background image on a wrapper instead */
			}
			
			#<?php echo $id; ?> .gkhome-hero-card-img-wrapper {
				height: 82% !important;
				width: 100% !important;
				background-size: cover !important;
				background-position: center !important;
			}

			#<?php echo $id; ?> .gkhome-hero-card-info {
				height: 18% !important;
				display: flex !important;
				flex-direction: row !important;
				align-items: center !important;
				justify-content: center !important;
				gap: 12px !important;
				background: #FFFFFF !important;
				padding: 0 !important;
				position: relative !important;
			}

			#<?php echo $id; ?> .gkhome-hero-card-info h4 {
				color: #6B1313 !important;
				font-family: 'Outfit', sans-serif !important;
				font-weight: 600 !important;
				font-size: 1.05rem !important;
				letter-spacing: 1px !important;
				text-transform: uppercase !important;
				margin: 0 !important;
			}

			#<?php echo $id; ?> .gkhome-hero-card-info p {
				display: none !important; /* Original mockup didn't have subtext here, just title and icon */
			}

			@media (max-width: 1200px) {
				#<?php echo $id; ?> .gkhome-hero-text h1 { font-size: 4rem !important; }
				#<?php echo $id; ?> .gkhome-hero-card { width: 260px !important; height: 400px !important; }
			}

			#<?php echo $id; ?> .gkhome-custom-footer {
				position: absolute;
				bottom: 40px;
				width: 100%;
				padding: 0 40px;
				display: flex;
				justify-content: flex-end;
				align-items: center;
				z-index: 50;
				max-width: 1200px;
				left: 50%;
				transform: translateX(-50%);
			}
			#<?php echo $id; ?> .gkhome-controls {
				display: flex;
				align-items: center;
				gap: 35px;
			}
			#<?php echo $id; ?> .gkhome-pagination {
				color: #FFFFFF;
				font-size: 1.1rem;
				letter-spacing: 2px;
				font-family: 'Outfit', sans-serif;
			}
			#<?php echo $id; ?> .gkhome-arrows { display: flex; gap: 15px; }
			#<?php echo $id; ?> .gkhome-arrows button {
				width: 50px;
				height: 50px;
				border-radius: 50%;
				background: transparent;
				border: 1px solid rgba(255,255,255,0.5);
				color: #FFFFFF;
				cursor: pointer;
				transition: 0.3s;
				display: flex;
				align-items: center;
				justify-content: center;
			}
			#<?php echo $id; ?> .gkhome-arrows button:hover {
				background: #FFFFFF;
				color: #F97316;
			}
			#<?php echo $id; ?> .slide-out { opacity: 0; transform: translateY(20px); }
			#<?php echo $id; ?> .slide-in { opacity: 1; transform: translateY(0); transition: all 0.6s ease; }
			
			@media (max-width: 992px) {
				#<?php echo $id; ?>.gkhome-hero-section { height: auto !important; padding: 100px 0 !important; }
				#<?php echo $id; ?> .gkhome-hero-container { flex-direction: column !important; text-align: center !important; }
				#<?php echo $id; ?> .gkhome-hero-text { width: 100% !important; margin-bottom: 80px !important; text-align: center !important; padding-right: 0 !important; }
				#<?php echo $id; ?> .gkhome-hero-text p { margin-left: auto !important; margin-right: auto !important; }
				#<?php echo $id; ?> .gkhome-hero-slider { width: 100% !important; justify-content: center !important; padding-bottom: 60px !important; margin-left: 0 !important;}
				#<?php echo $id; ?> .gkhome-custom-footer { bottom: 10px; justify-content: center; left: 0; transform: none; padding: 0; position: relative;}
			}
		</style>

		<section class="gkhome-hero-section" id="<?php echo esc_attr($id); ?>">
			<div class="gkhome-hero-bg" id="gk-bg-layer-<?php echo esc_attr($id); ?>"></div>
			<div class="gkhome-hero-container">
				<div class="gkhome-hero-text" id="gk-text-content-<?php echo esc_attr($id); ?>">
					<h1 id="gk-title-<?php echo esc_attr($id); ?>"><?php echo wp_kses_post($settings['title']); ?></h1>
					<p id="gk-subtitle-<?php echo esc_attr($id); ?>"><?php echo esc_html($settings['subtitle']); ?></p>
					<?php if(!empty($settings['button_link']['url'])): ?>
						<a href="<?php echo esc_url($settings['button_link']['url']); ?>" class="gkhome-hero-btn" id="gk-btn-<?php echo esc_attr($id); ?>"><?php echo esc_html($settings['button_text']); ?></a>
					<?php endif; ?>
				</div>

				<div class="gkhome-hero-slider">
					<div class="gkhome-hero-cards-track" id="gk-cards-track-<?php echo esc_attr($id); ?>">
						<?php 
						$slidesData = [];
						foreach ( $settings['cards_list'] as $index => $item ) : 
							$img_url = !empty($item['card_image']['url']) ? $item['card_image']['url'] : $default_images[$index % 3];
							
							// Building data array for JS
							$slidesData[] = [
								'title' => wp_kses_post($item['card_title']),
								'sub' => esc_html($item['card_subtitle']),
								'label' => esc_html($item['card_title']),
								'bgImg' => esc_url($img_url)
							];
						?>
						<div class="gkhome-hero-card" data-idx="<?php echo esc_attr($index); ?>">
							<div class="gkhome-hero-card-img-wrapper" style="background-image: url('<?php echo esc_url( $img_url ); ?>');"></div>
							<div class="gkhome-hero-card-info">
								<h4><?php echo esc_html($item['card_title']); ?></h4>
							</div>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
			
			<div class="gkhome-custom-footer">
				<div class="gkhome-controls">
					<div class="gkhome-pagination" id="gk-pagination-<?php echo esc_attr($id); ?>">01 / <?php echo sprintf('%02d', count($slidesData)); ?></div>
					<div class="gkhome-arrows">
						<button id="gk-prev-<?php echo esc_attr($id); ?>"><i class="fas fa-arrow-left"></i></button>
						<button id="gk-next-<?php echo esc_attr($id); ?>"><i class="fas fa-arrow-right"></i></button>
					</div>
				</div>
			</div>
		</section>

		<script>
		(function() {
			const id = '<?php echo esc_js($id); ?>';
			const slidesData = <?php echo wp_json_encode($slidesData); ?>;
			if(slidesData.length === 0) return;

			let current = 0;
			let isAnim = false;
			let autoPlayInterval;
			const autoPlayDelay = 5000;
			
			const bgLayer = document.getElementById('gk-bg-layer-' + id);
			const textContent = document.getElementById('gk-text-content-' + id);
			const titleEl = document.getElementById('gk-title-' + id);
			const subEl = document.getElementById('gk-subtitle-' + id);
			const track = document.getElementById('gk-cards-track-' + id);
			const pagination = document.getElementById('gk-pagination-' + id);
			const nextBtn = document.getElementById('gk-next-' + id);
			const prevBtn = document.getElementById('gk-prev-' + id);
			const heroSection = document.getElementById(id);

			function init() {
				bgLayer.style.backgroundImage = `url('${slidesData[0].bgImg}')`;
				updateFooter();
				textContent.classList.add('slide-in');
				startAutoPlay();
			}

			function updateFooter() {
				pagination.innerText = `0${current + 1} / 0${slidesData.length}`;
			}

			function slideNext() {
				if (isAnim) return;
				isAnim = true;

				const cards = track.querySelectorAll('.gkhome-hero-card');
				if(cards.length < 2) { isAnim = false; return; }

				const firstCard = cards[0];
				const nextIdx = parseInt(cards[1].dataset.idx);
				const activeData = slidesData[nextIdx];

				const cardWidth = firstCard.getBoundingClientRect().width;
				const gap = 25;

				track.style.transition = 'transform 0.8s cubic-bezier(0.23, 1, 0.32, 1)';
				track.style.transform = `translateX(-${cardWidth + gap}px)`;

				textContent.classList.remove('slide-in');
				textContent.classList.add('slide-out');

				setTimeout(() => {
					current = nextIdx;
					bgLayer.style.backgroundImage = `url('${activeData.bgImg}')`;
					titleEl.innerHTML = activeData.title;
					subEl.innerText = activeData.sub;
					updateFooter();

					track.style.transition = 'none';
					track.style.transform = 'translateX(0)';
					track.appendChild(firstCard);

					textContent.classList.remove('slide-out');
					textContent.classList.add('slide-in');

					setTimeout(() => { isAnim = false; }, 100);
				}, 800);
			}

			function slidePrev() {
				if (isAnim) return;
				isAnim = true;

				const cards = track.querySelectorAll('.gkhome-hero-card');
				if(cards.length < 2) { isAnim = false; return; }

				const lastCard = cards[cards.length - 1];
				track.style.transition = 'none';
				track.insertBefore(lastCard, cards[0]);

				const cardWidth = lastCard.getBoundingClientRect().width;
				const gap = 25;
				track.style.transform = `translateX(-${cardWidth + gap}px)`;

				const nextIdx = parseInt(lastCard.dataset.idx);
				const activeData = slidesData[nextIdx];

				textContent.classList.remove('slide-in');
				textContent.classList.add('slide-out');

				void track.offsetWidth; // trigger reflow

				track.style.transition = 'transform 0.8s cubic-bezier(0.23, 1, 0.32, 1)';
				track.style.transform = 'translateX(0)';

				setTimeout(() => {
					current = nextIdx;
					bgLayer.style.backgroundImage = `url('${activeData.bgImg}')`;
					titleEl.innerHTML = activeData.title;
					subEl.innerText = activeData.sub;
					updateFooter();

					textContent.classList.remove('slide-out');
					textContent.classList.add('slide-in');

					setTimeout(() => { isAnim = false; }, 100);
				}, 800);
			}

			function startAutoPlay() {
				if (autoPlayInterval) return;
				autoPlayInterval = setInterval(slideNext, autoPlayDelay);
			}

			function stopAutoPlay() {
				clearInterval(autoPlayInterval);
				autoPlayInterval = null;
			}

			function resetAutoPlay() {
				stopAutoPlay();
				startAutoPlay();
			}

			if(nextBtn) nextBtn.onclick = () => { slideNext(); resetAutoPlay(); };
			if(prevBtn) prevBtn.onclick = () => { slidePrev(); resetAutoPlay(); };

			if(heroSection) {
				heroSection.onmouseenter = stopAutoPlay;
				heroSection.onmouseleave = startAutoPlay;
			}

			init();
		})();
		</script>
		<?php
	}
}
