<?php
/*
Template Name: Course: Authentic Self Confidence
*/
get_header(); ?>

<main class="course-page">
    <?php
    $banner_img = get_theme_mod('rts_asc_banner', '');
    $promo_video = get_theme_mod('rts_asc_video', '');
    ?>

    <!-- Hero Banner -->
    <section class="course-hero" style="background-image: url('<?php echo esc_url($banner_img); ?>');">
        <div class="hero-overlay"></div>
        <div class="container hero-content text-center">
            <h1 class="course-title">
                <span class="en">Authentic Self Confidence</span>
                <span class="ar">الثقة الحقيقية بالنفس</span>
            </h1>
        </div>
    </section>

    <!-- Promo Video Iframe -->
    <?php if($promo_video): ?>
    <section class="course-video py-60 bg-cream">
        <div class="container max-w-800">
            <div class="iframe-container shadow-lg radius-lg">
                <iframe src="<?php echo esc_url($promo_video); ?>" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Course Content (WYSIWYG) -->
    <section class="course-details py-80 bg-white">
        <div class="container max-w-800">
            <div class="formatted-content bg-cream2 p-40 radius-lg shadow-sm border border-cream3">
                <div class="en">
                    <?php echo wp_kses_post(get_theme_mod('rts_asc_desc_en', '<p>Course description goes here.</p>')); ?>
                </div>
                <div class="ar">
                    <?php echo wp_kses_post(get_theme_mod('rts_asc_desc_ar', '<p>وصف الدورة هنا.</p>')); ?>
                </div>
            </div>
            
            <div class="text-center mt-40">
                <a href="/academy/" class="btn-primary">
                    <span class="en">Enroll Now</span>
                    <span class="ar">سجل الآن</span>
                </a>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>