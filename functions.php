<?php
// Support pour le titre dynamique
add_theme_support('title-tag');

// Support pour les images à la une
add_theme_support('post-thumbnails');

// Support pour les menus
add_theme_support('menus');

// Enregistrement d’un menu principal
function my_custom_theme_menus() {
    register_nav_menus(array(
        'main-menu' => __('Main Menu', 'my-custom-theme'),
    ));
}
add_action('init', 'my_custom_theme_menus');

// Chargement des fichiers CSS/JS
function my_custom_theme_scripts() {
    wp_enqueue_style('my-style', get_stylesheet_uri());
    wp_enqueue_script('my-script', get_template_directory_uri() . '/js/script.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'my_custom_theme_scripts');

function my_custom_theme_widgets_init() {
    register_sidebar(array(
        'name' => __('Sidebar Principale', 'my-custom-theme'),
        'id' => 'sidebar-1',
        'before_widget' => '<div class="widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'my_custom_theme_widgets_init');
