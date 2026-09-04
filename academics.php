<?php
$PAGE_TITLE = 'Academics — Best Brains Academy';
$PAGE_DESC  = 'Academics at Best Brains Academy — Kindergarten to Senior High School education in partnership with UK and USA school curricula.';
$ACTIVE     = 'academics';
require __DIR__ . '/includes/site-header.php';
?>


  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(51,32,63,.82),rgba(74,46,96,.82)),url('assets/img/img-03.jpeg')">
    <div class="container">
      <h1>Academics</h1>
      <p class="crumbs"><a href="index.php">Home</a> / Academics</p>
    </div>
  </section>

  <!-- ======= Intro ======= -->
  <section class="section">
    <div class="container">
      <div class="section-title">
        <h5>Academic Excellence</h5>
        <h2>Learning From Kindergarten to High School</h2>
        <div class="title-bar"></div>
        <p>BBA operates from Kindergarten to High School level of education, in partnership with curriculum of schools in the UK and the United States of America — nurturing students who think critically, love learning and see themselves as problem solvers.</p>
      </div>

      <div class="grid-4">
        <div class="value-card reveal" id="kindergarten">
          <div class="icon"><i class="fas fa-shapes"></i></div>
          <h4>Kindergarten</h4>
          <p>A joyful, nurturing start where our youngest learners build early literacy, numeracy and social skills in a safe, loving environment.</p>
        </div>
        <div class="value-card reveal" id="elementary">
          <div class="icon"><i class="fas fa-book-open"></i></div>
          <h4>Elementary School</h4>
          <p>Grades 1–6 build strong foundations in reading, writing, mathematics, science and Biblical studies, with curiosity at the centre.</p>
        </div>
        <div class="value-card reveal" id="junior">
          <div class="icon"><i class="fas fa-microscope"></i></div>
          <h4>Junior High School</h4>
          <p>Grades 7–9 deepen academic rigour and introduce independent thinking, research skills and leadership responsibilities.</p>
        </div>
        <div class="value-card reveal" id="senior">
          <div class="icon"><i class="fas fa-graduation-cap"></i></div>
          <h4>Senior High School</h4>
          <p>Grades 10–12 prepare students for WASSCE and university, with a track record of graduates ready to serve nation and world.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ======= Curriculum ======= -->
  <section class="section section-soft" id="curriculum">
    <div class="container">
      <div class="grid-2">
        <div class="about-copy reveal">
          <div class="section-title left">
            <h5>Our Curriculum</h5>
            <h2>In Partnership With UK &amp; USA Schools</h2>
            <div class="title-bar"></div>
          </div>
          <p>Our programme of study blends the Liberian national curriculum with the curriculum of partner schools in the United Kingdom and the United States of America, giving BBA students a truly international standard of education.</p>
          <ul class="about-list">
            <li><i class="fas fa-check-circle"></i> English Language &amp; Literature</li>
            <li><i class="fas fa-check-circle"></i> Mathematics &amp; the Sciences</li>
            <li><i class="fas fa-check-circle"></i> Social Studies, History &amp; Geography</li>
            <li><i class="fas fa-check-circle"></i> Biblical &amp; Moral Education</li>
            <li><i class="fas fa-check-circle"></i> Information &amp; Communication Technology</li>
            <li><i class="fas fa-check-circle"></i> Creative Arts, Music &amp; Physical Education</li>
          </ul>
          <a href="admissions.php" class="btn btn-navy">Join Our Programme</a>
        </div>
        <div class="about-media reveal">
          <img src="assets/img/img-03.jpeg" alt="Students learning in the BBA library" loading="lazy">
        </div>
      </div>
    </div>
  </section>

  <!-- ======= Library ======= -->
  <section class="section" id="library">
    <div class="container">
      <div class="grid-2">
        <div class="about-media reveal">
          <img src="assets/img/img-03.jpeg" alt="The Best Brains Academy library" loading="lazy">
        </div>
        <div class="about-copy reveal">
          <div class="section-title left">
            <h5>Learning Resources</h5>
            <h2>Our School Library</h2>
            <div class="title-bar"></div>
          </div>
          <p>The BBA library is the heartbeat of our academic culture — a well-stocked space where students read widely, research independently and develop a lifelong love for learning.</p>
          <p>Guided library sessions are part of every grade's weekly timetable, supporting our ideal of critical and independent thinking.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ======= Academic pillars ======= -->
  <section class="section section-navy">
    <div class="container">
      <div class="section-title">
        <h5>Our Promise</h5>
        <h2>What Every BBA Graduate Will Do</h2>
        <div class="title-bar"></div>
      </div>
      <div class="grid-3">
        <div class="testimonial-card reveal">
          <p><i class="fas fa-brain" style="color:var(--site-accent); font-size:22px;"></i></p>
          <p>Think critically, develop curiosity and a love for learning — seeing themselves as problem solvers.</p>
        </div>
        <div class="testimonial-card reveal">
          <p><i class="fas fa-comments" style="color:var(--site-accent); font-size:22px;"></i></p>
          <p>Demonstrate competency in written and spoken communication, ready for university and the world of work.</p>
        </div>
        <div class="testimonial-card reveal">
          <p><i class="fas fa-globe-africa" style="color:var(--site-accent); font-size:22px;"></i></p>
          <p>Demonstrate servant leadership in the society and the nation, empowered to become global citizens.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ======= CTA ======= -->
  <section class="cta-banner">
    <div class="container">
      <h2>Ready to Learn With the Best Brains?</h2>
      <p>Admissions are open from Kindergarten to Senior High School. Secure your child's place today.</p>
      <a href="admissions.php" class="btn btn-gold">Apply for Admission</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
