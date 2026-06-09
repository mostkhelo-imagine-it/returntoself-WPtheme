<?php
/* Template Name: Philosophy & Method */
get_header(); ?>
<main class="page-wrapper py-80 bg-cream">
    <div class="container max-w-800">
        <div class="pillars-grid">
            <?php for($i=1; $i<=5; $i++): 
                $title_en = get_theme_mod("rts_pillar_{$i}_title_en");
                $title_ar = get_theme_mod("rts_pillar_{$i}_title_ar");
                $desc_en = get_theme_mod("rts_pillar_{$i}_desc_en");
                $desc_ar = get_theme_mod("rts_pillar_{$i}_desc_ar");
                if($title_en || $title_ar):
            ?>
            <div class="pillar-card bg-white p-40 radius-lg mb-30 shadow-sm border border-cream3">
                <h3 class="font-serif text-2xl text-rust mb-20">
                    <span class="en"><?php echo esc_html($title_en); ?></span>
                    <span class="ar"><?php echo esc_html($title_ar); ?></span>
                </h3>
                <div class="en formatted-content text-text-medium"><?php echo wp_kses_post($desc_en); ?></div>
                <div class="ar formatted-content text-text-medium"><?php echo wp_kses_post($desc_ar); ?></div>
            </div>
            <?php endif; endfor; ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>