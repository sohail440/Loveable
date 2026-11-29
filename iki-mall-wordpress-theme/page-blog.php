<?php
/**
 * Template Name: Blog Page
 *
 * @package IKI_Mall
 */

get_header();
?>

<header id="site-header"></header>

<div class="page-hero"><div class="wrap">
  <span class="eyebrow">Blog</span>
  <h1>Articles</h1>
  <p>Explore practical guides on skincare, everyday tech and the kitchen — written by the IKI Mall team.</p>
</div></div>

<section style="padding-top:10px">
  <div class="wrap">
    <p class="mono" style="color:var(--muted);margin-bottom:14px">Browse Topics</p>
    <div class="pills" id="topic-pills"></div>
    <div class="blog-grid" id="blog-grid"></div>
  </div>
</section>

<footer class="site" id="site-footer"></footer>
<script src="assets/js/app.js"></script>
<script>
(function () {
  var posts = [], active = 'All';
  function renderPills() {
    var topics = ['All'];
    posts.forEach(function (p) { if (topics.indexOf(p.topic) < 0) topics.push(p.topic); });
    document.getElementById('topic-pills').innerHTML = topics.map(function (t) {
      return '<button class="' + (t === active ? 'on' : '') + '" data-t="' + IKI.esc(t) + '">' + IKI.esc(t) + '</button>';
    }).join('');
    document.querySelectorAll('#topic-pills button').forEach(function (b) {
      b.addEventListener('click', function () { active = b.getAttribute('data-t'); renderPills(); render(); });
    });
  }
  function render() {
    var list = active === 'All' ? posts : posts.filter(function (p) { return p.topic === active; });
    document.getElementById('blog-grid').innerHTML = list.map(function (p) {
      return '<article class="bcard reveal"><a href="article.html?slug=' + encodeURIComponent(p.slug) + '"><img loading="lazy" src="' + p.image + '" alt="' + IKI.esc(p.title) + '"></a>' +
        '<div class="bb"><span class="eyebrow">' + IKI.esc(p.topic) + ' · ' + IKI.esc(p.date) + '</span><h3><a href="article.html?slug=' + encodeURIComponent(p.slug) + '">' + IKI.esc(p.title) + '</a></h3><p>' + IKI.esc(p.excerpt) + '</p></div></article>';
    }).join('');
    IKI.initReveals();
  }
  IKI.posts().then(function (list) { posts = list; renderPills(); render(); });
})();
</script>

<?php
get_footer();
