<?php
/**
 * Advanced Slider Theme functions and definitions
 */

if (!function_exists('advanced_slider_setup')):
    function advanced_slider_setup()
    {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
    }
endif;
add_action('after_setup_theme', 'advanced_slider_setup');

/**
 * Enqueue scripts and styles.
 */
function advanced_slider_scripts()
{
    wp_enqueue_style('advanced-slider-style', get_stylesheet_uri());
    wp_enqueue_style('advanced-slider-google-fonts', 'https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap', array(), null);

    wp_enqueue_script('advanced-slider-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);

    // Prepare data for JS
    $destinations = array();
    $dest_names = array('petra', 'cappadocia', 'santorini', 'bali');

    foreach ($dest_names as $name) {
        $bg = get_theme_mod("slider_bg_{$name}", get_template_directory_uri() . "/assets/images/{$name}-bg.png");
        $card = get_theme_mod("slider_card_{$name}", get_template_directory_uri() . "/assets/images/{$name}-card.png");
        $heading = get_theme_mod("slider_heading_{$name}", "");
        $sub = get_theme_mod("slider_sub_{$name}", "");

        $dest_data = array(
            'bg' => esc_url($bg),
            'card' => esc_url($card),
            'heading' => wp_kses_post($heading),
            'sub' => esc_html($sub)
        );
        $destinations[$name] = $dest_data;
    }

    $slider_data = array(
        'assets_url' => get_template_directory_uri() . '/assets/',
        'page_urls' => array(
            'indonesia' => get_permalink(get_page_by_path('indonesia')),
            'jordan' => get_permalink(get_page_by_path('jordan')),
            'turkey' => get_permalink(get_page_by_path('turkey')),
            'greece' => get_permalink(get_page_by_path('greece')),
        ),
        'destinations_custom' => $destinations
    );

    wp_localize_script('advanced-slider-main', 'sliderData', $slider_data);
}
add_action('wp_enqueue_scripts', 'advanced_slider_scripts');

/**
 * Customizer settings.
 */
function advanced_slider_customize_register($wp_customize)
{
    $dest_names = array('petra', 'cappadocia', 'santorini', 'bali');

    $wp_customize->add_panel('advanced_slider_panel', array(
        'title' => __('Slider Content', 'advanced-slider'),
        'priority' => 30,
    ));

    $defaults = array(
        'petra' => array('h' => 'Ancient<br>Wonders', 's' => 'Discover the mesmerizing rock-cut architecture of Petra, a testament to ancient Nabataean ingenuity.'),
        'cappadocia' => array('h' => 'Fairy<br>Chimneys', 's' => 'Soar above the surreal landscape of Cappadocia, where ancient cave dwellings meet the sky.'),
        'santorini' => array('h' => 'Azure<br>Dreams', 's' => 'Lose yourself in the whitewashed beauty of Santorini, overlooking the shimmering Aegean Sea.'),
        'bali' => array('h' => 'Island<br>Paradise', 's' => 'Experience the lush jungles and spiritual serenity of Bali, the Island of the Gods.')
    );

    foreach ($dest_names as $name) {
        $wp_customize->add_section("slider_section_{$name}", array(
            'title' => ucfirst($name),
            'panel' => 'advanced_slider_panel',
        ));

        // Heading
        $wp_customize->add_setting("slider_heading_{$name}", array('default' => $defaults[$name]['h']));
        $wp_customize->add_control("slider_heading_{$name}", array(
            'label' => "Slider {$name} Heading",
            'section' => "slider_section_{$name}",
            'type' => 'text',
        ));

        // Subheading
        $wp_customize->add_setting("slider_sub_{$name}", array('default' => $defaults[$name]['s']));
        $wp_customize->add_control("slider_sub_{$name}", array(
            'label' => "Slider {$name} Subheading",
            'section' => "slider_section_{$name}",
            'type' => 'textarea',
        ));

        // Background Image
        $wp_customize->add_setting("slider_bg_{$name}", array('default' => ''));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "slider_bg_{$name}", array(
            'label' => "Slider {$name} Background",
            'section' => "slider_section_{$name}",
            'settings' => "slider_bg_{$name}",
        )));

        // Card Image
        $wp_customize->add_setting("slider_card_{$name}", array('default' => ''));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "slider_card_{$name}", array(
            'label' => "Slider {$name} Card",
            'section' => "slider_section_{$name}",
            'settings' => "slider_card_{$name}",
        )));
    }
}
add_action('customize_register', 'advanced_slider_customize_register');

/**
 * Auto-create pages on theme activation.
 */
