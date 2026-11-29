<?php
/**
 * Template Name: Cart Page
 *
 * @package IKI_Mall
 */

get_header();
?>

<header id="site-header"></header>

<div class="page-hero"><div class="wrap">
  <span class="eyebrow">Checkout</span>
  <h1>Your cart</h1>
  <p>Cash on delivery across Pakistan. Free shipping on orders over Rs 5,000.</p>
</div></div>

<section style="padding-top:0">
  <div class="wrap">
    <div id="cart-empty" class="empty" style="display:none">
      <h2 style="font-size:28px;color:var(--ink);margin-bottom:10px">Your cart is empty</h2>
      <p style="margin-bottom:24px">Browse the shop and add something you like.</p>
      <a class='btn' href='/shop'><span class="flip"><b class="f1">Go to Shop</b><b class="f2">Go to Shop</b></span></a>
    </div>
    <div class="cart-layout" id="cart-layout">
      <div>
        <table class="cart">
          <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th></th></tr></thead>
          <tbody id="cart-rows"></tbody>
        </table>
      </div>
      <div>
        <div class="summary" style="margin-bottom:20px">
          <h3 style="font-size:21px;margin-bottom:12px">Order summary</h3>
          <div class="row"><span>Subtotal</span><span id="sum-sub">—</span></div>
          <div class="row"><span>Shipping</span><span id="sum-ship">—</span></div>
          <div class="row total"><span>Total</span><span id="sum-total">—</span></div>
          <p id="ship-note" style="color:var(--grey);font-size:13.5px;margin-top:10px"></p>
        </div>
        <div class="form-card" style="padding:28px">
          <h3 style="font-size:21px;margin-bottom:18px">Delivery details</h3>
          <form id="checkout-form">
            <div class="field"><label for="co-name">Full name</label><input id="co-name" required></div>
            <div class="field"><label for="co-phone">Phone (WhatsApp)</label><input id="co-phone" required></div>
            <div class="field"><label for="co-address">Complete address</label><textarea id="co-address" rows="3" required></textarea></div>
            <div class="field"><label for="co-city">City</label><input id="co-city" required></div>
            <div class="field"><label for="co-note">Note (optional)</label><input id="co-note"></div>
            <button class="btn block" type="submit"><span class="flip"><b class="f1">Place Order — COD</b><b class="f2">Place Order — COD</b></span></button>
          </form>
          <a class="btn ghost block" id="wa-order" target="_blank" rel="noopener" style="margin-top:12px"><span class="flip"><b class="f1">Order on WhatsApp Instead</b><b class="f2">Order on WhatsApp Instead</b></span></a>
          <div id="order-success" style="display:none;margin-top:18px" class="notice"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="site" id="site-footer"></footer>
