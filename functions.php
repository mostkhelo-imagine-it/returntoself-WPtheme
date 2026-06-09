<?php
// Return to Self Theme — 69MNKYS

function rts_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
}
add_action('after_setup_theme', 'rts_setup');

function rts_scripts() {
    wp_enqueue_style('rts-fonts', rts_google_fonts_url(), array(), null);
    wp_enqueue_style('rts-style', get_template_directory_uri() . '/assets/main.css', array(), '3.8');
    wp_enqueue_script('rts-script', get_template_directory_uri() . '/assets/main.js', array(), '3.8', true);
}
add_action('wp_enqueue_scripts', 'rts_scripts');

// Dynamic Google Fonts based on customizer font choices
function rts_google_fonts_url() {
    $serif = get_theme_mod('rts_font_serif', 'Cormorant Garamond');
    $sans  = get_theme_mod('rts_font_sans', 'Jost');
    $fonts = array();
    $font_map = array(
        'Cormorant Garamond' => 'Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500',
        'Playfair Display'   => 'Playfair+Display:ital,wght@0,400;0,700;1,400',
        'Lora'               => 'Lora:ital,wght@0,400;0,500;1,400',
        'Libre Baskerville'  => 'Libre+Baskerville:ital,wght@0,400;0,700;1,400',
        'EB Garamond'        => 'EB+Garamond:ital,wght@0,300;0,400;1,300;1,400',
        'Jost'               => 'Jost:wght@300;400;500;600',
        'Inter'              => 'Inter:wght@300;400;500;600',
        'DM Sans'            => 'DM+Sans:wght@300;400;500;600',
        'Outfit'             => 'Outfit:wght@300;400;500;600',
        'Plus Jakarta Sans'  => 'Plus+Jakarta+Sans:wght@300;400;500;600',
    );
    if (isset($font_map[$serif])) $fonts[] = $font_map[$serif];
    if (isset($font_map[$sans]) && $sans !== $serif) $fonts[] = $font_map[$sans];
    $fonts[] = 'Noto+Naskh+Arabic:wght@400;500';
    return 'https://fonts.googleapis.com/css2?' . implode('&family=', array_map(fn($f) => 'family=' . $f, $fonts)) . '&display=swap';
}

