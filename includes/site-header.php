<?php
require_once __DIR__ . '/db.php';
$PAGE_TITLE = $PAGE_TITLE ?? 'Best Brains Academy';
$PAGE_DESC  = $PAGE_DESC  ?? "Best Brains Academy — Educating the Nation's Best Brains.";
$PAGE_IMAGE = $PAGE_IMAGE ?? 'assets/img/og-cover.jpeg'; // per-page override, fallback to OG cover
$ACTIVE     = $ACTIVE     ?? '';
$act = fn(string $key): string => $ACTIVE === $key ? ' class="active"' : '';

// Build absolute site URL — works on any host automatically
$_protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$_host      = $_SERVER['HTTP_HOST'] ?? 'bestbrainsacademy.com';
$SITE_URL   = $_protocol . '://' . $_host;
$CANONICAL  = $SITE_URL . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$OG_IMAGE   = $SITE_URL . '/' . ltrim($PAGE_IMAGE, '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($PAGE_TITLE) ?></title>
  <meta name="description" content="<?= e($PAGE_DESC) ?>">
  <meta name="theme-color" content="#07294d">
  <link rel="canonical" href="<?= e($CANONICAL) ?>">

  <!-- Open Graph (Facebook, WhatsApp, LinkedIn, etc.) -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Best Brains Academy">
  <meta property="og:url" content="<?= e($CANONICAL) ?>">
  <meta property="og:title" content="<?= e($PAGE_TITLE) ?>">
  <meta property="og:description" content="<?= e($PAGE_DESC) ?>">
  <meta property="og:image" content="<?= e($OG_IMAGE) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="<?= e($PAGE_TITLE) ?>">

  <!-- Twitter / X Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($PAGE_TITLE) ?>">
  <meta name="twitter:description" content="<?= e($PAGE_DESC) ?>">
  <meta name="twitter:image" content="<?= e($OG_IMAGE) ?>">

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
        <span><i class="fas fa-phone"></i> <?= e(setting('phone1')) ?> || <?= e(setting('phone2')) ?></span>
        <span><i class="fas fa-envelope"></i> <?= e(setting('email')) ?></span>
      </div>
      <div class="top-bar-links">
        <a href="about.php">Community</a>
        <a href="contact.php">Donate</a>
        <a href="admissions.php">Admissions</a>
        <div class="top-bar-social">
          <a href="<?= e(setting('facebook', '#')) ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="<?= e(setting('twitter', '#')) ?>" aria-label="X"><i class="fab fa-x-twitter"></i></a>
          <a href="<?= e(setting('instagram', '#')) ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="<?= e(setting('youtube', '#')) ?>" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
    </div>
  </div>

  <!-- ======= Header / Navbar ======= -->
  <header class="site-header">
    <div class="container">
      <a href="index.php" class="brand">
        <img src="assets/img/logo.jpeg" alt="Best Brains Academy crest" class="brand-logo">
        <span>
          <span class="brand-name">Best Brains Academy</span><br>
          <span class="brand-tagline">Educating the Nation's Best Brains</span>
        </span>
      </a>

      <nav class="main-nav" aria-label="Main navigation">
        <button class="nav-close" aria-label="Close menu"><i class="fas fa-times"></i></button>
        <ul>
          <li<?= $act('home') ?>><a href="index.php">Home</a></li>
          <li<?= $act('about') ?>>
            <a href="about.php">About <i class="fas fa-chevron-down caret"></i></a>
            <ul class="dropdown">
              <li><a href="about.php">Who We Are</a></li>
              <li><a href="founders-message.php">Founder's Message</a></li>
              <li><a href="philosophy.php">Our Philosophy</a></li>
              <li><a href="vision-mission.php">Vision &amp; Mission</a></li>
              <li><a href="ideals-values.php">Ideals &amp; Values</a></li>
            </ul>
          </li>
          <li<?= $act('academics') ?>>
            <a href="academics.php">Academics <i class="fas fa-chevron-down caret"></i></a>
            <ul class="dropdown">
              <li><a href="kindergarten.php">Kindergarten</a></li>
              <li><a href="elementary.php">Elementary School</a></li>
              <li><a href="junior-high.php">Junior High School</a></li>
              <li><a href="senior-high.php">Senior High School</a></li>
              <li><a href="curriculum.php">Curriculum (UK &amp; USA)</a></li>
              <li><a href="library.php">Library</a></li>
            </ul>
          </li>
          <li<?= $act('admissions') ?>>
            <a href="admissions.php">Admissions <i class="fas fa-chevron-down caret"></i></a>
            <ul class="dropdown">
              <li><a href="admission-process.php">Admission Process</a></li>
              <li><a href="requirements.php">Requirements</a></li>
              <li><a href="fees.php">Fees &amp; Payment</a></li>
              <li><a href="contact.php">Contact Admissions</a></li>
            </ul>
          </li>
          <li<?= $act('student-life') ?>>
            <a href="student-life.php">Student Life <i class="fas fa-chevron-down caret"></i></a>
            <ul class="dropdown">
              <li><a href="clubs.php">Clubs &amp; Societies</a></li>
              <li><a href="marching-band.php">Marching Band</a></li>
              <li><a href="sports.php">Games &amp; Sports</a></li>
              <li><a href="student-welfare.php">Student Welfare</a></li>
              <li><a href="gallery.php">Gallery</a></li>
            </ul>
          </li>
          <li<?= $act('news') ?>><a href="news.php">News</a></li>
          <li<?= $act('contact') ?>><a href="contact.php">Contact</a></li>
        </ul>
      </nav>
      <button class="nav-toggle" aria-label="Open menu"><i class="fas fa-bars"></i></button>
    </div>
  </header>
