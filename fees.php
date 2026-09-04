<?php
$PAGE_TITLE = 'Fees & Payment — Best Brains Academy';
$PAGE_DESC  = 'School fees structure and payment information for Best Brains Academy.';
$ACTIVE     = 'admissions';
require __DIR__ . '/includes/site-header.php';
?>



  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(51,32,63,.82),rgba(74,46,96,.82)),url('assets/img/img-06.jpeg')">
    <div class="container">
      <h1>Fees & Payment</h1>
      <p class="crumbs"><a href="index.php">Home</a> / <a href="admissions.php">Admissions</a> / Fees &amp; Payment</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-title">
        <h5>Fees &amp; Payment</h5>
        <h2>School Fees Structure</h2>
        <div class="title-bar"></div>
        <p>Fees are payable per semester. Please contact the school's business office for the current fee schedule and available payment plans.</p>
      </div>
      <div class="table-responsive">
        <table class="info-table reveal">
          <thead>
            <tr>
              <th>Level</th>
              <th>Grades</th>
              <th>Registration</th>
              <th>Tuition (Per Semester)</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>Kindergarten</td><td>KG 1 – KG 2</td><td>Contact Office</td><td>Contact Office</td></tr>
            <tr><td>Elementary</td><td>Grade 1 – 6</td><td>Contact Office</td><td>Contact Office</td></tr>
            <tr><td>Junior High</td><td>Grade 7 – 9</td><td>Contact Office</td><td>Contact Office</td></tr>
            <tr><td>Senior High</td><td>Grade 10 – 12</td><td>Contact Office</td><td>Contact Office</td></tr>
          </tbody>
        </table>
      </div>
      <p style="text-align:center; color:var(--site-text-muted); font-size:14.5px;">* Payment can be made at the school's business office. Flexible installment plans are available for families.</p>
    </div>
  </section>
  <section class="section section-soft">
    <div class="container">
      <div class="section-title">
        <h5>Good to Know</h5>
        <h2>Payment Made Simple</h2>
        <div class="title-bar"></div>
        <p>We work with families to make quality education affordable.</p>
      </div>
      <div class="grid-3">
        <div class="value-card reveal">
          <div class="icon"><i class="fas fa-calendar-check"></i></div>
          <h4>Per-Semester Billing</h4>
          <p>Fees are structured per semester so families can plan ahead.</p>
        </div>
        <div class="value-card reveal">
          <div class="icon"><i class="fas fa-hand-holding-dollar"></i></div>
          <h4>Installment Plans</h4>
          <p>Flexible payment plans are available — ask at the business office.</p>
        </div>
        <div class="value-card reveal">
          <div class="icon"><i class="fas fa-receipt"></i></div>
          <h4>Official Receipts</h4>
          <p>All payments are made at the business office and receipted officially.</p>
        </div>
      </div>
    </div>
  </section>
  <!-- ======= CTA ======= -->
  <section class="cta-banner">
    <div class="container">
      <h2>Questions About Fees?</h2>
      <p>Our business office is happy to walk you through the options.</p>
      <a href="contact.php" class="btn btn-gold">Contact Us</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
