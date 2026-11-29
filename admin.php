<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Photo Admin';
if (!admin_logged_in()) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $password = (string)($_POST['password'] ?? '');
        if (hash_equals((string)ADMIN_PASSWORD, $password)) {
            $_SESSION['admin'] = true;
            redirect('admin.php');
        }
        flash('error', 'Incorrect admin password.');
    }
    require __DIR__ . '/includes/header.php';
    ?>
    <main class="container narrow"><section class="panel"><h1>Administrator login</h1>
      <?php if ($m = flash('error')): ?><div class="notice error"><?= e($m) ?></div><?php endif; ?>
      <form method="post"><?= csrf_field() ?><label for="password">Admin password</label><input id="password" type="password" name="password" required><button class="button">Sign in</button></form>
      <p class="hint">Set ADMIN_PASSWORD in your .env file before using this page.</p>
    </section></main>
    <?php require __DIR__ . '/includes/footer.php'; exit;
}
if (isset($_GET['logout'])) { unset($_SESSION['admin']); redirect('admin.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['photo_id'])) {
    verify_csrf();
    $id = filter_var($_POST['photo_id'], FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = db()->prepare('UPDATE photos SET is_active = 0 WHERE id = ?');
        $stmt->execute([$id]);
        flash('success', 'Photo hidden from the slideshow.');
    }
    redirect('admin.php');
}
$photos = db()->query('SELECT p.id,p.file_path,p.created_at,p.is_active,v.name,v.email FROM photos p JOIN visitors v ON v.id=p.visitor_id ORDER BY p.created_at DESC')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<main class="container">
  <div class="admin-heading"><h1>Photo moderation</h1><a href="admin.php?logout=1">Log out</a></div>
  <?php if ($m = flash('success')): ?><div class="notice success"><?= e($m) ?></div><?php endif; ?>
  <p>Hide a photo to remove it from the public slideshow. The file remains stored for administrator review.</p>
  <div class="table-wrap"><table><thead><tr><th>Photo</th><th>Visitor</th><th>Email</th><th>Uploaded</th><th>Action</th></tr></thead><tbody>
  <?php foreach ($photos as $p): ?><tr><td><img class="thumb" src="<?= e($p['file_path']) ?>" alt=""></td><td><?= e($p['name']) ?></td><td><?= e($p['email']) ?></td><td><?= e($p['created_at']) ?></td><td><?php if ($p['is_active'] ?? true): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="photo_id" value="<?= (int)$p['id'] ?>"><button class="button danger" type="submit">Hide</button></form><?php else: ?>Hidden<?php endif; ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
