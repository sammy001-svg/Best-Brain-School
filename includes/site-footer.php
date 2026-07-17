  <!-- ======= Footer ======= -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-main">
        <div class="footer-brand">
          <a href="index.php" class="brand">
            <img src="assets/img/logo.jpeg" alt="Best Brains Academy crest" class="brand-logo">
            <span>
              <span class="brand-name">Best Brains Academy</span><br>
              <span class="brand-tagline">Educating the Nation's Best Brains</span>
            </span>
          </a>
          <p>The educational arm of Transformation International, Inc. — providing quality education for Liberian children with the goal of transformation of self, their communities and the nation.</p>
          <div class="footer-social">
            <a href="<?= e(setting('facebook', '#')) ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="<?= e(setting('twitter', '#')) ?>" aria-label="X"><i class="fab fa-x-twitter"></i></a>
            <a href="<?= e(setting('instagram', '#')) ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="<?= e(setting('youtube', '#')) ?>" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          </div>
        </div>

        <div class="footer-col">
          <h4>School Info</h4>
          <ul>
            <li><a href="about.php"><i class="fas fa-chevron-right"></i>About Us</a></li>
            <li><a href="founders-message.php"><i class="fas fa-chevron-right"></i>Founder's Message</a></li>
            <li><a href="vision-mission.php"><i class="fas fa-chevron-right"></i>Vision &amp; Mission</a></li>
            <li><a href="philosophy.php"><i class="fas fa-chevron-right"></i>Our Philosophy</a></li>
            <li><a href="ideals-values.php"><i class="fas fa-chevron-right"></i>Ideals &amp; Values</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="academics.php"><i class="fas fa-chevron-right"></i>Academics</a></li>
            <li><a href="admissions.php"><i class="fas fa-chevron-right"></i>Admissions</a></li>
            <li><a href="student-life.php"><i class="fas fa-chevron-right"></i>Student Life</a></li>
            <li><a href="gallery.php"><i class="fas fa-chevron-right"></i>Gallery</a></li>
            <li><a href="news.php"><i class="fas fa-chevron-right"></i>News &amp; Events</a></li>
            <li><a href="contact.php"><i class="fas fa-chevron-right"></i>Contact Us</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Contact Us</h4>
          <ul class="footer-contact">
            <li><i class="fas fa-location-dot"></i> <?= e(setting('address')) ?></li>
            <li><i class="fas fa-phone"></i> <?= e(setting('phone1')) ?><br><?= e(setting('phone2')) ?></li>
            <li><i class="fas fa-envelope"></i> <?= e(setting('email')) ?></li>
            <li><i class="fas fa-clock"></i> <?= e(setting('hours')) ?></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="footer-legal">
      <div class="container">
        <span>© <?= date('Y') ?> Best Brains Academy — Transformation International, Inc. All Rights Reserved.</span>
        <div class="links">
          <a href="#">Privacy Policy</a>
          <a href="#">Terms &amp; Conditions</a>
          <a href="#">Data Protection</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
