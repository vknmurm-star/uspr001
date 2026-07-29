<?php
/**
 * USPR Modern Theme Functions
 */

// Theme setup
function uspr_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'
    ]);
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 80,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');

    register_nav_menus([
        'primary' => __('Главное меню', 'uspr-modern'),
    ]);
}
add_action('after_setup_theme', 'uspr_setup');

// Enqueue styles and scripts
function uspr_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'uspr-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Open+Sans:wght@400;500;600&display=swap',
        [],
        null
    );

    // Theme stylesheet
    wp_enqueue_style(
        'uspr-style',
        get_stylesheet_uri(),
        [],
        '1.0.0'
    );

    // Navigation script
    wp_enqueue_script(
        'uspr-navigation',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0.0',
        true
    );

    // Pass theme URI to JS
    wp_localize_script('uspr-navigation', 'usprScreenReaderText', [
        'expand'   => __('Открыть меню', 'uspr-modern'),
        'collapse' => __('Закрыть меню', 'uspr-modern'),
    ]);
}
add_action('wp_enqueue_scripts', 'uspr_enqueue_assets');

// Add lazy loading to images
function uspr_add_lazy_loading($content) {
    if (!is_admin()) {
        $content = str_replace('<img ', '<img loading="lazy" ', $content);
    }
    return $content;
}
add_filter('the_content', 'uspr_add_lazy_loading', 10);

// Improve image alt texts from media library
function uspr_ensure_alt_text($attr, $attachment) {
    if (empty($attr['alt']) && $attachment) {
        $alt = get_post_meta($attachment->ID, '_wp_attachment_image_alt', true);
        if (!empty($alt)) {
            $attr['alt'] = $alt;
        } else {
            $attr['alt'] = get_the_title($attachment->ID);
        }
    }
    return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'uspr_ensure_alt_text', 10, 2);

// Widgets area
function uspr_widgets_init() {
    register_sidebar([
        'name'          => __('Сайдбар', 'uspr-modern'),
        'id'            => 'sidebar-1',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'uspr_widgets_init');

// Remove old theme scripts and styles if parent theme was active
function uspr_remove_old_assets() {
    if (!is_admin()) {
        wp_dequeue_style('art-style');
        wp_deregister_style('art-style');
    }
}
add_action('wp_enqueue_scripts', 'uspr_remove_old_assets', 20);

// Add skip link
function uspr_skip_link() {
    echo '<a class="skip-link screen-reader-text" href="#primary">' .
        __('Перейти к содержанию', 'uspr-modern') . '</a>';
}
