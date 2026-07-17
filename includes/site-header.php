<?php
require_once __DIR__ . '/db.php';
$PAGE_TITLE = $PAGE_TITLE ?? 'Best Brains Academy';
$PAGE_DESC  = $PAGE_DESC  ?? "Best Brains Academy — Educating the Nation's Best Brains.";
$ACTIVE     = $ACTIVE     ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($PAGE_TITLE) ?></title>
  <meta name="description" content="<?= e($PAGE_DESC) ?>">
  <meta name="theme-color" content="#07294d">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Best Brains Academy">
  <meta property="og:title" content="<?= e($PAGE_TITLE) ?>">
  <meta property="og:description" content="<?= e($PAGE_DESC) ?>">
  <meta property="og:image" content="assets/img/logo.jpeg">
  <meta name="twitter:card" content="summary">
  <link rel="icon" type="image/jpeg" href="assets/img/logo.jpeg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- ======= Top Bar ======= -->
  <div class="top-bar">
    <div class="container">
      <div class="top-bar-contact">
        <span><i class="fas fa-phone"></i> +231 77 000 0000 || +231 88 000 0000</span>
        <span><i class="fas fa-envelope"></i> info@bestbrainsacademy.org</span>
      </div>
      <div class="top-bar-links">
        <a href="about.html">Community</a>
        <a href="contact.html">Donate</a>
        <a href="admissions.html">Admissions</a>
        <div class="top-bar-social">
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" aria-label="X"><i class="fab fa-x-twitter"></i></a>
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
    </div>
  </div>

  <!-- ======= Header / Navbar ======= -->
  <header class="site-header">
    <div class="container">
      <a href="index.html" class="brand">
        <img src="assets/img/logo.jpeg" alt="Best Brains Academy crest" class="brand-logo">
        <span>
          <span class="brand-name">Best Brains Academy</span><br>
          <span class="brand-tagline">Educating the Nation's Best Brains</span>
        </span>
      </a>

      <nav class="main-nav" aria-label="Main navigation">
        <button class="nav-close" aria-label="Close menu"><i class="fas fa-times"></i></button>
        <ul>
          <li><a href="index.html">Home</a></li>
          <li>
            <a href="about.html">About <i class="fas fa-chevron-down caret"></i></a>
            <ul class="dropdown">
              <li><a href="about.html">Who We Are</a></li>
              <li><a href="founders-message.html">Founder's Message</a></li>
              <li><a href="philosophy.html">Our Philosophy</a></li>
              <li><a href="vision-mission.html">Vision &amp; Mission</a></li>
              <li><a href="ideals-values.html">Ideals &amp; Values</a></li>
            </ul>
          </li>
          <li>
            <a href="academics.html">Academics <i class="fas fa-chevron-down caret"></i></a>
            <ul class="dropdown">
              <li><a href="kindergarten.html">Kindergarten</a></li>
              <li><a href="elementary.html">Elementary School</a></li>
              <li><a href="junior-high.html">Junior High School</a></li>
              <li><a href="senior-high.html">Senior High School</a></li>
              <li><a href="curriculum.html">Curriculum (UK &amp; USA)</a></li>
              <li><a href="library.html">Library</a></li>
            </ul>
          </li>
          <li>
            <a href="admissions.html">Admissions <i class="fas fa-chevron-down caret"></i></a>
            <ul class="dropdown">
              <li><a href="admission-process.html">Admission Process</a></li>
              <li><a href="requirements.html">Requirements</a></li>
              <li><a href="fees.html">Fees &amp; Payment</a></li>
              <li><a href="contact.html">Contact Admissions</a></li>
            </ul>
          </li>
          <li<?= $ACTIVE === 'student-life' ? ' class="active"' : '' ?>>
            <a href="student-life.html">Student Life <i class="fas fa-chevron-down caret"></i></a>
            <ul class="dropdown">
              <li><a href="clubs.html">Clubs &amp; Societies</a></li>
              <li><a href="marching-band.html">Marching Band</a></li>
              <li><a href="sports.html">Games &amp; Sports</a></li>
              <li><a href="student-welfare.html">Student Welfare</a></li>
              <li><a href="gallery.php">Gallery</a></li>
            </ul>
          </li>
          <li<?= $ACTIVE === 'news' ? ' class="active"' : '' ?>><a href="news.php">News</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </nav>
      <button class="nav-toggle" aria-label="Open menu"><i class="fas fa-bars"></i></button>
    </div>
  </header>

