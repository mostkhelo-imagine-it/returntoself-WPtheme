<?php
/* Template Name: About */
get_header(); ?>
<main class="page-wrapper py-80 bg-cream">
    <div class="container max-w-800 bg-white p-40 radius-lg shadow-sm">
        <div class="formatted-content">
            <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>