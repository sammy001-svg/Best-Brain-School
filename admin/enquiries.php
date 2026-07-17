<?php
require_once __DIR__ . '/layout.php';
require_login();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete') {
        db()->prepare('DELETE FROM enquiries WHERE id = ?')->execute([$id]);
    } elseif (($_POST['action'] ?? '') === 'toggle') {
        db()->prepare('UPDATE enquiries SET is_read = 1 - is_read WHERE id = ?')->execute([$id]);
    }
    header('Location: enquiries.php');
    exit;
}

$rows = db()->query('SELECT * FROM enquiries ORDER BY created_at DESC')->fetchAll();

admin_header('Admission Enquiries', 'enquiries');
?>
    <div class="panel">
      <h2><i class="fas fa-user-graduate"></i> Enquiries from the Website (<?= count($rows) ?>)</h2>
<?php if (!$rows): ?>
      <p class="note">No enquiries yet. Enquiries submitted through the admissions form will appear here.</p>
<?php else: ?>
      <table class="list">
        <tr><th>Parent / Guardian</th><th>Child</th><th>Phone</th><th>Grade</th><th>Message</th><th>Received</th><th style="width:170px;">Actions</th></tr>
<?php foreach ($rows as $q): ?>
        <tr class="<?= $q['is_read'] ? '' : 'unread' ?>">
          <td><?= e($q['parent_name']) ?></td>
          <td><?= e($q['child_name']) ?></td>
          <td style="white-space:nowrap;"><?= e($q['phone']) ?></td>
          <td><?= e($q['grade']) ?></td>
          <td style="max-width:280px;"><?= nl2br(e($q['message'] ?: '—')) ?></td>
          <td style="white-space:nowrap;"><?= e(date('M j, Y g:i A', strtotime($q['created_at']))) ?></td>
          <td style="white-space:nowrap;">
            <form method="POST" action="enquiries.php" style="display:inline">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= (int) $q['id'] ?>">
              <button type="submit" class="btn btn-sm btn-ghost"><?= $q['is_read'] ? 'Mark Unread' : 'Mark Read' ?></button>
            </form>
            <form method="POST" action="enquiries.php" style="display:inline" onsubmit="return confirm('Delete this enquiry?');">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $q['id'] ?>">
              <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
          </td>
        </tr>
<?php endforeach; ?>
      </table>
<?php endif; ?>
    </div>
<?php admin_footer(); ?>
