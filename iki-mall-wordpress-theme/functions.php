<?php
/**
 * IKI Mall Theme Functions and definitions
 */

if (!defined("ABSPATH")) {
    exit; // Exit if accessed directly
}

function iki_mall_setup() {
    add_theme_support("title-tag");
    add_theme_support("post-thumbnails");
    add_theme_support("html5", array("search-form", "comment-form", "comment-list", "gallery", "caption"));
    register_nav_menus(array(
        "primary" => __("Primary Menu", "iki-mall"),
        "footer"  => __("Footer Menu", "iki-mall"),
    ));
}
add_action("after_setup_theme", "iki_mall_setup");

function iki_mall_scripts() {
    // Google Fonts
    wp_enqueue_style(
        "iki-fonts",
        "https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400&family=Fragment+Mono&display=swap",
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style("iki-style", get_stylesheet_uri(), array(), "1.0.0");

    // Main JavaScript
    wp_enqueue_script("iki-app", get_template_directory_uri() . "/assets/js/app.js", array(), "1.0.0", true);
}
add_action("wp_enqueue_scripts", "iki_mall_scripts");
