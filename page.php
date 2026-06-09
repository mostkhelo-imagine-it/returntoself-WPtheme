<?php
get_header(); 
?>
<main class="page-wrapper py-60">
    <div class="container max-w-800 mx-auto bg-white p-40 radius-lg shadow-sm">
        <?php
        while (have_posts()) : the_post();
            echo '<h1 class="font-serif text-3xl mb-30 text-text-dark">' . get_the_title() . '</h1>';
            echo '<div class="formatted-content">';
            the_content();
            echo '</div>';
        endwhile;
        ?>
    </div>
</main>
<?php get_footer(); ?>