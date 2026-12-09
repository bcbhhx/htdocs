<?php
require_once __DIR__ . '/init.php';
$current = basename($_SERVER['SCRIPT_NAME']);
$nav = ['index.php' => 'Characters', 'add.php' => 'Add character'];
$flash = $_SESSION['flash'] ?? null;
$profilePalette = isset($c) && is_array($c) ? accent_palette($c) : null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Characters') ?> &ndash; Character Profiles</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Rajdhani:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>" rel="stylesheet">
  <script src="assets/transitions.js?v=<?= filemtime(__DIR__ . '/../assets/transitions.js') ?>"></script>
</head>
<body class="d-flex flex-column min-vh-100<?= $profilePalette ? ' character-theme' : '' ?>"<?php if ($profilePalette): ?>
  style="--character-header: <?= e($profilePalette['header']) ?>; --character-main: <?= e($profilePalette['main']) ?>; --character-footer: <?= e($profilePalette['footer']) ?>; --character-body: <?= e($profilePalette['body']) ?>; --character-accent: <?= e($profilePalette['primary']) ?>; --character-accent-secondary: <?= e($profilePalette['secondary']) ?>"
<?php endif; ?>>
<nav class="navbar navbar-expand bg-body-tertiary border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Character Profiles</a>
    <ul class="navbar-nav ms-auto">
      <?php foreach ($nav as $file => $label): ?>
        <li class="nav-item">
          <a class="nav-link<?= $current === $file ? ' active' : '' ?>" href="<?= e($file) ?>"><?= e($label) ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</nav>
<main class="container py-5 flex-grow-1">
<?php if ($flash): ?><div class="alert alert-success" role="status"><?= e($flash) ?></div><?php endif; ?>
