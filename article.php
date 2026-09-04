<?php
require_once __DIR__ . '/includes/db.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM news WHERE id = ? AND is_published = 1');
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: news.php');
    exit;
}

$PAGE_TITLE = $post['title'] . ' — Best Brains Academy';
$PAGE_DESC  = excerpt($post['body']);
$ACTIVE     = 'news';
require __DIR__ . '/includes/site-header.php';
?>
  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(51,32,63,.82),rgba(74,46,96,.82)),url('<?= e($post['image'] ?: 'assets/img/img-06.jpeg') ?>')">
    <div class="container">
      <h1><?= e($post['title']) ?></h1>
      <p class="crumbs"><a href="index.php">Home</a> / <a href="news.php">News</a> / Article</p>
    </div>
  </section>

  <!-- ======= Article ======= -->
  <section class="section">
    <div class="container" style="max-width:860px;">
      <span class="date" style="display:inline-block;background:var(--site-surface-tint);color:var(--site-primary);font-family:'Montserrat',sans-serif;font-size:12.5px;font-weight:700;padding:5px 14px;border-radius:30px;margin-bottom:18px;"><i class="far fa-calendar"></i> <?= e(format_date($post['published_at'])) ?></span>
<?php if ($post['image']): ?>
      <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" style="border-radius:16px;box-shadow:var(--ns-shadow-card);width:100%;max-height:520px;object-fit:cover;margin-bottom:32px;">
<?php endif; ?>
      <div style="color:var(--site-text-muted);">
<?php foreach (preg_split('/\R{2,}|\\\\n\\\\n/', trim($post['body'])) as $para): ?>
        <p><?= e(trim($para)) ?></p>
<?php endforeach; ?>
      </div>
      <div style="margin-top:38px;">
        <a href="news.php" class="btn btn-navy"><i class="fas fa-arrow-left"></i> Back to News</a>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
