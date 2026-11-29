<?php
require __DIR__ . '/includes/init.php';
$title = 'Characters';
$characters = load_characters();
require __DIR__ . '/includes/header.php';
?>
<h1 class="mb-1">Characters</h1>
<p class="text-body-secondary mb-4">Hover over a card for a closer look, then open a profile to hear their theme.</p>
<?php if (!$characters): ?>
  <p>No characters yet. <a href="add.php">Add the first one</a>.</p>
<?php else: ?>
  <div class="row g-3 mb-4" role="search" aria-label="Filter characters">
    <div class="col-md-6">
      <label class="form-label" for="character-search">Search by name</label>
      <input class="form-control" id="character-search" type="search" placeholder="Search characters">
    </div>
    <div class="col-md-3">
      <label class="form-label" for="element-filter">Element</label>
      <select class="form-select" id="element-filter">
        <option value="">All elements</option>
        <?php foreach (CHARACTER_ELEMENTS as $element): ?><option value="<?= e($element) ?>"><?= e($element) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label" for="class-filter">Class</label>
      <select class="form-select" id="class-filter">
        <option value="">All classes</option>
        <?php foreach (CHARACTER_CLASSES as $class): ?><option value="<?= e($class) ?>"><?= e($class) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-12">
      <div class="form-check">
        <input class="form-check-input" id="voidhunter-filter" type="checkbox">
        <label class="form-check-label" for="voidhunter-filter">Void Hunter only</label>
      </div>
    </div>
  </div>
  <p id="character-count" class="small text-body-secondary" aria-live="polite"></p>
<?php endif; ?>
<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
  <?php foreach ($characters as $c): $palette = accent_palette($c); ?>
    <div class="col character-item" data-name="<?= e($c['name'] ?? '') ?>" data-element="<?= e(element_filter_category((string) ($c['element'] ?? ''))) ?>" data-class="<?= e($c['class'] ?? '') ?>" data-voidhunter="<?= !empty($c['voidhunter']) ? 'true' : 'false' ?>">
      <a class="char-card" href="character.php?c=<?= e($c['slug']) ?>" style="--accent: <?= e($palette['primary']) ?>; --accent-secondary: <?= e($palette['secondary']) ?>; --accent-tertiary: <?= e($palette['tertiary']) ?>">
        <?php if (!empty($c['image'])): ?>
          <img src="<?= e($c['image']) ?>" alt="" loading="lazy">
        <?php else: ?>
          <span class="char-initial"><?= e(mb_substr($c['name'], 0, 1)) ?></span>
        <?php endif; ?>
        <div class="char-info">
          <h2 class="h5 mb-0"><?= e($c['name']) ?><?= !empty($c['music']) ? ' ♪' : '' ?></h2>
          <p class="small mb-0 pt-1"><?= e($c['element'] ?? 'Unassigned') ?> / <?= e($c['class'] ?? 'Unassigned') ?></p>
          <div class="char-extra"><p class="small mb-0 pt-2"><?= e($c['tagline'] ?? '') ?></p></div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>
<?php if ($characters): ?>
  <p id="no-character-results" class="mt-4" hidden>No characters match those filters.</p>
  <script>
    const characterItems = Array.from(document.querySelectorAll('.character-item'));
    const characterSearch = document.getElementById('character-search');
    const elementFilter = document.getElementById('element-filter');
    const classFilter = document.getElementById('class-filter');
    const voidhunterFilter = document.getElementById('voidhunter-filter');
    const characterCount = document.getElementById('character-count');
    const noCharacterResults = document.getElementById('no-character-results');

    function filterCharacters() {
      const nameQuery = characterSearch.value.trim().toLocaleLowerCase();
      const selectedElement = elementFilter.value.toLocaleLowerCase();
      const selectedClass = classFilter.value.toLocaleLowerCase();
      let visibleCount = 0;

      characterItems.forEach((item) => {
        const matches = item.dataset.name.toLocaleLowerCase().includes(nameQuery)
          && (!selectedElement || item.dataset.element.toLocaleLowerCase() === selectedElement)
          && (!selectedClass || item.dataset.class.toLocaleLowerCase() === selectedClass)
          && (!voidhunterFilter.checked || item.dataset.voidhunter === 'true');
        item.hidden = !matches;
        if (matches) visibleCount++;
      });

      characterCount.textContent = `Showing ${visibleCount} of ${characterItems.length} characters`;
      noCharacterResults.hidden = visibleCount > 0;
    }

    characterSearch.addEventListener('input', filterCharacters);
    elementFilter.addEventListener('change', filterCharacters);
    classFilter.addEventListener('change', filterCharacters);
    voidhunterFilter.addEventListener('change', filterCharacters);
    filterCharacters();
  </script>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