// Inject CSS variables from customizer — colors, fonts, sizes
function rts_customizer_css() {
    $cream   = get_theme_mod('rts_color_cream',  '#F4EFE6');
    $cream2  = get_theme_mod('rts_color_cream2', '#EDE7DA');
    $cream3  = get_theme_mod('rts_color_cream3', '#E8E0D0');
    $text    = get_theme_mod('rts_color_text',   '#2C2018');
    $textm   = get_theme_mod('rts_color_textm',  '#5A4838');
    $textl   = get_theme_mod('rts_color_textl',  '#9A8A78');
    $warm    = get_theme_mod('rts_color_warm',   '#8C7A66');
    $rust    = get_theme_mod('rts_color_rust',   '#C87858');
    $sage    = get_theme_mod('rts_color_sage',   '#8A9888');
    $taupe   = get_theme_mod('rts_color_taupe',  '#B4ACA0');
    $white   = get_theme_mod('rts_color_white',  '#FDFAF5');
    $serif   = get_theme_mod('rts_font_serif',   'Cormorant Garamond');
    $sans    = get_theme_mod('rts_font_sans',    'Jost');
    $fsize   = get_theme_mod('rts_font_size_base', '13.5');
    $logo_dh = intval(get_theme_mod('rts_logo_desktop_height', 48));
    $logo_mh = intval(get_theme_mod('rts_logo_mobile_height', 32));
    echo "<style id='rts-customizer-css'>
    :root {
        --cream:  {$cream};
        --cream2: {$cream2};
        --cream3: {$cream3};
        --text:   {$text};
        --textm:  {$textm};
        --textl:  {$textl};
        --warm:   {$warm};
        --rust:   {$rust};
        --sage:   {$sage};
        --taupe:  {$taupe};
        --white:  {$white};
        --serif:  '{$serif}', serif;
        --sans:   '{$sans}', sans-serif;
        --logo-desktop-h: {$logo_dh}px;
        --logo-mobile-h:  {$logo_mh}px;
    }
    body { font-size: {$fsize}px; }
    .sb-logo-img { height: var(--logo-desktop-h) !important; }
    .mob-logo-img { height: var(--logo-mobile-h) !important; }
    </style>\n";

    // Typography CSS
    $ht_size   = floatval(get_theme_mod('rts_typo_hero_title_size', 72));
    $ht_color  = get_theme_mod('rts_typo_hero_title_color', '#2C2018');
    $ht_align  = get_theme_mod('rts_typo_hero_title_align', 'left');
    $hd_size   = floatval(get_theme_mod('rts_typo_hero_desc_size', 14));
    $hd_color  = get_theme_mod('rts_typo_hero_desc_color', '#5A4838');
    $st_size   = floatval(get_theme_mod('rts_typo_section_title_size', 48));
    $st_color  = get_theme_mod('rts_typo_section_title_color', '#2C2018');
    $st_align  = get_theme_mod('rts_typo_section_title_align', 'left');
    $bd_size   = floatval(get_theme_mod('rts_typo_body_size', 13.5));
    $bd_color  = get_theme_mod('rts_typo_body_color', '#5A4838');
    $bd_align  = get_theme_mod('rts_typo_body_align', 'left');
    $pt_size   = floatval(get_theme_mod('rts_typo_page_title_size', 72));
    $pt_color  = get_theme_mod('rts_typo_page_title_color', '#2C2018');
    $ey_size   = floatval(get_theme_mod('rts_typo_eyebrow_size', 9));
    $ey_color  = get_theme_mod('rts_typo_eyebrow_color', '#9A8A78');
    $nv_size   = floatval(get_theme_mod('rts_typo_nav_size', 13));
    $nv_color  = get_theme_mod('rts_typo_nav_color', '#2C2018');

    // Section order CSS
    $o_hero      = intval(get_theme_mod('rts_order_hero', 1));
    $o_videos    = intval(get_theme_mod('rts_order_videos', 2));
    $o_offerings = intval(get_theme_mod('rts_order_offerings', 3));
    $o_footer    = intval(get_theme_mod('rts_order_footer', 4));

    // About page order
    $oa_hero    = intval(get_theme_mod('rts_order_about_hero', 1));
    $oa_tag     = intval(get_theme_mod('rts_order_about_tagline', 2));
    $oa_bio     = intval(get_theme_mod('rts_order_about_bio', 3));
    $oa_quote   = intval(get_theme_mod('rts_order_about_quote', 4));
    $oa_mission = intval(get_theme_mod('rts_order_about_mission', 5));
    $oa_cards   = intval(get_theme_mod('rts_order_about_cards', 6));

    // Image heights
    $ih_hero      = intval(get_theme_mod('rts_img_hero_min_h', 500));
    $ih_hero_mob  = intval(get_theme_mod('rts_img_hero_mobile_h', 60));
    $ih_about     = intval(get_theme_mod('rts_img_about_hero_h', 500));
    $ih_about_mob = intval(get_theme_mod('rts_img_about_hero_mob_h', 85));
    $ih_pm        = intval(get_theme_mod('rts_img_pm_hero_h', 500));
    $ih_ac        = intval(get_theme_mod('rts_img_ac_hero_h', 500));
    $ih_rt        = intval(get_theme_mod('rts_img_rt_hero_h', 500));
    $ih_pull      = intval(get_theme_mod('rts_img_pull_h', 400));
    $ih_branch    = intval(get_theme_mod('rts_img_branch_h', 440));

    echo "<style id='rts-layout-css'>
    /* Section order */
    .hero-section { order: {$o_hero}; }
    .videos-section { order: {$o_videos}; }
    .offerings { order: {$o_offerings}; }
    .site-footer { order: {$o_footer}; }
    .main > * { display: flex; flex-direction: column; }

    /* About page section order */
    .ap-hero    { order: {$oa_hero}; }
    .ap-tagline { order: {$oa_tag}; }
    .ap-bio     { order: {$oa_bio}; }
    .ap-pull    { order: {$oa_quote}; }
    .ap-mission { order: {$oa_mission}; }
    .ap-cards   { order: {$oa_cards}; }
    .main .about-page { display: flex; flex-direction: column; }

    /* Image minimum heights */
    .hero-r { min-height: {$ih_hero}px; }
    .ap-hero-r { min-height: {$ih_about}px; }
    .pm-hero-r { min-height: {$ih_pm}px; }
    .ac-hero-r { min-height: {$ih_ac}px; }
    .rt-hero-r { min-height: {$ih_rt}px; }
    .ap-pull-r { min-height: {$ih_pull}px; }
    .ac-branch-card { min-height: {$ih_branch}px; }

    /* Mobile hero fixes */
    @media(max-width:768px){
        .hero-r { min-height: {$ih_hero_mob}vw !important; }
        .ap-hero-r { min-height: {$ih_about_mob}vw !important; }
        .pm-hero-r { min-height: 70vw !important; }
        .ac-hero-r { min-height: 70vw !important; }
        .rt-hero-r { min-height: 70vw !important; }
        .ap-pull-r { min-height: 60vw !important; }

        /* Fix hero photo crop on mobile — show full photo */
        .hero-r img, .ap-hero-r img, .pm-hero-r img,
        .ac-hero-r img, .rt-hero-r img {
            object-fit: cover;
            object-position: top center;
            width: 100%;
            height: 100%;
            min-height: inherit;
        }
    }
    </style>\n";

        echo "<style id='rts-typography-css'>
    .hero-title, [data-lang='en'] .hero-title { font-size: {$ht_size}px !important; color: {$ht_color} !important; text-align: {$ht_align} !important; }
    .hero-desc, .hero-desc p { font-size: {$hd_size}px !important; color: {$hd_color} !important; }
    .hero-desc { text-align: {$bd_align} !important; }
    .videos-title, .off-title, .footer-title { font-size: {$st_size}px !important; color: {$st_color} !important; text-align: {$st_align} !important; }
    .ap-hero-title, .pm-hero-title, .ac-hero-title, .rt-hero-title { font-size: {$pt_size}px !important; color: {$pt_color} !important; }
    .ap-bio-col p, .pm-hero-body p, .rt-desc-text p, .ap-quote-sub { font-size: {$bd_size}px !important; color: {$bd_color} !important; text-align: {$bd_align} !important; }
    .sec-eyebrow, .pm-eyebrow, .ac-eyebrow, .rt-eyebrow, .off-eyebrow { font-size: {$ey_size}px !important; color: {$ey_color} !important; }
    .sb-nav ul li a { font-size: {$nv_size}px !important; color: {$nv_color} !important; }
    </style>\n";
}
add_action('wp_head', 'rts_customizer_css');

