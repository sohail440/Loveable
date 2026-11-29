<?php
/**
 * Template Name: Product Detail Page
 *
 * @package IKI_Mall
 */

get_header();
?>

<header id="site-header"></header>

<section style="padding-top:140px">
  <div class="wrap">
    <div class="product-layout">
      <div class="product-img"><img id="p-img" alt=""></div>
      <div class="product-info">
        <h1 id="p-name">Loading…</h1>
        <div style="display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap">
          <span class="price price-big" id="p-price"></span>
          <span id="p-stars"></span>
        </div>
        <p id="p-short" style="color:#555;line-height:1.75;font-size:16.5px;margin:24px 0 0"></p>
        <div class="color-row">
          <span class="clabel">Color</span>
          <div class="cdots" id="p-colors">
            <button class="cdot on" data-color="Blue" style="background:#7FB3E8" aria-label="Blue"></button>
            <button class="cdot" data-color="Sage" style="background:#C4D6A4" aria-label="Sage"></button>
            <button class="cdot" data-color="Rose" style="background:#F2B8C6" aria-label="Rose"></button>
          </div>
        </div>
        <div class="buy-row">
          <div class="qty">
            <button id="q-minus" aria-label="Decrease quantity">−</button>
            <input id="q-val" value="1" inputmode="numeric" aria-label="Quantity">
            <button id="q-plus" aria-label="Increase quantity">+</button>
          </div>
          <span id="p-add" style="flex:1;min-width:220px"></span>
        </div>
        <a class="btn ghost block" id="p-wa" target="_blank" rel="noopener" style="margin-top:18px"><span class="flip"><b class="f1">Order on WhatsApp</b><b class="f2">Order on WhatsApp</b></span></a>
        <div class="trust-grid">
          <div class="t"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.7"/><circle cx="17" cy="18" r="1.7"/></svg><span><b>Free Shipping</b>On orders over Rs 5,000</span></div>
          <div class="t"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14 4 9l5-5"/><path d="M4 9h9a7 7 0 0 1 0 14h-3"/></svg><span><b>Easy Returns</b>Within 7 days of delivery</span></div>
          <div class="t"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 5-3.5 8.2-7 10-3.5-1.8-7-5-7-10V6z"/><path d="m9 12 2 2 4-4.5"/></svg><span><b>Secure Checkout</b>Cash on delivery available</span></div>
          <div class="t"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 13a8 8 0 0 1 16 0"/><rect x="3" y="13" width="4" height="6" rx="2"/><rect x="17" y="13" width="4" height="6" rx="2"/><path d="M19 19a4 4 0 0 1-4 3h-2"/></svg><span><b>Support</b>Available online, 7 days a week</span></div>
        </div>
        <div class="acc" id="p-acc"></div>
        <div id="p-reviews" style="margin-top:36px"></div>
      </div>
    </div>

    <div style="margin-top:90px">
      <div class="sec-head"><span class="eyebrow">Keep Exploring</span><h2>You may also like</h2></div>
      <div class="grid" id="also-grid"></div>
    </div>
  </div>
</section>

