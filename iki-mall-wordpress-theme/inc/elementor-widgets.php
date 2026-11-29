<?php
if (!defined("ABSPATH")) { exit; }

class IKI_Mall_Elementor_Section_Widget extends \Elementor\Widget_Base {
    public function get_name() { return "iki-mall-section"; }
    public function get_title() { return __("IKI Editorial Section", "iki-mall"); }
    public function get_icon() { return "eicon-banner"; }
    public function get_categories() { return array("iki-mall"); }
    public function get_keywords() { return array("iki", "editorial", "banner", "content"); }

    protected function register_controls() {
        $this->start_controls_section("content_section", array("label" => __("Content", "iki-mall")));
        $this->add_control("eyebrow", array("label" => __("Eyebrow", "iki-mall"), "type" => \Elementor\Controls_Manager::TEXT, "default" => "IKI MALL"));
        $this->add_control("heading", array("label" => __("Heading", "iki-mall"), "type" => \Elementor\Controls_Manager::TEXT, "default" => __("Quality for everyday life", "iki-mall")));
        $this->add_control("body", array("label" => __("Description", "iki-mall"), "type" => \Elementor\Controls_Manager::WYSIWYG, "default" => __("Write your section content here.", "iki-mall")));
        $this->add_control("image", array("label" => __("Image", "iki-mall"), "type" => \Elementor\Controls_Manager::MEDIA, "default" => array("url" => "")));
        $this->add_control("button_text", array("label" => __("Button text", "iki-mall"), "type" => \Elementor\Controls_Manager::TEXT, "default" => __("Explore", "iki-mall")));
        $this->add_control("button_link", array("label" => __("Button link", "iki-mall"), "type" => \Elementor\Controls_Manager::URL, "placeholder" => "https://"));
        $this->end_controls_section();

        $this->start_controls_section("style_section", array("label" => __("Style", "iki-mall"), "tab" => \Elementor\Controls_Manager::TAB_STYLE));
        $this->add_control("section_background", array("label" => __("Background", "iki-mall"), "type" => \Elementor\Controls_Manager::COLOR, "selectors" => array("{{WRAPPER}} .iki-elementor-section" => "background-color: {{VALUE}};")));
        $this->add_control("heading_color", array("label" => __("Heading color", "iki-mall"), "type" => \Elementor\Controls_Manager::COLOR, "selectors" => array("{{WRAPPER}} .iki-elementor-section h2" => "color: {{VALUE}};")));
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $link = !empty($s["button_link"]["url"]) ? $s["button_link"]["url"] : "";
        $target = !empty($s["button_link"]["is_external"]) ? ' target="_blank" rel="noopener"' : "";
        echo '<section class="iki-elementor-section" style="padding:clamp(48px,7vw,100px) 24px"><div class="iki-elementor-inner" style="max-width:1200px;margin:auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,360px),1fr));gap:48px;align-items:center">';
        echo '<div class="iki-elementor-copy">';
        if (!empty($s["eyebrow"])) { echo '<span class="eyebrow">' . esc_html($s["eyebrow"]) . '</span>'; }
        if (!empty($s["heading"])) { echo '<h2>' . esc_html($s["heading"]) . '</h2>'; }
        if (!empty($s["body"])) { echo '<div class="iki-elementor-body">' . wp_kses_post($s["body"]) . '</div>'; }
        if (!empty($s["button_text"]) && $link) { echo '<a class="btn" href="' . esc_url($link) . '"' . $target . '><span class="flip"><b class="f1">' . esc_html($s["button_text"]) . '</b><b class="f2">' . esc_html($s["button_text"]) . '</b></span></a>'; }
        echo '</div>';
        if (!empty($s["image"]["url"])) { echo '<figure class="iki-elementor-image" style="margin:0"><img src="' . esc_url($s["image"]["url"]) . '" alt="' . esc_attr($s["heading"]) . '" style="width:100%;height:auto;display:block;object-fit:cover"></figure>'; }
        echo '</div></section>';
    }
}

class IKI_Mall_Elementor_Products_Widget extends \Elementor\Widget_Base {
    public function get_name() { return "iki-mall-products"; }
    public function get_title() { return __("IKI WooCommerce Products", "iki-mall"); }
    public function get_icon() { return "eicon-products"; }
    public function get_categories() { return array("iki-mall"); }
    public function get_keywords() { return array("iki", "woocommerce", "products", "shop"); }

