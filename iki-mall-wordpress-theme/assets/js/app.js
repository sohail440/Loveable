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
    var image = p.image || (p.images && p.images[0] && p.images[0].src) || '';
    var price = Number(p.price || 0), regular = Number(p.regular_price || 0);
    return '<article class="pcard"><a href="' + esc(productURL(p)) + '"><div class="pi"><img loading="lazy" src="' + esc(assetURL(image)) + '" alt="' + esc(p.name) + '"></div><div class="pb"><h3>' + esc(p.name) + '</h3><div class="price">' + money(price) + (regular > price ? ' <s>' + money(regular) + '</s>' : '') + '</div>' + stars(p.rating) + '</div></a></article>';
  }
  function normaliseProduct(p) {
    var image = p.image || (p.images && p.images[0] && (p.images[0].src || p.images[0].url)) || '';
    var cats = (p.categories || []).map(function (c) { return typeof c === 'string' ? c : c.name; }).filter(Boolean);
    return {
      id: p.id, slug: p.slug || '', name: p.name || '', image: assetURL(image),
      price: Number(p.price || (p.prices && p.prices.price) || 0) / (p.prices && p.prices.currency_minor_unit != null ? Math.pow(10, Number(p.prices.currency_minor_unit)) : 1),
      regular_price: Number(p.regular_price || (p.prices && p.prices.regular_price) || 0) / (p.prices && p.prices.currency_minor_unit != null ? Math.pow(10, Number(p.prices.currency_minor_unit)) : 1),
      rating: Number(p.rating || p.average_rating || 0),
      reviews: Number(p.reviews || p.review_count || 0),
      category: p.category || cats[0] || '', categories: cats,
      in_stock: p.in_stock !== false && p.is_in_stock !== false,
      short: p.short || p.short_description || '', description: p.description || '',
      permalink: p.permalink || ''
    };
  }
  function products() {
    return getJSON('data/products.json').then(function (data) {
      var local = firstArray(data, ['products', 'items']).map(normaliseProduct);
      if (local.length) return local;
      throw new Error('No local products');
    }).catch(function () {
      return fetch(window.location.origin + '/wp-json/wc/store/v1/products?per_page=100')
        .then(function (r) { if (!r.ok) throw new Error('WooCommerce Store API unavailable'); return r.json(); })
        .then(function (data) { return firstArray(data, ['products']).map(normaliseProduct); })
        .catch(function () { return []; });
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
        return Object.assign({}, slide, { bg: assetURL(slide.bg || slide.background || ''), fg: assetURL(slide.fg || slide.image || slide.product_image || '') });
      });
      return Object.assign({}, s, { hero: slides, assets: a });
    });
  }
  function posts() {
    return getJSON('data/posts.json').then(function (data) {
      var local = firstArray(data, ['posts', 'items']).map(function (p) {
        return { slug: p.slug || '', title: p.title || p.name || '', image: assetURL(p.image || p.cover || ''), topic: p.topic || p.category || '', url: p.url || p.link || '', date: p.date || '', excerpt: p.excerpt || '' };
      });
      if (local.length) return local;
      throw new Error('No local posts');
    }).catch(function () {
      return fetch(window.location.origin + '/wp-json/wp/v2/posts?per_page=3&_embed')
        .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
        .then(function (items) { return items.map(function (p) { var media = p._embedded && p._embedded['wp:featuredmedia'] && p._embedded['wp:featuredmedia'][0]; return { slug:p.slug, title:p.title.rendered.replace(/<[^>]*>/g,''), image:media ? media.source_url : '', topic:'BLOG', url:p.link, date:p.date ? new Date(p.date).toLocaleDateString() : '', excerpt:p.excerpt && p.excerpt.rendered ? p.excerpt.rendered.replace(/<[^>]*>/g,'') : '' }; }); })
        .catch(function () { return []; });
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
  function initReveals() {
    var items = document.querySelectorAll('.reveal:not(.in)');
    if (!('IntersectionObserver' in window)) { Array.prototype.forEach.call(items, function (el) { el.classList.add('in'); }); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) { if (entry.isIntersecting) { entry.target.classList.add('in'); io.unobserve(entry.target); } });
    }, { threshold: 0.12 });
    Array.prototype.forEach.call(items, function (el) { io.observe(el); });
  }
  var cart = {
    add: function (slug, quantity) {
      products().then(function (items) {
        var p = items.find(function (item) { return item.slug === slug; });
        if (p && p.id) {
          var url = new URL(window.location.href);
          url.search = ''; url.searchParams.set('add-to-cart', p.id); url.searchParams.set('quantity', Math.max(1, Number(quantity) || 1));
          window.location.href = url.toString();
        } else { toast('Product is not available in the WooCommerce catalogue yet.'); }
      });
    }
  };
  window.IKI = {
    esc: esc, fmt: money, stars: stars, initials: initials, flipBtn: flipBtn, toast: toast,
    initReveals: initReveals, cardHTML: cardHTML, simpleCardHTML: cardHTML,
    products: products, assets: assets, settings: settings, site: site, posts: posts,
    testimonials: testimonials, product: product, cart: cart
  };
  document.addEventListener('DOMContentLoaded', initReveals);
})(window, document);
