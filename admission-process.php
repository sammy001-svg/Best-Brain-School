<?php
$PAGE_TITLE = 'Admission Process — Best Brains Academy';
$PAGE_DESC  = 'How to apply to Best Brains Academy — four simple steps from application form to enrollment.';
$ACTIVE     = 'admissions';
require __DIR__ . '/includes/site-header.php';
?>



  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(51,32,63,.82),rgba(74,46,96,.82)),url('assets/img/img-15.jpeg')">
    <div class="container">
      <h1>Admission Process</h1>
      <p class="crumbs"><a href="index.php">Home</a> / <a href="admissions.php">Admissions</a> / Process</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-title">
        <h5>Join the BBA Family</h5>
        <h2>Four Simple Steps</h2>
        <div class="title-bar"></div>
        <p>Admission into Best Brains Academy is open to all children, from Kindergarten to Senior High School.</p>
      </div>
      <div class="grid-4">
        <div class="value-card reveal">
          <div class="icon"><i class="fas fa-file-pen"></i></div>
          <h4>1. Obtain a Form</h4>
          <p>Collect an application form from the school's administrative office, or request one through our contact page.</p>
        </div>
        <div class="value-card reveal">
          <div class="icon"><i class="fas fa-folder-open"></i></div>
          <h4>2. Submit Documents</h4>
          <p>Return the completed form together with the required documents — see our <a href="requirements.php" style="color:var(--site-accent-deep);font-weight:600;">Requirements</a> page.</p>
        </div>
        <div class="value-card reveal">
          <div class="icon"><i class="fas fa-clipboard-check"></i></div>
          <h4>3. Placement Assessment</h4>
          <p>Applicants sit a short placement assessment (and interview for high school entrants) to determine grade readiness.</p>
        </div>
        <div class="value-card reveal">
          <div class="icon"><i class="fas fa-user-graduate"></i></div>
          <h4>4. Enrollment</h4>
          <p>Successful applicants receive an admission letter and complete registration and payment to secure their place.</p>
        </div>
      </div>
      <div style="text-align:center; margin-top:44px;">
        <a href="admissions.php" class="btn btn-navy">Make an Enquiry</a>
      </div>
    </div>
  </section>
  <!-- ======= CTA ======= -->
  <section class="cta-banner">
    <div class="container">
      <h2>Places Are Limited</h2>
      <p>Start the process early to secure your child's place for the new academic year.</p>
      <a href="admissions.php" class="btn btn-gold">Apply for Admission</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