    protected function register_controls() {
        $this->start_controls_section("products_section", array("label" => __("Products", "iki-mall")));
        $this->add_control("eyebrow", array("label" => __("Eyebrow", "iki-mall"), "type" => \Elementor\Controls_Manager::TEXT, "default" => "BEST SELLERS"));
        $this->add_control("heading", array("label" => __("Heading", "iki-mall"), "type" => \Elementor\Controls_Manager::TEXT, "default" => "Loved across Pakistan"));
        $this->add_control("description", array("label" => __("Description", "iki-mall"), "type" => \Elementor\Controls_Manager::TEXTAREA));
        $this->add_control("limit", array("label" => __("Products to show", "iki-mall"), "type" => \Elementor\Controls_Manager::NUMBER, "min" => 1, "max" => 24, "default" => 8));
        $this->add_control("columns", array("label" => __("Columns", "iki-mall"), "type" => \Elementor\Controls_Manager::SELECT, "default" => "4", "options" => array("2" => "2", "3" => "3", "4" => "4", "5" => "5")));
        $this->add_control("orderby", array("label" => __("Order by", "iki-mall"), "type" => \Elementor\Controls_Manager::SELECT, "default" => "date", "options" => array("date" => "Newest", "popularity" => "Popularity", "rating" => "Rating", "price" => "Price", "rand" => "Random")));
        $this->add_control("category", array("label" => __("Product category slug (optional)", "iki-mall"), "type" => \Elementor\Controls_Manager::TEXT));
        $this->end_controls_section();
    }

    protected function render() {
        if (!class_exists("WooCommerce")) {
            echo '<p>' . esc_html__("Please install and activate WooCommerce to display products.", "iki-mall") . '</p>';
            return;
        }
        $s = $this->get_settings_for_display();
        $args = array(
            "status" => "publish",
            "limit" => max(1, min(24, absint($s["limit"] ?? 8))),
            "orderby" => sanitize_key($s["orderby"] ?? "date"),
            "order" => "DESC",
            "return" => "objects",
        );
        if (!empty($s["category"])) { $args["category"] = array(sanitize_title($s["category"])); }
        $products = wc_get_products($args);
        $columns = max(2, min(5, absint($s["columns"] ?? 4)));
        echo '<section class="iki-el-products"><div class="wrap">';
        if (!empty($s["eyebrow"]) || !empty($s["heading"]) || !empty($s["description"])) {
            echo '<div class="sec-head reveal">';
            if (!empty($s["eyebrow"])) { echo '<span class="eyebrow">' . esc_html($s["eyebrow"]) . '</span>'; }
            if (!empty($s["heading"])) { echo '<h2>' . esc_html($s["heading"]) . '</h2>'; }
            if (!empty($s["description"])) { echo '<p>' . esc_html($s["description"]) . '</p>'; }
            echo '</div>';
        }
        if ($products) {
            echo '<div class="grid" style="--iki-product-columns:' . esc_attr($columns) . ';">';
            foreach ($products as $product) {
                if (!$product instanceof \WC_Product) { continue; }
                $url = get_permalink($product->get_id());
                $image = $product->get_image("woocommerce_thumbnail", array("loading" => "lazy"));
                echo '<article class="pcard"><a href="' . esc_url($url) . '"><div class="pi">' . $image . '</div><div class="pb">';
                echo '<h3>' . esc_html($product->get_name()) . '</h3>';
                echo '<div class="price">' . wp_kses_post($product->get_price_html()) . '</div>';
                if ($product->get_average_rating()) { echo '<span class="stars" aria-label="' . esc_attr(sprintf(__("%s out of 5 stars", "iki-mall"), $product->get_average_rating())) . '">' . esc_html(str_repeat("★", (int) round((float) $product->get_average_rating()))) . '</span>'; }
                echo '</div></a></article>';
            }
            echo '</div>';
        } else {
            echo '<p>' . esc_html__("No products are available yet.", "iki-mall") . '</p>';
        }
        echo '</div></section>';
    }
}