// ── ALIGNMENT OVERRIDES CSS ──
function rts_alignment_css() {
    $a = function($key) { $v = get_theme_mod($key,'inherit'); return $v !== 'inherit' ? $v : null; };
    $rules = array(
        // homepage
        '.hero-title .en-b'          => $a('rts_align_hero_title_en'),
        '.hero-title .ar-b'          => $a('rts_align_hero_title_ar'),
        '.hero-desc .en'             => $a('rts_align_hero_desc_en'),
        '.hero-desc .ar'             => $a('rts_align_hero_desc_ar'),
        '.videos-title .en'          => $a('rts_align_videos_title_en'),
        '.videos-title .ar'          => $a('rts_align_videos_title_ar'),
        '.off-title .en-b'           => $a('rts_align_off_title_en'),
        '.off-title .ar-b'           => $a('rts_align_off_title_ar'),
        // about
        '.ap-hero-title .en-b'       => $a('rts_align_about_title_en'),
        '.ap-hero-title .ar-b'       => $a('rts_align_about_title_ar'),
        '.ap-tagline-text .en-b'     => $a('rts_align_about_tagline_en'),
        '.ap-tagline-text .ar-b'     => $a('rts_align_about_tagline_ar'),
        '.ap-bio-col .en-b p'        => $a('rts_align_about_bio_en'),
        '.ap-bio-col .ar-b p'        => $a('rts_align_about_bio_ar'),
        '.ap-quote-text .en-b'       => $a('rts_align_about_quote_en'),
        '.ap-quote-text .ar-b'       => $a('rts_align_about_quote_ar'),
        '.ap-mission-text .en-b'     => $a('rts_align_about_mission_en'),
        '.ap-mission-text .ar-b'     => $a('rts_align_about_mission_ar'),
        // philosophy
        '.pm-hero-title .en-b'       => $a('rts_align_pm_title_en'),
        '.pm-hero-title .ar-b'       => $a('rts_align_pm_title_ar'),
        '.pm-hero-body .en-b p'      => $a('rts_align_pm_body_en'),
        '.pm-hero-body .ar-b p'      => $a('rts_align_pm_body_ar'),
        // academy
        '.ac-hero-title .en-b'       => $a('rts_align_ac_title_en'),
        '.ac-hero-title .ar-b'       => $a('rts_align_ac_title_ar'),
        '.ac-hero-body .en-b p'      => $a('rts_align_ac_body_en'),
        '.ac-hero-body .ar-b p'      => $a('rts_align_ac_body_ar'),
        // retreats
        '.rt-hero-title .en-b'       => $a('rts_align_rt_title_en'),
        '.rt-hero-title .ar-b'       => $a('rts_align_rt_title_ar'),
        '.rt-desc-text .en-b p'      => $a('rts_align_rt_body_en'),
        '.rt-desc-text .ar-b p'      => $a('rts_align_rt_body_ar'),
    );
    $css = '';
    foreach ($rules as $selector => $value) {
        if ($value) $css .= "{$selector}{text-align:{$value}!important;}";
    }
    // Min heights
    $mh = array(
        '.hero-r'          => intval(get_theme_mod('rts_h_hero_img_desk',500)) . 'px',
        '.ap-hero-r'       => intval(get_theme_mod('rts_h_about_img_desk',500)) . 'px',
        '.ap-pull-r'       => intval(get_theme_mod('rts_h_about_pull_desk',400)) . 'px',
        '.pm-hero-r'       => intval(get_theme_mod('rts_h_pm_img_desk',500)) . 'px',
        '.ac-hero-r'       => intval(get_theme_mod('rts_h_ac_img_desk',500)) . 'px',
        '.ac-branch-card'  => intval(get_theme_mod('rts_h_ac_branch_desk',440)) . 'px',
        '.rt-hero-r'       => intval(get_theme_mod('rts_h_rt_img_desk',500)) . 'px',
        '.rt-closing'      => intval(get_theme_mod('rts_h_rt_closing_desk',220)) . 'px',
        '.video-card'      => intval(get_theme_mod('rts_h_hero_video_desk',200)) . 'px',
        '.ls-video-container' => intval(get_theme_mod('rts_h_ls_video_desk',480)) . 'px',
    );
    foreach ($mh as $sel => $val) {
        $css .= "{$sel}{min-height:{$val};}";
    }
    // Mobile heights
    $mob_hero  = intval(get_theme_mod('rts_h_hero_img_mob',80));
    $mob_about = intval(get_theme_mod('rts_h_about_img_mob',85));
    $mob_pm    = intval(get_theme_mod('rts_h_pm_img_mob',70));
    $css .= "@media(max-width:768px){.hero-r{min-height:{$mob_hero}vw}.ap-hero-r{min-height:{$mob_about}vw}.pm-hero-r,.ac-hero-r,.rt-hero-r{min-height:{$mob_pm}vw}}";

    if ($css) echo "<style id='rts-overrides-css'>{$css}</style>\n";
}
add_action('wp_head', 'rts_alignment_css');

