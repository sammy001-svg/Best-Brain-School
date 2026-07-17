<?php
require_once __DIR__ . '/layout.php';
require_login();

$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $stmt = db()->prepare('DELETE FROM gallery WHERE id = ?');
        $stmt->execute([(int) ($_POST['id'] ?? 0)]);
        header('Location: gallery.php?deleted=1');
        exit;
    }

    if ($action === 'add') {
        $caption = trim($_POST['caption'] ?? '');
        if (empty($_FILES['image_file']['name'])) {
            $error = 'Please choose an image to upload.';
        } else {
            $f = $_FILES['image_file'];
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            if ($f['error'] !== UPLOAD_ERR_OK) {
                $error = 'Upload failed — please try again.';
            } elseif (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !getimagesize($f['tmp_name'])) {
                $error = 'Only JPG, PNG or WebP images are allowed.';
            } elseif ($f['size'] > 4 * 1024 * 1024) {
                $error = 'Image must be under 4 MB.';
            } else {
                $name = 'assets/img/uploads/' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($f['tmp_name'], dirname(__DIR__) . '/' . $name)) {
                    $max = (int) db()->query('SELECT COALESCE(MAX(sort_order),0) FROM gallery')->fetchColumn();
                    $stmt = db()->prepare('INSERT INTO gallery (image, caption, sort_order) VALUES (?,?,?)');
                    $stmt->execute([$name, mb_substr($caption, 0, 200), $max + 1]);
                    header('Location: gallery.php?saved=1');
                    exit;
                }
                $error = 'Could not save the uploaded image.';
            }
        }
    }
}

$photos = db()->query('SELECT * FROM gallery ORDER BY sort_order ASC, id ASC')->fetchAll();

admin_header('Gallery', 'gallery');
?>
<?php if (isset($_GET['saved'])): ?>
    <div class="alert ok">Photo added to the gallery.</div>
<?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert ok">Photo removed.</div>
<?php elseif ($error): ?>
    <div class="alert err"><?= e($error) ?></div>
<?php endif; ?>

    <div class="panel">
      <h2><i class="fas fa-upload"></i> Add a Photo</h2>
      <form method="POST" action="gallery.php" enctype="multipart/form-data" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <div>
          <label for="image_file">Image (JPG, PNG or WebP, max 4 MB)</label>
          <input type="file" id="image_file" name="image_file" accept=".jpg,.jpeg,.png,.webp" required>
        </div>
        <div>
          <label for="caption">Caption</label>
          <input type="text" id="caption" name="caption" maxlength="200" placeholder="e.g. Sports Day 2026">
        </div>
        <div class="full">
          <button type="submit" class="btn btn-gold"><i class="fas fa-plus"></i> Add to Gallery</button>
        </div>
      </form>
    </div>

    <div class="panel">
      <h2><i class="fas fa-images"></i> Current Photos (<?= count($photos) ?>)</h2>
      <div class="g-grid">
<?php foreach ($photos as $g): ?>
        <div class="g-item">
          <img src="../<?= e($g['image']) ?>" alt="<?= e($g['caption']) ?>" loading="lazy">
          <div class="cap"><?= e($g['caption'] ?: '—') ?></div>
          <div class="row">
            <span class="note">#<?= (int) $g['sort_order'] ?></span>
            <form method="POST" action="gallery.php" onsubmit="return confirm('Remove this photo from the gallery?');">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $g['id'] ?>">
              <button type="submit" class="btn btn-sm btn-danger">Remove</button>
            </form>
          </div>
        </div>
<?php endforeach; ?>
      </div>
    </div>
<?php admin_footer(); ?>
