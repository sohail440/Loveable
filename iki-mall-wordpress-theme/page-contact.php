<?php
/**
 * Template Name: Contact Page
 *
 * @package IKI_Mall
 */

get_header();
?>



<div class="page-hero"><div class="wrap">
  <span class="eyebrow">Contact</span>
  <h1>Get in touch</h1>
  <p>We are here to help with orders, products and returns. Message us any time — we reply 7 days a week.</p>
  <img id="contact-hero-img" alt="IKI Mall customer support" style="width:100%;height:320px;object-fit:cover;border-radius:14px;margin-top:36px">
</div></div>

<section style="padding-top:0">
  <div class="wrap">
    <div class="contact-grid">
      <div>
        <div class="info-block reveal">
          <span class="eyebrow">Customer Support</span>
          <h3>Talk to a real person</h3>
          <p>Email: <span id="c-email"></span><br>Phone / WhatsApp: <span id="c-phone"></span><br>Support hours: 7 days a week, 9am – 9pm (PKT)</p>
        </div>
        <div class="info-block reveal">
          <span class="eyebrow">Visit Us</span>
          <h3>Karachi, Pakistan</h3>
          <p>IKI Mall is based in <span id="c-city"></span>. Orders are dispatched from Karachi to all of Pakistan.</p>
        </div>
        <div class="info-block reveal">
          <span class="eyebrow">Connect With Us</span>
          <h3>Socials</h3>
          <p><a id="c-fb" href="#" style="text-decoration:underline">Facebook</a> · <a id="c-ig" href="#" style="text-decoration:underline">Instagram</a></p>
        </div>
      </div>
      <div class="form-card reveal">
        <h2 style="font-size:28px;margin-bottom:6px">Send us a message</h2>
        <p style="color:var(--grey);margin-bottom:22px">We usually reply within a few hours.</p>
        <form id="contact-form">
          <div class="field"><label for="f-name">Name</label><input id="f-name" required></div>
          <div class="field"><label for="f-email">Email</label><input id="f-email" type="email"></div>
          <div class="field"><label for="f-subject">Subject</label><input id="f-subject"></div>
          <div class="field"><label for="f-message">Message</label><textarea id="f-message" rows="5" required></textarea></div>
          <button class="btn block" type="submit"><span class="flip"><b class="f1">Send Message</b><b class="f2">Send Message</b></span></button>
          <p id="form-note" style="margin-top:14px;color:var(--grey);font-size:14px"></p>
        </form>
      </div>
    </div>
    <div class="map reveal">
      <iframe title="Map of Karachi" src="https://www.google.com/maps?q=Karachi,Pakistan&output=embed" loading="lazy"></iframe>
    </div>
  </div>
</section>



<script>
(function () {
  IKI.assets().then(function (a) { if (a.contact_hero) document.getElementById('contact-hero-img').src = a.contact_hero; else document.getElementById('contact-hero-img').style.display = 'none'; });
  IKI.settings().then(function (s) {
    document.getElementById('c-email').textContent = s.email || '';
    document.getElementById('c-phone').textContent = s.phone || '';
    document.getElementById('c-city').textContent = s.city || '';
    document.getElementById('c-fb').href = s.facebook || '#';
    document.getElementById('c-ig').href = s.instagram || '#';
  });
  document.getElementById('contact-form').addEventListener('submit', function (e) {
    e.preventDefault();
    var payload = {
      name: document.getElementById('f-name').value.trim(),
      email: document.getElementById('f-email').value.trim(),
      subject: document.getElementById('f-subject').value.trim(),
      message: document.getElementById('f-message').value.trim()
    };
    var note = document.getElementById('form-note');
    var body = new URLSearchParams();
    body.set('action', 'iki_mall_contact');
    body.set('nonce', (window.ikiMallTheme && ikiMallTheme.contactNonce) || '');
    Object.keys(payload).forEach(function (key) { body.set(key, payload[key]); });
    fetch((window.ikiMallTheme && ikiMallTheme.ajaxUrl) || '/wp-admin/admin-ajax.php', {
      method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' }, body: body.toString(), credentials: 'same-origin'
    })
      .then(function (r) { return r.json().then(function (data) { if (!r.ok || !data.success) throw new Error(data.data && data.data.message ? data.data.message : 'Unable to send message.'); return data; }); })
      .then(function () { note.textContent = 'Message sent — thank you! We will reply soon.'; e.target.reset(); IKI.toast('Message sent'); })
      .catch(function (err) { note.textContent = err.message || 'Message could not be sent. Please try again.'; });
  });
})();
</script>

<?php
get_footer();
