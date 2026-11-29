<?php
/**
 * Template Name: Blog Page
 *
 * @package IKI_Mall
 */

get_header();
?>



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



<script>
(function () {
  var posts = [], active = 'All';
  var postSlug = new URLSearchParams(location.search).get('post');
  function renderPills() {
    var topics = ['All'];
    posts.forEach(function (p) { if (p.topic && topics.indexOf(p.topic) < 0) topics.push(p.topic); });
    document.getElementById('topic-pills').innerHTML = topics.map(function (t) {
      return '<button class="' + (t === active ? 'on' : '') + '" data-t="' + IKI.esc(t) + '">' + IKI.esc(t) + '</button>';
    }).join('');
    document.querySelectorAll('#topic-pills button').forEach(function (b) {
      b.addEventListener('click', function () { active = b.getAttribute('data-t'); renderPills(); render(); });
    });
  }
  function render() {
    var grid = document.getElementById('blog-grid');
    if (postSlug) {
      var post = posts.find(function (p) { return p.slug === postSlug; });
      document.getElementById('topic-pills').style.display = 'none';
      if (!post) { grid.innerHTML = '<div class="empty">Article not found. <a href="/blog/" style="text-decoration:underline">Back to all articles</a></div>'; return; }
      var image = post.image ? '<img src="' + IKI.esc(post.image) + '" alt="' + IKI.esc(post.title) + '">' : '';
      var body = IKI.esc(post.content || post.excerpt || '').replace(/\r?\n/g, '<br>');
      document.querySelector('.page-hero').style.display = 'none';
      grid.innerHTML = '<article><header class="article-hero">' + image + '<div class="cap"><div class="wrap"><span class="eyebrow">' + IKI.esc(post.topic || 'IKI MALL') + ' · ' + IKI.esc(post.date || '') + '</span><h1>' + IKI.esc(post.title) + '</h1></div></div></header><div class="article-body">' + (body ? '<p>' + body + '</p>' : '') + '<a href="/blog/" style="text-decoration:underline">← Back to all articles</a></div></article>';
      document.title = post.title + ' — IKI Mall';
      return;
    }
    var list = active === 'All' ? posts : posts.filter(function (p) { return p.topic === active; });
    grid.innerHTML = list.map(function (p) {
      var image = p.image ? '<img loading="lazy" src="' + IKI.esc(p.image) + '" alt="' + IKI.esc(p.title) + '">' : '';
      return '<article class="bcard reveal"><a href="' + IKI.esc(p.url || '/blog/') + '">' + image + '</a>' +
        '<div class="bb"><span class="eyebrow">' + IKI.esc(p.topic) + ' · ' + IKI.esc(p.date) + '</span><h3><a href="' + IKI.esc(p.url || '/blog/') + '">' + IKI.esc(p.title) + '</a></h3><p>' + IKI.esc(p.excerpt) + '</p></div></article>';
    }).join('');
    IKI.initReveals();
  }
  IKI.posts().then(function (list) { posts = list; if (!postSlug) renderPills(); render(); });
})();
</script>

<?php
get_footer();
