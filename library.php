<?php
$PAGE_TITLE = 'Our Library — Best Brains Academy';
$PAGE_DESC  = 'The Best Brains Academy library — the heartbeat of our academic culture.';
$ACTIVE     = 'academics';
require __DIR__ . '/includes/site-header.php';
?>



  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(51,32,63,.82),rgba(74,46,96,.82)),url('assets/img/img-03.jpeg')">
    <div class="container">
      <h1>Our Library</h1>
      <p class="crumbs"><a href="index.php">Home</a> / <a href="academics.php">Academics</a> / Library</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="grid-2">
        <div class="about-media reveal">
          <img src="assets/img/img-03.jpeg" alt="Students in the Best Brains Academy library" loading="lazy">
        </div>
        <div class="about-copy reveal">
          <div class="section-title left">
            <h5>Learning Resources</h5>
            <h2>The Heartbeat of Our Academic Culture</h2>
            <div class="title-bar"></div>
          </div>
          <p>The BBA library is a well-stocked space where students read widely, research independently and develop a lifelong love for learning.</p>
          <p>Guided library sessions are part of every grade's weekly timetable, supporting our ideal of critical and independent thinking. From picture books for our KG pupils to WASSCE revision texts for our seniors, there is a shelf for every learner.</p>
          <ul class="about-list">
            <li><i class="fas fa-check-circle"></i> Thousands of titles across all subjects</li>
            <li><i class="fas fa-check-circle"></i> Weekly guided library sessions for every grade</li>
            <li><i class="fas fa-check-circle"></i> Quiet study and research space</li>
            <li><i class="fas fa-check-circle"></i> Reading competitions and book clubs</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <!-- ======= CTA ======= -->
  <section class="cta-banner">
    <div class="container">
      <h2>Readers Become Leaders</h2>
      <p>Visit BBA and see our reading culture for yourself.</p>
      <a href="contact.php" class="btn btn-gold">Plan a Visit</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
