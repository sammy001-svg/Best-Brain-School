<?php
$PAGE_TITLE = 'Student Life — Best Brains Academy';
$PAGE_DESC  = 'Student life at Best Brains Academy — clubs and societies, marching band, games and sports, and student welfare.';
$ACTIVE     = 'student-life';
require __DIR__ . '/includes/site-header.php';
?>


  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(51,32,63,.82),rgba(74,46,96,.82)),url('assets/img/img-02.jpeg')">
    <div class="container">
      <h1>Student Life</h1>
      <p class="crumbs"><a href="index.php">Home</a> / Student Life</p>
    </div>
  </section>

  <!-- ======= Intro ======= -->
  <section class="section">
    <div class="container">
      <div class="section-title">
        <h5>Where Character Grows</h5>
        <h2>Life Beyond the Classroom</h2>
        <div class="title-bar"></div>
        <p>At BBA, education goes far beyond books. Clubs, music, sports and service opportunities help every child build self-confidence, team work and servant leadership.</p>
      </div>
    </div>
  </section>

  <!-- ======= Clubs ======= -->
  <section class="section section-soft" id="clubs" style="padding-top:0;">
    <div class="container">
      <div class="grid-2" style="padding-top:70px;">
        <div class="about-copy reveal">
          <div class="section-title left">
            <h5>Clubs &amp; Societies</h5>
            <h2>Discover Your Passion</h2>
            <div class="title-bar"></div>
          </div>
          <p>Our clubs and societies give students the space to explore their gifts, lead their peers and serve their community.</p>
          <ul class="about-list">
            <li><i class="fas fa-check-circle"></i> Debate &amp; Public Speaking Club</li>
            <li><i class="fas fa-check-circle"></i> Science &amp; Innovation Club</li>
            <li><i class="fas fa-check-circle"></i> Press &amp; Writers Club</li>
            <li><i class="fas fa-check-circle"></i> Scripture Union &amp; Choir</li>
            <li><i class="fas fa-check-circle"></i> Student Government Association</li>
          </ul>
        </div>
        <div class="about-media reveal">
          <img src="assets/img/img-13.jpeg" alt="BBA students in a club meeting" loading="lazy">
        </div>
      </div>
    </div>
  </section>

  <!-- ======= Band ======= -->
  <section class="section" id="band">
    <div class="container">
      <div class="grid-2">
        <div class="about-media reveal">
          <img src="assets/img/img-02.jpeg" alt="The BBA marching band performing" loading="lazy">
        </div>
        <div class="about-copy reveal">
          <div class="section-title left">
            <h5>Music &amp; The Arts</h5>
            <h2>The BBA Marching Band</h2>
            <div class="title-bar"></div>
          </div>
          <p>The pride of our school — the Best Brains Academy marching band performs at school ceremonies, community events and national celebrations, teaching discipline, coordination and musical excellence.</p>
          <a href="gallery.php" class="btn btn-navy">See the Band in Action</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ======= Sports ======= -->
  <section class="section section-soft" id="sports">
    <div class="container">
      <div class="grid-2">
        <div class="about-copy reveal">
          <div class="section-title left">
            <h5>Games &amp; Sports</h5>
            <h2>Building Champions</h2>
            <div class="title-bar"></div>
          </div>
          <p>From football to kickball and athletics, our teams compete with pride and sportsmanship. Sports at BBA build healthy bodies, strong minds, and the team work our values demand.</p>
          <ul class="about-list">
            <li><i class="fas fa-check-circle"></i> Football (Boys &amp; Girls)</li>
            <li><i class="fas fa-check-circle"></i> Kickball</li>
            <li><i class="fas fa-check-circle"></i> Basketball</li>
            <li><i class="fas fa-check-circle"></i> Athletics &amp; Inter-house Competitions</li>
          </ul>
        </div>
        <div class="about-media reveal">
          <img src="assets/img/img-20.jpeg" alt="BBA sports team in team kits" loading="lazy">
        </div>
      </div>
    </div>
  </section>

  <!-- ======= Welfare ======= -->
  <section class="section" id="welfare">
    <div class="container">
      <div class="section-title">
        <h5>Student Welfare</h5>
        <h2>A Safe &amp; Conducive Environment</h2>
        <div class="title-bar"></div>
        <p>We believe that every child at BBA has the right to learn under a safe and conducive learning environment which fosters academic, emotional, moral and social growth.</p>
      </div>
      <div class="grid-3">
        <div class="value-card reveal">
          <div class="icon"><i class="fas fa-shield-heart"></i></div>
          <h4>Safe Campus</h4>
          <p>A secure, caring campus where children are protected, respected, and known by name.</p>
        </div>
        <div class="value-card reveal">
          <div class="icon"><i class="fas fa-hand-holding-heart"></i></div>
          <h4>Guidance &amp; Counselling</h4>
          <p>Dedicated staff walk with every student through their academic, emotional and spiritual growth.</p>
        </div>
        <div class="value-card reveal">
          <div class="icon"><i class="fas fa-people-roof"></i></div>
          <h4>One Family</h4>
          <p>From KG to Grade 12, we celebrate every milestone together — one school, one family, one nation.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ======= CTA ======= -->
  <section class="cta-banner">
    <div class="container">
      <h2>Come and Experience Life at BBA</h2>
      <p>There is a place for every child in our classrooms, on our teams and in our band.</p>
      <a href="admissions.php" class="btn btn-gold">Apply for Admission</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
