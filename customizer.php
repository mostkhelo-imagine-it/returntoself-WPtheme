<?php
/**
 * RTS Theme Customizer
 */

function rts_customize_register($wp_customize) {

    // ==========================================
    // 0. DEFINE CUSTOM CONTROLS (Fixes the Fatal Error)
    // ==========================================
    if ( ! class_exists( 'RTS_WYSIWYG_Control' ) ) {
        class RTS_WYSIWYG_Control extends WP_Customize_Control {
            public $type = 'wysiwyg';
            public function render_content() {
                ?>
                <label>
                    <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
                    <input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr( $this->value() ); ?>" id="<?php echo esc_attr( $this->id ); ?>">
                    <?php
                    $settings = array(
                        'textarea_name' => $this->id,
                        'media_buttons' => false,
                        'teeny'         => false,
                        'quicktags'     => true,
                        'tinymce'       => array(
                            'setup' => "function (editor) {
                                editor.on('change keyup', function () {
                                    editor.save();
                                    jQuery('#" . esc_js( $this->id ) . "').val(editor.getContent()).trigger('change');
                                });
                            }"
                        )
                    );
                    wp_editor( $this->value(), $this->id, $settings );
                    ?>
                </label>
                <?php
            }
        }
    }

    if ( ! class_exists( 'RTS_Sortable_Sections_Control' ) ) {
        class RTS_Sortable_Sections_Control extends WP_Customize_Control {
            public $type = 'sortable';
            public function render_content() {
                ?>
                <label>
                    <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
                    <input type="text" <?php $this->link(); ?> value="<?php echo esc_attr( $this->value() ); ?>" style="width:100%;">
                    <p class="description">Order sections by typing exactly: <code>hero, videos, offerings</code> in your preferred sequence separated by commas.</p>
                </label>
                <?php
            }
        }
    }


    // ==========================================
    // 1. GLOBAL COLORS
    // ==========================================
    $wp_customize->add_section('rts_colors_section', array(
        'title'       => __('Global Colors', 'returntoself'),
        'priority'    => 20,
    ));

    $colors = array(
        'rts_color_cream'  => array('label' => 'Cream (Bg)', 'default' => '#F4EFE6'),
        'rts_color_cream2' => array('label' => 'Cream 2 (Alt Bg)', 'default' => '#EDE7DA'),
        'rts_color_cream3' => array('label' => 'Cream 3 (Borders)', 'default' => '#E8E0D0'),
        'rts_color_text'   => array('label' => 'Text Dark', 'default' => '#2C2018'),
        'rts_color_text_m' => array('label' => 'Text Medium', 'default' => '#5A4838'),
        'rts_color_text_l' => array('label' => 'Text Light', 'default' => '#9A8A78'),
        'rts_color_warm'   => array('label' => 'Warm Accent', 'default' => '#8C7A66'),
        'rts_color_rust'   => array('label' => 'Rust Accent', 'default' => '#C87858'),
        'rts_color_sage'   => array('label' => 'Sage Accent', 'default' => '#8A9888'),
        'rts_color_taupe'  => array('label' => 'Taupe Accent', 'default' => '#B4ACA0'),
        'rts_color_white'  => array('label' => 'White', 'default' => '#FDFAF5'),
    );

    foreach ($colors as $id => $data) {
        $wp_customize->add_setting($id, array('default' => $data['default'], 'sanitize_callback' => 'sanitize_hex_color'));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $id, array(
            'label'   => $data['label'],
            'section' => 'rts_colors_section',
        )));
    }

    // ==========================================
    // 2. GLOBAL FONTS
    // ==========================================
    $wp_customize->add_section('rts_fonts_section', array(
        'title'       => __('Global Fonts', 'returntoself'),
        'priority'    => 21,
    ));

    $wp_customize->add_setting('rts_font_serif', array('default' => '"Cormorant Garamond", serif'));
    $wp_customize->add_control('rts_font_serif', array('label' => 'Serif Font', 'section' => 'rts_fonts_section', 'type' => 'text'));

    $wp_customize->add_setting('rts_font_sans', array('default' => '"Jost", sans-serif'));
    $wp_customize->add_control('rts_font_sans', array('label' => 'Sans Font', 'section' => 'rts_fonts_section', 'type' => 'text'));

    // ==========================================
    // 3. LOGO & BRANDING
    // ==========================================
    $wp_customize->add_section('rts_branding_section', array(
        'title'       => __('Logo & Branding', 'returntoself'),
        'priority'    => 22,
    ));

    $wp_customize->add_setting('rts_brand_name_en', array('default' => 'Return to Self'));
    $wp_customize->add_control('rts_brand_name_en', array('label' => 'Brand Name (EN)', 'section' => 'rts_branding_section', 'type' => 'text'));

    $wp_customize->add_setting('rts_brand_name_ar', array('default' => 'العودة إلى الذات'));
    $wp_customize->add_control('rts_brand_name_ar', array('label' => 'Brand Name (AR)', 'section' => 'rts_branding_section', 'type' => 'text'));

    $wp_customize->add_setting('rts_logo_en');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'rts_logo_en', array('label' => 'Logo (EN)', 'section' => 'rts_branding_section')));

    $wp_customize->add_setting('rts_logo_ar');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'rts_logo_ar', array('label' => 'Logo (AR)', 'section' => 'rts_branding_section')));

    $wp_customize->add_setting('rts_logo_height', array('default' => '60'));
    $wp_customize->add_control('rts_logo_height', array('label' => 'Logo Height (px)', 'section' => 'rts_branding_section', 'type' => 'number'));

    // ==========================================
    // 4. NAVIGATION & TOPBAR
    // ==========================================
    $wp_customize->add_section('rts_nav_section', array(
        'title'       => __('Navigation & Topbar', 'returntoself'),
        'priority'    => 24,
    ));

    $wp_customize->add_setting('rts_show_topbar', array('default' => true));
    $wp_customize->add_control('rts_show_topbar', array('label' => 'Show Topbar', 'section' => 'rts_nav_section', 'type' => 'checkbox'));

    for ($i = 1; $i <= 7; $i++) {
        $wp_customize->add_setting("rts_nav_{$i}_en");
        $wp_customize->add_control("rts_nav_{$i}_en", array('label' => "Nav $i (EN)", 'section' => 'rts_nav_section', 'type' => 'text'));
        $wp_customize->add_setting("rts_nav_{$i}_ar");
        $wp_customize->add_control("rts_nav_{$i}_ar", array('label' => "Nav $i (AR)", 'section' => 'rts_nav_section', 'type' => 'text'));
        $wp_customize->add_setting("rts_nav_{$i}_url");
        $wp_customize->add_control("rts_nav_{$i}_url", array('label' => "Nav $i URL", 'section' => 'rts_nav_section', 'type' => 'text'));
    }

    // ==========================================
    // 5. HOME PAGE BUILDER (Includes Sorter & Editor)
    // ==========================================
    $wp_customize->add_panel('rts_home_panel', array(
        'title'       => __('Home Page Builder', 'returntoself'),
        'priority'    => 30,
    ));

    // Sorter Section
    $wp_customize->add_section('rts_home_order_section', array(
        'title' => 'Section Order',
        'panel' => 'rts_home_panel',
    ));
    $wp_customize->add_setting('rts_home_section_order', array('default' => 'hero, videos, offerings'));
    $wp_customize->add_control(new RTS_Sortable_Sections_Control($wp_customize, 'rts_home_section_order', array(
        'label' => 'Arrange Sections',
        'section' => 'rts_home_order_section',
    )));

    // Hero Section
    $wp_customize->add_section('rts_hero_section', array(
        'title' => 'Hero Section',
        'panel' => 'rts_home_panel',
    ));
    $wp_customize->add_setting('rts_hero_title_en', array('default' => 'Return to Self'));
    $wp_customize->add_control('rts_hero_title_en', array('label' => 'Title (EN)', 'section' => 'rts_hero_section', 'type' => 'text'));
    
    $wp_customize->add_setting('rts_hero_desc_en');
    $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, 'rts_hero_desc_en', array(
        'label' => 'Description (EN)',
        'section' => 'rts_hero_section',
    )));

    // Videos Section
    $wp_customize->add_section('rts_videos_section', array(
        'title' => 'Videos Section',
        'panel' => 'rts_home_panel',
    ));
    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("rts_video_{$i}_url");
        $wp_customize->add_control("rts_video_{$i}_url", array('label' => "Video $i Embed Link (YouTube/Vimeo)", 'section' => 'rts_videos_section', 'type' => 'url'));
        $wp_customize->add_setting("rts_video_{$i}_thumb");
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "rts_video_{$i}_thumb", array('label' => "Video $i Thumbnail", 'section' => 'rts_videos_section')));
    }

    // ==========================================
    // 6. PAGE CONTENT (About, Philosophy, Courses)
    // ==========================================
    $wp_customize->add_panel('rts_pages_panel', array(
        'title'       => __('Inner Pages', 'returntoself'),
        'priority'    => 31,
    ));

    // About Page
    $wp_customize->add_section('rts_about_section', array('title' => 'About Page', 'panel' => 'rts_pages_panel'));
    $wp_customize->add_setting('rts_about_text_en');
    $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, 'rts_about_text_en', array('label' => 'Content (EN)', 'section' => 'rts_about_section')));
    $wp_customize->add_setting('rts_about_text_ar');
    $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, 'rts_about_text_ar', array('label' => 'Content (AR)', 'section' => 'rts_about_section')));

    // Philosophy Page
    $wp_customize->add_section('rts_philosophy_section', array('title' => 'Philosophy Page', 'panel' => 'rts_pages_panel'));
    $wp_customize->add_setting('rts_philosophy_text_en');
    $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, 'rts_philosophy_text_en', array('label' => 'Intro (EN)', 'section' => 'rts_philosophy_section')));

    for ($i = 1; $i <= 5; $i++) {
        $wp_customize->add_setting("rts_pillar_{$i}_desc_en");
        $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, "rts_pillar_{$i}_desc_en", array('label' => "Pillar $i Content (EN)", 'section' => 'rts_philosophy_section')));
    }

    // Course: Authentic Self Confidence
    $wp_customize->add_section('rts_course_conf_section', array('title' => 'Course: Confidence', 'panel' => 'rts_pages_panel'));
    $wp_customize->add_setting('rts_course_conf_desc_en');
    $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, 'rts_course_conf_desc_en', array('label' => 'Course Details (EN)', 'section' => 'rts_course_conf_section')));
}
add_action('customize_register', 'rts_customize_register');