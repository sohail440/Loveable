<?php
/**
 * Template Name: FAQ Page
 *
 * @package IKI_Mall
 */

get_header();
?>

<header id="site-header"></header>

<div class="page-hero"><div class="wrap">
  <span class="eyebrow">Support</span>
  <h1>Frequently asked questions</h1>
  <p>Shipping, payment, returns and warranty — the honest answers, based on how IKI Mall actually works.</p>
</div></div>

<section style="padding-top:0">
  <div class="wrap" style="max-width:900px">
    <div class="acc" id="faq-acc"></div>

    <div id="shipping" style="margin-top:70px">
      <span class="eyebrow">Policy Summary</span>
      <h2 style="font-size:32px;margin:10px 0 14px">Shipping policy</h2>
      <p style="color:var(--grey);line-height:1.7">Orders are dispatched from Karachi within 1–2 working days and delivered across Pakistan in 2–5 working days. Shipping costs Rs 250 per order and is free on orders over Rs 5,000. You pay cash when your order arrives (cash on delivery).</p>
    </div>
    <div id="returns" style="margin-top:44px">
      <span class="eyebrow">Policy Summary</span>
      <h2 style="font-size:32px;margin:10px 0 14px">Returns &amp; refunds</h2>
      <p style="color:var(--grey);line-height:1.7">You may return any unused item in its original packaging within 7 days of delivery for a replacement or refund. If an item arrives damaged or incorrect, contact us within 48 hours on WhatsApp with a photo and we will make it right. Refunds are processed to your bank account or mobile wallet within 5 working days of receiving the returned item.</p>
    </div>
    <div id="privacy" style="margin-top:44px">
      <span class="eyebrow">Policy Summary</span>
      <h2 style="font-size:32px;margin:10px 0 14px">Privacy &amp; terms</h2>
      <p style="color:var(--grey);line-height:1.7">We only use your name, phone and address to deliver your order and to contact you about it. We never sell your personal information. By ordering, you agree to our shipping and returns terms above; prices and stock can change, and an order is confirmed once we contact you.</p>
    </div>
  </div>
</section>

<footer class="site" id="site-footer"></footer>
<script src="assets/js/app.js"></script>
<script>
(function () {
  var faqs = [
    ['How long does delivery take?', 'Orders are dispatched from Karachi within 1–2 working days. Delivery takes 2–5 working days anywhere in Pakistan.'],
    ['What are the shipping charges?', 'Shipping is a flat Rs 250 per order — and completely free on orders over Rs 5,000.'],
    ['How do I pay?', 'Cash on delivery: you pay in cash when your parcel arrives. No card or advance payment is needed.'],
    ['Can I return a product?', 'Yes. Return any unused item in its original packaging within 7 days of delivery for a replacement or refund. See the returns summary below.'],
    ['What if my item arrives damaged or wrong?', 'Message us on WhatsApp within 48 hours with a photo of the item and we will arrange a replacement or refund.'],
    ['Are your products genuine?', 'Yes. Every product is sourced and checked by our team before it is listed and again before dispatch. What you see on the product page is what arrives.'],
    ['Do products have a warranty?', 'Electronics are checked and working before dispatch. If an item stops working within the 7-day return window due to a fault, we replace or refund it under our returns promise.'],
    ['How can I track or change my order?', 'Message us on WhatsApp with your order number (it starts with IKI-) and we will update you or adjust the order before dispatch.']
  ];
  document.getElementById('faq-acc').innerHTML = faqs.map(function (f, i) {
    return '<div class="acc-item' + (i === 0 ? ' open' : '') + '"><button class="acc-head"><span>' + f[0] + '</span><span>+</span></button><div class="acc-body"><p>' + f[1] + '</p></div></div>';
  }).join('');
  document.querySelectorAll('.acc-head').forEach(function (h) {
    h.addEventListener('click', function () { h.parentElement.classList.toggle('open'); });
  });
})();
</script>

<?php
get_footer();
