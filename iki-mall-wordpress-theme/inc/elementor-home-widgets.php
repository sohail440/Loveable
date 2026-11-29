<?php
/**
 * IKI Mall Elementor section widgets.
 * Each section is a separate widget so content can be arranged and edited in Elementor.
 */
if (!defined('ABSPATH')) { exit; }

abstract class IKI_Mall_Elementor_Base extends \Elementor\Widget_Base {
    public function get_categories() { return array('iki-mall'); }
    protected function image_control($id, $label) {
        $this->add_control($id, array('label' => __($label, 'iki-mall'), 'type' => \Elementor\Controls_Manager::MEDIA));
    }
    protected function link_control($id, $label = 'Button link') {
        $this->add_control($id, array('label' => __($label, 'iki-mall'), 'type' => \Elementor\Controls_Manager::URL, 'placeholder' => 'https://'));
    }
    protected function link_attrs($link) {
        $url = !empty($link['url']) ? esc_url($link['url']) : '';
        $target = !empty($link['is_external']) ? ' target="_blank" rel="noopener noreferrer"' : '';
        $nofollow = !empty($link['nofollow']) ? ' rel="nofollow noopener noreferrer"' : '';
        return $url ? ' href="' . $url . '"' . ($target ?: $nofollow) : '';
    }
    protected function button_html($label, $link, $class = 'btn') {
        if (!$label || empty($link['url'])) { return ''; }
        $attrs = $this->link_attrs($link);
        return '<a class="' . esc_attr($class) . '"' . $attrs . '><span class="flip"><b class="f1">' . esc_html($label) . '</b><b class="f2">' . esc_html($label) . '</b></span></a>';
    }
    protected function section_heading($eyebrow, $heading, $body = '') {
        echo '<div class="sec-head">';
        if ($eyebrow) { echo '<span class="eyebrow">' . esc_html($eyebrow) . '</span>'; }
        if ($heading) { echo '<h2>' . esc_html($heading) . '</h2>'; }
        if ($body) { echo '<p>' . wp_kses_post($body) . '</p>'; }
        echo '</div>';
    }
}

