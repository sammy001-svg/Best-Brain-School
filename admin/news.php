<?php
require_once __DIR__ . '/layout.php';
require_login();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    verify_csrf();
    $stmt = db()->prepare('DELETE FROM news WHERE id = ?');
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
    header('Location: news.php?deleted=1');
    exit;
}

$posts = db()->query('SELECT * FROM news ORDER BY published_at DESC, id DESC')->fetchAll();

admin_header('News Posts', 'news');
?>
<?php if (isset($_GET['saved'])): ?>
    <div class="alert ok">Post saved successfully.</div>
<?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert ok">Post deleted.</div>
<?php endif; ?>

    <div class="panel">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 style="margin:0;"><i class="fas fa-newspaper"></i> All Posts</h2>
        <a href="news-edit.php" class="btn btn-gold"><i class="fas fa-plus"></i> New Post</a>
      </div>
<?php if (!$posts): ?>
      <p class="note">No posts yet — create your first one.</p>
<?php else: ?>
      <table class="list">
        <tr><th>Image</th><th>Title</th><th>Date</th><th>Status</th><th style="width:180px;">Actions</th></tr>
<?php foreach ($posts as $p): ?>
        <tr>
          <td><img class="thumb" src="../<?= e($p['image'] ?: 'assets/img/logo.jpeg') ?>" alt=""></td>
          <td><?= e($p['title']) ?></td>
          <td><?= e(format_date($p['published_at'])) ?></td>
          <td><span class="badge <?= $p['is_published'] ? 'on' : 'off' ?>"><?= $p['is_published'] ? 'Published' : 'Draft' ?></span></td>
          <td>
            <a class="btn btn-sm btn-navy" href="news-edit.php?id=<?= (int) $p['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-ghost" href="../article.php?id=<?= (int) $p['id'] ?>" target="_blank">View</a>
            <form method="POST" action="news.php" style="display:inline" onsubmit="return confirm('Delete this post permanently?');">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
              <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
          </td>
        </tr>
<?php endforeach; ?>
      </table>
<?php endif; ?>
    </div>
<?php admin_footer(); ?>
