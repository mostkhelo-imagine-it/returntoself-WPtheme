<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function rts_customize_register($wp_customize) {

    // ---------------------------------------------------------
    // CUSTOM CONTROLS (WYSIWYG & Sortable)
    // ---------------------------------------------------------
    if (class_exists('WP_Customize_Control')) {
        // WYSIWYG Editor Control
        class RTS_WYSIWYG_Control extends WP_Customize_Control {
            public $type = 'wysiwyg';
            public function render_content() {
                ?>
                <label>
                    <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
                    <?php if (!empty($this->description)) : ?>
                        <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
                    <?php endif; ?>
                    <input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr($this->value()); ?>">
                </label>
                <?php
                $settings = array('textarea_name' => $this->id, 'media_buttons' => false, 'teeny' => false, 'quicktags' => true);
                wp_editor($this->value(), $this->id, $settings);
                ?>
                <script>
                    jQuery(document).ready(function($) {
                        setTimeout(function() {
                            var editor = tinyMCE.get('<?php echo esc_js($this->id); ?>');
                            if (editor) {
                                editor.on('Change KeyUp', function() {
                                    editor.save();
                                    $('#<?php echo esc_js($this->id); ?>').trigger('change');
                                    wp.customize('<?php echo esc_js($this->id); ?>').set(editor.getContent());
                                });
                            }
                        }, 1000);
                    });
                </script>
                <?php
            }
        }

        // Sortable Sections Control
        class RTS_Sortable_Sections_Control extends WP_Customize_Control {
            public $type = 'sortable';
            public function render_content() {
                $values = json_decode($this->value(), true);
                if (!$values) $values = array('hero'=>'Hero Section', 'videos'=>'Featured Videos', 'offerings'=>'Offerings');
                ?>
                <label>
                    <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
                    <ul id="rts-sortable-list" style="margin: 10px 0; padding: 0; list-style: none;">
                        <?php foreach($values as $key => $label): ?>
                            <li data-key="<?php echo esc_attr($key); ?>" style="background: #fff; border: 1px solid #ddd; padding: 10px; margin-bottom: 5px; cursor: move; display: flex; justify-content: space-between;">
                                <span><?php echo esc_html($label); ?></span>
                                <div>
                                    <button type="button" class="rts-move-up" style="cursor:pointer;">&#8593;</button>
                                    <button type="button" class="rts-move-down" style="cursor:pointer;">&#8595;</button>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <input type="hidden" id="<?php echo esc_attr($this->id); ?>" <?php $this->link(); ?> value="<?php echo esc_attr($this->value()); ?>">
                </label>
                <script>
                    jQuery(document).ready(function($) {
                        function updateSortable() {
                            var newVal = {};
                            $('#rts-sortable-list li').each(function() {
                                newVal[$(this).data('key')] = $(this).find('span').first().text();
                            });
                            var jsonStr = JSON.stringify(newVal);
                            $('#<?php echo esc_js($this->id); ?>').val(jsonStr).trigger('change');
                            wp.customize('<?php echo esc_js($this->id); ?>').set(jsonStr);
                        }
                        $('.rts-move-up').click(function() {
                            var li = $(this).closest('li');
                            if (li.prev().length) { li.insertBefore(li.prev()); updateSortable(); }
                        });
                        $('.rts-move-down').click(function() {
                            var li = $(this).closest('li');
                            if (li.next().length) { li.insertAfter(li.next()); updateSortable(); }
                        });
                    });
                </script>
                <?php
            }
        }
    }

    // ---------------------------------------------------------
    // 1. GLOBAL COLORS
    // ---------------------------------------------------------
    $wp_customize->add_section('rts_colors_section', array('title' => 'Global Colors', 'priority' => 20));
    $colors = array(
        'rts_color_cream'  => array('label' => 'Cream (Bg)', 'default' => '#F4EFE6'),
        'rts_color_cream2' => array('label' => 'Cream 2', 'default' => '#EDE7DA'),
        'rts_color_cream3' => array('label' => 'Cream 3 (Borders)', 'default' => '#E8E0D0'),
        'rts_color_text'   => array('label' => 'Text Dark', 'default' => '#2C2018'),
        'rts_color_text_m' => array('label' => 'Text Medium', 'default' => '#5A4838'),
        'rts_color_rust'   => array('label' => 'Rust Accent', 'default' => '#C87858'),
        'rts_color_white'  => array('label' => 'White', 'default' => '#FDFAF5'),
    );
    foreach ($colors as $id => $data) {
        $wp_customize->add_setting($id, array('default' => $data['default'], 'sanitize_callback' => 'sanitize_hex_color'));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $id, array('label' => $data['label'], 'section' => 'rts_colors_section')));
    }

    // ---------------------------------------------------------
    // 2. BRANDING & LOGOS
    // ---------------------------------------------------------
    $wp_customize->add_section('rts_branding_section', array('title' => 'Logo & Branding', 'priority' => 22));
    $wp_customize->add_setting('rts_logo_en');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'rts_logo_en', array('label' => 'Logo (EN)', 'section' => 'rts_branding_section')));
    $wp_customize->add_setting('rts_logo_ar');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'rts_logo_ar', array('label' => 'Logo (AR)', 'section' => 'rts_branding_section')));
    $wp_customize->add_setting('rts_logo_height', array('default' => '60'));
    $wp_customize->add_control('rts_logo_height', array('label' => 'Logo Height (px)', 'section' => 'rts_branding_section', 'type' => 'number'));

    // ---------------------------------------------------------
    // 3. NAVIGATION & TOPBAR
    // ---------------------------------------------------------
    $wp_customize->add_section('rts_nav_section', array('title' => 'Navigation Links', 'priority' => 24));
    for ($i = 1; $i <= 6; $i++) {
        $wp_customize->add_setting("rts_nav_{$i}_en");
        $wp_customize->add_control("rts_nav_{$i}_en", array('label' => "Nav $i (EN)", 'section' => 'rts_nav_section', 'type' => 'text'));
        $wp_customize->add_setting("rts_nav_{$i}_ar");
        $wp_customize->add_control("rts_nav_{$i}_ar", array('label' => "Nav $i (AR)", 'section' => 'rts_nav_section', 'type' => 'text'));
        $wp_customize->add_setting("rts_nav_{$i}_url");
        $wp_customize->add_control("rts_nav_{$i}_url", array('label' => "Nav $i URL", 'section' => 'rts_nav_section', 'type' => 'text'));
    }

    // ---------------------------------------------------------
    // 4. HOME PAGE BUILDER
    // ---------------------------------------------------------
    $wp_customize->add_panel('rts_home_panel', array('title' => 'Home Page Builder', 'priority' => 30));

    // Section Order
    $wp_customize->add_section('rts_home_order_section', array('title' => 'Section Order', 'panel' => 'rts_home_panel'));
    $wp_customize->add_setting('rts_home_section_order', array('default' => '{"hero":"Hero Section","videos":"Featured Videos","offerings":"Offerings"}'));
    $wp_customize->add_control(new RTS_Sortable_Sections_Control($wp_customize, 'rts_home_section_order', array('label' => 'Reorder Sections', 'section' => 'rts_home_order_section')));

    // Home: Hero
    $wp_customize->add_section('rts_hero_section', array('title' => 'Hero Section', 'panel' => 'rts_home_panel'));
    $wp_customize->add_setting('rts_hero_img');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'rts_hero_img', array('label' => 'Hero Background', 'section' => 'rts_hero_section')));
    $wp_customize->add_setting('rts_hero_desc_en');
    $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, 'rts_hero_desc_en', array('label' => 'Hero Text (EN)', 'section' => 'rts_hero_section')));
    $wp_customize->add_setting('rts_hero_desc_ar');
    $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, 'rts_hero_desc_ar', array('label' => 'Hero Text (AR)', 'section' => 'rts_hero_section')));

    // Home: Videos (UPDATED TO IFRAME URLs)
    $wp_customize->add_section('rts_videos_section', array('title' => 'Featured Videos', 'panel' => 'rts_home_panel'));
    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("rts_video_{$i}_thumb");
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "rts_video_{$i}_thumb", array('label' => "Video $i Thumbnail", 'section' => 'rts_videos_section')));
        
        $wp_customize->add_setting("rts_video_{$i}_url");
        $wp_customize->add_control("rts_video_{$i}_url", array(
            'label' => "Video $i Embed URL (YouTube/Vimeo)", 
            'section' => 'rts_videos_section', 
            'type' => 'url',
            'description' => 'Use the embed link (e.g., https://www.youtube.com/embed/VIDEO_ID)'
        ));

        $wp_customize->add_setting("rts_video_{$i}_title_en");
        $wp_customize->add_control("rts_video_{$i}_title_en", array('label' => "Video $i Title (EN)", 'section' => 'rts_videos_section', 'type' => 'text'));
        $wp_customize->add_setting("rts_video_{$i}_title_ar");
        $wp_customize->add_control("rts_video_{$i}_title_ar", array('label' => "Video $i Title (AR)", 'section' => 'rts_videos_section', 'type' => 'text'));
    }

    // Home: Offerings
    $wp_customize->add_section('rts_offerings_section', array('title' => 'Offerings Cards', 'panel' => 'rts_home_panel'));
    for ($i = 1; $i <= 6; $i++) {
        $wp_customize->add_setting("rts_offering_{$i}_img");
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "rts_offering_{$i}_img", array('label' => "Offering $i Image", 'section' => 'rts_offerings_section')));
        $wp_customize->add_setting("rts_offering_{$i}_name_en");
        $wp_customize->add_control("rts_offering_{$i}_name_en", array('label' => "Offering $i Name (EN)", 'section' => 'rts_offerings_section', 'type' => 'text'));
        $wp_customize->add_setting("rts_offering_{$i}_name_ar");
        $wp_customize->add_control("rts_offering_{$i}_name_ar", array('label' => "Offering $i Name (AR)", 'section' => 'rts_offerings_section', 'type' => 'text'));
        $wp_customize->add_setting("rts_offering_{$i}_url");
        $wp_customize->add_control("rts_offering_{$i}_url", array('label' => "Offering $i URL", 'section' => 'rts_offerings_section', 'type' => 'text'));
    }

    // ---------------------------------------------------------
    // 5. COURSE: AUTHENTIC SELF CONFIDENCE
    // ---------------------------------------------------------
    $wp_customize->add_section('rts_asc_course_section', array('title' => 'Course: Self Confidence', 'priority' => 35));
    
    $wp_customize->add_setting('rts_asc_banner');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'rts_asc_banner', array('label' => 'Course Hero Banner', 'section' => 'rts_asc_course_section')));

    $wp_customize->add_setting('rts_asc_video', array('default' => ''));
    $wp_customize->add_control('rts_asc_video', array('label' => 'Promo Video Embed URL', 'section' => 'rts_asc_course_section', 'type' => 'url', 'description' => 'YouTube/Vimeo Embed link'));

    $wp_customize->add_setting('rts_asc_desc_en');
    $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, 'rts_asc_desc_en', array('label' => 'Course Description (EN)', 'section' => 'rts_asc_course_section')));
    
    $wp_customize->add_setting('rts_asc_desc_ar');
    $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, 'rts_asc_desc_ar', array('label' => 'Course Description (AR)', 'section' => 'rts_asc_course_section')));

    // ---------------------------------------------------------
    // 6. PHILOSOPHY PAGE
    // ---------------------------------------------------------
    $wp_customize->add_section('rts_philosophy_section', array('title' => 'Philosophy Page', 'priority' => 40));
    for ($i = 1; $i <= 5; $i++) {
        $wp_customize->add_setting("rts_pillar_{$i}_title_en");
        $wp_customize->add_control("rts_pillar_{$i}_title_en", array('label' => "Pillar $i Title (EN)", 'section' => 'rts_philosophy_section', 'type' => 'text'));
        $wp_customize->add_setting("rts_pillar_{$i}_title_ar");
        $wp_customize->add_control("rts_pillar_{$i}_title_ar", array('label' => "Pillar $i Title (AR)", 'section' => 'rts_philosophy_section', 'type' => 'text'));
        $wp_customize->add_setting("rts_pillar_{$i}_desc_en");
        $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, "rts_pillar_{$i}_desc_en", array('label' => "Pillar $i Desc (EN)", 'section' => 'rts_philosophy_section')));
        $wp_customize->add_setting("rts_pillar_{$i}_desc_ar");
        $wp_customize->add_control(new RTS_WYSIWYG_Control($wp_customize, "rts_pillar_{$i}_desc_ar", array('label' => "Pillar $i Desc (AR)", 'section' => 'rts_philosophy_section')));
    }
}
add_action('customize_register', 'rts_customize_register');