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
    public function get_title() { return __('IKI Hero Slider', 'iki-mall'); }
    public function get_icon() { return 'eicon-slider-push'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Hero slides', 'iki-mall')));
        $rep = new \Elementor\Repeater();
        $rep->add_control('name', array('label' => __('Product name', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Featured product'));
        $rep->add_control('title', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Quality for everyday life'));
        $rep->add_control('pill', array('label' => __('Small label', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'NEW ARRIVAL'));
        $rep->add_control('callout', array('label' => __('Image callout', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT));
        $rep->add_control('background', array('label' => __('Background image', 'iki-mall'), 'type' => \Elementor\Controls_Manager::MEDIA));
        $rep->add_control('product_image', array('label' => __('Product image', 'iki-mall'), 'type' => \Elementor\Controls_Manager::MEDIA));
        $rep->add_control('button_text', array('label' => __('Button text', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Shop Now'));
        $rep->add_control('button_link', array('label' => __('Button link', 'iki-mall'), 'type' => \Elementor\Controls_Manager::URL, 'placeholder' => 'https://'));
        $this->add_control('slides', array('label' => __('Slides', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => array(
            array('name' => 'Featured product 1', 'title' => 'Quality for everyday life', 'pill' => 'NEW ARRIVAL'),
            array('name' => 'Featured product 2', 'title' => 'Everyday essentials, reimagined', 'pill' => 'BEST SELLER'),
            array('name' => 'Featured product 3', 'title' => 'Made for your daily routine', 'pill' => 'JUST DROPPED'),
            array('name' => 'Featured product 4', 'title' => 'Discover something better', 'pill' => 'EXPLORE IKI'),
        ), 'title_field' => '{{{ name }}}'));
        $this->end_controls_section();
        $this->start_controls_section('style', array('label' => __('Style', 'iki-mall'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE));
        $this->add_control('overlay', array('label' => __('Dark overlay', 'iki-mall'), 'type' => \Elementor\Controls_Manager::SLIDER, 'size_units' => array('%'), 'range' => array('%' => array('min' => 0, 'max' => 80)), 'default' => array('unit' => '%', 'size' => 20)));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        $slides = !empty($s['slides']) ? $s['slides'] : array();
        if (!$slides) { return; }
        $positions = array('pos-r', 'pos-c', 'pos-r', 'pos-l');
        $callouts = array('left:45%;top:57%', 'left:36%;top:52%', 'left:43%;top:58%', 'left:11%;top:50%');
        $overlay = isset($s['overlay']['size']) ? max(0, min(80, (float) $s['overlay']['size'])) / 100 : .2;
        $id = 'iki-hero-' . esc_attr($this->get_id());
        echo '<section class="hero iki-el-layered-hero" id="' . $id . '" style="--iki-overlay:' . esc_attr($overlay) . '"><div class="hero-track">';
        foreach ($slides as $i => $slide) {
            $bg = !empty($slide['background']['url']) ? esc_url($slide['background']['url']) : '';
            $fg = !empty($slide['product_image']['url']) ? esc_url($slide['product_image']['url']) : '';
            $link = !empty($slide['button_link']['url']) ? esc_url($slide['button_link']['url']) : esc_url(home_url('/shop/'));
            $target = !empty($slide['button_link']['is_external']) ? ' target="_blank" rel="noopener noreferrer"' : '';
            echo '<div class="hero-slide" style="top:' . esc_attr($i * 100) . '%"><div class="hero-bg"' . ($bg ? ' style="background-image:url(' . $bg . ')"' : '') . '></div><div class="hero-wordmark">IKIMALL</div>';
            if ($fg) { echo '<img class="hero-fg ' . esc_attr($positions[$i % 4]) . '" src="' . $fg . '" alt="' . esc_attr($slide['name'] ?? '') . '">'; }
            if (!empty($slide['callout'])) { echo '<div class="hero-callout" style="' . esc_attr($callouts[$i % 4]) . '">' . esc_html($slide['callout']) . '<span class="line"></span></div>'; }
            echo '<div class="hero-text">';
            if (!empty($slide['pill'])) { echo '<span class="pill">' . esc_html($slide['pill']) . '</span>'; }
            echo '<h2>' . esc_html($slide['title'] ?? $slide['name'] ?? '') . '</h2><a class="btn light" href="' . $link . '"' . $target . '><span class="flip"><b class="f1">' . esc_html($slide['button_text'] ?? 'Shop Now') . '</b><b class="f2">' . esc_html($slide['button_text'] ?? 'Shop Now') . '</b></span></a></div></div>';
        }
        echo '</div><div class="hero-dots">';
        foreach ($slides as $i => $slide) { echo '<button type="button" data-iki-slide="' . esc_attr($i) . '" aria-label="' . esc_attr(sprintf(__('Go to slide %d', 'iki-mall'), $i + 1)) . '"></button>'; }
        echo '</div><div class="hero-hint">' . esc_html__('Drag up / down', 'iki-mall') . '</div></section>';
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
        $this->add_control('items', array('label' => __('Announcements', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => array(array('text' => 'Free Shipping on Orders Over Rs 5,000'), array('text' => 'Cash on Delivery Nationwide'), array('text' => 'Easy 7-Day Returns'), array('text' => 'New Arrivals Just Dropped')), 'title_field' => '{{{ text }}}'));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        $one = '';
        foreach ($s['items'] as $item) { if (!empty($item['text'])) { $one .= '<span>' . esc_html($item['text']) . '</span><i aria-hidden="true">•</i>'; } }
        if (!$one) { return; }
        echo '<div class="marquee iki-el-marquee" aria-label="' . esc_attr__('Store announcements', 'iki-mall') . '"><div class="track">' . $one . $one . '</div></div>';
    }
}

class IKI_Mall_Elementor_Category_Cards_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-categories'; }
    public function get_title() { return __('IKI Category Carousel', 'iki-mall'); }
    public function get_icon() { return 'eicon-gallery-grid'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Categories', 'iki-mall')));
        $this->add_control('heading', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Shop by categories'));
        $rep = new \Elementor\Repeater();
        $rep->add_control('name', array('label' => __('Category name', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'IKI Beauty'));
        $rep->add_control('caption', array('label' => __('Caption / price range', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT));
        $rep->add_control('count', array('label' => __('Product count label', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Explore collection'));
        $rep->add_control('image', array('label' => __('Image', 'iki-mall'), 'type' => \Elementor\Controls_Manager::MEDIA));
        $rep->add_control('link', array('label' => __('Link', 'iki-mall'), 'type' => \Elementor\Controls_Manager::URL));
        $this->add_control('items', array('label' => __('Category cards', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => array(array('name' => 'IKI Beauty'), array('name' => 'IKI Tech'), array('name' => 'IKI Fresh'), array('name' => 'IKI Care'), array('name' => 'IKI Health'), array('name' => 'IKI Customized')), 'title_field' => '{{{ name }}}'));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        $id = esc_attr($this->get_id());
        echo '<section class="iki-el-category-carousel">';
        echo '<div class="wrap"><div class="sec-head reveal" style="text-align:center;max-width:none">';
        if (!empty($s['heading'])) { echo '<h2>' . esc_html($s['heading']) . '</h2>'; }
        echo '</div></div><div class="cat-viewport reveal"><div class="cat-track">';
        foreach (($s['items'] ?? array()) as $item) {
            $url = !empty($item['link']['url']) ? esc_url($item['link']['url']) : esc_url(home_url('/shop/'));
            $img = !empty($item['image']['url']) ? '<img loading="lazy" src="' . esc_url($item['image']['url']) . '" alt="' . esc_attr($item['name'] ?? '') . '">' : '';
            echo '<a class="cat-card" href="' . $url . '">' . $img;
            if (!empty($item['count'])) { echo '<span class="count">' . esc_html($item['count']) . '</span>'; }
            echo '<h3>' . esc_html($item['name'] ?? '') . '</h3>';
            if (!empty($item['caption'])) { echo '<div class="range">' . esc_html($item['caption']) . '</div>'; }
            echo '</a>';
        }
        echo '</div></div><div class="carousel-nav"><button class="round-arrow" type="button" data-iki-cat-prev="' . $id . '" aria-label="' . esc_attr__('Previous categories', 'iki-mall') . '">←</button><button class="round-arrow" type="button" data-iki-cat-next="' . $id . '" aria-label="' . esc_attr__('Next categories', 'iki-mall') . '">→</button></div></section>';
    }
}

class IKI_Mall_Elementor_Offer_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-offer'; }
    public function get_title() { return __('IKI Promotion Panels', 'iki-mall'); }
    public function get_icon() { return 'eicon-call-to-action'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Promotion', 'iki-mall')));
        $this->add_control('eyebrow', array('label' => __('Eyebrow', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'LIMITED-TIME OFFER'));
        $this->add_control('heading', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '50% Off'));
        $this->add_control('description', array('label' => __('Description', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Select Best Sellers'));
        $this->image_control('left_image', 'Left product image');
        $this->image_control('right_background', 'Right panel background');
        $this->image_control('right_image', 'Right product image');
        $this->add_control('left_caption', array('label' => __('Left product caption', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Portable Blender'));
        $this->add_control('right_caption', array('label' => __('Right product caption', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Power Bank'));
        $this->add_control('button_text', array('label' => __('Button text', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Shop Deals'));
        $this->link_control('button_link');
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="iki-el-offer-wrap" style="padding:0"><div class="offer">';
        echo '<div class="panel side light-p">';
        if (!empty($s['left_image']['url'])) { echo '<img class="prod" loading="lazy" src="' . esc_url($s['left_image']['url']) . '" alt="' . esc_attr($s['left_caption'] ?? '') . '">'; }
        if (!empty($s['left_caption'])) { echo '<div class="cap top"><span class="cname">' . esc_html($s['left_caption']) . '</span></div>'; }
        echo '</div><div class="panel centre d1">';
        if (!empty($s['eyebrow'])) { echo '<span class="pill">' . esc_html($s['eyebrow']) . '</span>'; }
        echo '<h3>' . esc_html($s['heading'] ?? '50% Off') . '</h3><p style="color:#ccc">' . esc_html($s['description'] ?? '') . '</p>';
        echo $this->button_html($s['button_text'] ?? 'Shop Deals', $s['button_link'] ?? array('url' => home_url('/shop/')), 'btn light');
        echo '</div><div class="panel side d2">';
        if (!empty($s['right_background']['url'])) { echo '<img class="bgimg" loading="lazy" src="' . esc_url($s['right_background']['url']) . '" alt="">'; }
        if (!empty($s['right_image']['url'])) { echo '<img class="prod" loading="lazy" src="' . esc_url($s['right_image']['url']) . '" alt="' . esc_attr($s['right_caption'] ?? '') . '">'; }
        if (!empty($s['right_caption'])) { echo '<div class="cap bottom on-dark"><span class="cname">' . esc_html($s['right_caption']) . '</span></div>'; }
        echo '</div></div></section>';
    }
}

class IKI_Mall_Elementor_Stats_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-stats'; }
    public function get_title() { return __('IKI Store Statistics', 'iki-mall'); }
    public function get_icon() { return 'eicon-counter'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Statistics', 'iki-mall')));
        $rep = new \Elementor\Repeater();
        $rep->add_control('number', array('label' => __('Number', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '7 days'));
        $rep->add_control('label', array('label' => __('Label', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Easy returns'));
        $this->add_control('items', array('label' => __('Counters', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => array(array('number' => '7 days', 'label' => 'Easy returns'), array('number' => 'Rs 5,000+', 'label' => 'Free shipping threshold'), array('number' => 'COD', 'label' => 'Cash on delivery')), 'title_field' => '{{{ number }}} — {{{ label }}}'));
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
    public function get_title() { return __('IKI Testimonials Carousel', 'iki-mall'); }
    public function get_icon() { return 'eicon-testimonial'; }
    protected function register_controls() {
        $this->start_controls_section('content', array('label' => __('Testimonials', 'iki-mall')));
        $this->add_control('heading', array('label' => __('Heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Real reviews, real people'));
        $this->add_control('description', array('label' => __('Description', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Every review below was left by a verified IKI Mall customer.'));
        $rep = new \Elementor\Repeater();
        $rep->add_control('quote', array('label' => __('Review', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXTAREA));
        $rep->add_control('name', array('label' => __('Customer name', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT));
        $rep->add_control('meta', array('label' => __('Small detail', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Verified customer'));
        $rep->add_control('rating', array('label' => __('Rating', 'iki-mall'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '5', 'options' => array('1'=>'1 star','2'=>'2 stars','3'=>'3 stars','4'=>'4 stars','5'=>'5 stars')));
        $rep->add_control('photo', array('label' => __('Customer photo (optional)', 'iki-mall'), 'type' => \Elementor\Controls_Manager::MEDIA));
        $rep->add_control('product_image', array('label' => __('Product image (optional)', 'iki-mall'), 'type' => \Elementor\Controls_Manager::MEDIA));
        $this->add_control('items', array('label' => __('Reviews', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => array(), 'title_field' => '{{{ name }}}'));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        $items = !empty($s['items']) ? $s['items'] : array();
        if (!$items) {
            foreach (array('testimonials.json', 'reviews.json') as $review_file) {
                $path = get_template_directory() . '/data/' . $review_file;
                if (!file_exists($path)) { continue; }
                $decoded = json_decode(file_get_contents($path), true);
                if (isset($decoded['testimonials']) && is_array($decoded['testimonials'])) { $items = $decoded['testimonials']; }
                elseif (isset($decoded['reviews']) && is_array($decoded['reviews'])) { $items = $decoded['reviews']; }
                elseif (isset($decoded['items']) && is_array($decoded['items'])) { $items = $decoded['items']; }
                elseif (is_array($decoded) && (empty($decoded) || array_keys($decoded) === range(0, count($decoded) - 1))) { $items = $decoded; }
                if ($items) { break; }
            }
        }
        if (!$items) { return; }
        if (empty($s['items'])) { return; }
        $id = esc_attr($this->get_id());
        echo '<section class="dark dark-rot iki-el-testimonials"><div class="wrap"><div class="sec-head reveal">';
        echo '<span class="eyebrow" style="color:#999">' . esc_html__('TRUSTED BY CUSTOMERS', 'iki-mall') . '</span>';
        echo '<h2>' . esc_html($s['heading'] ?? 'Real reviews, real people') . '</h2>';
        if (!empty($s['description'])) { echo '<p>' . esc_html($s['description']) . '</p>'; }
        echo '</div><div class="tst-viewport reveal"><div class="tst-track">';
        foreach ($items as $item) {
            $quote = $item['quote'] ?? $item['body'] ?? $item['review'] ?? '';
            if (!$quote) { continue; }
            $name = $item['name'] ?? $item['author'] ?? 'Customer';
            $photo_value = $item['photo'] ?? $item['avatar'] ?? '';
            $photo_url = is_array($photo_value) ? ($photo_value['url'] ?? $photo_value['src'] ?? '') : $photo_value;
            $photo = $photo_url ? '<img loading="lazy" src="' . esc_url($photo_url) . '" alt="' . esc_attr($name) . '">' : '<span>' . esc_html(implode('', array_map(function($part) { return strtoupper(substr($part, 0, 1)); }, preg_split('/\s+/', trim($name))))) . '</span>';
            $product_value = $item['product_image'] ?? '';
            $product_url = is_array($product_value) ? ($product_value['url'] ?? $product_value['src'] ?? '') : $product_value;
            $product = $product_url ? '<img loading="lazy" src="' . esc_url($product_url) . '" alt="">' : '';
            $rating = max(1, min(5, absint($item['rating'] ?? 5)));
            echo '<article class="tst"><div class="photo">' . $photo . '</div><div><div class="qmark">&ldquo;</div><blockquote>' . esc_html($quote) . '</blockquote><div class="who"><b>' . esc_html($name) . '</b>' . esc_html($item['meta'] ?? $item['location'] ?? 'Verified customer') . ' · <span class="stars">' . esc_html(str_repeat('★', $rating)) . '</span></div></div><div class="prod">' . $product . '</div></article>';
        }
        echo '</div></div><div class="tst-nav"><button class="round-arrow light" type="button" data-iki-tst-prev="' . $id . '" aria-label="' . esc_attr__('Previous review', 'iki-mall') . '">←</button><button class="round-arrow light" type="button" data-iki-tst-next="' . $id . '" aria-label="' . esc_attr__('Next review', 'iki-mall') . '">→</button></div></div></section>';
    }
}

class IKI_Mall_Elementor_Membership_Widget extends IKI_Mall_Elementor_Base {
    public function get_name() { return 'iki-mall-membership'; }
    public function get_title() { return __('IKI Membership CTA', 'iki-mall'); }
    public function get_icon() { return 'eicon-call-to-action'; }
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
        echo '<section class="membership iki-el-membership">';
        if (!empty($s['background']['url'])) { echo '<img class="bg" loading="lazy" src="' . esc_url($s['background']['url']) . '" alt="">'; }
        echo '<div class="overlay"><div class="wrap" style="width:100%"><div class="inner reveal">';
        if (!empty($s['eyebrow'])) { echo '<span class="eyebrow" style="color:#ccc">' . esc_html($s['eyebrow']) . '</span>'; }
        echo '<h2>' . esc_html($s['heading'] ?? '') . '</h2><p>' . esc_html($s['description'] ?? '') . '</p>';
        echo $this->button_html($s['button_text'] ?? 'Join Now', $s['button_link'] ?? array(), 'btn light');
        echo '</div></div></div></section>';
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
        $this->add_control('sentence', array('label' => __('Intro sentence', 'iki-mall'), 'type' => \Elementor\Controls_Manager::WYSIWYG, 'default' => __('Experience genuine products, fast nationwide delivery and service that treats every order like our first.', 'iki-mall')));
        $rep = new \Elementor\Repeater();
        $rep->add_control('number', array('label' => __('Number / value', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '7'));
        $rep->add_control('suffix', array('label' => __('Suffix', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT));
        $rep->add_control('label', array('label' => __('Description', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Day easy returns'));
        $this->add_control('items', array('label' => __('Counters', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'default' => array(array('number'=>'7','label'=>'Day easy returns'),array('number'=>'100','suffix'=>'+','label'=>'Products to explore'),array('number'=>'24','suffix'=>'/7','label'=>'Customer support'),array('number'=>'100','suffix'=>'%','label'=>'Carefully selected')), 'title_field' => '{{{ number }}} {{{ suffix }}}'));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="iki-el-why"><div class="wrap">';
        if (!empty($s['eyebrow'])) { echo '<span class="eyebrow reveal">' . esc_html($s['eyebrow']) . '</span>'; }
        if (!empty($s['sentence'])) { echo '<div class="why-sentence reveal" style="margin-top:16px">' . wp_kses_post($s['sentence']) . '</div>'; }
        echo '<div class="counters">';
        foreach (($s['items'] ?? array()) as $item) {
            $number = (string) ($item['number'] ?? '');
            $suffix = (string) ($item['suffix'] ?? '');
            if ($number !== '' && ctype_digit($number)) {
                echo '<div class="counter"><div class="num" data-iki-count="' . esc_attr($number) . '" data-iki-suffix="' . esc_attr($suffix) . '"></div><p>' . esc_html($item['label'] ?? '') . '</p></div>';
            } else {
                echo '<div class="counter"><div class="num">' . esc_html($number . $suffix) . '</div><p>' . esc_html($item['label'] ?? '') . '</p></div>';
            }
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
        $this->add_control('card_heading', array('label' => __('Center card heading', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Transform your everyday'));
        $this->add_control('profile_link', array('label' => __('Instagram profile URL', 'iki-mall'), 'type' => \Elementor\Controls_Manager::URL, 'placeholder' => 'https://instagram.com/'));
        $this->add_control('button_text', array('label' => __('Center card button', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Shop Deals'));
        $this->link_control('button_link');
        $rep = new \Elementor\Repeater();
        $rep->add_control('image', array('label' => __('Image', 'iki-mall'), 'type' => \Elementor\Controls_Manager::MEDIA));
        $rep->add_control('caption', array('label' => __('Alt text', 'iki-mall'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'IKI Mall on Instagram'));
        $this->add_control('items', array('label' => __('Gallery images', 'iki-mall'), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $rep->get_controls(), 'title_field' => '{{{ caption }}}'));
        $this->end_controls_section();
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<section class="insta iki-el-instagram"><div class="insta-head reveal"><span class="eyebrow">' . esc_html__('FOLLOW US', 'iki-mall') . '</span>';
        echo '<h2 style="font-size:clamp(28px,3.4vw,44px);margin-top:10px">' . esc_html($s['heading'] ?? 'Follow @ikimall') . '</h2></div>';
        echo '<div class="insta-viewport"><div class="insta-strip">';
        $images = '';
        foreach (($s['items'] ?? array()) as $item) {
            if (empty($item['image']['url'])) { continue; }
            $img = '<img loading="lazy" src="' . esc_url($item['image']['url']) . '" alt="' . esc_attr($item['caption'] ?? 'IKI Mall on Instagram') . '">';
            $url = !empty($s['profile_link']['url']) ? esc_url($s['profile_link']['url']) : '';
            $images .= $url ? '<a href="' . $url . '" target="_blank" rel="noopener noreferrer">' . $img . '</a>' : $img;
        }
        echo $images . $images . '</div></div><div class="insta-card"><h3>' . esc_html($s['card_heading'] ?? 'Transform your everyday') . '</h3>';
        echo $this->button_html($s['button_text'] ?? 'Shop Deals', $s['button_link'] ?? array(), 'btn light');
        echo '</div></section>';
    }
}

