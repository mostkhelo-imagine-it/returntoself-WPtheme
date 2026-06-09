<?php
/* Template Name: Academy */
get_header(); ?>
<main class="page-wrapper py-80 bg-cream">
    <div class="container text-center max-w-800">
        <h1 class="font-serif text-4xl mb-40"><span class="en">Presence Academy</span><span class="ar">أكاديمية حضور</span></h1>
        <?php echo do_shortcode('[tutor_course]'); ?>
    </div>
</main>
<?php get_footer(); ?>