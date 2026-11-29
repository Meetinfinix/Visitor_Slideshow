<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Live Photo Slideshow';
$stmt = db()->query("SELECT p.id, p.file_path, v.name FROM photos p JOIN visitors v ON v.id=p.visitor_id WHERE p.consented=1 AND p.is_active=1 ORDER BY p.created_at DESC");
$photos = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<main class="display-page">
  <header class="display-header"><strong>Visitor Moments</strong><span>Shared photo display</span></header>
  <?php if (!$photos): ?>
    <div class="empty"><h1>Welcome!</h1><p>Photos will appear here after visitors upload them.</p></div>
  <?php else: ?>
    <div class="slideshow" aria-live="polite">
      <?php foreach ($photos as $index => $photo): ?>
        <figure class="slide <?= $index === 0 ? 'active' : '' ?>">
          <img src="<?= e($photo['file_path']) ?>" alt="Photo shared by <?= e($photo['name']) ?>">
          <figcaption><?= e($photo['name']) ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
    <div class="slide-controls"><button id="previous" aria-label="Previous photo">‹</button><span id="counter"></span><button id="next" aria-label="Next photo">›</button></div>
  <?php endif; ?>
</main>
<script src="assets/slideshow.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
