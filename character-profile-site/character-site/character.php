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
$characterClass = is_string($c['class'] ?? null) ? $c['class'] : 'Unassigned';
$element = is_string($c['element'] ?? null) ? $c['element'] : 'Unassigned';
$classIcon = character_class_icon_path($characterClass);
$elementIcon = character_element_icon_path($element);
$factionIcon = faction_icon_path((string) ($c['faction'] ?? ''));
$mindscapes = character_mindscape_images($c);
$emoticons = character_emoticons($c);
$portraitVariants = [];
$baseImage = is_string($c['image'] ?? null) ? trim($c['image']) : '';
$baseImageLabel = is_string($c['image_label'] ?? null) && trim($c['image_label']) !== ''
    ? trim($c['image_label'])
    : 'Default';
$baseHeight = is_string($c['height'] ?? null) && trim($c['height']) !== ''
    ? trim($c['height'])
    : 'Unknown';
$bioSections = [];
$bioText = is_string($c['bio'] ?? null) ? trim($c['bio']) : '';
foreach (preg_split('/\R\s*\R/u', $bioText, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $bioParagraph) {
    if (preg_match('/^(Background|Personality|Appearance|Profile hook):\s*(.*)$/s', trim($bioParagraph), $matches)) {
        $label = $matches[1];
        $bioSections[] = [
            'key' => strtolower(str_replace(' ', '-', $label)),
            'label' => $label,
            'description' => trim($matches[2]),
        ];
    } else {
        $bioSections[] = [
            'key' => 'bio',
            'label' => 'Bio',
            'description' => trim($bioParagraph),
        ];
    }
}
if ($baseImage !== '') {
    $portraitVariants[] = ['label' => $baseImageLabel, 'image' => $baseImage, 'height' => $baseHeight];
}
foreach (is_array($c['image_variants'] ?? null) ? $c['image_variants'] : [] as $variant) {
    if (!is_array($variant)) {
        continue;
    }
    $variantLabel = is_string($variant['label'] ?? null) ? trim($variant['label']) : '';
    $variantImage = is_string($variant['image'] ?? null) ? trim($variant['image']) : '';
    $variantHeight = is_string($variant['height'] ?? null) && trim($variant['height']) !== ''
        ? trim($variant['height'])
        : $baseHeight;
    if ($variantLabel !== '' && $variantImage !== '' && !in_array($variantImage, array_column($portraitVariants, 'image'), true)) {
        $portraitVariants[] = ['label' => $variantLabel, 'image' => $variantImage, 'height' => $variantHeight];
    }
}
$activePortrait = $portraitVariants[0] ?? null;
$viewerImage = $activePortrait['image'] ?? ($emoticons[0] ?? null);
$viewerAlt = $activePortrait
    ? $c['name'] . ' - ' . $activePortrait['label'] . ' portrait'
    : ($emoticons ? $c['name'] . ' emoticon 1' : '');
require __DIR__ . '/includes/header.php';
?>
<div class="character-page" style="--accent: <?= e($palette['primary']) ?>; --accent-secondary: <?= e($palette['secondary']) ?>; --accent-tertiary: <?= e($palette['tertiary']) ?>">
  <div class="profile">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <p class="mb-0"><a href="index.php">Back to all characters</a></p>
      <?php if ($mindscapes): ?>
        <a class="btn btn-outline-light" href="#mindscapes">View Mindscapes</a>
      <?php endif; ?>
    </div>
    <div class="row g-5 align-items-start">
      <div class="col-md-5">
        <div class="portrait">
          <?php if ($activePortrait): ?>
            <button
              class="portrait-trigger"
              type="button"
              aria-label="View a larger image of <?= e($c['name']) ?>"
              aria-haspopup="dialog"
              aria-controls="portrait-lightbox"
            >
              <img
                class="portrait-image"
                id="character-portrait-image"
                src="<?= e($activePortrait['image']) ?>"
                alt="<?= e($c['name'] . ' - ' . $activePortrait['label'] . ' portrait') ?>"
              >
            </button>
          <?php endif; ?>
          <?php if (!empty($c['faction'])): ?>
            <?php if ($factionIcon !== null): ?>
              <img class="faction-logo-badge" src="<?= e($factionIcon) ?>" alt="<?= e($c['faction']) ?> faction badge" title="<?= e($c['faction']) ?>">
            <?php else: ?>
              <span class="faction-logo-badge" role="img" aria-label="<?= e($c['faction']) ?> faction badge" title="<?= e($c['faction']) ?>">
                <?= e(faction_initials((string) $c['faction'])) ?>
              </span>
            <?php endif; ?>
          <?php endif; ?>
          <?php if (!empty($c['special_roles'])): ?>
            <div class="special-role-icons" aria-label="Special role icons">
              <?php foreach ($c['special_roles'] as $specialRole): ?>
                <?php if (isset(CHARACTER_SPECIAL_ROLE_ICONS[$specialRole])): ?>
                  <img
                    class="special-role-icon"
                    src="<?= e(CHARACTER_SPECIAL_ROLE_ICONS[$specialRole]) ?>"
                    alt="<?= e($specialRole) ?>"
                    title="<?= e($specialRole) ?>"
                  >
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <?php if (count($portraitVariants) > 1): ?>
          <div class="portrait-variant-switcher mt-3" role="group" aria-label="Character appearance">
            <span class="portrait-variant-label">Appearance</span>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach ($portraitVariants as $index => $variant): ?>
                <button
                  class="portrait-variant-button<?= $index === 0 ? ' active' : '' ?>"
                  type="button"
                  data-image="<?= e($variant['image']) ?>"
                  data-alt="<?= e($c['name'] . ' - ' . $variant['label'] . ' portrait') ?>"
                  data-height="<?= e($variant['height']) ?>"
                  aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"
                ><?= e($variant['label']) ?></button>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <div class="col-md-7">
        <h1 class="display-5 mb-0"><?= e($c['name']) ?></h1>
        <?php if (!empty($c['special_roles'])): ?>
          <div class="d-flex flex-wrap gap-2 mb-3" aria-label="Special roles">
            <?php foreach ($c['special_roles'] as $specialRole): ?>
              <span class="special-role-badge"><?= e($specialRole) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <dl class="row">
          <dt class="col-4 col-sm-3">Height</dt><dd class="col-8 col-sm-9" id="character-height"><?= e($activePortrait['height'] ?? $baseHeight) ?></dd>
          <dt class="col-4 col-sm-3">Faction</dt><dd class="col-8 col-sm-9"><?= e($c['faction'] ?? 'Unknown') ?></dd>
          <dt class="col-4 col-sm-3">Element</dt>
          <dd class="col-8 col-sm-9 profile-detail-value">
            <span><?= e($element) ?></span>
            <?php if ($elementIcon !== null): ?>
              <img class="profile-element-icon" src="<?= e($elementIcon) ?>" alt="<?= e($element . ' element icon') ?>" title="<?= e($element) ?>">
            <?php else: ?>
              <span
                class="element-icon-placeholder profile-element-placeholder"
                role="img"
                aria-label="<?= e($element . ' element icon placeholder') ?>"
                title="<?= e($element . ' element icon placeholder') ?>"
              ><?= e(mb_strtoupper(mb_substr($element, 0, 2))) ?></span>
            <?php endif; ?>
          </dd>
          <dt class="col-4 col-sm-3">Class</dt>
          <dd class="col-8 col-sm-9 profile-detail-value">
            <span><?= e($characterClass) ?></span>
            <?php if ($classIcon !== null): ?>
              <img class="profile-class-icon" src="<?= e($classIcon) ?>" alt="<?= e($characterClass . ' class icon') ?>" title="<?= e($characterClass . ' class') ?>">
            <?php else: ?>
              <span class="profile-class-icon-placeholder" role="img" aria-label="<?= e($characterClass . ' class icon placeholder') ?>"><?= e(mb_strtoupper(mb_substr($characterClass, 0, 2))) ?></span>
            <?php endif; ?>
          </dd>
        </dl>
        <hr class="profile-bio-separator">
        <div class="character-bio-sections" aria-label="Character biography">
          <?php foreach ($bioSections as $bioSection): ?>
            <section class="character-bio-section character-bio-section--<?= e($bioSection['key']) ?>">
              <h2 class="h6"><?= e($bioSection['label']) ?></h2>
              <p><?= nl2br(e($bioSection['description'])) ?></p>
            </section>
          <?php endforeach; ?>
        </div>
        <p class="d-flex flex-wrap gap-2 my-4">
          <?php foreach ($c['traits'] ?? [] as $t): ?><span class="trait"><?= e($t) ?></span><?php endforeach; ?>
        </p>
      </div>
    </div>
  </div>
  <?php if ($viewerImage !== null): ?>
    <dialog class="portrait-lightbox" id="portrait-lightbox" aria-label="<?= e($c['name']) ?> image viewer">
      <div class="portrait-lightbox-content">
        <div class="portrait-lightbox-toolbar" role="group" aria-label="Image controls">
          <span class="portrait-zoom-level" id="portrait-zoom-level" aria-live="polite">100%</span>
          <button class="btn btn-outline-light btn-sm" type="button" id="portrait-zoom-out" aria-label="Zoom out">−</button>
          <label class="visually-hidden" for="portrait-zoom-slider">Zoom</label>
          <input class="portrait-zoom-slider" id="portrait-zoom-slider" type="range" min="1" max="4" step="0.05" value="1">
          <button class="btn btn-outline-light btn-sm" type="button" id="portrait-zoom-in" aria-label="Zoom in">+</button>
          <button class="btn btn-outline-light btn-sm" type="button" id="portrait-zoom-reset">Reset</button>
          <button class="btn btn-light btn-sm" type="button" id="portrait-close">Close</button>
        </div>
        <div class="portrait-lightbox-viewport" id="portrait-lightbox-viewport">
          <img
            class="portrait-lightbox-image"
            id="portrait-lightbox-image"
            src="<?= e($viewerImage) ?>"
            alt="<?= e($viewerAlt) ?>"
            draggable="false"
          >
        </div>
      </div>
    </dialog>
    <script>
      (() => {
        const trigger = document.querySelector('.portrait-trigger');
        const dialog = document.getElementById('portrait-lightbox');
        const viewport = document.getElementById('portrait-lightbox-viewport');
        const image = document.getElementById('portrait-lightbox-image');
        const portraitImage = document.getElementById('character-portrait-image');
        const characterHeight = document.getElementById('character-height');
        const variantButtons = Array.from(document.querySelectorAll('.portrait-variant-button'));
        const zoomLevel = document.getElementById('portrait-zoom-level');
        const zoomOut = document.getElementById('portrait-zoom-out');
        const zoomIn = document.getElementById('portrait-zoom-in');
        const zoomSlider = document.getElementById('portrait-zoom-slider');
        const closeButton = document.getElementById('portrait-close');
        let zoom = 1;
        let fitWidth = 0;
        let fitHeight = 0;
        let lastTrigger = null;

        function measureFit() {
          const naturalWidth = image.naturalWidth || viewport.clientWidth;
          const naturalHeight = image.naturalHeight || viewport.clientHeight;
          const fitScale = Math.min(
            viewport.clientWidth / naturalWidth,
            viewport.clientHeight / naturalHeight
          );
          fitWidth = naturalWidth * fitScale;
          fitHeight = naturalHeight * fitScale;
        }

        function renderZoom() {
          if (!fitWidth || !fitHeight) measureFit();
          image.style.width = `${fitWidth * zoom}px`;
          image.style.height = `${fitHeight * zoom}px`;
          zoomLevel.textContent = `${Math.round(zoom * 100)}%`;
          zoomSlider.value = zoom.toString();
          zoomSlider.setAttribute('aria-valuetext', `${Math.round(zoom * 100)}%`);
          zoomOut.disabled = zoom <= 1;
          zoomIn.disabled = zoom >= 4;
        }

        function setZoom(value) {
          const viewportRect = viewport.getBoundingClientRect();
          const imageRect = image.getBoundingClientRect();
          const centerRatioX = imageRect.width
            ? (viewportRect.left + viewport.clientWidth / 2 - imageRect.left) / imageRect.width
            : .5;
          const centerRatioY = imageRect.height
            ? (viewportRect.top + viewport.clientHeight / 2 - imageRect.top) / imageRect.height
            : .5;
          zoom = Math.max(1, Math.min(4, value));
          if (zoom === 1) {
            viewport.scrollLeft = 0;
            viewport.scrollTop = 0;
            fitWidth = 0;
            fitHeight = 0;
            measureFit();
          }
          renderZoom();
          if (zoom === 1) {
            viewport.scrollLeft = 0;
            viewport.scrollTop = 0;
          } else {
            viewport.scrollLeft = centerRatioX * image.clientWidth - viewport.clientWidth / 2;
            viewport.scrollTop = centerRatioY * image.clientHeight - viewport.clientHeight / 2;
          }
        }

        function openViewer(source, alt, opener) {
          lastTrigger = opener;
          image.src = source;
          image.alt = alt;
          dialog.showModal();
          setZoom(1);
          closeButton.focus();
        }

        variantButtons.forEach(button => {
          button.addEventListener('click', () => {
            const imageSource = button.dataset.image;
            const imageAlt = button.dataset.alt;
            characterHeight.textContent = button.dataset.height;
            portraitImage.src = imageSource;
            portraitImage.alt = imageAlt;
            image.src = imageSource;
            image.alt = imageAlt;
            variantButtons.forEach(variantButton => {
              const isSelected = variantButton === button;
              variantButton.classList.toggle('active', isSelected);
              variantButton.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            });
          });
        });

        if (trigger) {
          trigger.addEventListener('click', () => openViewer(portraitImage.src, portraitImage.alt, trigger));
        }
        document.addEventListener('click', event => {
          if (!(event.target instanceof Element)) return;
          const button = event.target.closest('.emoticon-trigger');
          if (!button) return;
          openViewer(button.dataset.image, button.dataset.alt, button);
        });
        closeButton.addEventListener('click', () => dialog.close());
        image.addEventListener('load', () => {
          if (dialog.open) setZoom(1);
        });
        zoomOut.addEventListener('click', () => setZoom(zoom - .25));
        zoomIn.addEventListener('click', () => setZoom(zoom + .25));
        zoomSlider.addEventListener('input', () => setZoom(Number(zoomSlider.value)));
        document.getElementById('portrait-zoom-reset').addEventListener('click', () => setZoom(1));
        dialog.addEventListener('click', event => {
          if (event.target === dialog) dialog.close();
        });
        dialog.addEventListener('close', () => {
          setZoom(1);
          if (lastTrigger) lastTrigger.focus();
        });
        dialog.addEventListener('keydown', event => {
          if (event.key === '+' || event.key === '=') {
            event.preventDefault();
            setZoom(zoom + .1);
          } else if (event.key === '-') {
            event.preventDefault();
            setZoom(zoom - .1);
          } else if (event.key === '0') {
            setZoom(1);
          }
        });
        viewport.addEventListener('wheel', event => {
          if (!event.ctrlKey && !event.metaKey) return;
          event.preventDefault();
          setZoom(zoom + (event.deltaY < 0 ? .1 : -.1));
        }, { passive: false });
      })();
    </script>
  <?php endif; ?>
  <?php if ($emoticons !== null): ?>
    <section class="character-emoticons-section" aria-labelledby="character-emoticons-heading">
      <h2 class="h4" id="character-emoticons-heading">Emoticons</h2>
      <?php if ($emoticons): ?>
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-6 g-3">
          <?php foreach ($emoticons as $index => $emoticon): ?>
            <div class="col">
              <figure class="emoticon-card mb-0">
                <button
                  class="emoticon-trigger"
                  type="button"
                  data-image="<?= e($emoticon) ?>"
                  data-alt="<?= e($c['name'] . ' emoticon ' . ($index + 1)) ?>"
                  aria-label="View <?= e($c['name'] . ' emoticon ' . ($index + 1)) ?> up close"
                  aria-haspopup="dialog"
                  aria-controls="portrait-lightbox"
                >
                  <img src="<?= e($emoticon) ?>" alt="" loading="lazy">
                </button>
              </figure>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="mb-0">No emoticons available yet.</p>
      <?php endif; ?>
    </section>
  <?php endif; ?>
  <?php if ($mindscapes): ?>
    <section class="mindscapes-section" id="mindscapes" aria-labelledby="mindscapes-heading">
      <h2 class="h4" id="mindscapes-heading">Mindscapes</h2>
      <div class="row row-cols-1 g-4">
        <?php foreach ($mindscapes as $mindscape): ?>
          <div class="col">
            <figure class="mindscape-card mb-0">
              <img
                src="<?= e($mindscape['image']) ?>"
                alt="<?= e($c['name'] . ' - ' . $mindscape['label'] . ' mindscape artwork') ?>"
                loading="lazy"
              >
              <figcaption><?= e($mindscape['label']) ?></figcaption>
            </figure>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
