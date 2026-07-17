<?php
$PAGE_TITLE = 'News & Events — Best Brains Academy';
$PAGE_DESC  = 'Latest news, notices and events from Best Brains Academy, Liberia.';
$ACTIVE     = 'news';
require __DIR__ . '/includes/site-header.php';

$posts = db()->query(
    'SELECT id, title, body, image, published_at
       FROM news
      WHERE is_published = 1
      ORDER BY published_at DESC, id DESC'
)->fetchAll();
?>
  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(2,29,58,.82),rgba(7,41,77,.82)),url('assets/img/img-06.jpeg')">
    <div class="container">
      <h1>News &amp; Events</h1>
      <p class="crumbs"><a href="index.html">Home</a> / News &amp; Events</p>
    </div>
  </section>

  <!-- ======= News Grid ======= -->
  <section class="section">
    <div class="container">
      <div class="section-title">
        <h5>Stay Updated</h5>
        <h2>Latest From Best Brains Academy</h2>
        <div class="title-bar"></div>
      </div>
<?php if (!$posts): ?>
      <p style="text-align:center; color:var(--site-text-muted);">No news has been published yet. Please check back soon.</p>
<?php else: ?>
      <div class="grid-3">
<?php foreach ($posts as $post): ?>
        <div class="card news-card reveal">
          <img src="<?= e($post['image'] ?: 'assets/img/logo.jpeg') ?>" alt="<?= e($post['title']) ?>" class="card-img" loading="lazy">
          <div class="card-body">
            <span class="date"><?= e(format_date($post['published_at'])) ?></span>
            <h4><?= e($post['title']) ?></h4>
            <p><?= e(excerpt($post['body'])) ?></p>
            <a href="article.php?id=<?= (int) $post['id'] ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
<?php endforeach; ?>
      </div>
<?php endif; ?>
    </div>
  </section>

  <!-- ======= CTA ======= -->
  <section class="cta-banner">
    <div class="container">
      <h2>Be Part of Our Next Story</h2>
      <p>Follow us on social media and visit this page for the latest news, notices and upcoming events.</p>
      <a href="contact.html" class="btn btn-gold">Get In Touch</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