class IKI_Mall_Elementor_Hero_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-hero'; }
    public function get_title() { return __('IKI Hero Banner', 'iki-mall'); }
    public function get_icon() { return 'eicon-slider-push'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Hero content', 'iki-mall')));
        $this->add_control('eyebrow', array('label' => __('Eyebrow', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'NEW SEASON'));
        $this->add_control('heading', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Quality for everyday life'));
        $this->add_control('description', array('label' => __('Description', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXTAREA));
        $this->image_control('background', 'Background image');
        $this->image_control('product_image', 'Foreground product image');
        $this->add_control('button_text', array('label' => __('Button text', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Shop Now'));
        $this->link_control('button_link');
        $this->end_controls_section();
        $this->start_controls_section('style', array('label' => __('Style', 'iki-mall'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
        $this->add_control('overlay', array('label' => __('Dark overlay', 'iki-mall'), 'type' => \Elementor\Controls_Manager::SLIDER, 'size_units' => array('%'), 'range' => array('%' => array('min' => 0, 'max' => 80)), 'default' => array('unit' => '%', 'size' => 25)));
        $this->add_control('text_color', array('label' => __('Text color', 'iki-mall'), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#ffffff'));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        $bg = !empty($s['background']['url']) ? esc_url($s['background']['url']) : '';
        $fg = !empty($s['product_image']['url']) ? esc_url($s['product_image']['url']) : '';
        $overlay = isset($s['overlay']['size']) ? max(0, min(80, (float)$s['overlay']['size'])) / 100 : .25;
        $color = !empty($s['text_color']) ? esc_attr($s['text_color']) : '#fff';
        echo '<section class="iki-el-hero" style="--iki-overlay:' . esc_attr($overlay) . ';--iki-hero-text:' . $color . ';' . ($bg ? 'background-image:url(' . $bg . ');' : '') . '">';
        echo '<div class="iki-el-hero__inner"><div class="iki-el-hero__copy">';
        if (!empty($s['eyebrow'])) { echo '<span class="eyebrow">' . esc_html($s['eyebrow']) . '</span>'; }
        if (!empty($s['heading'])) { echo '<h1>' . esc_html($s['heading']) . '</h1>'; }
        if (!empty($s['description'])) { echo '<p>' . esc_html($s['description']) . '</p>'; }
        echo $this->button_html($s['button_text'] ?? '', $s['button_link'] ?? array(), 'btn light');
        echo '</div>';
        if ($fg) { echo '<img class="iki-el-hero__product" src="' . $fg . '" alt="' . esc_attr($s['heading'] ?? '') . '">'; }
        echo '</div></section>';
    }
}

class IKI_Mall_Elementor_Marquee_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-marquee'; }
    public function get_title() { return __('IKI Announcement Marquee', 'iki-mall'); }
    public function get_icon() { return 'eicon-animation-text'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Items', 'iki-mall')));
        $rep = new \Elementor\Repeater();
        $rep->add_control('text', array('label' => __('Announcement', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Free shipping on orders over Rs 5,000'));
        $this->add_control('items', array('label' => __('Announcements', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => array(array('text' => 'Free Shipping on Orders Over Rs 5,000'), array('text' => 'Cash on Delivery Nationwide'), array('text' => 'Easy 7-Day Returns'), array('text' => 'New Arrivals Just Dropped')), 'title_field' => '{{{ text }}}');
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        if (empty($s['items'])) { return; }
        $one = '';
        foreach ($s['items'] as $item) { if (!empty($item['text'])) { $one .= '<span>' . esc_html($item['text']) . '</span><i aria-hidden="true">•</i>'; } }
        if (!$one) { return; }
        echo '<div class="marquee iki-el-marquee" aria-label="' . esc_attr__('Store announcements', 'iki-mall') . '"><div class="track">' . $one . $one . '</div></div>';
    }
}

class IKI_Mall_Elementor_Category_Cards_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-categories'; }
    public function get_title() { return __('IKI Category Cards', 'iki-mall'); }
    public function get_icon() { return 'eicon-gallery-grid'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Categories', 'iki-mall')));
        $this->add_control('heading', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Shop by categories'));
        $rep = new \Elementor\Repeater();
        $rep->add_control('name', array('label' => __('Category name', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'IKI Beauty'));
        $rep->add_control('caption', array('label' => __('Small caption', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT));
        $rep->add_control('image', array('label' => __('Image', 'iki-mall'), 'type' => \Elementor\Controls_Manager::MEDIA));
        $rep->add_control('link', array('label' => __('Link', 'iki-mall'), 'type' => \Elementor\Controls_Manager::URL));
        $this->add_control('items', array('label' => __('Category cards', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => array(array('name' => 'IKI Beauty'), array('name' => 'IKI Tech'), array('name' => 'IKI Fresh')), 'title_field' => '{{{ name }}}'));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="iki-el-categories"><div class="wrap">';
        if (!empty($s['heading'])) { $this->section_heading('', $s['heading']); }
        echo '<div class="iki-el-category-grid">';
        foreach (($s['items'] ?? array()) as $item) {
            $url = !empty($item['link']['url']) ? esc_url($item['link']['url']) : '#';
            $img = !empty($item['image']['url']) ? '<img loading="lazy" src="' . esc_url($item['image']['url']) . '" alt="' . esc_attr($item['name'] ?? '') . '">' : '';
            echo '<a class="iki-el-category" href="' . $url . '">' . $img . '<h3>' . esc_html($item['name'] ?? '') . '</h3>' . (!empty($item['caption']) ? '<span>' . esc_html($item['caption']) . '</span>' : '') . '</a>';
        }
        echo '</div></div></section>';
    }
}

class IKI_Mall_Elementor_Offer_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-offer'; }
    public function get_title() { return __('IKI Promotion Banner', 'iki-mall'); }
    public function get_icon() { return 'eicon-call-to-action'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Promotion', 'iki-mall')));
        $this->add_control('eyebrow', array('label' => __('Eyebrow', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'LIMITED-TIME OFFER'));
        $this->add_control('heading', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '50% Off'));
        $this->add_control('description', array('label' => __('Description', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Select Best Sellers'));
        $this->image_control('image', 'Promotion image');
        $this->add_control('button_text', array('label' => __('Button text', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Shop Deals'));
        $this->link_control('button_link');
        $this->end_controls_section();
        $this->start_controls_section('style', array('label' => __('Style', 'iki-mall'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
        $this->add_control('background', array('label' => __('Background color', 'iki-mall'), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#111111', 'selectors' => array('{{WRAPPER}} .iki-el-offer' => 'background-color: {{VALUE}};')));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="iki-el-offer"><div class="iki-el-offer__copy">';
        if (!empty($s['eyebrow'])) { echo '<span class="eyebrow">' . esc_html($s['eyebrow']) . '</span>'; }
        echo '<h2>' . esc_html($s['heading'] ?? '') . '</h2><p>' . esc_html($s['description'] ?? '') . '</p>';
        echo $this->button_html($s['button_text'] ?? '', $s['button_link'] ?? array(), 'btn light');
        echo '</div>';
        if (!empty($s['image']['url'])) { echo '<div class="iki-el-offer__media"><img loading="lazy" src="' . esc_url($s['image']['url']) . '" alt="' . esc_attr($s['heading'] ?? '') . '"></div>'; }
        echo '</section>';
    }
}

class IKI_Mall_Elementor_Stats_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-stats'; }
    public function get_title() { return __('IKI Store Statistics', 'iki-mall'); }
    public function get_icon() { return 'eicon-counter'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Statistics', 'iki-mall')));
        $rep = new \Elementor\Repeater();
        $rep->add_control('number', array('label' => __('Number', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '500+'));
        $rep->add_control('label', array('label' => __('Label', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Happy customers'));
        $this->add_control('items', array('label' => __('Counters', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => array(array('number' => '500+', 'label' => 'Happy customers'), array('number' => '100+', 'label' => 'Products'), array('number' => '7 days', 'label' => 'Easy returns')), 'title_field' => '{{{ number }}} — {{{ label }}}'));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<div class="iki-el-stats">';
        foreach (($s['items'] ?? array()) as $item) { echo '<div class="iki-el-stat"><strong>' . esc_html($item['number'] ?? '') . '</strong><span>' . esc_html($item['label'] ?? '') . '</span></div>'; }
        echo '</div>';
    }
}

class IKI_Mall_Elementor_Testimonials_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-testimonials'; }
    public function get_title() { return __('IKI Testimonials', 'iki-mall'); }
    public function get_icon() { return 'eicon-testimonial'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Testimonials', 'iki-mall')));
        $this->add_control('heading', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Real reviews, real people'));
        $rep = new \Elementor\Repeater();
        $rep->add_control('quote', array('label' => __('Review', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXTAREA));
        $rep->add_control('name', array('label' => __('Customer name', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT));
        $rep->add_control('meta', array('label' => __('Small detail', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Verified customer'));
        $this->add_control('items', array('label' => __('Reviews', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => array(array('quote' => 'Great quality and quick delivery.', 'name' => 'Customer')), 'title_field' => '{{{ name }}}'));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="dark iki-el-testimonials"><div class="wrap">';
        $this->section_heading('TRUSTED BY CUSTOMERS', $s['heading'] ?? '');
        echo '<div class="iki-el-testimonial-grid">';
        foreach (($s['items'] ?? array()) as $item) { echo '<article class="iki-el-quote"><span aria-hidden="true">“</span><blockquote>' . esc_html($item['quote'] ?? '') . '</blockquote><b>' . esc_html($item['name'] ?? '') . '</b><small>' . esc_html($item['meta'] ?? '') . '</small></article>'; }
        echo '</div></div></section>';
    }
}

class IKI_Mall_Elementor_Membership_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-membership'; }
    public function get_title() { return __('IKI Membership CTA', 'iki-mall'); }
    public function get_icon() { return 'eicon-call-to-action';
    }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Content', 'iki-mall')));
        $this->add_control('eyebrow', array('label' => __('Eyebrow', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'MEMBERSHIP'));
        $this->add_control('heading', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Unlock savings made just for you'));
        $this->add_control('description', array('label' => __('Description', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Exclusive perks, early access to new arrivals and member-only offers — straight to your phone.'));
        $this->image_control('background', 'Background image');
        $this->add_control('button_text', array('label' => __('Button text', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Join Now'));
        $this->link_control('button_link');
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        $bg = !empty($s['background']['url']) ? ' style="background-image:url(' . esc_url($s['background']['url']) . ')"' : '';
        echo '<section class="iki-el-membership"' . $bg . '><div class="iki-el-membership__inner">';
        if (!empty($s['eyebrow'])) { echo '<span class="eyebrow">' . esc_html($s['eyebrow']) . '</span>'; }
        echo '<h2>' . esc_html($s['heading'] ?? '') . '</h2><p>' . esc_html($s['description'] ?? '') . '</p>';
        echo $this->button_html($s['button_text'] ?? '', $s['button_link'] ?? array(), 'btn light');
        echo '</div></section>';
    }
}


class IKI_Mall_Elementor_Blog_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-blog'; }
    public function get_title() { return __('IKI Latest Blog Posts', 'iki-mall'); }
    public function get_icon() { return 'eicon-posts-grid'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Posts', 'iki-mall')));
        $this->add_control('heading', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Guides & stories'));
        $this->add_control('count', array('label' => __('Number of posts', 'iki-mall'), 'type' => \Elementor\Controls_Manager::NUMBER, 'min' => 1, 'max' => 12, 'default' => 3));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        $q = new \WP_Query(array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => max(1, min(12, absint($s['count'] ?? 3))), 'ignore_sticky_posts' => true));
        echo '<section class="iki-el-blog"><div class="wrap">';
        $this->section_heading('OUR BLOGS', $s['heading'] ?? 'Guides & stories');
        if ($q->have_posts()) {
            echo '<div class="blog-grid">';
            while ($q->have_posts()) {
                $q->the_post();
                echo '<a class="bpost" href="' . esc_url(get_permalink()) . '">';
                if (has_post_thumbnail()) { echo get_the_post_thumbnail(get_the_ID(), 'large', array('loading' => 'lazy')); }
                echo '<span class="bp-cap"><span class="bp-tag">' . esc_html(get_the_date()) . '</span><h3>' . esc_html(get_the_title()) . '</h3></span></a>';
            }
            echo '</div>';
        } else {
            echo '<p>' . esc_html__('No blog posts have been published yet.', 'iki-mall') . '</p>';
        }
        echo '</div></section>';
        wp_reset_postdata();
    }
}

/** Editable "Why IKI" value proposition section. */
class IKI_Mall_Elementor_Why_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-why'; }
    public function get_title() { return __('IKI Why Choose Us', 'iki-mall'); }
    public function get_icon() { return 'eicon-check-circle'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Content', 'iki-mall')));
        $this->add_control('eyebrow', array('label' => __('Eyebrow', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'WHY FROM US'));
        $this->add_control('heading', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'A better way to shop for everyday essentials'));
        $rep = new \Elementor\Repeater();
        $rep->add_control('number', array('label' => __('Number / value', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '7 days'));
        $rep->add_control('label', array('label' => __('Description', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Easy returns'));
        $this->add_control('items', array('label' => __('Highlights', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => array(array('number'=>'7 days','label'=>'Easy returns'),array('number'=>'Nationwide','label'=>'Cash on delivery'),array('number'=>'Checked','label'=>'Quality products')), 'title_field' => '{{{ number }}}'));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="iki-el-why"><div class="wrap">';
        $this->section_heading($s['eyebrow'] ?? '', $s['heading'] ?? '');
        echo '<div class="iki-el-stats">';
        foreach (($s['items'] ?? array()) as $item) {
            echo '<div class="iki-el-stat"><strong>' . esc_html($item['number'] ?? '') . '</strong><span>' . esc_html($item['label'] ?? '') . '</span></div>';
        }
        echo '</div></div></section>';
    }
}

/** Editable Instagram / social image strip. */
class IKI_Mall_Elementor_Instagram_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-instagram'; }
    public function get_title() { return __('IKI Instagram Gallery', 'iki-mall'); }
    public function get_icon() { return 'eicon-gallery-masonry'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Gallery', 'iki-mall')));
        $this->add_control('heading', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Follow @ikimall'));
        $this->add_control('profile_link', array('label' => __('Instagram profile URL', 'iki-mall'), 'type' => \Elementor\Controls_Manager::URL, 'placeholder' => 'https://instagram.com/'));
        $rep = new \Elementor\Repeater();
        $rep->add_control('image', array('label' => __('Image', 'iki-mall'), 'type' => \Elementor\Controls_Manager::MEDIA));
        $rep->add_control('caption', array('label' => __('Alt text', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'IKI Mall on Instagram'));
        $this->add_control('items', array('label' => __('Gallery images', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'title_field' => '{{{ caption }}}'));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="iki-el-instagram"><div class="wrap">';
        $this->section_heading('FOLLOW US', $s['heading'] ?? 'Follow @ikimall');
        echo '<div class="iki-el-instagram-grid">';
        foreach (($s['items'] ?? array()) as $item) {
            if (empty($item['image']['url'])) { continue; }
            $img = '<img loading="lazy" src="' . esc_url($item['image']['url']) . '" alt="' . esc_attr($item['caption'] ?? 'IKI Mall on Instagram') . '">';
            if (!empty($s['profile_link']['url'])) {
                echo '<a href="' . esc_url($s['profile_link']['url']) . '" target="' . (!empty($s['profile_link']['is_external']) ? '_blank' : '_self') . '" rel="noopener noreferrer">' . $img . '</a>';
            } else { echo $img; }
        }
        echo '</div></div></section>';
    }
}
