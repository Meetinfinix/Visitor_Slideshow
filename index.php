<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Visitor Photo Slideshow';
require __DIR__ . '/includes/header.php';
?>
<main class="container">
  <section class="hero">
    <p class="eyebrow">WELCOME</p>
    <h1>Share a moment with us</h1>
    <p>Upload your photos and, with your permission, they can appear on the shared display.</p>
  </section>

  <?php if ($message = flash('success')): ?><div class="notice success"><?= e($message) ?></div><?php endif; ?>
  <?php if ($message = flash('error')): ?><div class="notice error"><?= e($message) ?></div><?php endif; ?>

  <section class="panel">
    <h2>Upload your photos</h2>
    <form action="upload.php" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <label for="name">Your name</label>
      <input id="name" name="name" maxlength="100" required autocomplete="name">
      <label for="email">Email address (used to recognize returning visitors)</label>
      <input id="email" name="email" type="email" maxlength="190" required autocomplete="email">
      <label for="photos">Choose photos</label>
      <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required>
      <p class="hint">JPEG, PNG or WebP. Maximum <?= (int)MAX_FILE_MB ?> MB per photo; up to <?= (int)MAX_FILES ?> photos per upload.</p>
      <label class="consent"><input type="checkbox" name="consent" value="yes" required> I confirm that I have permission to share these photos on the public display, and I agree to their display.</label>
      <button class="button" type="submit">Upload photos</button>
    </form>
  </section>
  <p class="small">Please do not upload sensitive or private images. Ask the display administrator if you want a photo removed.</p>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
