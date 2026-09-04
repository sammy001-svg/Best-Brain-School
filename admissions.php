<?php
$PAGE_TITLE = 'Admissions — Best Brains Academy';
$PAGE_DESC  = 'Apply to Best Brains Academy — admission process, requirements and fees for Kindergarten to Senior High School.';
$ACTIVE     = 'admissions';
require __DIR__ . '/includes/site-header.php';
?>


  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(51,32,63,.82),rgba(74,46,96,.82)),url('assets/img/img-15.jpeg')">
    <div class="container">
      <h1>Admissions</h1>
      <p class="crumbs"><a href="index.php">Home</a> / Admissions</p>
    </div>
  </section>

  <!-- ======= Process ======= -->
  <section class="section" id="process">
    <div class="container">
      <div class="section-title">
        <h5>Join the BBA Family</h5>
        <h2>Our Admission Process</h2>
        <div class="title-bar"></div>
        <p>Admission into Best Brains Academy is open to all children, from Kindergarten to Senior High School. Follow these simple steps:</p>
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
          <p>Return the completed form together with the required documents listed below.</p>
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
    </div>
  </section>

  <!-- ======= Requirements ======= -->
  <section class="section section-soft" id="requirements">
    <div class="container">
      <div class="grid-2">
        <div class="about-copy reveal">
          <div class="section-title left">
            <h5>What You Need</h5>
            <h2>Admission Requirements</h2>
            <div class="title-bar"></div>
          </div>
          <ul class="about-list">
            <li><i class="fas fa-check-circle"></i> Completed application form</li>
            <li><i class="fas fa-check-circle"></i> Copy of the child's birth certificate</li>
            <li><i class="fas fa-check-circle"></i> Two recent passport-size photographs</li>
            <li><i class="fas fa-check-circle"></i> Most recent report card / transcript (transfer students)</li>
            <li><i class="fas fa-check-circle"></i> Letter of recommendation from previous school (transfer students)</li>
            <li><i class="fas fa-check-circle"></i> Health / immunization record</li>
          </ul>
          <a href="contact.php" class="btn btn-navy">Contact Admissions Office</a>
        </div>
        <div class="about-media reveal">
          <img src="assets/img/img-13.jpeg" alt="Students of Best Brains Academy" loading="lazy">
        </div>
      </div>
    </div>
  </section>

  <!-- ======= Fees ======= -->
  <section class="section" id="fees">
    <div class="container">
      <div class="section-title">
        <h5>Fees &amp; Payment</h5>
        <h2>School Fees Structure</h2>
        <div class="title-bar"></div>
        <p>Fees are payable per semester. Please contact the school's business office for the current fee schedule and available payment plans.</p>
      </div>
      <div style="overflow-x:auto;">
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

  <!-- ======= Enquiry form ======= -->
  <section class="section section-tint">
    <div class="container">
      <div class="section-title">
        <h5>Get Started</h5>
        <h2>Admission Enquiry</h2>
        <div class="title-bar"></div>
        <p>Fill in this form and our admissions team will get back to you.</p>
      </div>
      <form class="form-grid reveal" action="save-enquiry.php" method="POST" style="max-width:820px; margin:0 auto;">
        <div>
          <label class="form-label" for="pname">Parent / Guardian Name</label>
          <input class="form-control" type="text" id="pname" name="parent_name" required>
        </div>
        <div>
          <label class="form-label" for="cname">Child's Name</label>
          <input class="form-control" type="text" id="cname" name="child_name" required>
        </div>
        <div>
          <label class="form-label" for="phone">Phone Number</label>
          <input class="form-control" type="tel" id="phone" name="phone" required>
        </div>
        <div>
          <label class="form-label" for="grade">Grade Applying For</label>
          <select class="form-control" id="grade" name="grade" required>
            <option value="">Select grade…</option>
            <option>Kindergarten</option>
            <option>Elementary (Grade 1–6)</option>
            <option>Junior High (Grade 7–9)</option>
            <option>Senior High (Grade 10–12)</option>
          </select>
        </div>
        <div class="full">
          <label class="form-label" for="msg">Message (optional)</label>
          <textarea class="form-control" id="msg" name="message"></textarea>
        </div>
        <div class="full" style="text-align:center;">
          <button type="submit" class="btn btn-gold">Submit Enquiry</button>
          <p class="form-note" style="margin-top:14px;"></p>
        </div>
      </form>
    </div>
  </section>

  <!-- ======= CTA ======= -->
  <section class="cta-banner">
    <div class="container">
      <h2>Every Great Future Starts With a Great School</h2>
      <p>Visit our campus in Monrovia or call the admissions office — we would love to welcome your family to BBA.</p>
      <a href="contact.php" class="btn btn-gold">Contact Us Today</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
