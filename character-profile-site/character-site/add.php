<?php
require __DIR__ . '/includes/init.php';
$title = 'Add character';
$errors = [];
$old = array_fill_keys(['name', 'title', 'element', 'class', 'traits', 'bio'], '');
$defaultPalette = accent_palette(['color' => '#0b6e69']);
$defaultColors = [$defaultPalette['primary'], $defaultPalette['secondary'], $defaultPalette['tertiary']];
$colors = $defaultColors;
$specialRoles = [];
$admin = $_SESSION['admin'] ?? false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $errors[] = 'Your session expired. Reload the page and try again.';
    } elseif (!$admin) {
        if (hash_equals(ADMIN_PASSWORD, (string) ($_POST['password'] ?? ''))) {
            session_regenerate_id(true);
            $_SESSION['admin'] = $admin = true;
        } else {
            $errors[] = 'Wrong password.';
        }
    } else {
        $specialRoles = normalize_special_roles($_POST['special_roles'] ?? []);
        if ($specialRoles === null) {
            $specialRoles = [];
            $errors[] = 'Choose valid special roles from the list.';
        }
        $postedColors = $_POST['color'] ?? null;
        $invalidColors = !is_array($postedColors) || count($postedColors) !== 3;
        if (is_array($postedColors)) {
            for ($i = 0; $i < 3; $i++) {
                $color = isset($postedColors[$i]) && is_string($postedColors[$i]) ? trim($postedColors[$i]) : '';
                if (is_valid_color($color)) {
                    $colors[$i] = $color;
                } else {
                    $colors[$i] = $defaultColors[$i];
                    $invalidColors = true;
                }
            }
        }
        foreach ($old as $k => $_) {
            $old[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        $class = normalize_character_class($old['class']);
        $element = normalize_character_element($old['element']);
        $old['class'] = $class ?? '';
        $old['element'] = $element ?? '';
        $slug = slugify($old['name']);
        $traits = array_values(array_filter(array_map(fn($t) => mb_substr(trim($t), 0, 30), explode(',', $old['traits']))));
        $traits = array_slice($traits, 0, 8);

        if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 50 || $slug === '') {
            $errors[] = 'Name must be 2–50 characters and include letters or numbers.';
        } elseif (load_character($slug)) {
            $errors[] = 'A character with that name already exists.';
        }
        if (mb_strlen($old['bio']) < 10 || mb_strlen($old['bio']) > 2000) {
            $errors[] = 'Bio must be 10–2000 characters.';
        }
        if (mb_strlen($old['title']) > 80) {
            $errors[] = 'Title is too long.';
        }
        if ($element === null || $class === null) {
            $errors[] = 'Choose a valid element and class from the lists.';
        }
        if ($invalidColors) {
            $errors[] = 'Choose three valid accent colors.';
        }
        if (!$errors) {
            [$image, $e1] = store_upload($_FILES['image'] ?? [], $slug, IMAGE_TYPES, 'images', 'image', 3000000);
            [$icon, $eIcon] = store_upload($_FILES['icon'] ?? [], $slug, IMAGE_TYPES, 'icons', 'character icon', 3000000);
            $errors = array_values(array_filter([$e1, $eIcon]));
        }
        if (!$errors) {
            save_character([
                'slug' => $slug, 'name' => $old['name'], 'title' => $old['title'],
                'element' => $element, 'class' => $class,
                'special_roles' => $specialRoles,
                'voidhunter' => in_array('Void Hunter', $specialRoles, true),
                'color' => $colors, 'traits' => $traits,
                'bio' => $old['bio'], 'image' => $image, 'icon' => $icon, 'created' => time(),
            ]);
            $_SESSION['flash'] = 'Saved ' . $old['name'] . '.';
            header('Location: character.php?c=' . $slug);
            exit;
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<h1 class="mb-4">Add a character</h1>
<?php if ($errors): ?>
  <div class="alert alert-danger" role="alert"><ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<?php if (!$admin): ?>
  <form method="post" class="col-md-6 col-lg-4">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label for="password" class="form-label">Admin password</label>
    <input type="password" id="password" name="password" class="form-control mb-3" required>
    <button class="btn btn-primary">Unlock</button>
  </form>
<?php else: ?>
  <form method="post" enctype="multipart/form-data" class="row g-3 col-lg-9">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <div class="col-md-6"><label class="form-label" for="name">Name</label>
      <input class="form-control" id="name" name="name" maxlength="50" required value="<?= e($old['name']) ?>"></div>
    <div class="col-md-6"><label class="form-label" for="title">Title or role</label>
      <input class="form-control" id="title" name="title" maxlength="80" value="<?= e($old['title']) ?>"></div>
    <div class="col-md-6"><label class="form-label" for="element">Element</label>
      <select class="form-select" id="element" name="element" required>
        <option value="" disabled <?= $old['element'] === '' ? 'selected' : '' ?>>Choose an element</option>
        <?php foreach (CHARACTER_ELEMENT_CHOICES as $elementOption): ?>
          <option value="<?= e($elementOption) ?>" <?= $old['element'] === $elementOption ? 'selected' : '' ?>><?= e($elementOption) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div class="col-md-6"><label class="form-label" for="class">Class</label>
      <select class="form-select" id="class" name="class" required>
        <option value="" disabled <?= $old['class'] === '' ? 'selected' : '' ?>>Choose a class</option>
        <?php foreach (CHARACTER_CLASSES as $classOption): ?>
          <option value="<?= e($classOption) ?>" <?= $old['class'] === $classOption ? 'selected' : '' ?>><?= e($classOption) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div class="col-md-6">
      <label class="form-label" for="special-roles">Special roles</label>
      <select class="form-select" id="special-roles" name="special_roles[]" multiple size="3">
        <?php foreach (CHARACTER_SPECIAL_ROLES as $specialRole): ?>
          <option value="<?= e($specialRole) ?>" <?= in_array($specialRole, $specialRoles, true) ? 'selected' : '' ?>><?= e($specialRole) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="form-text">Select all that apply.</div>
    </div>
    <div class="col-md-4"><label class="form-label" for="color-primary">Primary accent</label>
      <input type="color" class="form-control form-control-color w-100" id="color-primary" name="color[]" required value="<?= e($colors[0]) ?>"></div>
    <div class="col-md-4"><label class="form-label" for="color-secondary">Secondary accent</label>
      <input type="color" class="form-control form-control-color w-100" id="color-secondary" name="color[]" required value="<?= e($colors[1]) ?>"></div>
    <div class="col-md-4"><label class="form-label" for="color-tertiary">Tertiary accent</label>
      <input type="color" class="form-control form-control-color w-100" id="color-tertiary" name="color[]" required value="<?= e($colors[2]) ?>"></div>
    <div class="col-12"><label class="form-label" for="traits">Traits (separate with commas)</label>
      <input class="form-control" id="traits" name="traits" value="<?= e($old['traits']) ?>"></div>
    <div class="col-12"><label class="form-label" for="bio">Bio</label>
      <textarea class="form-control" id="bio" name="bio" rows="5" maxlength="2000" required><?= e($old['bio']) ?></textarea></div>
    <div class="col-md-6"><label class="form-label" for="image">Portrait (JPG, PNG, or WebP, up to 3 MB)</label>
      <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/webp"></div>
    <div class="col-md-6"><label class="form-label" for="icon">Card icon (optional; JPG, PNG, or WebP, up to 3 MB)</label>
      <input type="file" class="form-control" id="icon" name="icon" accept="image/jpeg,image/png,image/webp"></div>
    <div class="col-12"><button class="btn btn-primary">Save character</button></div>
  </form>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
