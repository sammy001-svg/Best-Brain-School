<?php
$PAGE_TITLE = 'Contact Us — Best Brains Academy';
$PAGE_DESC  = 'Contact Best Brains Academy, Monrovia, Liberia — phone, email and admissions enquiries.';
$ACTIVE     = 'contact';
require __DIR__ . '/includes/site-header.php';
?>


  <!-- ======= Page Hero ======= -->
  <section class="page-hero" style="background-image:linear-gradient(rgba(51,32,63,.82),rgba(74,46,96,.82)),url('assets/img/img-13.jpeg')">
    <div class="container">
      <h1>Contact Us</h1>
      <p class="crumbs"><a href="index.php">Home</a> / Contact</p>
    </div>
  </section>

  <!-- ======= Contact Info ======= -->
  <section class="section">
    <div class="container">
      <div class="section-title">
        <h5>Get In Touch</h5>
        <h2>We Would Love to Hear From You</h2>
        <div class="title-bar"></div>
      </div>
      <div class="grid-4">
        <div class="contact-info-card reveal">
          <div class="icon"><i class="fas fa-location-dot"></i></div>
          <div>
            <h4>Visit Us</h4>
            <p>Best Brains Academy<br><?= e(setting('address')) ?></p>
          </div>
        </div>
        <div class="contact-info-card reveal">
          <div class="icon"><i class="fas fa-phone"></i></div>
          <div>
            <h4>Call Us</h4>
            <p><?= e(setting('phone1')) ?><br><?= e(setting('phone2')) ?></p>
          </div>
        </div>
        <div class="contact-info-card reveal">
          <div class="icon"><i class="fas fa-envelope"></i></div>
          <div>
            <h4>Email Us</h4>
            <p><?= e(setting('email')) ?></p>
          </div>
        </div>
        <div class="contact-info-card reveal">
          <div class="icon"><i class="fas fa-clock"></i></div>
          <div>
            <h4>Office Hours</h4>
            <p><?= e(setting('hours')) ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ======= Contact Form ======= -->
  <section class="section section-soft">
    <div class="container">
      <div class="grid-2" style="align-items:start;">
        <div class="reveal">
          <div class="section-title left">
            <h5>Send a Message</h5>
            <h2>Contact Form</h2>
            <div class="title-bar"></div>
            <p>Whether you are a parent, a partner or a well-wisher, our team is ready to answer your questions.</p>
          </div>
          <form class="form-grid" action="save-message.php" method="POST">
            <div>
              <label class="form-label" for="name">Full Name</label>
              <input class="form-control" type="text" id="name" name="name" required>
            </div>
            <div>
              <label class="form-label" for="email">Email Address</label>
              <input class="form-control" type="email" id="email" name="email" required>
            </div>
            <div class="full">
              <label class="form-label" for="subject">Subject</label>
              <input class="form-control" type="text" id="subject" name="subject" required>
            </div>
            <div class="full">
              <label class="form-label" for="message">Message</label>
              <textarea class="form-control" id="message" name="message" required></textarea>
            </div>
            <div class="full">
              <button type="submit" class="btn btn-gold">Send Message</button>
              <p class="form-note" style="margin-top:14px;"></p>
            </div>
          </form>
        </div>
        <div class="reveal">
          <div class="about-media">
            <img src="assets/img/img-15.jpeg" alt="Students of Best Brains Academy" loading="lazy">
          </div>
          <div class="value-card" style="margin-top:26px;">
            <div class="icon"><i class="fas fa-graduation-cap"></i></div>
            <h4>Admissions Enquiries</h4>
            <p>For admission questions, visit our <a href="admissions.php" style="color:var(--site-accent-deep); font-weight:600;">Admissions page</a> or call the school office during working hours.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ======= CTA ======= -->
  <section class="cta-banner">
    <div class="container">
      <h2>Visit Our Campus in Monrovia</h2>
      <p>Come and see for yourself the safe, joyful environment where the nation's best brains are being educated.</p>
      <a href="admissions.php" class="btn btn-gold">Apply for Admission</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/site-footer.php'; ?>
