<?php
declare(strict_types=1);
session_start();

const ADMIN_PASSWORD = 'Password'; // change this before going live
const CHAR_DIR = __DIR__ . '/../data/characters/';
const IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
const CHARACTER_CLASSES = ['Attack', 'Anomaly', 'Support', 'Defence', 'Rupture', 'Stunner'];
const CHARACTER_ELEMENTS = ['Fire', 'Ice', 'Physical', 'Ether', 'Electric', 'Lumiflux'];
const CHARACTER_ELEMENT_ALIASES = [
    'Frost' => 'Ice',
    'Honed Edge' => 'Physical',
    'Auric Ink' => 'Ether',
    'Genesis Flare' => 'Fire',
];
const CHARACTER_ELEMENT_CHOICES = [
    'Fire', 'Ice', 'Physical', 'Ether', 'Electric', 'Lumiflux',
    'Frost', 'Honed Edge', 'Auric Ink', 'Genesis Flare',
];
const CHARACTER_CLASS_ICONS = [
    'Attack' => 'assets/BadgesAndElements/Icon_Attack.webp',
    'Anomaly' => 'assets/BadgesAndElements/Icon_Anomaly.webp',
    'Support' => 'assets/BadgesAndElements/Icon_Support.webp',
    'Defence' => 'assets/BadgesAndElements/Icon_Defense.webp',
    'Defense' => 'assets/BadgesAndElements/Icon_Defense.webp',
    'Rupture' => 'assets/BadgesAndElements/Icon_Rupture.webp',
    'Stunner' => 'assets/BadgesAndElements/Icon_Stun.webp',
    'Stun' => 'assets/BadgesAndElements/Icon_Stun.webp',
    'Armorer' => 'assets/BadgesAndElements/Icon_Armorer.webp',
];
const CHARACTER_ELEMENT_ICONS = [
    'Fire' => 'assets/BadgesAndElements/Icon_Fire.webp',
    'Ice' => 'assets/BadgesAndElements/Icon_Ice.webp',
    'Physical' => 'assets/BadgesAndElements/Icon_Physical.webp',
    'Ether' => 'assets/BadgesAndElements/Icon_Ether.webp',
    'Electric' => 'assets/BadgesAndElements/Icon_Electric.webp',
    'Frost' => 'assets/BadgesAndElements/Icon_Frost.webp',
    'Honed Edge' => 'assets/BadgesAndElements/Icon_Honed_Edge.webp',
    'Auric Ink' => 'assets/BadgesAndElements/Icon_Auric_Ink.webp',
    'Genesis Flare' => 'assets/BadgesAndElements/Icon_Genesis_Flare.webp',
    'Lumiflux' => 'assets/BadgesAndElements/Icon_Lumiflux.webp',
    'Wind' => 'assets/BadgesAndElements/Icon_Wind.webp',
];
const CHARACTER_SPECIAL_ROLES = ['Void Hunter', 'Grandmaster', 'Enchainer'];
const CHARACTER_SPECIAL_ROLE_ICONS = [
    'Void Hunter' => 'assets/BadgesAndElements/VoidHunterSymbol.png',
    'Grandmaster' => 'assets/Factions/Icon_Grandmaster.webp',
    'Enchainer' => 'assets/Factions/Icon_Enchainer.webp',
];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function character_class_icon_path(string $class): ?string
{
    foreach (CHARACTER_CLASS_ICONS as $label => $path) {
        if (strcasecmp(trim($class), $label) === 0) {
            return is_file(__DIR__ . '/../' . $path) ? $path : null;
        }
    }
    return null;
}
function character_element_icon_path(string $element): ?string
{
    foreach (CHARACTER_ELEMENT_ICONS as $label => $path) {
        if (strcasecmp(trim($element), $label) === 0) {
            return is_file(__DIR__ . '/../' . $path) ? $path : null;
        }
    }
    return null;
}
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
function faction_icon_path(string $faction): ?string
{
    $aliases = ['Cunning Hares' => 'Gentle House'];
    $target = strtolower((string) preg_replace('/[^a-z0-9]/i', '', $aliases[$faction] ?? $faction));
    $prefix = 'Faction_';
    $suffix = '_Icon.webp';
    foreach (glob(__DIR__ . '/../assets/Factions/Faction_*_Icon.webp') ?: [] as $file) {
        $filename = basename($file);
        $assetFaction = substr($filename, strlen($prefix), -strlen($suffix));
        $assetKey = strtolower((string) preg_replace('/[^a-z0-9]/i', '', $assetFaction));
        if ($assetKey === $target) {
            return 'assets/Factions/' . $filename;
        }
    }
    return null;
}
function character_mindscape_images(array $character): array
{
    $iconFilename = basename((string) ($character['icon'] ?? ''));
    $separator = ' · ';
    $separatorPosition = strpos($iconFilename, $separator);
    if ($separatorPosition === false) {
        return [];
    }

    $characterAssetName = substr($iconFilename, 0, $separatorPosition);
    $variants = [
        'Locked' => 'Mindscape (locked)',
        'Mindscape 1 to 3' => 'Mindscape (Mindscape 1 to 3)',
        'Full Mindscapes' => 'Mindscape',
    ];
    if ($characterAssetName === 'Pyrois') {
        $variants += [
            'Male version - Locked' => 'Mindscape (Male) (locked)',
            'Male version - Mindscape 1 to 3' => 'Mindscape (Male) (Mindscape 1 to 3)',
            'Male version - Full Mindscapes' => 'Mindscape (Male)',
        ];
    }
    $files = glob(__DIR__ . '/../assets/Mindscapes/*.png') ?: [];
    $mindscapes = [];

    foreach ($variants as $label => $variant) {
        $prefix = $characterAssetName . $separator . $variant . $separator . 'Zenless Zone Zero';
        $matches = array_values(array_filter(
            $files,
            fn($file) => strpos(basename($file), $prefix) === 0
        ));
        sort($matches, SORT_NATURAL);
        if ($matches) {
            $mindscapes[] = [
                'label' => $label,
                'image' => 'assets/Mindscapes/' . basename($matches[0]),
            ];
        }
    }
    return $mindscapes;
}
function character_emoticons(array $character): ?array
{
    $slug = is_string($character['slug'] ?? null) ? $character['slug'] : '';
    if (in_array($slug, ['wise', 'belle', 'kafka'], true)) {
        return null;
    }

    $aliases = [
        'alice-thymefield' => ['Alice'],
        'alexandrina-sebastiane' => ['Rina'],
        'anby-demara' => ['Anby'],
        'anton-ivanov' => ['Anton'],
        'asaba-harumasa' => ['Harumasa'],
        'ben-bigger' => ['Ben'],
        'billy-kid' => ['Billy'],
        'burnice-white' => ['Burnice'],
        'caesar-king' => ['Caesar'],
        'claret-flint' => ['Claret'],
        'corin-wickes' => ['Corin'],
        'ellen-joe' => ['Ellen'],
        'evelyn-chevalier' => ['Evelyn'],
        'grace-howard' => ['Grace'],
        'jane-doe' => ['Jane'],
        'hugo-vlad' => ['Hugo'],
        'hoshimi-miyabi' => ['Miyabi'],
        'koleda-belobog' => ['Koleda'],
        'lucia-elowen' => ['Lucia'],
        'luciana-de-montefio' => ['Lucy'],
        'nekomiya-mana' => ['Nekomata'],
        'nicole-demara' => ['Nicole'],
        'norma-hollowell' => ['Norma'],
        'orphie-magnusson-and-magus' => ['Orphie & Magus'],
        'phoenix-reffaella' => ['Phoenix'],
        'piper-wheel' => ['Piper'],
        'pulchra-fellini' => ['Pulchra'],
        'remielle-dan' => ['Remielle'],
        'roxy-ifrita-pryce' => ['Roxy'],
        'seth-lowell' => ['Seth'],
        'severian-lowell' => ['Severian'],
        'sigrid-de-l-azur' => ['Sigrid'],
        'soldier-11' => ['Soldier'],
        'starlight-billy-kid' => ['Starlight - Billy'],
        'sunbringer' => ['Eldreda', 'Dracaene', 'Lindverne'],
        'tsukishiro-yanagi' => ['Yanagi'],
        'ukinami-yuzuha' => ['Yuzuha'],
        'velina-airgid' => ['Velina'],
        'vivian-banshee' => ['Vivian'],
        'von-lycaon' => ['Lycaon'],
        'yidhari-murphy' => ['Yidhari'],
    ];
    $names = array_merge(
        [is_string($character['name'] ?? null) ? $character['name'] : '', $slug],
        $aliases[$slug] ?? []
    );
    $keys = array_values(array_unique(array_filter(array_map(
        static fn(string $name): string => strtolower((string) preg_replace('/[^a-z0-9]/i', '', $name)),
        $names
    ))));

    $root = __DIR__ . '/../assets/Character Emoticons';
    if (!is_dir($root)) {
        return [];
    }

    $emoticons = [];
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($files as $file) {
        if (!$file->isFile() || strtolower($file->getExtension()) !== 'png') {
            continue;
        }

        $relativePath = substr($file->getPathname(), strlen($root) + 1);
        $webPath = str_replace(DIRECTORY_SEPARATOR, '/', $relativePath);
        $directory = dirname($webPath);
        $isStickerSet = strpos($webPath, 'Paket Stiker 5') !== false;
        $isStickerFolder = strpos($webPath, '/Stickers/') !== false;
        if ($directory !== '.' && !preg_match('/Character Avatars$/i', $directory) && !$isStickerSet && !$isStickerFolder) {
            continue;
        }
        if ($isStickerSet && preg_match('/\(\d+\)\.png$/i', $file->getFilename())) {
            continue;
        }

        $assetKey = strtolower((string) preg_replace(
            '/\d+$/',
            '',
            (string) preg_replace('/[^a-z0-9]/i', '', pathinfo($file->getFilename(), PATHINFO_FILENAME))
        ));
        if (in_array($assetKey, $keys, true)) {
            $emoticons[] = 'assets/Character Emoticons/' . $webPath;
        }
    }

    sort($emoticons, SORT_NATURAL | SORT_FLAG_CASE);
    return $emoticons;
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
    foreach (CHARACTER_ELEMENT_CHOICES as $allowed) {
        if (strcasecmp($element, $allowed) === 0) {
            return $allowed;
        }
    }
    return null;
}
function element_filter_category(string $element): ?string
{
    $element = trim($element);
    if (strcasecmp($element, 'Frostburn') === 0) {
        return 'Ice';
    }
    foreach (CHARACTER_ELEMENT_ALIASES as $specialElement => $baseElement) {
        if (strcasecmp($element, $specialElement) === 0) {
            return $baseElement;
        }
    }
    return normalize_character_element($element);
}
function normalize_special_roles($roles): ?array
{
    if (!is_array($roles)) {
        return null;
    }

    $normalized = [];
    foreach ($roles as $role) {
        if (!is_string($role)) {
            return null;
        }
        foreach (CHARACTER_SPECIAL_ROLES as $allowed) {
            if (strcasecmp(trim($role), $allowed) === 0) {
                if (!in_array($allowed, $normalized, true)) {
                    $normalized[] = $allowed;
                }
                continue 2;
            }
        }
        return null;
    }
    return $normalized;
}
function normalize_character_roles(array $character): array
{
    $specialRoles = normalize_special_roles($character['special_roles'] ?? []) ?? [];
    if (($character['voidhunter'] ?? false) === true && !in_array('Void Hunter', $specialRoles, true)) {
        $specialRoles[] = 'Void Hunter';
    }
    $character['special_roles'] = $specialRoles;
    $character['voidhunter'] = in_array('Void Hunter', $specialRoles, true);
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
