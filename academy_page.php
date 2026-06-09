<?php
/*
Template Name: Academy
*/
get_header(); 
?>
<main class="page-wrapper py-60 bg-cream">
    <div class="container text-center mb-60">
        <h1 class="font-serif text-4xl mb-20 text-text-dark">
            <span class="en">Presence Academy</span>
            <span class="ar">أكاديمية حضور</span>
        </h1>
        <p class="text-text-medium max-w-800 mx-auto">
            <span class="en">Explore our collection of comprehensive courses designed to guide you.</span>
            <span class="ar">استكشف مجموعتنا من الدورات الشاملة المصممة لتوجيهك.</span>
        </p>
    </div>

    <!-- Tutor LMS Shortcode Output -->
    <div class="container">
        <?php echo do_shortcode('[tutor_course]'); ?>
    </div>
</main>
<?php get_footer(); ?>