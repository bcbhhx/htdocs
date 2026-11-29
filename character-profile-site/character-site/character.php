<?php
require __DIR__ . '/includes/init.php';
$c = load_character((string) ($_GET['c'] ?? ''));
if (!$c) {
    http_response_code(404);
    $title = 'Not found';
    require __DIR__ . '/includes/header.php';
    echo '<h1>Character not found</h1><p><a href="index.php">Back to all characters</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$title = $c['name'];
$palette = accent_palette($c);
$voicelines = is_array($c['voicelines'] ?? null) ? $c['voicelines'] : [];
if (is_string($c['voiceline'] ?? null) && $c['voiceline'] !== '') {
    $voicelines[] = $c['voiceline'];
}
$voicelines = array_values(array_filter($voicelines, fn($path) => is_string($path) && $path !== ''));
require __DIR__ . '/includes/header.php';
?>
<div class="profile" style="--accent: <?= e($palette['primary']) ?>; --accent-secondary: <?= e($palette['secondary']) ?>; --accent-tertiary: <?= e($palette['tertiary']) ?>">
  <p><a href="index.php">Back to all characters</a></p>
  <div class="row g-5 align-items-start">
    <div class="col-md-5">
      <div class="portrait">
        <?php if (!empty($c['image'])): ?>
          <img src="<?= e($c['image']) ?>" alt="Portrait of <?= e($c['name']) ?>">
        <?php endif; ?>
        <?php if (!empty($c['faction'])): ?>
          <span class="faction-logo-badge" role="img" aria-label="<?= e($c['faction']) ?> faction badge" title="<?= e($c['faction']) ?>">
            <?= e(faction_initials((string) $c['faction'])) ?>
          </span>
        <?php endif; ?>
        <?php if (!empty($c['voidhunter'])): ?>
          <img class="void-hunter-badge" src="assets/BadgesAndElements/VoidHunterSymbol.png" alt="Void Hunter">
        <?php endif; ?>
      </div>
    </div>
    <div class="col-md-7">
      <h1 class="display-5 mb-0"><?= e($c['name']) ?></h1>
      <p class="fs-5 text-body-secondary"><?= e($c['title'] ?? '') ?></p>
      <dl class="row">
        <dt class="col-4 col-sm-3">Age</dt><dd class="col-8 col-sm-9"><?= e($c['age'] ?? 'Unknown') ?></dd>
        <dt class="col-4 col-sm-3">Height</dt><dd class="col-8 col-sm-9"><?= e($c['height'] ?? 'Unknown') ?></dd>
        <dt class="col-4 col-sm-3">Faction</dt><dd class="col-8 col-sm-9"><?= e($c['faction'] ?? 'Unknown') ?></dd>
        <dt class="col-4 col-sm-3">Element</dt><dd class="col-8 col-sm-9"><?= e($c['element'] ?? 'Unassigned') ?></dd>
        <dt class="col-4 col-sm-3">Class</dt><dd class="col-8 col-sm-9"><?= e($c['class'] ?? 'Unassigned') ?></dd>
      </dl>
      <p><?= nl2br(e($c['bio'] ?? '')) ?></p>
      <p class="d-flex flex-wrap gap-2 my-4">
        <?php foreach ($c['traits'] ?? [] as $t): ?><span class="trait"><?= e($t) ?></span><?php endforeach; ?>
      </p>
      <div class="theme-box">
        <h2 class="h5">Theme music</h2>
        <?php if (!empty($c['music'])): ?>
          <audio controls loop preload="none" class="w-100" src="<?= e($c['music']) ?>">Your browser doesn’t support audio playback.</audio>
          <p class="small text-body-secondary mb-0">Press play to listen. Browsers block music that starts on its own.</p>
        <?php else: ?>
          <p class="text-body-secondary mb-0">No theme music added yet.</p>
        <?php endif; ?>
      </div>
      <div class="theme-box mt-4">
        <h2 class="h5">Voice lines</h2>
        <?php if ($voicelines): ?>
          <?php foreach ($voicelines as $index => $voiceline): ?>
            <audio controls preload="none" class="w-100 mb-2" aria-label="Voice line <?= $index + 1 ?>" src="<?= e($voiceline) ?>">Your browser doesn’t support audio playback.</audio>
          <?php endforeach; ?>
          <p class="small text-body-secondary mb-0">Press play to hear this voice line.</p>
        <?php else: ?>
          <p class="text-body-secondary mb-0">No voice lines added yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
