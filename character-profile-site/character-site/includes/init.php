<?php
declare(strict_types=1);
session_start();

const ADMIN_PASSWORD = 'Password'; // change this before going live
const CHAR_DIR = __DIR__ . '/../data/characters/';
const IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
const MUSIC_TYPES = ['audio/mpeg' => 'mp3', 'audio/ogg' => 'ogg', 'audio/wav' => 'wav', 'audio/x-wav' => 'wav'];
const CHARACTER_CLASSES = ['Attack', 'Anomaly', 'Support', 'Defence', 'Rupture', 'Stunner'];
const CHARACTER_ELEMENTS = ['Fire', 'Ice', 'Physical', 'Ether', 'Electric'];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_check(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}
function slugify(string $s): string
{
    return trim(strtolower((string) preg_replace('/[^A-Za-z0-9]+/', '-', $s)), '-');
}
function accent(array $c): string
{
    $colors = $c['color'] ?? null;
    $primary = is_array($colors) ? ($colors[0] ?? null) : $colors;
    return is_valid_color($primary) ? $primary : '#0b6e69';
}
function is_valid_color($color): bool
{
    return is_string($color) && preg_match('/^#[0-9a-f]{6}$/i', $color) === 1;
}
function accent_palette(array $c): array
{
    $primary = accent($c);
    $red = hexdec(substr($primary, 1, 2));
    $green = hexdec(substr($primary, 3, 2));
    $blue = hexdec(substr($primary, 5, 2));
    $shade = fn(float $amount): string => sprintf('#%02X%02X%02X', (int) round($red * $amount), (int) round($green * $amount), (int) round($blue * $amount));
    $storedColors = is_array($c['color'] ?? null) ? $c['color'] : [];
    return [
        'primary' => $primary,
        'secondary' => is_valid_color($storedColors[1] ?? null) ? $storedColors[1] : sprintf('#%02X%02X%02X', (int) round($red + (255 - $red) * 0.3), (int) round($green + (255 - $green) * 0.3), (int) round($blue + (255 - $blue) * 0.3)),
        'tertiary' => is_valid_color($storedColors[2] ?? null) ? $storedColors[2] : sprintf('#%02X%02X%02X', (int) round($red * 0.75), (int) round($green * 0.75), (int) round($blue * 0.75)),
        'header' => $shade(0.52),
        'main' => $shade(0.32),
        'footer' => $shade(0.24),
        'body' => $shade(0.16),
    ];
}
function faction_initials(string $faction): string
{
    $words = preg_split('/[\s._-]+/u', trim($faction), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $initials = '';
    foreach ($words as $word) {
        if (in_array(mb_strtolower($word), ['of', 'the', 'and', 'for'], true)) {
            continue;
        }
        $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        if (mb_strlen($initials) >= 3) {
            break;
        }
    }
    return $initials !== '' ? $initials : '?';
}
function normalize_character_class(string $class): ?string
{
    $class = trim($class);
    $aliases = ['stun' => 'Stunner', 'defense' => 'Defence'];
    if (isset($aliases[strtolower($class)])) {
        return $aliases[strtolower($class)];
    }
    foreach (CHARACTER_CLASSES as $allowed) {
        if (strcasecmp($class, $allowed) === 0) {
            return $allowed;
        }
    }
    return null;
}
function normalize_character_element(string $element): ?string
{
    $element = trim($element);
    foreach (CHARACTER_ELEMENTS as $allowed) {
        if (strcasecmp($element, $allowed) === 0) {
            return $allowed;
        }
    }
    return null;
}
function element_filter_category(string $element): ?string
{
    if (in_array(strtolower(trim($element)), ['frost', 'frostburn'], true)) {
        return 'Ice';
    }
    return normalize_character_element($element);
}
function normalize_character_roles(array $character): array
{
    $character['voidhunter'] = ($character['voidhunter'] ?? false) === true;
    if (isset($character['class']) && is_string($character['class'])) {
        $class = normalize_character_class($character['class']);
        if ($class !== null) {
            $character['class'] = $class;
        }
    }
    if (isset($character['element']) && is_string($character['element'])) {
        $element = in_array(strtolower(trim($character['element'])), ['frost', 'frostburn'], true)
            ? 'Frost'
            : normalize_character_element($character['element']);
        if ($element !== null) {
            $character['element'] = $element;
        }
    }
    return $character;
}
function load_character(string $slug): ?array
{
    $file = CHAR_DIR . "$slug.json";
    if (!preg_match('/^[a-z0-9-]+$/', $slug) || !is_file($file)) {
        return null;
    }
    $data = json_decode((string) file_get_contents($file), true);
    return is_array($data) ? normalize_character_roles($data) : null;
}
function load_characters(): array
{
    $list = [];
    foreach (glob(CHAR_DIR . '*.json') ?: [] as $file) {
        $data = json_decode((string) file_get_contents($file), true);
        if (is_array($data)) {
            $list[] = normalize_character_roles($data);
        }
    }
    usort($list, fn($a, $b) => strcasecmp($a['name'], $b['name']));
    return $list;
}
function save_character(array $c): void
{
    $json = json_encode($c, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    file_put_contents(CHAR_DIR . $c['slug'] . '.json', $json, LOCK_EX);
}
/** Returns [relative path|null, error|null]. Filenames come from the slug, never from the visitor. */
function store_upload(array $file, string $slug, array $types, string $dir, string $label, int $max): array
{
    $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($err !== UPLOAD_ERR_OK || $file['size'] > $max) {
        return [null, "The $label file failed to upload or is over " . intdiv($max, 1000000) . ' MB.'];
    }
    $ext = $types[(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])] ?? null;
    if (!$ext) {
        return [null, "The $label file type is not supported."];
    }
    $dest = "uploads/$dir/$slug.$ext";
    return move_uploaded_file($file['tmp_name'], __DIR__ . "/../$dest") ? [$dest, null] : [null, "Could not save the $label file."];
}
function store_multiple_uploads(array $files, string $slug, array $types, string $dir, string $label, int $max): array
{
    if ($files === []) {
        return [[], []];
    }
    if (!isset($files['error']) || !is_array($files['error'])) {
        return [[], ["The $label upload data is invalid."]];
    }

    $paths = [];
    $errors = [];
    $sequence = 0;
    foreach ($files['error'] as $index => $uploadError) {
        $sequence++;
        if (!is_int($uploadError)) {
            $errors[] = "The $label upload data is invalid.";
            continue;
        }
        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        foreach (['name', 'type', 'tmp_name', 'size'] as $field) {
            if (!isset($files[$field]) || !is_array($files[$field]) || !array_key_exists($index, $files[$field])) {
                $errors[] = "The $label upload data is invalid.";
                continue 2;
            }
        }
        if (!is_string($files['name'][$index]) || !is_string($files['type'][$index]) ||
            !is_string($files['tmp_name'][$index]) || !is_int($files['size'][$index])) {
            $errors[] = "The $label upload data is invalid.";
            continue;
        }

        $file = [
            'name' => $files['name'][$index],
            'type' => $files['type'][$index],
            'tmp_name' => $files['tmp_name'][$index],
            'size' => $files['size'][$index],
            'error' => $uploadError,
        ];
        [$path, $error] = store_upload($file, $slug . '-voice-' . $sequence, $types, $dir, $label, $max);
        if ($path !== null) {
            $paths[] = $path;
        }
        if ($error !== null) {
            $errors[] = $error;
        }
    }

    if ($errors) {
        foreach ($paths as $path) {
            $fullPath = __DIR__ . '/../' . $path;
            if (is_file($fullPath) && !unlink($fullPath)) {
                $errors[] = "Could not remove a partial $label upload.";
            }
        }
        return [[], $errors];
    }
    return [$paths, []];
}
