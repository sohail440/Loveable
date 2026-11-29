<?php
/**
 * Template Name: About Page
 *
 * @package IKI_Mall
 */

get_header();
?>



<!-- ============ About hero: striped, arch, marquee behind ============ -->
<div class="about-hero">
  <div class="about-marquee" id="about-marquee"></div>
  <div class="arch reveal"><img id="about-hero-img" alt="IKI Mall products"></div>
  <div class="under"><span>Quality products for everyday life</span><span>• Karachi, Pakistan</span></div>
</div>

<!-- ============ Story ============ -->
<section>
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="eyebrow">Our Story</span>
      <h2>A small Karachi store with a simple rule</h2>
      <p>IKI Mall began in Karachi with one rule: never sell anything we would not use in our own homes. From beauty and skincare to tech essentials and our own IKI Fresh flavours, every product is checked by hand before it goes on the shelf — and before it is dispatched to you.</p>
      <p style="margin-top:14px">Today we deliver across Pakistan with cash on delivery, honest prices and a 7-day returns promise, and our customers have left hundreds of real reviews that keep us accountable every single day.</p>
    </div>
    <div class="philosophy reveal">
      <figure><img id="about-philosophy-img" alt="Packing an IKI Mall order with care"></figure>
      <div class="card">
        <span class="eyebrow">Our Philosophy</span>
        <h3>Checked, packed, and sent with care</h3>
        <p>Every order is packed in our Karachi workspace the way we would pack it for family — checked once, wrapped properly, and dispatched fast. If something is not right, our 7-day easy returns mean you never carry the risk.</p>
      </div>
    </div>
  </div>
</section>

<div class="fullbleed"><img id="about-nature-img" alt="Natural ingredients behind IKI Fresh and IKI Beauty"></div>

<!-- ============ Why IKI x4 ============ -->
<section>
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow">Why IKI Mall</span><h2>Four promises we keep</h2></div>
    <div class="why4">
      <div class="w reveal"><span class="eyebrow">01</span><h3>Genuine Products</h3><p>What you see is what arrives. Every item is sourced and checked before listing — no copies, no surprises.</p></div>
      <div class="w reveal"><span class="eyebrow">02</span><h3>Honest Prices</h3><p>Real discounts on real prices. The price you see is the price you pay, with cash on delivery across Pakistan.</p></div>
      <div class="w reveal"><span class="eyebrow">03</span><h3>Fast Dispatch</h3><p>Orders leave Karachi within 1–2 working days, and shipping is free on orders over Rs 5,000.</p></div>
      <div class="w reveal"><span class="eyebrow">04</span><h3>7-Day Returns</h3><p>Changed your mind? Return any unused item within 7 days of delivery — simple and fair.</p></div>
    </div>
    <p class="word-reveal reveal" id="word-reveal" style="margin-top:80px">Good products should not need big promises. They need honest prices, careful packing, and a store that answers when you call. That is the whole idea behind IKI Mall — quality for everyday life, delivered from Karachi to your door.</p>
  </div>
</section>

<!-- ============ Mosaic ============ -->
<section style="padding-top:0">
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow">Designed for Impact</span><h2>Small details, done properly</h2></div>
    <div class="mosaic" id="mosaic"></div>
  </div>
</section>



<script>
(function () {
  var mq = ''; for (var i = 0; i < 6; i++) mq += 'About us – About us – ';
  document.getElementById('about-marquee').textContent = mq;
  IKI.assets().then(function (a) {
    if (a.about_hero) document.getElementById('about-hero-img').src = a.about_hero;
    if (a.about_philosophy) document.getElementById('about-philosophy-img').src = a.about_philosophy;
    if (a.about_nature) document.getElementById('about-nature-img').src = a.about_nature;
    IKI.products().then(function (list) {
      var totalReviews = list.reduce(function (s, p) { return s + (p.reviews || 0); }, 0);
      document.getElementById('mosaic').innerHTML =
        (a.about_mosaic1 ? '<figure class="reveal"><img loading="lazy" src="' + IKI.esc(a.about_mosaic1) + '" alt="Quality checking a product"></figure>' : '') +
        '<div class="tile reveal"><span class="big">' + list.length + '</span><span>Products, each checked before listing</span></div>' +
        (a.about_mosaic2 ? '<figure class="reveal"><img loading="lazy" src="' + IKI.esc(a.about_mosaic2) + '" alt="IKI Beauty soap"></figure>' : '') +
        (a.about_mosaic3 ? '<figure class="reveal"><img loading="lazy" src="' + IKI.esc(a.about_mosaic3) + '" alt="IKI Tech hard drive on a desk"></figure>' : '') +
        '<div class="tile light reveal"><span class="big">' + totalReviews + '+</span><span>Real customer reviews on our store</span></div>' +
        (a.about_mosaic4 ? '<figure class="reveal"><img loading="lazy" src="' + IKI.esc(a.about_mosaic4) + '" alt="Aab-e-Samar by IKI Fresh"></figure>' : '') +
        '<div class="tile reveal"><span class="big">7 days</span><span>Easy returns on every order</span></div>' +
        '<div class="tile light reveal"><span class="big">COD</span><span>Cash on delivery, anywhere in Pakistan</span></div>'
      IKI.initReveals();
    });
  });
  /* word-by-word reveal on scroll */
  var wr = document.getElementById('word-reveal');
  wr.innerHTML = wr.textContent.trim().split(/\s+/).map(function (w) { return '<span>' + w + '</span>'; }).join(' ');
  var spans = wr.querySelectorAll('span');
  function update() {
    var r = wr.getBoundingClientRect();
    var progress = Math.max(0, Math.min(1, (window.innerHeight * 0.85 - r.top) / (r.height + 120)));
    var lit = Math.floor(progress * spans.length);
    spans.forEach(function (s, i) { s.classList.toggle('lit', i < lit); });
  }
  window.addEventListener('scroll', update, { passive: true }); update();
})();
</script>

<?php
get_footer();
