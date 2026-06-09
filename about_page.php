<?php
/*
Template Name: About
*/
get_header(); 
?>
<main class="page-wrapper py-60">
    <div class="container max-w-800 mx-auto bg-white p-40 radius-lg shadow-sm" style="border: 1px solid var(--cream3);">
        <h1 class="font-serif text-3xl mb-30 text-center text-text-dark">
            <span class="en">About Abdul-Rahman</span>
            <span class="ar">عن عبدالرحمن</span>
        </h1>
        
        <div class="formatted-content text-text-medium">
            <div class="en">
                <?php echo wp_kses_post(get_theme_mod('rts_about_content_en', 'Welcome to the about page.')); ?>
            </div>
            <div class="ar">
                <?php echo wp_kses_post(get_theme_mod('rts_about_content_ar', 'أهلاً بك في صفحة عن عبدالرحمن.')); ?>
            </div>
        </div>
    </div>
</main>
<?php get_footer(); ?>