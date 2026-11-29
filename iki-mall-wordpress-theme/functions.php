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
        "footer_shop" => __("Footer Shop Links", "iki-mall"),
        "footer_help" => __("Footer Help Links", "iki-mall"),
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
        wp_localize_script("iki-app", "ikiMallTheme", array("themeUrl" => get_template_directory_uri(), "ajaxUrl" => admin_url("admin-ajax.php"), "contactNonce" => wp_create_nonce("iki_mall_contact"), "restUrl" => rest_url("iki-mall/v1/")));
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


/** WooCommerce catalogue importer for the bundled IKI products JSON. */
function iki_mall_add_catalogue_import_page() {
    if (class_exists("WooCommerce")) {
        add_submenu_page("woocommerce", __("Import IKI Mall Catalogue", "iki-mall"), __("Import IKI Mall Catalogue", "iki-mall"), "manage_woocommerce", "iki-mall-import", "iki_mall_render_catalogue_import_page");
    }
}
add_action("admin_menu", "iki_mall_add_catalogue_import_page");

function iki_mall_catalogue_data() {
    $file = get_template_directory() . "/data/products.json";
    if (!file_exists($file) || !is_readable($file)) { return new WP_Error("iki_data_missing", __("The bundled data/products.json file is missing. Rebuild the theme ZIP so the data archive is extracted.", "iki-mall")); }
    $decoded = json_decode(file_get_contents($file), true);
    if (json_last_error() !== JSON_ERROR_NONE) { return new WP_Error("iki_data_invalid", __("The bundled products JSON file could not be read.", "iki-mall")); }
    if (isset($decoded["products"]) && is_array($decoded["products"])) { $decoded = $decoded["products"]; }
    elseif (isset($decoded["items"]) && is_array($decoded["items"])) { $decoded = $decoded["items"]; }
    if (!is_array($decoded)) { return new WP_Error("iki_data_invalid", __("The products file does not contain a product list.", "iki-mall")); }
    return $decoded;
}

function iki_mall_render_catalogue_import_page() {
    if (!current_user_can("manage_woocommerce")) { return; }
    $products = iki_mall_catalogue_data();
    echo '<div class="wrap"><h1>' . esc_html__("Import IKI Mall Catalogue", "iki-mall") . '</h1>';
    if (is_wp_error($products)) {
        echo '<div class="notice notice-error"><p>' . esc_html($products->get_error_message()) . '</p></div>';
    } else {
        echo '<p>' . esc_html(sprintf(__("%d products are ready to import into WooCommerce.", "iki-mall"), count($products))) . '</p>';
        echo '<p>' . esc_html__("Upload the original image assets into the theme /assets/ folder before importing if you want product images attached automatically.", "iki-mall") . '</p>';
        echo '<form method="post" action="' . esc_url(admin_url("admin-post.php")) . '">';
        echo '<input type="hidden" name="action" value="iki_mall_import_products">';
        wp_nonce_field("iki_mall_import_products");
        submit_button(__("Import / Update Products", "iki-mall"));
        echo '</form>';
    }
    if (isset($_GET["iki_imported"])) {
        echo '<div class="notice notice-success"><p>' . esc_html(sprintf(__("Catalogue import finished: %d products imported or updated.", "iki-mall"), absint($_GET["iki_imported"]))) . '</p></div>';
    }
    echo '</div>';
}

