<?php
/**
 * Template Name: Front Page / Home
 *
 * @package IKI_Mall
 */

get_header();
?>



<!-- ============ HERO: layered vertical drag ============ -->
<section class="hero" id="hero" aria-label="Featured products">
  <div class="hero-track" id="hero-track"></div>
  <div class="hero-dots" id="hero-dots"></div>
  <div class="hero-hint">Drag up / down</div>
</section>

<!-- ============ Marquee ============ -->
<div class="marquee" aria-hidden="true"><div class="track" id="marquee-track"></div></div>

<!-- ============ Categories carousel (full-bleed) ============ -->
<section>
  <div class="wrap">
    <div class="sec-head reveal" style="text-align:center;max-width:none">
      <h2>Shop by categories</h2>
    </div>
  </div>
  <div class="cat-viewport reveal"><div class="cat-track" id="cat-track"></div></div>
  <div class="carousel-nav">
    <button class="round-arrow" id="cat-prev" aria-label="Previous categories">←</button>
    <button class="round-arrow" id="cat-next" aria-label="Next categories">→</button>
  </div>
</section>

<!-- ============ Editorial split ============ -->
<section style="padding-top:0">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="eyebrow">High Quality</span>
      <h2>Quality you can feel, every day</h2>
      <p>From skincare that works in the Karachi heat to power banks that never leave you stranded — every product at IKI Mall is checked before it is listed.</p>
    </div>
    <div class="split reveal">
      <figure><img id="editorial-main" alt="IKI Mall quality products"></figure>
      <figure><img id="editorial-small" alt="Aab-e-Badam by IKI Fresh"></figure>
    </div>
  </div>
</section>

<!-- ============ 50% Off panels (full-bleed, layered) ============ -->
<section style="padding:0">
  <div class="offer" id="offer">
    <div class="panel side light-p">
      <img class="prod" id="off-left-img" alt="Portable Blender Juicer">
      <div class="cap top" id="off-left-cap"></div>
    </div>
    <div class="panel centre d1">
      <span class="pill">Limited-Time Offer</span>
      <h3>50% Off</h3>
      <p style="color:#ccc">Select Best Sellers</p>
      <a class='btn light' href='/shop'><span class="flip"><b class="f1">Shop Deals</b><b class="f2">Shop Deals</b></span></a>
    </div>
    <div class="panel side d2">
      <img class="bgimg" id="off-right-bg" alt="">
      <img class="prod" id="off-right-img" alt="20,000mAh Power Bank">
      <div class="cap bottom" id="off-right-cap"></div>
    </div>
  </div>
</section>

<!-- ============ Best sellers ============ -->
<section style="padding-top:0">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="eyebrow">Best Sellers</span>
      <h2>Loved across Pakistan</h2>
      <p>Our highest-rated products, ranked by real customer reviews.</p>
    </div>
    <div class="grid" id="best-grid"></div>
  </div>
</section>

<!-- ============ Why from us ============ -->
<section style="padding-top:0">
  <div class="wrap">
    <span class="eyebrow reveal">Why From Us</span>
    <p class="why-sentence reveal" id="why-sentence" style="margin-top:16px"></p>
    <div class="counters" id="counters"></div>
  </div>
</section>

<!-- ============ Testimonials ============ -->
<section class="dark dark-rot" id="tst-section">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="eyebrow" style="color:#999">Trusted by Customers</span>
      <h2>Real reviews, real people</h2>
      <p>Every review below was left by a verified IKI Mall customer on our store.</p>
    </div>
    <div class="tst-viewport reveal"><div class="tst-track" id="tst-track"></div></div>
    <div class="tst-nav">
      <button class="round-arrow light" id="tst-prev" aria-label="Previous review">←</button>
      <button class="round-arrow light" id="tst-next" aria-label="Next review">→</button>
    </div>
  </div>
</section>

<!-- ============ Blogs ============ -->
<section>
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="eyebrow">Our Blogs</span>
      <h2>Guides &amp; stories</h2>
    </div>
    <div class="blog-grid" id="blog-grid"></div>
  </div>
</section>

