<?php
require_once __DIR__ . '/layout.php';
require_login();

$msg = $err = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf();
    $current = $_POST['current'] ?? '';
    $new     = $_POST['new'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    $stmt = db()->prepare('SELECT * FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($current, $admin['password_hash'])) {
        $err = 'Your current password is incorrect.';
    } elseif (strlen($new) < 8) {
        $err = 'The new password must be at least 8 characters.';
    } elseif ($new !== $confirm) {
        $err = 'The new passwords do not match.';
    } else {
        $stmt = db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($new, PASSWORD_DEFAULT), $admin['id']]);
        $msg = 'Password updated successfully.';
    }
}

admin_header('Change Password', 'password');
?>
<?php if ($msg): ?>
    <div class="alert ok"><?= e($msg) ?></div>
<?php elseif ($err): ?>
    <div class="alert err"><?= e($err) ?></div>
<?php endif; ?>
    <div class="panel" style="max-width:520px;">
      <h2><i class="fas fa-key"></i> Change Your Password</h2>
      <form method="POST" action="password.php" style="display:grid; gap:16px;">
        <?= csrf_field() ?>
        <div>
          <label for="current">Current Password</label>
          <input type="password" id="current" name="current" required>
        </div>
        <div>
          <label for="new">New Password (min. 8 characters)</label>
          <input type="password" id="new" name="new" required minlength="8">
        </div>
        <div>
          <label for="confirm">Confirm New Password</label>
          <input type="password" id="confirm" name="confirm" required minlength="8">
        </div>
        <div>
          <button type="submit" class="btn btn-gold">Update Password</button>
        </div>
      </form>
    </div>
<?php admin_footer(); ?>