function iki_mall_import_products() {
    if (!current_user_can("manage_woocommerce")) { wp_die(esc_html__("You are not allowed to import products.", "iki-mall")); }
    check_admin_referer("iki_mall_import_products");
    if (!class_exists("WooCommerce")) { wp_die(esc_html__("WooCommerce must be active before importing products.", "iki-mall")); }
    $items = iki_mall_catalogue_data();
    if (is_wp_error($items)) { wp_die(esc_html($items->get_error_message())); }

    $imported = 0;
    foreach ($items as $item) {
        if (!is_array($item) || empty($item["name"])) { continue; }
        $slug = !empty($item["slug"]) ? sanitize_title($item["slug"]) : sanitize_title($item["name"]);
        if (!$slug) { continue; }
        $existing = get_page_by_path($slug, OBJECT, "product");
        $product = $existing ? wc_get_product($existing->ID) : new WC_Product_Simple();
        if (!$product) { $product = new WC_Product_Simple(); }

        $price = isset($item["price"]) ? wc_format_decimal($item["price"]) : "";
        $regular = isset($item["regular_price"]) ? wc_format_decimal($item["regular_price"]) : $price;
        $sale = isset($item["sale_price"]) ? wc_format_decimal($item["sale_price"]) : "";
        if ($sale === "" && $regular !== "" && $price !== "" && (float) $price < (float) $regular) { $sale = $price; }
        if ($regular === "" && $price !== "") { $regular = $price; }

        $product->set_name(sanitize_text_field($item["name"]));
        $product->set_slug($slug);
        $product->set_status("publish");
        $product->set_catalog_visibility("visible");
        $product->set_description(isset($item["description"]) ? wp_kses_post($item["description"]) : "");
        $product->set_short_description(isset($item["short"]) ? wp_kses_post($item["short"]) : (isset($item["short_description"]) ? wp_kses_post($item["short_description"]) : ""));
        if ($regular !== "") { $product->set_regular_price($regular); }
        $product->set_sale_price($sale);
        $product->set_price($sale !== "" ? $sale : $regular);
        $product->set_manage_stock(false);
        $in_stock = !isset($item["in_stock"]) || filter_var($item["in_stock"], FILTER_VALIDATE_BOOLEAN);
        $product->set_stock_status($in_stock ? "instock" : "outofstock");
        if (!empty($item["sku"])) {
            $sku = sanitize_text_field($item["sku"]);
            $sku_owner = wc_get_product_id_by_sku($sku);
            if (!$sku_owner || (int) $sku_owner === (int) $product->get_id()) { $product->set_sku($sku); }
        }
        $product->set_reviews_allowed(true);

        $category_names = array();
        if (!empty($item["category"]) && is_string($item["category"])) { $category_names[] = $item["category"]; }
        if (!empty($item["categories"]) && is_array($item["categories"])) {
            foreach ($item["categories"] as $category) {
                $category_names[] = is_array($category) ? ($category["name"] ?? "") : $category;
            }
        }
        $term_ids = array();
        foreach (array_unique(array_filter($category_names)) as $category_name) {
            $term = term_exists($category_name, "product_cat");
            if (!$term) { $term = wp_insert_term(sanitize_text_field($category_name), "product_cat"); }
            if (!is_wp_error($term)) { $term_ids[] = (int) (is_array($term) ? $term["term_id"] : $term); }
        }
        if ($term_ids) { $product->set_category_ids(array_values(array_unique($term_ids))); }
        $product_id = $product->save();

        if ($product_id && !$product->get_image_id() && (!empty($item["image"]) || !empty($item["image_url"]) || !empty($item["thumbnail"]))) {
            $image_value = $item["image"] ?? $item["image_url"] ?? $item["thumbnail"];
            $image = is_array($image_value) ? ($image_value["url"] ?? $image_value["src"] ?? "") : $image_value;
            if (is_string($image) && !preg_match("#^https?://#i", $image) && !file_exists(get_template_directory() . "/" . ltrim($image, "/"))) {
                $manifest_file = get_template_directory() . "/data/assets.json";
                if (file_exists($manifest_file)) {
                    $manifest = json_decode(file_get_contents($manifest_file), true);
                    if (is_array($manifest) && isset($manifest[$image])) {
                        $mapped = $manifest[$image];
                        $image = is_array($mapped) ? ($mapped["url"] ?? $mapped["src"] ?? $mapped["path"] ?? "") : $mapped;
                    }
                }
            }
            $image_id = 0;
            if (is_string($image) && preg_match("#^https?://#i", $image)) {
                require_once ABSPATH . "wp-admin/includes/media.php";
                require_once ABSPATH . "wp-admin/includes/file.php";
                require_once ABSPATH . "wp-admin/includes/image.php";
                $sideloaded = media_sideload_image(esc_url_raw($image), $product_id, null, "id");
                if (!is_wp_error($sideloaded)) { $image_id = (int) $sideloaded; }
            } elseif (is_string($image)) {
                $relative = ltrim(str_replace("../", "", str_replace(chr(92), "/", $image)), "/");
                $file = wp_normalize_path(get_template_directory() . "/" . $relative);
                $theme_dir = trailingslashit(wp_normalize_path(get_template_directory()));
                if (strpos($file, $theme_dir) === 0 && file_exists($file)) {
                    require_once ABSPATH . "wp-admin/includes/image.php";
                    $type = wp_check_filetype(basename($file), null);
                    $attachment_id = wp_insert_attachment(array("post_mime_type" => $type["type"], "post_title" => sanitize_file_name(pathinfo($file, PATHINFO_FILENAME)), "post_status" => "inherit"), $file, $product_id);
                    if (!is_wp_error($attachment_id) && $attachment_id) {
                        wp_update_attachment_metadata($attachment_id, wp_generate_attachment_metadata($attachment_id, $file));
                        $image_id = (int) $attachment_id;
                    }
                }
            }
            if ($image_id) { $product->set_image_id($image_id); $product->save(); }
        }
        $imported++;
    }
    wp_safe_redirect(add_query_arg("iki_imported", $imported, admin_url("admin.php?page=iki-mall-import")));
    exit;
}
add_action("admin_post_iki_mall_import_products", "iki_mall_import_products");


/** Public read-only lookup used to map IKI JSON slugs to real WooCommerce product IDs. */
function iki_mall_register_product_lookup_route() {
    register_rest_route("iki-mall/v1", "/product/(?P<slug>[a-z0-9-]+)", array(
        "methods" => "GET",
        "callback" => function($request) {
            $slug = sanitize_title($request["slug"]);
            if (!function_exists("wc_get_product")) { return new WP_Error("iki_woocommerce_missing", __("WooCommerce is not active.", "iki-mall"), array("status" => 503)); }
            $post = get_page_by_path($slug, OBJECT, "product");
            if (!$post) { return new WP_Error("iki_product_not_found", __("Product not found.", "iki-mall"), array("status" => 404)); }
            $product = wc_get_product($post->ID);
            if (!$product) { return new WP_Error("iki_product_unavailable", __("Product is unavailable.", "iki-mall"), array("status" => 404)); }
            return array("id" => $product->get_id(), "permalink" => get_permalink($product->get_id()));
        },
        "permission_callback" => "__return_true",
    ));
}
add_action("rest_api_init", "iki_mall_register_product_lookup_route");
