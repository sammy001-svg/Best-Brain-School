<?php
$PAGE_TITLE = 'Gallery — Best Brains Academy';
$PAGE_DESC  = 'Photo gallery of Best Brains Academy — graduations, marching band, sports, academics and campus life.';
$ACTIVE     = 'student-life';
require __DIR__ . '/includes/site-header.php';

$photos = db()->query(
    'SELECT image, caption FROM gallery ORDER BY sort_order ASC, id ASC'
)->fetchAll();
?>
  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(51,32,63,.82),rgba(74,46,96,.82)),url('assets/img/img-02.jpeg')">
    <div class="container">
      <h1>Our Gallery</h1>
      <p class="crumbs"><a href="index.php">Home</a> / Gallery</p>
    </div>
  </section>

  <!-- ======= Gallery ======= -->
  <section class="section">
    <div class="container">
      <div class="section-title">
        <h5>Campus Moments</h5>
        <h2>Life at Best Brains Academy in Pictures</h2>
        <div class="title-bar"></div>
        <p>Click any photo to view it in full size.</p>
      </div>
<?php if (!$photos): ?>
      <p style="text-align:center; color:var(--site-text-muted);">The gallery is being updated. Please check back soon.</p>
<?php else: ?>
      <div class="gallery-grid">
<?php foreach ($photos as $photo): ?>
        <div class="gallery-item reveal"><img src="<?= e($photo['image']) ?>" alt="<?= e($photo['caption']) ?>" loading="lazy"><div class="overlay"><?= e($photo['caption']) ?></div></div>
<?php endforeach; ?>
      </div>
<?php endif; ?>
    </div>
  </section>

  <!-- Lightbox -->
  <div class="lightbox" role="dialog" aria-label="Image preview">
    <button class="close" aria-label="Close preview"><i class="fas fa-times"></i></button>
    <img src="" alt="">
  </div>

  <!-- ======= CTA ======= -->
  <section class="cta-banner">
    <div class="container">
      <h2>Your Child Belongs in These Pictures</h2>
      <p>Join the Best Brains Academy family and be part of our story.</p>
      <a href="admissions.php" class="btn btn-gold">Apply for Admission</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
