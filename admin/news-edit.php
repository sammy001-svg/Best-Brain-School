<?php
require_once __DIR__ . '/layout.php';
require_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$post = ['title' => '', 'body' => '', 'image' => '', 'published_at' => date('Y-m-d'), 'is_published' => 1];

if ($id) {
    $stmt = db()->prepare('SELECT * FROM news WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) {
        $post = $found;
    } else {
        header('Location: news.php');
        exit;
    }
}

$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    verify_csrf();
    $post['title']        = trim($_POST['title'] ?? '');
    $post['body']         = trim($_POST['body'] ?? '');
    $post['published_at'] = $_POST['published_at'] ?: date('Y-m-d');
    $post['is_published'] = isset($_POST['is_published']) ? 1 : 0;
    $existing             = trim($_POST['existing_image'] ?? '');

    if ($post['title'] === '' || $post['body'] === '') {
        $error = 'Title and body are required.';
    } else {
        // image: uploaded file wins over the existing-image dropdown
        if (!empty($_FILES['image_file']['name'])) {
            $f = $_FILES['image_file'];
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $okTypes = ['jpg', 'jpeg', 'png', 'webp'];
            if ($f['error'] !== UPLOAD_ERR_OK) {
                $error = 'Image upload failed — please try again.';
            } elseif (!in_array($ext, $okTypes, true) || !getimagesize($f['tmp_name'])) {
                $error = 'Only JPG, PNG or WebP images are allowed.';
            } elseif ($f['size'] > 4 * 1024 * 1024) {
                $error = 'Image must be under 4 MB.';
            } else {
                $name = 'assets/img/uploads/' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($f['tmp_name'], dirname(__DIR__) . '/' . $name)) {
                    $post['image'] = $name;
                } else {
                    $error = 'Could not save the uploaded image.';
                }
            }
        } elseif ($existing !== '') {
            $post['image'] = $existing;
        }

        if ($error === '') {
            if ($id) {
                $stmt = db()->prepare('UPDATE news SET title=?, body=?, image=?, published_at=?, is_published=? WHERE id=?');
                $stmt->execute([$post['title'], $post['body'], $post['image'], $post['published_at'], $post['is_published'], $id]);
            } else {
                $stmt = db()->prepare('INSERT INTO news (title, body, image, published_at, is_published) VALUES (?,?,?,?,?)');
                $stmt->execute([$post['title'], $post['body'], $post['image'], $post['published_at'], $post['is_published']]);
            }
            header('Location: news.php?saved=1');
            exit;
        }
    }
}

// site images available for reuse
$siteImages = [];
foreach (glob(dirname(__DIR__) . '/assets/img/*.jpeg') ?: [] as $p) {
    $siteImages[] = 'assets/img/' . basename($p);
}
foreach (glob(dirname(__DIR__) . '/assets/img/uploads/*.*') ?: [] as $p) {
    $siteImages[] = 'assets/img/uploads/' . basename($p);
}

admin_header($id ? 'Edit Post' : 'New Post', 'news');
?>
<?php if ($error): ?>
    <div class="alert err"><?= e($error) ?></div>
<?php endif; ?>
    <div class="panel">
      <form method="POST" action="news-edit.php<?= $id ? '?id=' . $id : '' ?>" enctype="multipart/form-data" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="full">
          <label for="title">Title</label>
          <input type="text" id="title" name="title" value="<?= e($post['title']) ?>" required maxlength="200">
        </div>
        <div>
          <label for="published_at">Publish Date</label>
          <input type="date" id="published_at" name="published_at" value="<?= e($post['published_at']) ?>">
        </div>
        <div>
          <label style="margin-bottom:14px;">Status</label>
          <label style="font-weight:400; display:flex; align-items:center; gap:8px;">
            <input type="checkbox" name="is_published" style="width:auto;" <?= $post['is_published'] ? 'checked' : '' ?>> Published (visible on the website)
          </label>
        </div>
        <div class="full">
          <label for="body">Body <span class="note">(separate paragraphs with a blank line)</span></label>
          <textarea id="body" name="body" required><?= e($post['body']) ?></textarea>
        </div>
        <div>
          <label for="existing_image">Use an Existing Site Image</label>
          <select id="existing_image" name="existing_image">
            <option value="">— keep current / none —</option>
<?php foreach ($siteImages as $img): ?>
            <option value="<?= e($img) ?>" <?= $post['image'] === $img ? 'selected' : '' ?>><?= e(basename($img)) ?></option>
<?php endforeach; ?>
          </select>
        </div>
        <div>
          <label for="image_file">…or Upload a New Image</label>
          <input type="file" id="image_file" name="image_file" accept=".jpg,.jpeg,.png,.webp">
        </div>
<?php if ($post['image']): ?>
        <div class="full">
          <label>Current Image</label>
          <img src="../<?= e($post['image']) ?>" alt="Current image" style="max-width:280px; border-radius:10px;">
        </div>
<?php endif; ?>
        <div class="full">
          <button type="submit" class="btn btn-gold"><i class="fas fa-floppy-disk"></i> Save Post</button>
          <a href="news.php" class="btn btn-ghost">Cancel</a>
        </div>
      </form>
    </div>
<?php admin_footer(); ?>