function advanced_slider_create_pages()
{
    $pages = array(
        'indonesia' => array(
            'title' => 'Indonesia',
            'content' => 'Bali is a province of Indonesia and the westernmost of the Lesser Sunda Islands. Known as the \'Island of the Gods,\' Bali is famous for its highly developed arts, including traditional and modern dance, sculpture, painting, leather, metalworking, and music.<br><br>The island\'s landscape is a diverse mix of lush tropical rainforests, terraced rice paddies, and volcanic mountains. Spiritual landmarks like the cliffside Uluwatu Temple and the iconic Tanah Lot illustrate the deep-rooted Hindu culture that defines Balinese life.<br><br>Whether you\'re seeking the surf of the south, the creative pulse of Ubud, or the tranquil beaches of the north, Bali offers a sensory journey. Its warm hospitality and vibrant ceremonies make it a destination that touches the soul of every traveler.',
            'image' => 'bali-bg.png'
        ),
        'jordan' => array(
            'title' => 'Jordan',
            'content' => 'Petra, originally known to its inhabitants as Raqmu, is a historic and archaeological city in southern Jordan. It is adjacent to the mountain of Jabal Al-Madbah, in a basin surrounded by mountains forming the eastern flank of the Arabah valley that runs from the Dead Sea to the Gulf of Aqaba.<br><br>The area around Petra has been inhabited from as early as 7000 BC, and the Nabataeans might have settled in what would become the capital city of their kingdom as early as the 4th century BC. Archaeological work only discovered Nabataean presence dating back to the second century BC, by which time Petra had become their capital.<br><br>The Nabataeans were nomadic Arabs who invested in Petra\'s proximity to the incense trade routes by establishing it as a major regional trading hub. The city is famous for its rock-cut architecture and water conduit system. Petra is also called the \'Rose City\' because of the color of the stone from which it is carved.',
            'image' => 'petra-bg.png'
        ),
        'turkey' => array(
            'title' => 'Turkey',
            'content' => 'Cappadocia is a historical region in Central Anatolia, Turkey. It is best known for its unique \'fairy chimneys\'—tall, cone-shaped rock formations clustered in Monks Valley, Göreme and elsewhere. These surreal landscapes were formed by volcanic eruptions millions of years ago.<br><br>The region is also famous for its Bronze Age homes carved into valley walls by troglodytes (cave dwellers) and later used as refuges by early Christians. The rock-cut churches featuring Byzantine frescoes are a testament to the area\'s rich religious history.<br><br>Today, Cappadocia is a world-renowned destination for hot air ballooning. At sunrise, hundreds of colorful balloons drift over the valleys, providing breathtaking views of the rippling rock formations and subterranean cities like Kaymakli and Derinkuyu.',
            'image' => 'cappadocia-bg.png'
        ),
        'greece' => array(
            'title' => 'Greece',
            'content' => 'Santorini is one of the Cyclades islands in the Aegean Sea. It was devastated by a volcanic eruption in the 16th century BC, forever shaping its rugged landscape. The iconic whitewashed, cubiform houses of its two principal towns, Fira and Oia, cling to cliffs above an underwater caldera.<br><br>The island is famous for its spectacular sunsets, which draw travelers from all over the world to the village of Oia. Its unique volcanic beaches, including the Red Beach and the Black Pebble beach of Kamari, offer a stark and beautiful contrast to the deep blue sea.<br><br>Beyond its views, Santorini is a land of tradition and flavor. From the ancient ruins of Akrotiri—often called the \'Minoan Pompeii\'—to its world-class Assyrtiko wines, the island offers a deep cultural experience rooted in its resilient volcanic history.',
            'image' => 'santorini-bg.png'
        )
    );

    foreach ($pages as $slug => $data) {
        $page_check = get_page_by_path($slug);
        if (!isset($page_check->ID)) {
            $new_page_id = wp_insert_post(array(
                'post_type' => 'page',
                'post_title' => $data['title'],
                'post_content' => $data['content'],
                'post_status' => 'publish',
                'post_author' => 1,
                'post_name' => $slug
            ));
        }
    }
}
add_action('after_switch_theme', 'advanced_slider_create_pages');

/**
 * Shortcode for the "How It Works" section (Design.md Compliant)
 */