// ── MEDIA ROW SHORTCODE [rts_media_row id="1"] ──
function rts_media_row_shortcode($atts) {
    $atts = shortcode_atts(array('id'=>'1'), $atts);
    $row = intval($atts['id']);
    $title_en = get_theme_mod("rts_mr_{$row}_title_en",'');
    $title_ar = get_theme_mod("rts_mr_{$row}_title_ar",'');
    $out = '<div class="rts-media-row-wrap">';
    if ($title_en || $title_ar) {
        $out .= '<div class="rts-mr-title">';
        if ($title_en) $out .= '<span class="en-b">' . esc_html($title_en) . '</span>';
        if ($title_ar) $out .= '<span class="ar-b">' . esc_html($title_ar) . '</span>';
        $out .= '</div>';
    }
    $out .= '<div class="rts-media-row">';
    for ($col = 1; $col <= 4; $col++) {
        $thumb = get_theme_mod("rts_mr_{$row}_{$col}_thumb",'');
        $url   = get_theme_mod("rts_mr_{$row}_{$col}_url",'');
        $t_en  = get_theme_mod("rts_mr_{$row}_{$col}_title_en",'');
        $t_ar  = get_theme_mod("rts_mr_{$row}_{$col}_title_ar",'');
        if (!$thumb && !$t_en) continue;
        $is_video = $url && (strpos($url,'youtube')!==false || strpos($url,'vimeo')!==false || substr($url,-4)==='.mp4');
        $out .= '<div class="rts-mr-item' . ($is_video ? ' rts-mr-video' : '') . '">';
        if ($url) $out .= '<a href="' . esc_url($url) . '" ' . ($is_video ? 'data-video="' . esc_url($url) . '" onclick="openVideo(this);return false;"' : '') . '>';
        if ($thumb) $out .= '<img src="' . esc_url($thumb) . '" alt="" class="rts-mr-thumb">';
        if ($is_video) $out .= '<div class="rts-mr-play"><svg viewBox="0 0 24 24" fill="white" width="32" height="32"><circle cx="12" cy="12" r="12" fill="rgba(0,0,0,0.5)"/><polygon points="10,8 16,12 10,16" fill="white"/></svg></div>';
        if ($url) $out .= '</a>';
        if ($t_en || $t_ar) {
            $out .= '<div class="rts-mr-item-title">';
            if ($t_en) $out .= '<span class="en">' . esc_html($t_en) . '</span>';
            if ($t_ar) $out .= '<span class="ar">' . esc_html($t_ar) . '</span>';
            $out .= '</div>';
        }
        $out .= '</div>';
    }
    $out .= '</div></div>';
    return $out;
}
add_shortcode('rts_media_row', 'rts_media_row_shortcode');

