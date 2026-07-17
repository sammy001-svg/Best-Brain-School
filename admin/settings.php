<?php
require_once __DIR__ . '/layout.php';
require_login();

$fields = [
    'phone1'    => ['Phone Number 1',        'text', 'fa-phone'],
    'phone2'    => ['Phone Number 2',        'text', 'fa-phone'],
    'email'     => ['School Email Address',  'text', 'fa-envelope'],
    'address'   => ['School Address',        'text', 'fa-location-dot'],
    'hours'     => ['Office Hours',          'text', 'fa-clock'],
    'facebook'  => ['Facebook Page URL',     'text', 'fa-facebook'],
    'twitter'   => ['X (Twitter) URL',       'text', 'fa-x-twitter'],
    'instagram' => ['Instagram URL',         'text', 'fa-instagram'],
    'youtube'   => ['YouTube Channel URL',   'text', 'fa-youtube'],
];

$saved = false;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf();
    $stmt = db()->prepare(
        'INSERT INTO settings (name, value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE value = VALUES(value)'
    );
    foreach (array_keys($fields) as $key) {
        $stmt->execute([$key, mb_substr(trim($_POST[$key] ?? ''), 0, 500)]);
    }
    $saved = true;
}

$current = db()->query('SELECT name, value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);

admin_header('Site Settings', 'settings');
?>
<?php if ($saved): ?>
    <div class="alert ok">Settings saved. The website top bar, footer and contact page are updated immediately.</div>
<?php endif; ?>
    <div class="panel" style="max-width:760px;">
      <h2><i class="fas fa-sliders"></i> Contact Details &amp; Social Links</h2>
      <p class="note" style="margin-bottom:18px;">These values appear on every page of the website — in the top bar, the footer, and the Contact page. For social links, paste the full URL (e.g. https://facebook.com/yourpage) or use <strong>#</strong> to leave a link inactive.</p>
      <form method="POST" action="settings.php" class="form-grid">
        <?= csrf_field() ?>
<?php foreach ($fields as $key => [$label, $type, $icon]): ?>
        <div<?= in_array($key, ['address', 'hours'], true) ? ' class="full"' : '' ?>>
          <label for="<?= e($key) ?>"><i class="fas <?= e($icon) ?>"></i> <?= e($label) ?></label>
          <input type="text" id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e($current[$key] ?? '') ?>">
        </div>
<?php endforeach; ?>
        <div class="full">
          <button type="submit" class="btn btn-gold"><i class="fas fa-floppy-disk"></i> Save Settings</button>
          <a href="../index.php" target="_blank" class="btn btn-ghost">Preview Website</a>
        </div>
      </form>
    </div>
<?php admin_footer(); ?>
