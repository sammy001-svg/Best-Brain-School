<?php
$PAGE_TITLE = 'Marching Band — Best Brains Academy';
$PAGE_DESC  = 'The Best Brains Academy marching band — the pride of our school.';
$ACTIVE     = 'student-life';
require __DIR__ . '/includes/site-header.php';
?>



  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(51,32,63,.82),rgba(74,46,96,.82)),url('assets/img/img-02.jpeg')">
    <div class="container">
      <h1>The BBA Marching Band</h1>
      <p class="crumbs"><a href="index.php">Home</a> / <a href="student-life.php">Student Life</a> / Marching Band</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="grid-2">
        <div class="about-media reveal">
          <img src="assets/img/img-02.jpeg" alt="The BBA marching band performing in purple uniforms" loading="lazy">
        </div>
        <div class="about-copy reveal">
          <div class="section-title left">
            <h5>Music &amp; The Arts</h5>
            <h2>The Pride of Our School</h2>
            <div class="title-bar"></div>
          </div>
          <p>The Best Brains Academy marching band performs at school ceremonies, community events and national celebrations — teaching discipline, coordination and musical excellence.</p>
          <p>From the youngest drummers to the senior drum majors, band members learn that excellence comes from practice, team work and pride in representing their school.</p>
          <ul class="about-list">
            <li><i class="fas fa-check-circle"></i> Drums, cymbals and full percussion corps</li>
            <li><i class="fas fa-check-circle"></i> Performances at graduations and national events</li>
            <li><i class="fas fa-check-circle"></i> Discipline and team work through music</li>
            <li><i class="fas fa-check-circle"></i> Open auditions every academic year</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <!-- ======= CTA ======= -->
  <section class="cta-banner">
    <div class="container">
      <h2>Hear the Beat of BBA</h2>
      <p>See more of the band in our photo gallery.</p>
      <a href="gallery.php" class="btn btn-gold">View Gallery</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