function gk_how_it_works_shortcode() {
    $assets_url = get_template_directory_uri() . '/assets/images/';
    
    ob_start();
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
            --glass-bg: rgba(255, 255, 255, 0.7);
            
            max-width: 1000px;
            margin: 60px auto;
            background: radial-gradient(circle at top left, var(--temple-cream), #ffffff);
            padding: 40px;
            border-radius: 40px;
            box-shadow: 0 40px 100px rgba(107, 19, 19, 0.05);
        }

        .gk-section-header { 
            text-align: center; 
            margin-bottom: 70px; 
            animation: gkFadeInUp 0.8s ease backwards;
        }

        .gk-section-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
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
            top: -20px;
            right: -30px;
            font-size: 24px;
            color: var(--sacred-gold);
            opacity: 0.5;
        }

        .gk-section-header p {
            font-family: 'Outfit', sans-serif;
            font-size: 18px;
            color: var(--text-grey);
            margin-top: 15px;
            font-weight: 300;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .gk-steps-stack { 
            display: flex; 
            flex-direction: column; 
            gap: 32px; 
        }

        .gk-step-card {
            display: flex;
            align-items: center;
            padding: 32px;
            background: #ffffff;
            border-radius: 32px;
            border: 1px solid rgba(244, 166, 35, 0.2);
            box-shadow: 0 20px 50px rgba(107, 19, 19, 0.08);
            transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            animation: gkFadeInUp 1s ease backwards;
            transform: translateY(-5px);
        }

        /* Sequential animation delays */
        .gk-step-card:nth-child(1) { animation-delay: 0.2s; }
        .gk-step-card:nth-child(2) { animation-delay: 0.4s; }
        .gk-step-card:nth-child(3) { animation-delay: 0.6s; }

        .gk-step-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 6px; height: 100%;
            background: linear-gradient(to bottom, var(--sacred-gold), var(--primary-maroon));
            transform: scaleY(1);
            transition: transform 0.4s cubic-bezier(0.2, 1, 0.3, 1);
            transform-origin: top;
        }

        .gk-step-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 40px 80px rgba(107, 19, 19, 0.12);
            border-color: var(--sacred-gold);
            background: #fffcf9;
        }

        .gk-step-thumb-container {
            flex-shrink: 0;
            width: 140px;
            height: 140px;
            position: relative;
            margin-right: 40px;
        }

        .gk-thumb-glow {
            position: absolute;
            top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 110%; height: 110%;
            background: var(--sacred-gold);
            filter: blur(40px);
            opacity: 0.12;
            transition: opacity 0.5s ease;
            border-radius: 50%;
        }

        .gk-step-card:hover .gk-thumb-glow {
            opacity: 0.25;
        }

        .gk-step-thumb {
            position: relative;
            z-index: 1;
            width: 100%; height: 100%;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .gk-step-thumb img { 
            width: 100%; height: 100%; 
            object-fit: cover; 
            transition: transform 0.8s cubic-bezier(0.2, 1, 0.3, 1);
            transform: scale(1.05);
        }

        .gk-step-card:hover .gk-step-thumb img {
            transform: scale(1.15) rotate(2deg);
        }

        .gk-step-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 12px 0;
            color: var(--primary-maroon);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .gk-step-number {
            font-size: 13px;
            font-family: 'Outfit', sans-serif;
            color: var(--sacred-gold);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
            opacity: 0.8;
            margin-bottom: 8px;
            display: block;
        }

        .gk-step-info p {
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
            line-height: 1.8;
            margin: 0;
            color: var(--text-grey);
            max-width: 600px;
        }

        @media (max-width: 768px) {
            .gk-how-it-works-wrapper { padding: 40px 20px; }
            .gk-step-card { flex-direction: column; text-align: center; padding: 40px 20px; }
            .gk-step-thumb-container { margin: 0 0 32px 0; width: 160px; height: 160px; }
            .gk-step-info h3 { font-size: 22px; justify-content: center; }
            .gk-section-header h2 { font-size: 32px; }
        }
    </style>

    <section class="gk-how-it-works-wrapper">
        <header class="gk-section-header">
            <h2>How it works?</h2>
            <p>Your journey from devotion to divine blessings in three simple steps.</p>
        </header>
        
        <div class="gk-steps-stack">
            <!-- Step 1 -->
            <div class="gk-step-card">
                <div class="gk-step-thumb-container">
                    <div class="gk-thumb-glow"></div>
                    <div class="gk-step-thumb">
                        <img src="<?php echo esc_url($assets_url . 'temple_puja_step1.png'); ?>" alt="Choose Puja">
                    </div>
                </div>
                <div class="gk-step-info">
                    <span class="gk-step-number">Phase 01</span>
                    <h3>Choose Your Puja</h3>
                    <p>Select the puja you wish to perform and seek divine blessings. Every Puja consists of Vedic Name chant, Mantras, Aarti, Bhog as applicable, conducted with absolute Vedic precision.</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="gk-step-card">
                <div class="gk-step-thumb-container">
                    <div class="gk-thumb-glow"></div>
                    <div class="gk-step-thumb">
                        <img src="<?php echo esc_url($assets_url . 'dakshina_thali_step2.png'); ?>" alt="Offer Dakshina">
                    </div>
                </div>
                <div class="gk-step-info">
                    <span class="gk-step-number">Phase 02</span>
                    <h3>Offer Dakshina and Sankalp</h3>
                    <p>Offer Dakshina, Bhog/Seva, and share your sankalp with name and gotra. Your personal intent is the soul of the ceremony.</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="gk-step-card">
                <div class="gk-step-thumb-container">
                    <div class="gk-thumb-glow"></div>
                    <div class="gk-step-thumb">
                        <img src="<?php echo esc_url($assets_url . 'priest_puja_step3.png'); ?>" alt="Receive Blessings">
                    </div>
                </div>
                <div class="gk-step-info">
                    <span class="gk-step-number">Phase 03</span>
                    <h3>Receive Blessings & Puja Video</h3>
                    <p>Pandit Ji performs the sacred puja in your name and gotra, and shares a video of the ceremony as a divine blessing, bringing the temple's energy to your home.</p>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('gk_how_it_works', 'gk_how_it_works_shortcode');
