<?php
/*
Template Name: Dynamic Homepage
*/
get_header(); 
?>

<main class="page-wrapper">
    <?php
    $default_order = '{"hero":"Hero Section","videos":"Featured Videos","offerings":"Offerings"}';
    $order_json = get_theme_mod('rts_home_section_order', $default_order);
    $order = json_decode($order_json, true);
    if (!is_array($order)) $order = json_decode($default_order, true);

    foreach ($order as $section_id => $section_name) {
        
        switch ($section_id) {
            case 'hero':
                $hero_img = get_theme_mod('rts_hero_img');
                $hero_desc_en = get_theme_mod('rts_hero_desc_en', '<p style="text-align: center;">Explore the path to presence.</p>');
                $hero_desc_ar = get_theme_mod('rts_hero_desc_ar', '<p style="text-align: center;">اكتشف طريق الحضور.</p>');
                ?>
                <section class="hero-section" style="background-image: url('<?php echo esc_url($hero_img); ?>'); background-size: cover; background-position: center; padding: 100px 0; text-align: center;">
                    <div class="container" style="background: rgba(244, 239, 230, 0.90); padding: 50px; border-radius: 12px; display: inline-block; max-width: 800px; border: 1px solid var(--cream3);">
                        <h1 class="font-serif text-3xl mb-20 text-text-dark">
                            <span class="en">Return to Self</span><span class="ar">العودة إلى الذات</span>
                        </h1>
                        <!-- wp_kses_post strictly parses HTML alignment and formats safely -->
                        <div class="text-text-medium mb-30 en formatted-content"><?php echo wp_kses_post($hero_desc_en); ?></div>
                        <div class="text-text-medium mb-30 ar formatted-content"><?php echo wp_kses_post($hero_desc_ar); ?></div>
                        <a href="/academy/" class="btn-primary">
                            <span class="en">Explore Academy</span><span class="ar">استكشف الأكاديمية</span>
                        </a>
                    </div>
                </section>
                <?php
                break;

            case 'videos':
                ?>
                <section class="py-60 bg-white">
                    <div class="container">
                        <h2 class="text-center font-serif text-2xl mb-40 text-text-dark">
                            <span class="en">Featured Content</span><span class="ar">محتوى مميز</span>
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-30">
                            <?php for ($i = 1; $i <= 3; $i++) { 
                                $thumb = get_theme_mod("rts_video_{$i}_thumb");
                                $mp4_id = get_theme_mod("rts_video_{$i}_mp4");
                                $mp4_url = $mp4_id ? wp_get_attachment_url(intval($mp4_id)) : '';
                                if ($thumb && $mp4_url) :
                            ?>
                                <div class="video-card relative cursor-pointer group play-btn" data-video="<?php echo esc_url($mp4_url); ?>">
                                    <img src="<?php echo esc_url($thumb); ?>" alt="Video" class="w-full radius-md" style="aspect-ratio: 16/9; object-fit: cover;">
                                    <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-30 group-hover:bg-opacity-50 transition-all radius-md">
                                        <div class="play-icon text-white text-4xl">&#9658;</div>
                                    </div>
                                </div>
                            <?php endif; } ?>
                        </div>
                    </div>
                </section>
                <?php
                break;

            case 'offerings':
                ?>
                <section class="py-60 bg-cream2">
                    <div class="container">
                        <h2 class="text-center font-serif text-2xl mb-40 text-text-dark">
                            <span class="en">Our Offerings</span><span class="ar">برامجنا</span>
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-30">
                            <?php for ($i = 1; $i <= 6; $i++) { 
                                $img = get_theme_mod("rts_offering_{$i}_img");
                                $url = get_theme_mod("rts_offering_{$i}_url", '/academy/');
                                if ($img) :
                            ?>
                                <a href="<?php echo esc_url($url); ?>" class="offering-card block bg-white radius-md overflow-hidden hover-lift" style="border: 1px solid var(--cream3);">
                                    <img src="<?php echo esc_url($img); ?>" alt="Offering" class="w-full" style="height: 250px; object-fit: cover;">
                                </a>
                            <?php endif; } ?>
                        </div>
                    </div>
                </section>
                <?php
                break;
        }
    }
    ?>
</main>

<!-- Video Modal overlay -->
<div class="fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center hidden" id="videoModal">
    <div class="relative w-full max-w-4xl p-20">
        <button class="absolute top-0 right-0 text-white text-3xl" id="closeVideoBtn">&times;</button>
        <video id="modalVideo" controls class="w-full radius-md shadow-lg"></video>
    </div>
</div>

<?php get_footer(); ?>