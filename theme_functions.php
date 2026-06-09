<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Theme Support
function rts_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('woocommerce');
    
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'returntoself'),
        'footer'  => __('Footer Menu', 'returntoself'),
    ));
}
add_action('after_setup_theme', 'rts_theme_setup');

// Enqueue Scripts and Styles
function rts_enqueue_assets() {
    $version = '5.0'; // Update this to break GoDaddy cache
    
    wp_enqueue_style('rts-main-style', get_template_directory_uri() . '/assets/main.css', array(), $version);
    wp_enqueue_script('rts-main-js', get_template_directory_uri() . '/assets/main.js', array(), $version, true);
    
    // Inject Customizer CSS Variables
    $css = ":root { \n";
    $css .= "--cream: " . get_theme_mod('rts_color_cream', '#F4EFE6') . ";\n";
    $css .= "--cream2: " . get_theme_mod('rts_color_cream2', '#EDE7DA') . ";\n";
    $css .= "--cream3: " . get_theme_mod('rts_color_cream3', '#E8E0D0') . ";\n";
    $css .= "--text-dark: " . get_theme_mod('rts_color_text', '#2C2018') . ";\n";
    $css .= "--text-medium: " . get_theme_mod('rts_color_text_m', '#5A4838') . ";\n";
    $css .= "--text-light: " . get_theme_mod('rts_color_text_l', '#9A8A78') . ";\n";
    $css .= "--warm: " . get_theme_mod('rts_color_warm', '#8C7A66') . ";\n";
    $css .= "--rust: " . get_theme_mod('rts_color_rust', '#C87858') . ";\n";
    $css .= "--sage: " . get_theme_mod('rts_color_sage', '#8A9888') . ";\n";
    $css .= "--taupe: " . get_theme_mod('rts_color_taupe', '#B4ACA0') . ";\n";
    $css .= "--white: " . get_theme_mod('rts_color_white', '#FDFAF5') . ";\n";
    $css .= "--font-serif: " . get_theme_mod('rts_font_serif', '"Cormorant Garamond", serif') . ";\n";
    $css .= "--font-sans: " . get_theme_mod('rts_font_sans', '"Jost", sans-serif') . ";\n";
    $css .= "--font-ar: " . get_theme_mod('rts_font_ar', '"Noto Naskh Arabic", serif') . ";\n";
    $css .= "}";
    wp_add_inline_style('rts-main-style', $css);
}
add_action('wp_enqueue_scripts', 'rts_enqueue_assets');

// Load Customizer Logic
require get_template_directory() . '/customizer.php';
?>