<!-- ============ Instagram strip (continuous, fixed centre card) ============ -->
<div class="insta">
  <div class="insta-head reveal">
    <span class="eyebrow">Follow Us</span>
    <h2 style="font-size:clamp(28px,3.4vw,44px);margin-top:10px">Follow @ikimall</h2>
  </div>
  <div class="insta-viewport"><div class="insta-strip" id="insta-strip"></div></div>
  <div class="insta-card">
    <h3>Transform your everyday</h3>
    <a class='btn light' href='/shop'><span class="flip"><b class="f1">Shop Deals</b><b class="f2">Shop Deals</b></span></a>
  </div>
</div>

<!-- ============ Membership ============ -->
<section class="membership">
  <img class="bg" id="membership-img" alt="IKI Mall membership">
  <div class="overlay"><div class="wrap" style="width:100%">
    <div class="inner reveal">
      <span class="eyebrow" style="color:#ccc">Membership</span>
      <h2>Unlock savings made just for you</h2>
      <p>Exclusive perks, early access to new arrivals and member-only offers — straight to your phone.</p>
      <a class='btn light' href='/contact'><span class="flip"><b class="f1">Join Now</b><b class="f2">Join Now</b></span></a>
    </div>
  </div></div>
</section>



<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };

  /* ---------- marquee ---------- */
  var mqItems = ['Free Shipping on Orders Over Rs 5,000', 'Cash on Delivery Nationwide', 'New Arrivals Just Dropped', 'Easy 7-Day Returns', 'Limited Stock Available'];
  var mqHTML = mqItems.map(function (t) { return '<span>' + t + '</span><i>•</i>'; }).join('');
  $('marquee-track').innerHTML = mqHTML + mqHTML;

  /* ---------- layered drag hero ---------- */
  var heroState = { idx: 0, slides: [] };
  function buildHero(site) {
    var slides = (site && site.hero) || [];
    heroState.slides = slides;
    var track = $('hero-track'), dots = $('hero-dots');
    var positions = ['pos-r', 'pos-c', 'pos-r', 'pos-l'];
    var callouts = ['left:45%;top:57%', 'left:36%;top:52%', 'left:43%;top:58%', 'left:11%;top:50%'];
    track.innerHTML = slides.map(function (s, i) {
      var bg = s.bg ? '<div class="hero-bg" style="background-image:url(' + IKI.esc(s.bg) + ')"></div>' : '<div class="hero-bg"></div>';
      var fg = s.fg ? '<img class="hero-fg ' + (positions[i] || 'pos-r') + '" src="' + IKI.esc(s.fg) + '" alt="' + IKI.esc(s.name) + '">' : '';
      var productLink = s.slug ? '/product/' + encodeURIComponent(s.slug) + '/' : '/shop/';
      return '<div class="hero-slide" style="top:' + (i * 100) + '%">' + bg +
        '<div class="hero-wordmark">IKIMALL</div>' + fg +
        '<div class="hero-callout" style="' + (callouts[i] || callouts[0]) + '">' + IKI.esc(s.callout || '') + '<span class="line"></span></div>' +
        '<div class="hero-text"><span class="pill">' + IKI.esc(s.pill || '') + '</span>' +
        '<h2>' + IKI.esc(s.title || s.name) + '</h2>' +
        '<a class="btn light" href="' + productLink + '"><span class="flip"><b class="f1">Shop Now</b><b class="f2">Shop Now</b></span></a></div></div>';
    }).join('');
    dots.innerHTML = slides.map(function (_, i) {
      return '<button data-i="' + i + '" aria-label="Slide ' + (i + 1) + '"></button>';
    }).join('');
    dots.querySelectorAll('button').forEach(function (b) {
      b.addEventListener('click', function () { goTo(parseInt(b.getAttribute('data-i'), 10)); });
    });
    cacheSlides();
    layout(0, 1);
  }
  var slideEls = [], heroH = 0;
  function cacheSlides() {
    heroH = $('hero').clientHeight;
    slideEls = Array.prototype.map.call($('hero-track').querySelectorAll('.hero-slide'), function (slide) {
      return { bg: slide.querySelector('.hero-bg'), fg: slide.querySelector('.hero-fg') };
    });
  }
  function layout(offsetPx, animate) {
    var h = heroH || $('hero').clientHeight, idx = heroState.idx;
    var track = $('hero-track');
    track.style.transition = animate ? 'transform .95s cubic-bezier(.16,1,.3,1)' : 'none';
    track.style.transform = 'translate3d(0,' + (-idx * h + offsetPx) + 'px,0)';
    /* parallax only on the visible slide and its neighbours — the rest are off-screen */
    for (var i = Math.max(0, idx - 1); i <= Math.min(slideEls.length - 1, idx + 1); i++) {
      var rel = (i - idx) * h - offsetPx; /* px distance of this slide from viewport */
      var s = slideEls[i];
      if (s.bg) s.bg.style.transform = 'translate3d(0,' + (rel * 0.06) + 'px,0)';
      if (s.fg) s.fg.style.transform = 'translate3d(0,' + (rel * -0.04) + 'px,0)';
    }
    $('hero-dots').querySelectorAll('button').forEach(function (b, i) { b.classList.toggle('on', i === idx); });
  }
  function goTo(i) {
    heroState.idx = Math.max(0, Math.min(heroState.slides.length - 1, i));
    layout(0, 1);
  }
  (function initDrag() {
    var hero = $('hero'), startY = null, lastY = 0, dragging = false;
    var pendingDy = null, rafId = null;
    function render() {
      rafId = null;
      if (pendingDy === null) return;
      var dy = pendingDy; pendingDy = null;
      layout(dy, 0);
    }
    function down(y) { startY = y; lastY = y; dragging = true; hero.classList.add('dragging'); }
    function move(y) {
      if (!dragging) return;
      var dy = y - startY, h = heroH || hero.clientHeight;
      if ((heroState.idx === 0 && dy > 0) || (heroState.idx === heroState.slides.length - 1 && dy < 0)) dy = dy * 0.35;
      lastY = y; pendingDy = dy;
      if (!rafId) rafId = requestAnimationFrame(render);
    }
    function up() {
      if (!dragging) return; dragging = false; hero.classList.remove('dragging');
      if (rafId) { cancelAnimationFrame(rafId); rafId = null; }
      pendingDy = null;
      var dy = lastY - startY, h = heroH || hero.clientHeight;
      if (dy < -h * 0.18) goTo(heroState.idx + 1);
      else if (dy > h * 0.18) goTo(heroState.idx - 1);
      else layout(0, 1);
      startY = null;
    }
    hero.addEventListener('mousedown', function (e) { down(e.clientY); e.preventDefault(); });
    window.addEventListener('mousemove', function (e) { if (dragging) move(e.clientY); });
    window.addEventListener('mouseup', up);
    hero.addEventListener('touchstart', function (e) { down(e.touches[0].clientY); }, { passive: true });
    hero.addEventListener('touchmove', function (e) { move(e.touches[0].clientY); }, { passive: true });
    hero.addEventListener('touchend', up);
    window.addEventListener('resize', function () { cacheSlides(); layout(0, 0); });
  })();
  IKI.site().then(buildHero).catch(function () { buildHero({ hero: [] }); });

  /* ---------- assets-driven images ---------- */
  IKI.assets().then(function (a) {
    function setImage(id, src) { var el = $(id); if (el && src) el.src = src; }
    setImage('editorial-main', a.editorial_main); setImage('editorial-small', a.editorial_small);
    setImage('off-left-img', a.hero_fg4); setImage('off-right-bg', a.hero_bg2); setImage('off-right-img', a.hero_fg1);
    setImage('membership-img', a.membership);
    var instaImgs = [a.insta1, a.insta2, a.insta3, a.insta4, a.insta5, a.insta6].filter(Boolean);
    var strip = instaImgs.map(function (src) { return '<img loading="lazy" src="' + IKI.esc(src) + '" alt="IKI Mall on Instagram">'; }).join('');
    $('insta-strip').innerHTML = strip + strip; /* duplicated for the seamless loop */
  });

  /* off-panel captions from real products */
  IKI.products().then(function (list) {
    function cap(id, slug) {
      var p = list.find(function (x) { return x.slug === slug; });
      if (!p) return;
      $(id).innerHTML = '<span class="cname">' + IKI.esc(p.name.split(' ').slice(0, 4).join(' ')) + '</span>' +
        '<span class="cprice">' + IKI.fmt(p.price) +
        (p.regular_price > p.price ? '<s>' + IKI.fmt(p.regular_price) + '</s>' : '') + '</span>';
    }
    cap('off-left-cap', 'portable-blender-juicer-bottle');
    cap('off-right-cap', 'power-bank');

    /* best sellers: top rated with reviews */
    var best = list.filter(function (p) { return p.rating > 0; })
      .sort(function (a, b) { return (b.rating * Math.log(b.reviews + 2)) - (a.rating * Math.log(a.reviews + 2)); })
      .slice(0, 8);
    $('best-grid').innerHTML = best.map(IKI.simpleCardHTML).join('');
    IKI.initReveals();

    /* categories carousel */
    var catAssets = { 'IKI Beauty': 'beauty', 'IKI Tech': 'tech', 'IKI Fresh': 'fresh', 'IKI Care': 'care', 'IKI Health': 'health', 'IKI Customized': 'customized' };
    IKI.assets().then(function (a) {
      var cards = Object.keys(catAssets).map(function (cat) {
        var inCat = list.filter(function (p) { return p.category === cat || (p.categories || []).indexOf(cat) >= 0; });
        var prices = inCat.map(function (p) { return p.price; });
        var range = prices.length ? IKI.fmt(Math.min.apply(null, prices)) + ' – ' + IKI.fmt(Math.max.apply(null, prices)) : 'Coming soon';
        var img = a['cat_' + catAssets[cat]];
        var visual = img ? '<img loading="lazy" src="' + IKI.esc(img) + '" alt="' + IKI.esc(cat) + '">' : '';
        return '<a class="cat-card" href="/shop/?product_cat=' + encodeURIComponent(cat.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '')) + '">' + visual +
          '<span class="count">' + inCat.length + ' products</span><h3>' + IKI.esc(cat.replace('IKI ', '')) + '</h3><div class="range">' + IKI.esc(range) + '</div></a>';
      }).join('');
      $('cat-track').innerHTML = cards;
      var pos = 0, track = $('cat-track');
      function slide(dir) {
        var card = track.querySelector('.cat-card'); if (!card) return;
        var w = card.offsetWidth + 20, visible = Math.floor(track.parentElement.offsetWidth / w) || 1;
        var max = Math.max(0, track.children.length - visible);
        pos = Math.max(0, Math.min(max, pos + dir));
        track.style.transform = 'translateX(' + (-pos * w) + 'px)';
      }
      $('cat-next').addEventListener('click', function () { slide(1); });
      $('cat-prev').addEventListener('click', function () { slide(-1); });
    });

    /* why sentence + real counters */
    var chip = function (d) { return '<span class="chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="' + d + '"/></svg></span>'; };
    $('why-sentence').innerHTML =
      'Experience ' + chip('M20 6L9 17l-5-5') + ' genuine products, ' + chip('M13 2L3 14h7l-1 8 10-12h-7l1-8z') +
      ' fast nationwide delivery and ' + chip('M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21.2l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z') +
      ' service that treats every order like our first.';
    var totalReviews = list.reduce(function (a, p) { return a + (p.reviews || 0); }, 0);
    var cats = {};
    list.forEach(function (p) { (p.categories || []).forEach(function (c) { cats[c] = 1; }); });
    var stats = [
      { n: list.length, suffix: '', label: 'Products in the mall' },
      { n: totalReviews, suffix: '+', label: 'Real customer reviews' },
      { n: Object.keys(cats).length, suffix: '', label: 'Categories to explore' },
      { n: 7, suffix: '', label: 'Day easy returns' }
    ];
    $('counters').innerHTML = stats.map(function (s) {
      return '<div class="counter"><div class="num" data-count="' + s.n + '" data-suffix="' + s.suffix + '"></div><p>' + s.label + '</p></div>';
    }).join('');
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target, target = parseInt(el.getAttribute('data-count'), 10), suffix = el.getAttribute('data-suffix') || '';
        var str = String(target);
        el.innerHTML = str.split('').map(function (d) {
          var col = ''; for (var i = 0; i <= 9; i++) col += '<b>' + i + '</b>';
          return '<span class="digit"><span data-d="' + d + '">' + col + '</span></span>';
        }).join('') + (suffix ? '<span>' + suffix + '</span>' : '');
        requestAnimationFrame(function () {
          el.querySelectorAll('.digit > span').forEach(function (colEl, i) {
            setTimeout(function () { colEl.style.transform = 'translateY(-' + colEl.getAttribute('data-d') + 'em)'; }, i * 90);
          });
        });
        cio.unobserve(el);
      });
    }, { threshold: 0.4 });
    document.querySelectorAll('.counter .num').forEach(function (el) { cio.observe(el); });
  });

  /* ---------- testimonials (real reviews; vape ones skipped) ---------- */
  Promise.all([IKI.testimonials(), IKI.products()]).then(function (r) {
    var all = r[0], products = r[1];
    var list = all.filter(function (t) { return !/vape|nicotine/i.test(t.body); });
    if (!list.length) { return; }
    function prodImg(body) {
      var b = (body || '').toLowerCase(), keys = ['power bank', 'sunscreen', 'blender', 'mask', 'kettle', 'steamer', 'charger', 'shaver', 'trimmer'];
      for (var k = 0; k < keys.length; k++) {
        var p = products.find(function (x) { return x.name.toLowerCase().indexOf(keys[k]) >= 0; });
        if (b.indexOf(keys[k]) >= 0 && p) return p.image;
      }
      return 'assets/logo.png';
    }
    var track = $('tst-track');
    track.innerHTML = list.map(function (t) {
      return '<div class="tst"><div class="photo"><span>' + IKI.initials(t.reviewer) + '</span></div><div>' +
        '<div class="qmark">&ldquo;</div>' +
        '<blockquote>' + IKI.esc(t.body) + '</blockquote>' +
        '<div class="who"><b>' + IKI.esc(t.reviewer) + '</b>Verified customer · ' + IKI.esc(t.date) + ' · ' + IKI.stars(t.rating) + '</div></div>' +
        '<div class="prod"><img loading="lazy" src="' + prodImg(t.body) + '" alt=""></div></div>';
    }).join('');
    var i = 0;
    function go(d) { i = (i + d + list.length) % list.length; track.style.transform = 'translateX(-' + (i * 100) + '%)'; }
    $('tst-next').addEventListener('click', function () { go(1); });
    $('tst-prev').addEventListener('click', function () { go(-1); });
    setInterval(function () { if (!document.hidden) go(1); }, 7000);
  });

  /* ---------- blogs (Furnexa overlay cards) ---------- */
  IKI.posts().then(function (posts) {
    $('blog-grid').innerHTML = posts.slice(0, 3).map(function (p) {
      return '<a class="bpost reveal" href="' + IKI.esc(p.url || '/blog/') + '">' + (p.image ? '<img loading="lazy" src="' + IKI.esc(p.image) + '" alt="' + IKI.esc(p.title) + '">' : '') +
        '<span class="bp-cap"><span class="bp-tag">' + IKI.esc(p.topic) + '</span><h3>' + IKI.esc(p.title) + '</h3></span></a>';
    }).join('');
    IKI.initReveals();
  });

  /* ---------- section entry animations + editorial parallax ---------- */
  (function () {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { threshold: 0.25 });
    ['offer', 'tst-section'].forEach(function (id) { var el = $(id); if (el) io.observe(el); });

    var plx = Array.prototype.slice.call(document.querySelectorAll('.split figure img'));
    var ticking = false;
    function update() {
      plx.forEach(function (img) {
        var r = img.parentElement.getBoundingClientRect();
        var p = Math.max(0, Math.min(1, (window.innerHeight - r.top) / (window.innerHeight + r.height)));
        img.style.transform = 'translateY(' + (-7 + p * 7).toFixed(2) + '%)';
      });
      ticking = false;
    }
    window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    update();
  })();
})();
</script>

<?php
get_footer();
