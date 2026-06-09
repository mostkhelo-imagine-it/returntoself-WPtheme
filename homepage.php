<?php get_header(); ?>

<main class="home-wrapper">
    <?php
    // Read Sortable Order from Customizer
    $order_json = get_theme_mod('rts_home_section_order', '{"hero":"Hero Section","videos":"Featured Videos","offerings":"Offerings"}');
    $order = json_decode($order_json, true);

    if ($order) {
        foreach ($order as $key => $label) {
            switch ($key) {
                // --- HERO SECTION ---
                case 'hero':
                    $hero_bg = get_theme_mod('rts_hero_img');
                    ?>
                    <section class="hero-section" style="background-image: url('<?php echo esc_url($hero_bg); ?>')">
                        <div class="hero-overlay"></div>
                        <div class="container hero-content">
                            <div class="hero-box">
                                <div class="en formatted-content"><?php echo wp_kses_post(get_theme_mod('rts_hero_desc_en', '<h1>Welcome</h1>')); ?></div>
                                <div class="ar formatted-content"><?php echo wp_kses_post(get_theme_mod('rts_hero_desc_ar', '<h1>مرحباً</h1>')); ?></div>
                            </div>
                        </div>
                    </section>
                    <?php
                    break;

                // --- VIDEOS SECTION (IFRAME UPDATED) ---
                case 'videos':
                    ?>
                    <section class="videos-section py-80 bg-cream">
                        <div class="container">
                            <div class="videos-grid">
                                <?php for($i=1; $i<=3; $i++): 
                                    $thumb = get_theme_mod("rts_video_{$i}_thumb");
                                    $video_url = get_theme_mod("rts_video_{$i}_url");
                                    $title_en = get_theme_mod("rts_video_{$i}_title_en");
                                    $title_ar = get_theme_mod("rts_video_{$i}_title_ar");
                                    if($thumb && $video_url): ?>
                                    
                                    <div class="video-card play-btn" data-video="<?php echo esc_url($video_url); ?>">
                                        <div class="video-thumb-wrapper">
                                            <img src="<?php echo esc_url($thumb); ?>" alt="Video Thumbnail" class="video-thumb">
                                            <div class="play-icon">&#9658;</div>
                                        </div>
                                        <h3 class="video-title">
                                            <span class="en"><?php echo esc_html($title_en); ?></span>
                                            <span class="ar"><?php echo esc_html($title_ar); ?></span>
                                        </h3>
                                    </div>
                                    
                                <?php endif; endfor; ?>
                            </div>
                        </div>
                    </section>
                    <?php
                    break;

                // --- OFFERINGS SECTION ---
                case 'offerings':
                    ?>
                    <section class="offerings-section py-80 bg-white">
                        <div class="container">
                            <div class="offerings-grid">
                                <?php for($i=1; $i<=6; $i++): 
                                    $img = get_theme_mod("rts_offering_{$i}_img");
                                    $url = get_theme_mod("rts_offering_{$i}_url", '#');
                                    $name_en = get_theme_mod("rts_offering_{$i}_name_en");
                                    $name_ar = get_theme_mod("rts_offering_{$i}_name_ar");
                                    if($img && $name_en): ?>
                                    <a href="<?php echo esc_url($url); ?>" class="offering-card">
                                        <img src="<?php echo esc_url($img); ?>" alt="Offering">
                                        <h3 class="offering-title">
                                            <span class="en"><?php echo esc_html($name_en); ?></span>
                                            <span class="ar"><?php echo esc_html($name_ar); ?></span>
                                        </h3>
                                    </a>
                                <?php endif; endfor; ?>
                            </div>
                        </div>
                    </section>
                    <?php
                    break;
            }
        }
    }
    ?>
</main>

<?php get_footer(); ?>