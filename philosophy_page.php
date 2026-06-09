<?php
/*
Template Name: Philosophy & Method
*/
get_header();
?>

<main class="page-wrapper">
    <section class="page-hero py-60 text-center bg-cream">
        <div class="container">
            <h1 class="font-serif text-4xl mb-20 text-text-dark">
                <span class="en">Our Philosophy & Method</span>
                <span class="ar">فلسفتنا ومنهجنا</span>
            </h1>
        </div>
    </section>

    <section class="bg-cream2 py-60">
        <div class="container">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-40">
                <?php 
                for ( $i = 1; $i <= 5; $i++ ) : 
                    $title_en = get_theme_mod( "rts_pillar_{$i}_title_en", '' );
                    $title_ar = get_theme_mod( "rts_pillar_{$i}_title_ar", '' );
                    $desc_en  = get_theme_mod( "rts_pillar_{$i}_desc_en", '' );
                    $desc_ar  = get_theme_mod( "rts_pillar_{$i}_desc_ar", '' );
                    
                    if ( !empty($title_en) || !empty($title_ar) ) :
                ?>
                <div class="pillar-card bg-white p-30 radius-md hover-lift" style="border: 1px solid var(--cream3);">
                    <div class="text-rust text-3xl font-serif opacity-50 mb-10">0<?php echo $i; ?></div>
                    <h3 class="font-serif text-2xl mb-15 text-text-dark">
                        <span class="en"><?php echo esc_html( $title_en ); ?></span>
                        <span class="ar"><?php echo esc_html( $title_ar ); ?></span>
                    </h3>
                    
                    <!-- Output using wp_kses_post allows Customizer alignments, bold, italics to work -->
                    <div class="text-text-medium en formatted-content">
                        <?php echo wp_kses_post( $desc_en ); ?>
                    </div>
                    <div class="text-text-medium ar formatted-content">
                        <?php echo wp_kses_post( $desc_ar ); ?>
                    </div>
                </div>
                <?php 
                    endif;
                endfor; 
                ?>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>