<footer class="site" id="site-footer"></footer>
<script src="assets/js/app.js"></script>
<script>
(function () {
  var slug = new URLSearchParams(location.search).get('slug');
  var qty = 1, product = null, refreshWa = function () {};
  var $ = function (id) { return document.getElementById(id); };

  function accItem(title, body, open) {
    return '<div class="acc-item' + (open ? ' open' : '') + '"><button class="acc-head"><span>' + title + '</span><span>+</span></button>' +
      '<div class="acc-body">' + body + '</div></div>';
  }

  IKI.product(slug).then(function (p) {
    if (!p) { $('p-name').textContent = 'Product not found'; return; }
    product = p;
    document.title = p.name + ' — IKI Mall';
    $('p-img').src = p.image; $('p-img').alt = p.name;
    $('p-name').textContent = p.name;
    $('p-price').innerHTML = IKI.fmt(p.price) + (p.regular_price > p.price ? '<s>' + IKI.fmt(p.regular_price) + '</s>' : '');
    $('p-stars').innerHTML = IKI.stars(p.rating) + ' <span style="color:var(--muted);font-size:13px">(' + (p.reviews || 0) + ' reviews)</span>';
    $('p-short').textContent = p.short || '';
    var selColor = 'Blue';
    document.querySelectorAll('#p-colors .cdot').forEach(function (d) {
      d.addEventListener('click', function () {
        document.querySelectorAll('#p-colors .cdot').forEach(function (x) { x.classList.remove('on'); });
        d.classList.add('on'); selColor = d.getAttribute('data-color'); refreshWa();
      });
    });
    $('p-add').innerHTML = p.in_stock
      ? IKI.flipBtn('Add to Cart', 'block', 'id="add-btn"')
      : '<button class="btn block" disabled><span class="flip"><b class="f1">Out of Stock</b><b class="f2">Out of Stock</b></span></button>';
    var addBtn = $('add-btn');
    if (addBtn) addBtn.addEventListener('click', function () { IKI.cart.add(p.slug, qty); IKI.toast('Added to cart'); });
    var waNum = '';
    refreshWa = function () {
      if (!waNum) return;
      var msg = 'Assalam-o-Alaikum! I want to order: ' + p.name + ' (' + IKI.fmt(p.price) + ') x' + qty + ', Color: ' + selColor + ' — ' + location.origin + location.pathname + '?slug=' + p.slug;
      $('p-wa').href = 'https://wa.me/' + waNum + '?text=' + encodeURIComponent(msg);
    };
    IKI.settings().then(function (s) { waNum = s.whatsapp || ''; refreshWa(); });
    var desc = (p.description || '').split(/\n+/).filter(Boolean).map(function (t) { return '<p style="margin-bottom:12px">' + IKI.esc(t) + '</p>'; }).join('') || '<p>' + IKI.esc(p.short || '') + '</p>';
    $('p-acc').innerHTML =
      accItem('Product Description', desc, true) +
      accItem('Specifications', '<p>Category: ' + IKI.esc(p.category) + '<br>Availability: ' + (p.in_stock ? 'In stock, ready to dispatch' : 'Currently out of stock') + '<br>Sold by: IKI Mall, Karachi</p>') +
      accItem('Delivery &amp; Returns', '<p>Dispatched from Karachi within 1–2 working days. Delivery across Pakistan in 2–5 working days. Shipping is Rs 250, and free on orders over Rs 5,000. Easy returns within 7 days of delivery — item must be unused and in original packaging.</p>') +
      accItem('Care Instructions', '<p>Keep away from direct sunlight and harsh cleaning chemicals. Clean gently with a soft, dry cloth. Store in a cool, dry place.</p>');
    document.querySelectorAll('.acc-head').forEach(function (h) {
      h.addEventListener('click', function () { h.parentElement.classList.toggle('open'); });
    });
    /* Reviews: rating summary only — individual written reviews on the
       store are not linked to single products in our data, so we never
       attach a review to a product it was not written for. */
    if (p.rating > 0 && p.reviews > 0) {
      $('p-reviews').innerHTML = '<div class="notice"><b style="font-family:var(--font-head);font-size:19px">Customer rating: ' + p.rating.toFixed(1) + ' / 5</b><br>' +
        IKI.stars(p.rating) + '<br><span style="color:var(--grey)">Based on ' + p.reviews + ' verified customer reviews of this product on IKI Mall.</span></div>';
    }
    /* also like: same category */
    IKI.products().then(function (list) {
      var also = list.filter(function (x) { return x.slug !== p.slug && x.category === p.category; })
        .concat(list.filter(function (x) { return x.slug !== p.slug && x.category !== p.category; })).slice(0, 4);
      $('also-grid').innerHTML = also.map(IKI.cardHTML).join('');
      IKI.initReveals();
    });
  });

  $('q-minus').addEventListener('click', function () { qty = Math.max(1, qty - 1); $('q-val').value = qty; refreshWa(); });
  $('q-plus').addEventListener('click', function () { qty = Math.min(99, qty + 1); $('q-val').value = qty; refreshWa(); });
  $('q-val').addEventListener('change', function () { qty = Math.max(1, parseInt($('q-val').value, 10) || 1); $('q-val').value = qty; refreshWa(); });
})();
</script>

<?php
get_footer();
