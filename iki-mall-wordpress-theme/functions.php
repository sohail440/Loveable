<?php
/**
 * IKI Mall Theme Functions and definitions
 */
if (!defined("ABSPATH")) { exit; }

function iki_mall_setup() {
    load_theme_textdomain("iki-mall", get_template_directory() . "/languages");
    add_theme_support("title-tag");
    add_theme_support("post-thumbnails");
    add_theme_support("custom-logo", array("height" => 80, "width" => 240, "flex-height" => true, "flex-width" => true));
    add_theme_support("html5", array("search-form", "comment-form", "comment-list", "gallery", "caption", "style", "script"));
    add_theme_support("align-wide");
    add_theme_support("responsive-embeds");
    add_theme_support("elementor");
    add_theme_support("woocommerce");
    add_theme_support("wc-product-gallery-zoom");
    add_theme_support("wc-product-gallery-lightbox");
    add_theme_support("wc-product-gallery-slider");
    register_nav_menus(array(
        "primary" => __("Primary Menu", "iki-mall"),
        "footer"  => __("Footer Menu", "iki-mall"),
    ));
}
add_action("after_setup_theme", "iki_mall_setup");

/** Fallback navigation when no primary menu has been assigned yet. */
function iki_mall_primary_menu_fallback() {
    $items = array(
        "Home" => home_url("/"),
        "Shop" => function_exists("wc_get_page_permalink") ? wc_get_page_permalink("shop") : home_url("/shop/"),
        "About" => home_url("/about/"),
        "Contact" => home_url("/contact/"),
    );
    foreach ($items as $label => $url) {
        echo '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
    }
}


function iki_mall_scripts() {
    wp_enqueue_style(
        "iki-fonts",
        "https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400&family=Fragment+Mono&display=swap",
        array(), null
    );
    wp_enqueue_style("iki-style", get_stylesheet_uri(), array(), wp_get_theme()->get("Version"));
    $app = get_template_directory() . "/assets/js/app.js";
    if (file_exists($app) && !is_admin()) {
        wp_enqueue_script("iki-app", get_template_directory_uri() . "/assets/js/app.js", array(), filemtime($app), false);
        wp_localize_script("iki-app", "ikiMallTheme", array("themeUrl" => get_template_directory_uri(), "ajaxUrl" => admin_url("admin-ajax.php"), "contactNonce" => wp_create_nonce("iki_mall_contact")));
    }
}
add_action("wp_enqueue_scripts", "iki_mall_scripts");

/**
 * Elementor pages use the regular theme header/footer and Elementor's content.
 * Original IKI page templates remain the fallback until a page is edited with Elementor.
 */
function iki_mall_use_elementor_template($template) {
    if (!did_action("elementor/loaded") || is_admin()) { return $template; }
    $post_id = get_queried_object_id();
    if (!$post_id || get_post_meta($post_id, "_elementor_edit_mode", true) !== "builder") { return $template; }
    if (!is_singular()) { return $template; }
    $elementor_template = get_template_directory() . "/elementor-canvas.php";
    return file_exists($elementor_template) ? $elementor_template : $template;
}
add_filter("template_include", "iki_mall_use_elementor_template", 99);

/** Register header/footer locations for Elementor Theme Builder. */
function iki_mall_register_elementor_locations($manager) {
    if (method_exists($manager, "register_all_core_location")) {
        $manager->register_all_core_location();
    }
}
add_action("elementor/theme/register_locations", "iki_mall_register_elementor_locations");

/** Load IKI-specific Elementor widgets after Elementor is available. */
function iki_mall_register_elementor_widgets($widgets_manager) {
    $widget_file = get_template_directory() . "/inc/elementor-widgets.php";
    if (file_exists($widget_file)) {
        require_once $widget_file;
        if (class_exists("IKI_Mall_Elementor_Section_Widget")) {
            $widgets_manager->register(new IKI_Mall_Elementor_Section_Widget());
        }
        if (class_exists("IKI_Mall_Elementor_Products_Widget")) {
            $widgets_manager->register(new IKI_Mall_Elementor_Products_Widget());
        }
        $home_widget_file = get_template_directory() . "/inc/elementor-home-widgets.php";
        if (file_exists($home_widget_file)) {
            require_once $home_widget_file;
            $home_widgets = array(
                "IKI_Mall_Elementor_Hero_Widget",
                "IKI_Mall_Elementor_Marquee_Widget",
                "IKI_Mall_Elementor_Category_Cards_Widget",
                "IKI_Mall_Elementor_Offer_Widget",
                "IKI_Mall_Elementor_Stats_Widget",
                "IKI_Mall_Elementor_Testimonials_Widget",
                "IKI_Mall_Elementor_Membership_Widget",
                "IKI_Mall_Elementor_Blog_Widget",
                "IKI_Mall_Elementor_Why_Widget",
                "IKI_Mall_Elementor_Instagram_Widget",
            );
            foreach ($home_widgets as $home_widget) {
                if (class_exists($home_widget)) {
                    $widgets_manager->register(new $home_widget());
                }
            }
        }
    }
}
add_action("elementor/widgets/register", "iki_mall_register_elementor_widgets");

function iki_mall_elementor_category($elements_manager) {
    $elements_manager->add_category("iki-mall", array(
        "title" => __("IKI Mall", "iki-mall"),
        "icon" => "fa fa-shopping-bag",
    ));
}
add_action("elementor/elements/categories_registered", "iki_mall_elementor_category");

/** Secure WordPress AJAX endpoint for the public contact form. */
function iki_mall_handle_contact_form() {
    check_ajax_referer("iki_mall_contact", "nonce");
    $name = isset($_POST["name"]) ? sanitize_text_field(wp_unslash($_POST["name"])) : "";
    $email = isset($_POST["email"]) ? sanitize_email(wp_unslash($_POST["email"])) : "";
    $subject = isset($_POST["subject"]) ? sanitize_text_field(wp_unslash($_POST["subject"])) : "";
    $message = isset($_POST["message"]) ? sanitize_textarea_field(wp_unslash($_POST["message"])) : "";
    if (strlen($name) < 2 || strlen($message) < 5 || ($email && !is_email($email))) {
        wp_send_json_error(array("message" => __("Please enter a valid name, email and message.", "iki-mall")), 422);
    }
    $to = get_option("admin_email");
    $mail_subject = $subject ? $subject : sprintf(__("Website enquiry from %s", "iki-mall"), $name);
    $body = "Name: " . $name . "\\nEmail: " . ($email ?: "Not provided") . "\\n\\n" . $message;
    $headers = $email ? array("Reply-To: " . $name . " <" . $email . ">") : array();
    if (!$to || !wp_mail($to, $mail_subject, $body, $headers)) {
        wp_send_json_error(array("message" => __("The message could not be sent. Please try again later.", "iki-mall")), 500);
    }
    wp_send_json_success(array("message" => __("Message sent successfully.", "iki-mall")));
}
add_action("wp_ajax_iki_mall_contact", "iki_mall_handle_contact_form");
add_action("wp_ajax_nopriv_iki_mall_contact", "iki_mall_handle_contact_form");
