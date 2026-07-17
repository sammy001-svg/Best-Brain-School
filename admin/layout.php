<?php
require_once __DIR__ . '/auth.php';

function admin_header(string $title, string $active = ''): void
{
    $nav = [
        'dashboard' => ['index.php',     'fa-gauge-high',      'Dashboard'],
        'news'      => ['news.php',      'fa-newspaper',       'News Posts'],
        'gallery'   => ['gallery.php',   'fa-images',          'Gallery'],
        'messages'  => ['messages.php',  'fa-envelope',        'Messages'],
        'enquiries' => ['enquiries.php', 'fa-user-graduate',   'Admission Enquiries'],
        'settings'  => ['settings.php',  'fa-sliders',         'Site Settings'],
        'password'  => ['password.php',  'fa-key',             'Change Password'],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title) ?> — BBA Admin</title>
  <link rel="icon" type="image/jpeg" href="../assets/img/logo.jpeg">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="admin-shell">
  <aside class="sidebar">
    <div class="brand">
      <img src="../assets/img/logo.jpeg" alt="BBA crest">
      <div>
        <strong>Best Brains Academy</strong>
        <span>Admin Portal</span>
      </div>
    </div>
    <nav>
<?php foreach ($nav as $key => [$href, $icon, $label]): ?>
      <a href="<?= e($href) ?>" class="<?= $key === $active ? 'active' : '' ?>"><i class="fas <?= e($icon) ?>"></i> <?= e($label) ?></a>
<?php endforeach; ?>
    </nav>
    <div class="foot">
      <a href="../index.php" target="_blank"><i class="fas fa-arrow-up-right-from-square"></i> View Website</a><br>
      <a href="logout.php"><i class="fas fa-right-from-bracket"></i> Log Out</a>
    </div>
  </aside>
  <main class="main">
    <div class="topbar">
      <h1><?= e($title) ?></h1>
      <div class="who">Signed in as <strong><?= e($_SESSION['admin_name'] ?? 'Administrator') ?></strong></div>
    </div>
<?php
}

function admin_footer(): void
{
    echo "  </main>\n</div>\n</body>\n</html>\n";
}
