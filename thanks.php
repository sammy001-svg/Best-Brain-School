<?php
$PAGE_TITLE = 'Thank You — Best Brains Academy';
$PAGE_DESC  = 'Your message to Best Brains Academy has been received.';
$ACTIVE     = '';
require __DIR__ . '/includes/site-header.php';
?>


  
  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(51,32,63,.82),rgba(74,46,96,.82)),url('assets/img/img-13.jpeg')">
    <div class="container">
      <h1>Message Received</h1>
      <p class="crumbs"><a href="index.php">Home</a> / Thank You</p>
    </div>
  </section>

  <!-- ======= Thank You ======= -->
  <section class="section" style="text-align:center;">
    <div class="container" style="max-width:640px;">
      <div class="value-card reveal visible" style="padding:50px 40px;">
        <div class="icon" style="margin:0 auto 22px;background:var(--site-accent);"><i class="fas fa-check"></i></div>
        <h2 style="margin-bottom:14px;">Thank You!</h2>
        <p style="color:var(--site-text-muted);margin-bottom:28px;">Your message has been received. Our team will get back to you as soon as possible. God bless you!</p>
        <a href="index.php" class="btn btn-navy">Back to Home</a>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
