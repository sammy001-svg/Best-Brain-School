<?php
require_once __DIR__ . '/layout.php';
require_login();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete') {
        db()->prepare('DELETE FROM messages WHERE id = ?')->execute([$id]);
    } elseif (($_POST['action'] ?? '') === 'toggle') {
        db()->prepare('UPDATE messages SET is_read = 1 - is_read WHERE id = ?')->execute([$id]);
    }
    header('Location: messages.php');
    exit;
}

$rows = db()->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll();

admin_header('Contact Messages', 'messages');
?>
    <div class="panel">
      <h2><i class="fas fa-envelope"></i> Messages from the Website (<?= count($rows) ?>)</h2>
<?php if (!$rows): ?>
      <p class="note">No messages yet. Messages sent through the contact form will appear here.</p>
<?php else: ?>
      <table class="list">
        <tr><th>From</th><th>Email</th><th>Subject</th><th>Message</th><th>Received</th><th style="width:170px;">Actions</th></tr>
<?php foreach ($rows as $m): ?>
        <tr class="<?= $m['is_read'] ? '' : 'unread' ?>">
          <td><?= e($m['name']) ?></td>
          <td><a href="mailto:<?= e($m['email']) ?>" style="color:var(--gold-deep);"><?= e($m['email']) ?></a></td>
          <td><?= e($m['subject'] ?: '—') ?></td>
          <td style="max-width:340px;"><?= nl2br(e($m['message'])) ?></td>
          <td style="white-space:nowrap;"><?= e(date('M j, Y g:i A', strtotime($m['created_at']))) ?></td>
          <td style="white-space:nowrap;">
            <form method="POST" action="messages.php" style="display:inline">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
              <button type="submit" class="btn btn-sm btn-ghost"><?= $m['is_read'] ? 'Mark Unread' : 'Mark Read' ?></button>
            </form>
            <form method="POST" action="messages.php" style="display:inline" onsubmit="return confirm('Delete this message?');">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
              <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
          </td>
        </tr>
<?php endforeach; ?>
      </table>
<?php endif; ?>
    </div>
<?php admin_footer(); ?>
