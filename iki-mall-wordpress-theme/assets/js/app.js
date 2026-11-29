/* IKI Mall storefront runtime. Reads the supplied JSON data and falls back to WordPress/WooCommerce APIs. */
(function (window, document) {
  'use strict';
  var theme = window.ikiMallTheme || {};
  var base = (theme.themeUrl || '').replace(/\/$/, '');
  var cache = {};
  function getJSON(path) {
    if (!cache[path]) {
      cache[path] = fetch(base + '/' + path, { credentials: 'same-origin' })
        .then(function (r) { if (!r.ok) throw new Error('Missing ' + path); return r.json(); });
    }
    return cache[path];
  }
  function firstArray(value, keys) {
    if (Array.isArray(value)) return value;
    for (var i = 0; i < keys.length; i++) if (value && Array.isArray(value[keys[i]])) return value[keys[i]];
    return [];
  }
  function esc(value) {
    return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[c];
    });
  }
  function assetURL(value) {
    if (!value) return '';
    if (/^(https?:)?\/\//i.test(value) || value.indexOf('data:') === 0) return value;
    return base + '/' + String(value).replace(/^\.\//, '').replace(/^\//, '');
  }
  function money(value) {
    var n = Number(value || 0);
    return 'Rs ' + n.toLocaleString('en-PK', { maximumFractionDigits: 0 });
  }
  function stars(value) {
    var n = Math.max(0, Math.min(5, Math.round(Number(value || 0))));
    return '<span class="stars" aria-label="' + n + ' out of 5 stars">' + '★'.repeat(n) + '<span class="off">' + '★'.repeat(5 - n) + '</span></span>';
  }
  function productURL(p) {
    return p && p.permalink ? p.permalink : (window.location.origin + '/product/' + encodeURIComponent(p.slug || '') + '/');
  }
  function cardHTML(p) {
    var image = p.image || p.image_url || p.thumbnail || (p.images && p.images[0] && p.images[0].src) || '';
    var price = Number(p.price || 0), regular = Number(p.regular_price || 0);
    var visual = image ? '<img loading="lazy" src="' + esc(assetURL(image)) + '" alt="' + esc(p.name) + '">' : '<span class="pi-placeholder" aria-hidden="true"></span>';
    return '<article class="pcard"><a href="' + esc(productURL(p)) + '"><div class="pi">' + visual + '</div><div class="pb"><h3>' + esc(p.name) + '</h3><div class="price">' + money(price) + (regular > price ? ' <s>' + money(regular) + '</s>' : '') + '</div>' + stars(p.rating) + '</div></a></article>';
  }
  function numericPrice(value) { var raw = String(value == null ? 0 : value).replace(/,/g, '').replace(/[^0-9.-]/g, ''); if (raw.charAt(0) === '.' && raw.length > 3) raw = raw.slice(1); var n = parseFloat(raw); return isFinite(n) ? n : 0; }
  function normaliseProduct(p, manifest) {
    var imageRef = p.image || p.image_url || p.thumbnail || (p.images && p.images[0] && (p.images[0].src || p.images[0].url)) || '';
    var mappedImage = manifest && manifest[imageRef];
    if (mappedImage && typeof mappedImage === 'object') mappedImage = mappedImage.url || mappedImage.src || mappedImage.path || '';
    var image = mappedImage || imageRef;
    var cats = (p.categories || []).map(function (c) { return typeof c === 'string' ? c : c.name; }).filter(Boolean);
    return {
      id: p.id, slug: p.slug || '', name: p.name || '', image: assetURL(image),
      price: numericPrice(p.price || (p.prices && p.prices.price) || 0) / (p.prices && p.prices.currency_minor_unit != null ? Math.pow(10, Number(p.prices.currency_minor_unit)) : 1),
      regular_price: numericPrice(p.regular_price || (p.prices && p.prices.regular_price) || 0) / (p.prices && p.prices.currency_minor_unit != null ? Math.pow(10, Number(p.prices.currency_minor_unit)) : 1),
      rating: Number(p.rating || p.average_rating || 0),
      reviews: Number(p.reviews || p.review_count || 0),
      category: p.category || cats[0] || '', categories: cats,
      in_stock: !(p.in_stock === false || p.in_stock === 0 || p.in_stock === '0' || p.in_stock === 'false' || p.is_in_stock === false || p.stock_status === 'outofstock'),
      short: p.short || p.short_description || '', description: p.description || '',
      permalink: p.permalink || ''
    };
  }
  function products() {
    var localPromise = Promise.all([getJSON('data/products.json'), assets()]).then(function (values) {
      return firstArray(values[0], ['products', 'items']).map(function (p) { return normaliseProduct(p, values[1]); });
    }).catch(function () { return []; });
    var wooPromise = fetch(window.location.origin + '/wp-json/wc/store/v1/products?per_page=100')
      .then(function (r) { if (!r.ok) throw new Error('WooCommerce Store API unavailable'); return r.json(); })
      .then(function (data) { return firstArray(data, ['products']).map(function (p) { return normaliseProduct(p); }); })
      .catch(function () { return []; });
    return Promise.all([wooPromise, localPromise]).then(function (sets) {
      return sets[0].length ? sets[0] : sets[1];
    });
  }
  function assets() {
    return getJSON('data/assets.json').then(function (data) {
      var out = {};
      Object.keys(data || {}).forEach(function (key) { var value = data[key]; out[key] = assetURL(value && typeof value === 'object' ? (value.url || value.src || value.path || '') : value); });
      return out;
    }).catch(function () { return {}; });
  }
  function settings() {
    return getJSON('data/settings.json').then(function (data) { return data || {}; }).catch(function () { return {}; });
  }
  function site() {
    return Promise.all([settings(), assets()]).then(function (r) {
      var s = r[0] || {}, a = r[1] || {};
      var slides = Array.isArray(s.hero) ? s.hero : (Array.isArray(s.slides) ? s.slides : []);
      slides = slides.map(function (slide) {
        var bgRef = slide.bg || slide.background || '', fgRef = slide.fg || slide.image || slide.product_image || '';
        return Object.assign({}, slide, { bg: a[bgRef] || assetURL(bgRef), fg: a[fgRef] || assetURL(fgRef) });
      });
      return Object.assign({}, s, { hero: slides, assets: a });
    });
  }
  function posts() {
    var localPromise = Promise.all([getJSON('data/posts.json'), assets()]).then(function (values) {
      var data = values[0], manifest = values[1];
      return firstArray(data, ['posts', 'items']).map(function (p) {
        var imageRef = p.image || p.image_url || p.cover || p.thumbnail || '', mapped = manifest && manifest[imageRef];
        if (mapped && typeof mapped === 'object') mapped = mapped.url || mapped.src || mapped.path || '';
        return { slug: p.slug || '', title: p.title || p.name || '', image: assetURL(mapped || imageRef), topic: p.topic || p.category || '', url: p.url || p.link || (p.slug ? window.location.origin + '/blog/?post=' + encodeURIComponent(p.slug) : ''), date: p.date || '', excerpt: p.excerpt || '', content: p.content || p.body || '' };
      });
    }).catch(function () { return []; });
    var wordpressPromise = fetch(window.location.origin + '/wp-json/wp/v2/posts?per_page=12&_embed')
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
      .then(function (items) { return items.map(function (p) {
        var media = p._embedded && p._embedded['wp:featuredmedia'] && p._embedded['wp:featuredmedia'][0];
        return { slug:p.slug, title:p.title.rendered.replace(/<[^>]*>/g,''), image:media ? media.source_url : '', topic:'BLOG', url:p.link, date:p.date ? new Date(p.date).toLocaleDateString() : '', excerpt:p.excerpt && p.excerpt.rendered ? p.excerpt.rendered.replace(/<[^>]*>/g,'') : '', content:p.content && p.content.rendered ? p.content.rendered.replace(/<[^>]*>/g,'') : '' };
      }); }).catch(function () { return []; });
    return Promise.all([localPromise, wordpressPromise]).then(function (sets) {
      var seen = {};
      return sets[0].concat(sets[1]).filter(function (post) {
        if (!post.slug || seen[post.slug]) return false;
        seen[post.slug] = true; return true;
      });
    });
  }
  function testimonials() {
    return getJSON('data/testimonials.json').then(function (data) { return firstArray(data, ['testimonials', 'reviews', 'items']); })
      .catch(function () { return getJSON('data/reviews.json').then(function (data) { return firstArray(data, ['testimonials', 'reviews', 'items']); }).catch(function () { return []; }); });
  }
  function product(slug) {
    return products().then(function (items) { return items.find(function (p) { return p.slug === slug; }) || null; });
  }
  function initials(name) {
    return String(name || '?').trim().split(/\s+/).slice(0, 2).map(function (s) { return s.charAt(0).toUpperCase(); }).join('');
  }
  function flipBtn(label, classes, attrs) {
    return '<button type="button" class="btn ' + esc(classes || '') + '" ' + (attrs || '') + '><span class="flip"><b class="f1">' + esc(label) + '</b><b class="f2">' + esc(label) + '</b></span></button>';
  }
  function toast(message) {
    var el = document.querySelector('.toast');
    if (!el) { el = document.createElement('div'); el.className = 'toast'; el.setAttribute('role', 'status'); document.body.appendChild(el); }
    el.textContent = message;
    requestAnimationFrame(function () { el.classList.add('show'); });
    window.setTimeout(function () { el.classList.remove('show'); }, 2600);
  }





  function initEditorialParallax() {
    var images = Array.prototype.slice.call(document.querySelectorAll('.iki-elementor-editorial .split figure img'));
    if (!images.length || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
    var ticking = false;
    function update() {
      images.forEach(function (img) {
        var rect = img.parentElement.getBoundingClientRect();
        var progress = Math.max(0, Math.min(1, (window.innerHeight - rect.top) / (window.innerHeight + rect.height)));
        img.style.transform = 'translate3d(0,' + (-7 + progress * 7).toFixed(2) + '%,0)';
      });
      ticking = false;
    }
    window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    update();
  }

  function initElementorCounters() {
    var nodes = document.querySelectorAll('.iki-el-why [data-iki-count]:not([data-iki-counted])');
    function animate(el) {
      if (el.getAttribute('data-iki-counted')) return;
      el.setAttribute('data-iki-counted', '1');
      var target = Math.max(0, parseInt(el.getAttribute('data-iki-count'), 10) || 0);
      var suffix = el.getAttribute('data-iki-suffix') || '';
      var digits = String(target);
      el.innerHTML = digits.split('').map(function (digit) {
        var column = '';
        for (var i = 0; i <= 9; i++) column += '<b>' + i + '</b>';
        return '<span class="digit"><span data-d="' + digit + '">' + column + '</span></span>';
      }).join('') + (suffix ? '<span>' + esc(suffix) + '</span>' : '');
      requestAnimationFrame(function () {
        el.querySelectorAll('.digit > span').forEach(function (column, index) {
          window.setTimeout(function () { column.style.transform = 'translateY(-' + column.getAttribute('data-d') + 'em)'; }, index * 90);
        });
      });
    }
    if (!('IntersectionObserver' in window)) { Array.prototype.forEach.call(nodes, animate); return; }
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) { if (entry.isIntersecting) { animate(entry.target); observer.unobserve(entry.target); } });
    }, { threshold: .4 });
    Array.prototype.forEach.call(nodes, function (node) { observer.observe(node); });
  }

  function initTestimonialCarousels() {
    Array.prototype.forEach.call(document.querySelectorAll('.iki-el-testimonials:not([data-iki-tst-ready])'), function (section) {
      var track = section.querySelector('.tst-track'), prev = section.querySelector('[data-iki-tst-prev]'), next = section.querySelector('[data-iki-tst-next]');
      if (!track || !track.children.length) return;
      section.setAttribute('data-iki-tst-ready', '1');
      var index = 0, count = track.children.length;
      function go(direction) {
        index = (index + direction + count) % count;
        track.style.transform = 'translate3d(-' + (index * 100) + '%,0,0)';
      }
      if (prev) prev.addEventListener('click', function () { go(-1); });
      if (next) next.addEventListener('click', function () { go(1); });
      if (count > 1) window.setInterval(function () { if (!document.hidden) go(1); }, 7000);
    });
  }

  function initCategoryCarousels() {
    Array.prototype.forEach.call(document.querySelectorAll('.iki-el-category-carousel:not([data-iki-carousel-ready])'), function (section) {
      var track = section.querySelector('.cat-track'), prev = section.querySelector('[data-iki-cat-prev]'), next = section.querySelector('[data-iki-cat-next]');
      if (!track || !track.children.length) return;
      section.setAttribute('data-iki-carousel-ready', '1');
      var position = 0;
      function move(direction) {
        var card = track.querySelector('.cat-card');
        if (!card) return;
        var style = window.getComputedStyle(track), gap = parseFloat(style.columnGap || style.gap) || 20;
        var width = card.getBoundingClientRect().width + gap;
        var visible = Math.max(1, Math.floor(track.parentElement.getBoundingClientRect().width / width));
        var max = Math.max(0, track.children.length - visible);
        position = Math.max(0, Math.min(max, position + direction));
        track.style.transform = 'translate3d(' + (-position * width) + 'px,0,0)';
      }
      if (prev) prev.addEventListener('click', function () { move(-1); });
      if (next) next.addEventListener('click', function () { move(1); });
      window.addEventListener('resize', function () { move(0); });
    });
  }

  function initElementorHeroes() {
    Array.prototype.forEach.call(document.querySelectorAll('.iki-el-layered-hero:not([data-iki-ready])'), function (hero) {
      var track = hero.querySelector('.hero-track');
      var slides = track ? Array.prototype.slice.call(track.querySelectorAll('.hero-slide')) : [];
      var dots = Array.prototype.slice.call(hero.querySelectorAll('.hero-dots button'));
      if (!slides.length) return;
      hero.setAttribute('data-iki-ready', '1');
      var index = 0, height = hero.clientHeight, startY = null, lastY = 0, dragging = false;
      function layout(offset, animate) {
        height = hero.clientHeight || height;
        track.style.transition = animate ? 'transform .95s cubic-bezier(.16,1,.3,1)' : 'none';
        track.style.transform = 'translate3d(0,' + (-index * height + offset) + 'px,0)';
        for (var i = Math.max(0, index - 1); i <= Math.min(slides.length - 1, index + 1); i++) {
          var rel = (i - index) * height - offset;
          var bg = slides[i].querySelector('.hero-bg'), fg = slides[i].querySelector('.hero-fg');
          if (bg) bg.style.transform = 'translate3d(0,' + (rel * .06) + 'px,0)';
          if (fg) fg.style.transform = 'translate3d(0,' + (rel * -.04) + 'px,0)';
        }
        dots.forEach(function (dot, i) { dot.classList.toggle('on', i === index); });
      }
      function goTo(next) { index = Math.max(0, Math.min(slides.length - 1, next)); layout(0, true); }
      dots.forEach(function (dot, i) { dot.addEventListener('click', function () { goTo(i); }); });
      hero.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        startY = lastY = e.clientY; dragging = true; hero.classList.add('dragging');
        if (hero.setPointerCapture) hero.setPointerCapture(e.pointerId);
      });
      hero.addEventListener('pointermove', function (e) {
        if (!dragging) return;
        var dy = e.clientY - startY;
        if ((index === 0 && dy > 0) || (index === slides.length - 1 && dy < 0)) dy *= .35;
        lastY = e.clientY; layout(dy, false);
      });
      function endDrag() {
        if (!dragging) return;
        dragging = false; hero.classList.remove('dragging');
        var dy = lastY - startY;
        if (dy < -height * .18) goTo(index + 1);
        else if (dy > height * .18) goTo(index - 1);
        else layout(0, true);
        startY = null;
      }
      hero.addEventListener('pointerup', endDrag);
      hero.addEventListener('pointercancel', endDrag);
      window.addEventListener('resize', function () { layout(0, false); });
      layout(0, false);
    });
  }

  function initReveals() {
    var items = document.querySelectorAll('.reveal:not(.in), .offer:not(.in), .dark-rot:not(.in)');
    if (!('IntersectionObserver' in window)) { Array.prototype.forEach.call(items, function (el) { el.classList.add('in'); }); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) { if (entry.isIntersecting) { entry.target.classList.add('in'); io.unobserve(entry.target); } });
    }, { threshold: 0.12 });
    Array.prototype.forEach.call(items, function (el) { io.observe(el); });
  }
  var cart = {
    add: function (slug, quantity) {
      var endpoint = String(theme.restUrl || '/wp-json/iki-mall/v1/').replace(/\/$/, '') + '/product/' + encodeURIComponent(slug);
      fetch(endpoint, { credentials: 'same-origin' }).then(function (response) {
        if (!response.ok) throw new Error('Product is not available in the WooCommerce catalogue yet.');
        return response.json();
      }).then(function (data) {
        var url = new URL(data.permalink || productURL({ slug: slug }), window.location.origin);
        url.searchParams.set('add-to-cart', data.id);
        url.searchParams.set('quantity', Math.max(1, Number(quantity) || 1));
        window.location.href = url.toString();
      }).catch(function (error) { toast(error.message || 'Unable to add this product to cart.'); });
    }
  };
  window.IKI = {
    esc: esc, fmt: money, stars: stars, initials: initials, flipBtn: flipBtn, toast: toast,
    initReveals: initReveals, cardHTML: cardHTML, simpleCardHTML: cardHTML,
    products: products, assets: assets, settings: settings, site: site, posts: posts,
    testimonials: testimonials, product: product, cart: cart, initElementorHeroes: initElementorHeroes, initCategoryCarousels: initCategoryCarousels, initTestimonialCarousels: initTestimonialCarousels, initElementorCounters: initElementorCounters, initEditorialParallax: initEditorialParallax
  };
  document.addEventListener('DOMContentLoaded', function () { initReveals(); initElementorHeroes(); initCategoryCarousels(); initTestimonialCarousels(); initElementorCounters(); initEditorialParallax(); });
  if (window.jQuery) window.jQuery(window).on('elementor/frontend/init', function () { initElementorHeroes(); initCategoryCarousels(); initTestimonialCarousels(); initElementorCounters(); initEditorialParallax(); });
})(window, document);