// ── GALLERY SHORTCODE [rts_gallery block="1"] ──
function rts_gallery_shortcode($atts) {
    $atts  = shortcode_atts(array('block'=>'1'), $atts);
    $block = intval($atts['block']);
    $title = get_theme_mod("rts_gallery_block_{$block}_title",'');
    $out = '<div class="rts-gallery-block">';
    if ($title) $out .= '<div class="rts-gallery-block-title">' . esc_html($title) . '</div>';
    $out .= '<div class="rts-gallery-grid">';
    for ($item = 1; $item <= 9; $item++) {
        $img  = get_theme_mod("rts_gallery_{$block}_{$item}_img",'');
        $url  = get_theme_mod("rts_gallery_{$block}_{$item}_url",'');
        $type = get_theme_mod("rts_gallery_{$block}_{$item}_type",'image');
        if (!$img) continue;
        $is_video = ($type === 'video');
        $out .= '<div class="rts-gallery-item">';
        if ($url) $out .= '<a href="' . esc_url($url) . '" ' . ($is_video ? 'data-video="' . esc_url($url) . '" onclick="openVideo(this);return false;"' : 'target="_blank"') . '>';
        $out .= '<img src="' . esc_url($img) . '" alt="" class="rts-gallery-img">';
        if ($is_video) $out .= '<div class="rts-gallery-play"><svg viewBox="0 0 24 24" width="28" height="28"><circle cx="12" cy="12" r="12" fill="rgba(0,0,0,0.55)"/><polygon points="10,8 16,12 10,16" fill="white"/></svg></div>';
        if ($url) $out .= '</a>';
        $out .= '</div>';
    }
    $out .= '</div></div>';
    return $out;
}
add_shortcode('rts_gallery', 'rts_gallery_shortcode');


// Remove admin bar on frontend
add_filter('show_admin_bar', '__return_false');

// Load customizer only when needed
add_action('customize_register', 'rts_load_customizer');
function rts_load_customizer($wp_customize) {
    require_once get_template_directory() . '/customizer.php';
    rts_customizer($wp_customize);
}

// Force our templates for Tutor LMS
add_filter('template_include', 'rts_tutor_template', 99);
function rts_tutor_template($template) {
    if (is_singular('courses')) {
        $custom = get_template_directory() . '/single-course.php';
        if (file_exists($custom)) return $custom;
    }
    if (is_singular('lesson')) {
        $custom = get_template_directory() . '/tutor/single-lesson.php';
        if (file_exists($custom)) return $custom;
    }
    return $template;
}

// Remove Tutor LMS default styles on course pages
add_action('wp_enqueue_scripts', 'rts_remove_tutor_styles', 100);
function rts_remove_tutor_styles() {
    if (is_singular('courses') || is_singular('lesson')) {
        wp_dequeue_style('tutor-front');
        wp_dequeue_style('tutor-course');
    }
}
