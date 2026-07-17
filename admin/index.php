<?php
require_once __DIR__ . '/layout.php';
require_login();

$pdo = db();
$counts = [
    'news'      => $pdo->query('SELECT COUNT(*) FROM news')->fetchColumn(),
    'gallery'   => $pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn(),
    'messages'  => $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn(),
    'enquiries' => $pdo->query('SELECT COUNT(*) FROM enquiries WHERE is_read = 0')->fetchColumn(),
];
$recent_messages  = $pdo->query('SELECT * FROM messages ORDER BY created_at DESC LIMIT 5')->fetchAll();
$recent_enquiries = $pdo->query('SELECT * FROM enquiries ORDER BY created_at DESC LIMIT 5')->fetchAll();

admin_header('Dashboard', 'dashboard');
?>
    <div class="stat-cards">
      <div class="stat-card"><div class="ic"><i class="fas fa-newspaper"></i></div><div><strong><?= (int) $counts['news'] ?></strong><span>News Posts</span></div></div>
      <div class="stat-card"><div class="ic"><i class="fas fa-images"></i></div><div><strong><?= (int) $counts['gallery'] ?></strong><span>Gallery Photos</span></div></div>
      <div class="stat-card"><div class="ic"><i class="fas fa-envelope"></i></div><div><strong><?= (int) $counts['messages'] ?></strong><span>Unread Messages</span></div></div>
      <div class="stat-card"><div class="ic"><i class="fas fa-user-graduate"></i></div><div><strong><?= (int) $counts['enquiries'] ?></strong><span>New Enquiries</span></div></div>
    </div>

    <div class="panel">
      <h2><i class="fas fa-envelope"></i> Latest Contact Messages</h2>
<?php if (!$recent_messages): ?>
      <p class="note">No messages yet. Messages sent through the website contact form will appear here.</p>
<?php else: ?>
      <table class="list">
        <tr><th>From</th><th>Subject</th><th>Received</th><th></th></tr>
<?php foreach ($recent_messages as $m): ?>
        <tr class="<?= $m['is_read'] ? '' : 'unread' ?>">
          <td><?= e($m['name']) ?></td>
          <td><?= e($m['subject'] ?: '—') ?></td>
          <td><?= e(date('M j, Y g:i A', strtotime($m['created_at']))) ?></td>
          <td><a class="btn btn-sm btn-ghost" href="messages.php">Open</a></td>
        </tr>
<?php endforeach; ?>
      </table>
<?php endif; ?>
    </div>

    <div class="panel">
      <h2><i class="fas fa-user-graduate"></i> Latest Admission Enquiries</h2>
<?php if (!$recent_enquiries): ?>
      <p class="note">No enquiries yet. Enquiries submitted through the admissions form will appear here.</p>
<?php else: ?>
      <table class="list">
        <tr><th>Parent</th><th>Child</th><th>Grade</th><th>Received</th><th></th></tr>
<?php foreach ($recent_enquiries as $q): ?>
        <tr class="<?= $q['is_read'] ? '' : 'unread' ?>">
          <td><?= e($q['parent_name']) ?></td>
          <td><?= e($q['child_name']) ?></td>
          <td><?= e($q['grade']) ?></td>
          <td><?= e(date('M j, Y g:i A', strtotime($q['created_at']))) ?></td>
          <td><a class="btn btn-sm btn-ghost" href="enquiries.php">Open</a></td>
        </tr>
<?php endforeach; ?>
      </table>
<?php endif; ?>
    </div>
<?php admin_footer(); ?>