<script src="assets/js/app.js"></script>
<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var products = [], settings = {};

  function lines() {
    return IKI.cart.get().map(function (it) {
      var p = products.find(function (x) { return x.slug === it.slug; });
      return p ? { p: p, qty: it.qty } : null;
    }).filter(Boolean);
  }
  function totals() {
    var sub = lines().reduce(function (a, l) { return a + l.p.price * l.qty; }, 0);
    var fee = Number(settings.shipping_fee || 250), freeOver = Number(settings.free_shipping_threshold || 5000);
    var ship = sub === 0 ? 0 : (sub >= freeOver ? 0 : fee);
    return { sub: sub, ship: ship, total: sub + ship, freeOver: freeOver };
  }
  function render() {
    var ls = lines(), t = totals();
    $('cart-empty').style.display = ls.length ? 'none' : 'block';
    $('cart-layout').style.display = ls.length ? 'grid' : 'none';
    $('cart-rows').innerHTML = ls.map(function (l) {
      return '<tr><td><div style="display:flex;gap:14px;align-items:center"><img src="' + l.p.image + '" alt=""><div><b style="font-size:15px">' + IKI.esc(l.p.name) + '</b><br><span style="color:var(--muted);font-size:13px">' + IKI.esc(l.p.category) + '</span></div></div></td>' +
        '<td>' + IKI.fmt(l.p.price) + '</td>' +
        '<td><div class="qty"><button data-dec="' + l.p.slug + '">−</button><input value="' + l.qty + '" data-qty="' + l.p.slug + '"><button data-inc="' + l.p.slug + '">+</button></div></td>' +
        '<td><b>' + IKI.fmt(l.p.price * l.qty) + '</b></td>' +
        '<td><button data-del="' + l.p.slug + '" style="background:none;border:0;font-size:19px;cursor:pointer" aria-label="Remove">×</button></td></tr>';
    }).join('');
    $('sum-sub').textContent = IKI.fmt(t.sub);
    $('sum-ship').textContent = t.ship === 0 ? 'FREE' : IKI.fmt(t.ship);
    $('sum-total').textContent = IKI.fmt(t.total);
    $('ship-note').textContent = t.ship === 0 ? 'You unlocked free shipping.' : 'Add ' + IKI.fmt(t.freeOver - t.sub) + ' more for free shipping.';
    /* WhatsApp order link */
    var msg = 'Assalam-o-Alaikum! I want to order:\n' + ls.map(function (l) { return '• ' + l.p.name + ' x' + l.qty + ' — ' + IKI.fmt(l.p.price * l.qty); }).join('\n') +
      '\nSubtotal: ' + IKI.fmt(t.sub) + '\nShipping: ' + (t.ship === 0 ? 'FREE' : IKI.fmt(t.ship)) + '\nTotal: ' + IKI.fmt(t.total);
    $('wa-order').href = 'https://wa.me/' + (settings.whatsapp || '') + '?text=' + encodeURIComponent(msg);
    document.querySelectorAll('[data-inc]').forEach(function (b) { b.addEventListener('click', function () { change(b.getAttribute('data-inc'), 1); }); });
    document.querySelectorAll('[data-dec]').forEach(function (b) { b.addEventListener('click', function () { change(b.getAttribute('data-dec'), -1); }); });
    document.querySelectorAll('[data-del]').forEach(function (b) { b.addEventListener('click', function () { removeItem(b.getAttribute('data-del')); }); });
    document.querySelectorAll('[data-qty]').forEach(function (inp) { inp.addEventListener('change', function () { setQty(inp.getAttribute('data-qty'), parseInt(inp.value, 10) || 1); }); });
  }
  function change(slug, d) { var items = IKI.cart.get(); items.forEach(function (it) { if (it.slug === slug) it.qty = Math.max(1, it.qty + d); }); IKI.cart.set(items); render(); }
  function setQty(slug, q) { var items = IKI.cart.get(); items.forEach(function (it) { if (it.slug === slug) it.qty = Math.max(1, q); }); IKI.cart.set(items); render(); }
  function removeItem(slug) { IKI.cart.set(IKI.cart.get().filter(function (it) { return it.slug !== slug; })); render(); }

  Promise.all([IKI.products(), IKI.settings()]).then(function (r) { products = r[0]; settings = r[1]; render(); });

  $('checkout-form').addEventListener('submit', function (e) {
    e.preventDefault();
    var payload = {
      name: $('co-name').value.trim(), phone: $('co-phone').value.trim(),
      address: $('co-address').value.trim(), city: $('co-city').value.trim(),
      note: $('co-note').value.trim(),
      items: IKI.cart.get()
    };
    fetch('api/order.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) })
      .then(function (r) { return r.json().then(function (j) { if (!r.ok) throw new Error(j.error || 'Order failed'); return j; }); })
      .then(function (j) {
        IKI.cart.set([]);
        render();
        var box = $('order-success');
        box.style.display = 'block';
        box.innerHTML = '<b style="font-family:var(--font-head);font-size:19px">Order placed — thank you!</b><br>Your order number is <b>' + IKI.esc(j.id) + '</b>. Total payable on delivery: <b>' + IKI.fmt(j.total) + '</b>. We will call or WhatsApp you shortly to confirm.';
        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
      })
      .catch(function (err) {
        var box = $('order-success');
        box.style.display = 'block';
        box.innerHTML = '<b>Could not place the order automatically</b> (' + IKI.esc(err.message) + '). Please use the “Order on WhatsApp Instead” button above — your cart is saved.';
      });
  });
})();
</script>

<?php
get_footer();
