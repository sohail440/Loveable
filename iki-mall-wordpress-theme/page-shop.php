<?php
/**
 * Template Name: Shop Page
 *
 * @package IKI_Mall
 */

get_header();
?>



<section class="shop-hero" id="shop-hero">
  <img class="bgimg" id="shop-hero-img" alt="" style="display:none">
  <div class="wrap inner">
    <span class="eyebrow" style="color:#999">Shop</span>
    <h1 id="shop-title">Shop</h1>
    <p id="shop-sub">Every product is checked before dispatch and backed by our 7-day easy returns promise.</p>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="shop-layout">
      <aside class="filters">
        <h4>Categories</h4>
        <div id="filter-cats"></div>
        <h4>Availability</h4>
        <label><input type="checkbox" id="filter-stock"> In stock only</label>
        <h4>Need help?</h4>
        <p style="color:var(--grey);font-size:14.5px;line-height:1.6">Message us on WhatsApp and we will help you pick the right product.</p>
      </aside>
      <div>
        <div class="shop-tools">
          <input type="search" id="tool-q" placeholder="Search products…">
          <select id="tool-sort">
            <option value="">Sort: Featured</option>
            <option value="price-asc">Price: Low to High</option>
            <option value="price-desc">Price: High to Low</option>
            <option value="rating">Top Rated</option>
            <option value="name">Name A–Z</option>
          </select>
        </div>
        <p class="mono" id="result-count" style="color:var(--muted);margin-bottom:18px"></p>
        <div class="grid" id="shop-grid" style="grid-template-columns:repeat(3,1fr)"></div>
        <div class="empty" id="shop-empty" style="display:none">No products match your filters. <a href='/shop' style='text-decoration:underline'>View everything</a></div>
        <div class="trust-row">
          <div class="t"><b>Free Shipping</b><p>Free on all orders over Rs 5,000, anywhere in Pakistan.</p></div>
          <div class="t"><b>Flexible Payment</b><p>Cash on delivery — pay when your order arrives.</p></div>
          <div class="t"><b>Easy Returns</b><p>Changed your mind? Return within 7 days, no fuss.</p></div>
          <div class="t"><b>Online Support</b><p>Real people on WhatsApp and email, 7 days a week.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>



<script>
(function () {
  var params = new URLSearchParams(location.search);
  var state = { cat: params.get('cat') || params.get('product_cat') || '', q: params.get('q') || '', sort: '', stock: false };
  var all = [];
  var catHero = { 'IKI Beauty': 'shophero_beauty', 'IKI Tech': 'shophero_tech', 'IKI Fresh': 'shophero_fresh', 'IKI Care': 'shophero_care', 'IKI Health': 'shophero_health', 'IKI Customized': 'shophero_customized' };

  function renderCats() {
    var cats = [];
    all.forEach(function (p) { if (cats.indexOf(p.category) < 0) cats.push(p.category); });
    cats.sort();
    var html = '<a href="#" data-cat="" class="' + (!state.cat ? 'on' : '') + '">All Products</a>' +
      cats.map(function (c) {
        return '<a href="#" data-cat="' + IKI.esc(c) + '" class="' + (state.cat === c ? 'on' : '') + '">' + IKI.esc(c) + '</a>';
      }).join('');
    document.getElementById('filter-cats').innerHTML = html;
    document.querySelectorAll('#filter-cats a').forEach(function (a) {
      a.addEventListener('click', function (e) { e.preventDefault(); state.cat = a.getAttribute('data-cat'); renderCats(); render(); });
    });
  }

  function render() {
    var list = all.slice();
    if (state.cat) list = list.filter(function (p) { return p.category === state.cat || (p.categories || []).indexOf(state.cat) >= 0; });
    if (state.q) { var q = state.q.toLowerCase(); list = list.filter(function (p) { return p.name.toLowerCase().indexOf(q) >= 0 || p.category.toLowerCase().indexOf(q) >= 0; }); }
    if (state.stock) list = list.filter(function (p) { return p.in_stock; });
    if (state.sort === 'price-asc') list.sort(function (a, b) { return a.price - b.price; });
    if (state.sort === 'price-desc') list.sort(function (a, b) { return b.price - a.price; });
    if (state.sort === 'rating') list.sort(function (a, b) { return b.rating - a.rating; });
    if (state.sort === 'name') list.sort(function (a, b) { return a.name.localeCompare(b.name); });
    document.getElementById('shop-grid').innerHTML = list.map(IKI.cardHTML).join('');
    document.getElementById('shop-empty').style.display = list.length ? 'none' : 'block';
    document.getElementById('result-count').textContent = list.length + ' products';
    var taglines = {
      'IKI Beauty': 'Skincare and self-care essentials, picked for Pakistani weather.',
      'IKI Tech': 'Functional gadgets and accessories for productive, everyday life.',
      'IKI Fresh': 'Flavours, freshness and pantry favourites, delivered to your door.',
      'IKI Care': 'Everyday care essentials for you, your family and your home.',
      'IKI Health': 'Small, useful tools for a healthier daily routine.',
      'IKI Customized': 'Made-to-order gifts and keepsakes, personalised for you.'
    };
    document.getElementById('shop-title').textContent = state.cat ? state.cat.replace('IKI ', '') : 'Shop';
    document.getElementById('shop-sub').textContent = state.cat ? (taglines[state.cat] || 'Shop the ' + state.cat.replace('IKI ', '') + ' collection.') : 'Every product is checked before dispatch and backed by our 7-day easy returns promise.';
    IKI.initReveals();
    /* hero image per category */
    IKI.assets().then(function (a) {
      var img = document.getElementById('shop-hero-img');
      var key = catHero[state.cat];
      if (key && a[key]) { img.src = a[key]; img.style.display = 'block'; }
      else { img.style.display = 'none'; img.removeAttribute('src'); }
    });
  }

  IKI.products().then(function (list) {
    all = list;
    if (state.cat && !all.some(function (p) { return p.category === state.cat || (p.categories || []).indexOf(state.cat) >= 0; })) {
      var match = all.find(function (p) { return (p.category || '').toLowerCase().replace(/[^a-z0-9]+/g, '-') === state.cat.toLowerCase(); });
      if (match) state.cat = match.category;
    }
    document.getElementById('tool-q').value = state.q;
    renderCats(); render();
  });
  document.getElementById('tool-q').addEventListener('input', function (e) { state.q = e.target.value; render(); });
  document.getElementById('tool-sort').addEventListener('change', function (e) { state.sort = e.target.value; render(); });
  document.getElementById('filter-stock').addEventListener('change', function (e) { state.stock = e.target.checked; render(); });
})();
</script>

<?php
get_footer();
