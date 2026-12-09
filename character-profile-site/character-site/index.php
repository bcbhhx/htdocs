<?php
require __DIR__ . '/includes/init.php';
$title = 'Characters';
$characters = load_characters();
$factions = [];
foreach ($characters as $character) {
    $faction = trim((string) ($character['faction'] ?? ''));
    if ($faction !== '') {
        $factions[strtolower($faction)] = $faction;
    }
}
$factions = array_values($factions);
natcasesort($factions);
require __DIR__ . '/includes/header.php';
?>
<h1 class="mb-1">Characters</h1>
<p class="text-body-secondary mb-4">Hover over a card for a closer look, then open a profile to hear their theme.</p>
<?php if (!$characters): ?>
  <p>No characters yet. <a href="add.php">Add the first one</a>.</p>
<?php else: ?>
  <div class="character-filter-box mb-4" role="search" aria-label="Filter characters">
    <div class="row g-3">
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
      <div class="col-md-4">
        <label class="form-label" for="special-role-filter">Special role</label>
        <select class="form-select" id="special-role-filter">
          <option value="">All special roles</option>
          <?php foreach (CHARACTER_SPECIAL_ROLES as $specialRole): ?>
            <option value="<?= e($specialRole) ?>"><?= e($specialRole) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="faction-filter">Faction</label>
        <select class="form-select" id="faction-filter">
          <option value="">All factions</option>
          <?php foreach ($factions as $faction): ?>
            <option value="<?= e($faction) ?>"><?= e($faction) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
  </div>
  <p id="character-count" class="small text-body-secondary" aria-live="polite"></p>
<?php endif; ?>
<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-5 gx-2 gy-4">
  <?php foreach ($characters as $c):
    $palette = accent_palette($c);
    $characterClass = is_string($c['class'] ?? null) ? $c['class'] : 'Unassigned';
    $element = is_string($c['element'] ?? null) ? $c['element'] : 'Unassigned';
    $classIcon = character_class_icon_path($characterClass);
    $elementIcon = character_element_icon_path($element);
  ?>
    <div class="col character-item" data-name="<?= e($c['name'] ?? '') ?>" data-element="<?= e(element_filter_category((string) ($c['element'] ?? ''))) ?>" data-class="<?= e($c['class'] ?? '') ?>" data-special-roles="<?= e(implode('|', $c['special_roles'] ?? [])) ?>" data-faction="<?= e($c['faction'] ?? '') ?>">
      <div class="char-card-frame" style="--accent: <?= e($palette['primary']) ?>; --accent-secondary: <?= e($palette['secondary']) ?>; --accent-tertiary: <?= e($palette['tertiary']) ?>">
        <a class="char-card" href="character.php?c=<?= e($c['slug']) ?>">
          <?php if (!empty($c['icon']) || !empty($c['image'])): ?>
            <img src="<?= e($c['icon'] ?? $c['image']) ?>" alt="" loading="lazy">
          <?php else: ?>
            <span class="char-initial"><?= e(mb_substr($c['name'], 0, 1)) ?></span>
          <?php endif; ?>
          <div class="char-info">
            <h2><?= e($c['name']) ?></h2>
            <div class="char-card-badges" role="group" aria-label="Character class and element">
              <span class="char-card-class-badge">
                <?php if ($classIcon !== null): ?>
                  <img src="<?= e($classIcon) ?>" alt="<?= e($characterClass . ' class icon') ?>" loading="lazy">
                <?php else: ?>
                  <span role="img" aria-label="<?= e($characterClass . ' class icon placeholder') ?>"><?= e(mb_strtoupper(mb_substr($characterClass, 0, 2))) ?></span>
                <?php endif; ?>
              </span>
              <?php if ($elementIcon !== null): ?>
                <span class="char-card-element-badge">
                  <img src="<?= e($elementIcon) ?>" alt="<?= e($element . ' element icon') ?>" loading="lazy">
                </span>
              <?php else: ?>
                <span
                  class="element-icon-placeholder"
                  role="img"
                  aria-label="<?= e($element . ' element icon placeholder') ?>"
                  title="<?= e($element . ' element icon placeholder') ?>"
                ><?= e(mb_strtoupper(mb_substr($element, 0, 2))) ?></span>
              <?php endif; ?>
            </div>
          </div>
        </a>
      </div>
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
    const specialRoleFilter = document.getElementById('special-role-filter');
    const factionFilter = document.getElementById('faction-filter');
    const characterCount = document.getElementById('character-count');
    const noCharacterResults = document.getElementById('no-character-results');

    function filterCharacters() {
      const nameQuery = characterSearch.value.trim().toLocaleLowerCase();
      const selectedElement = elementFilter.value.toLocaleLowerCase();
      const selectedClass = classFilter.value.toLocaleLowerCase();
      const selectedSpecialRole = specialRoleFilter.value;
      const selectedFaction = factionFilter.value.toLocaleLowerCase();
      let visibleCount = 0;

      characterItems.forEach((item) => {
        const matches = item.dataset.name.toLocaleLowerCase().includes(nameQuery)
          && (!selectedElement || item.dataset.element.toLocaleLowerCase() === selectedElement)
          && (!selectedClass || item.dataset.class.toLocaleLowerCase() === selectedClass)
          && (!selectedSpecialRole || item.dataset.specialRoles.split('|').includes(selectedSpecialRole))
          && (!selectedFaction || item.dataset.faction.toLocaleLowerCase() === selectedFaction);
        item.hidden = !matches;
        if (matches) visibleCount++;
      });

      characterCount.textContent = `Showing ${visibleCount} of ${characterItems.length} characters`;
      noCharacterResults.hidden = visibleCount > 0;
    }

    characterSearch.addEventListener('input', filterCharacters);
    elementFilter.addEventListener('change', filterCharacters);
    classFilter.addEventListener('change', filterCharacters);
    specialRoleFilter.addEventListener('change', filterCharacters);
    factionFilter.addEventListener('change', filterCharacters);
    filterCharacters();
  </script>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
