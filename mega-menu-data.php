<?php
/* ============================================================
mega-menu-data.php — данные для мега-меню «Продукция»
------------------------------------------------------------
Источник: admin/config.json (управляется через админ-панель).
Fallback: встроенный хардкод, если config.json недоступен/битый.
Результат: $megaMenuBrands — массив для передачи в JS.
============================================================ */

if (!function_exists('mm_scan_gallery')) {
    /**
     * Сканирует папку и возвращает относительные пути к картинкам.
     */
    function mm_scan_gallery(string $relativeFolder): array
    {
        $root = __DIR__;
        $path = $root . '/' . ltrim($relativeFolder, '/');
        if (!is_dir($path)) return [];
        $files = glob($path . '/*.{jpg,jpeg,png,webp,svg,avif,JPG,JPEG,PNG,WEBP,SVG,AVIF}', GLOB_BRACE) ?: [];
        $files = array_values(array_filter($files, 'is_file'));
        sort($files);
        return array_map(function ($abs) use ($root) {
            return ltrim(str_replace($root, '', $abs), '/');
        }, $files);
    }
}

/* ---------- Загрузка из admin/config.json ---------- */
$configPath = __DIR__ . '/admin/config.json';   // ← правильный путь
$useFallback = true;
$brandsFromConfig = [];

if (file_exists($configPath)) {
    $raw = file_get_contents($configPath);
    $decoded = json_decode($raw, true);
    if (is_array($decoded) && isset($decoded['brands']) && is_array($decoded['brands'])) {
        $brandsFromConfig = $decoded['brands'];
        $useFallback = false;
    }
}

/* ---------- Сборка $megaMenuBrands из config.json ---------- */
$megaMenuBrands = [];

if (!$useFallback) {
    foreach ($brandsFromConfig as $brand) {
        $brandId = $brand['id'] ?? '';
        if ($brandId === '') continue;

        $categories = [];
        foreach ($brand['categories'] ?? [] as $cat) {
            $key = $cat['key'] ?? '';
            if ($key === '') continue;

            $href = $cat['href'] ?? null;

            // Папка для сканирования img/
            if ($href && preg_match('#^(.+)/[^/]+\.php$#', $href, $m)) {
                $imgFolder = $m[1];
            } else {
                $imgFolder = $brandId . '/' . $key;
            }

            $categories[] = [
                'key'    => $key,
                'label'  => $cat['label'] ?? '',
                'href'   => $href,
                'images' => mm_scan_gallery($imgFolder . '/img'),
            ];
        }

        $megaMenuBrands[$brandId] = [
            'label'      => $brand['label'] ?? $brandId,
            'ready'      => !empty($brand['ready']),
            'categories' => $categories,
        ];
    }
}

/* ---------- Fallback: хардкод (если config.json недоступен) ---------- */
if ($useFallback) {
    $megaMenuBrands = [
        'vandjord' => [
            'label' => 'Vandjord',
            'ready' => true,
            'categories' => [
                ['key' => 'crv', 'label' => 'Вертикальные многоступенчатые CRV, CRV-N', 'href' => 'vandjord/nasosy-crv-crv-n/index.php', 'images' => mm_scan_gallery('vandjord/nasosy-crv-crv-n/img')],
                ['key' => 'centro', 'label' => 'Центробежные насосы', 'href' => 'vandjord/centrobezhnye-nasosy/index.php', 'images' => mm_scan_gallery('vandjord/centrobezhnye-nasosy/img')],
                ['key' => 'drenazh', 'label' => 'Дренажные и канализационные насосы', 'href' => 'vandjord/drenazh-kanalizatsiya/index.php', 'images' => mm_scan_gallery('vandjord/drenazh-kanalizatsiya/img')],
                ['key' => 'ustanovki', 'label' => 'Установки повышения давления', 'href' => 'vandjord/ustanovki-povysheniya-davleniya/index.php', 'images' => mm_scan_gallery('vandjord/ustanovki-povysheniya-davleniya/img')],
                ['key' => 'dozirovanie', 'label' => 'Дозировочные насосы', 'href' => 'vandjord/dozirovochnye-nasosy/index.php', 'images' => mm_scan_gallery('vandjord/dozirovochnye-nasosy/img')],
                ['key' => 'avtomatika', 'label' => 'Автоматика и принадлежности', 'href' => 'vandjord/avtomatica-i-prinadlezhnosti/index.php', 'images' => mm_scan_gallery('vandjord/avtomatica-i-prinadlezhnosti/img')],
            ],
        ],
        'grossen' => [
            'label' => 'GROSSEN',
            'ready' => false,
            'categories' => [
                ['key' => 'emkosti',   'label' => 'Емкости стальные РГСМ',             'href' => null, 'images' => []],
                ['key' => 'stanc-dav', 'label' => 'Станции повышения давления GROSSEN', 'href' => null, 'images' => []],
                ['key' => 'vodootliv', 'label' => 'Водоотливные установки GROSSEN',     'href' => null, 'images' => []],
                ['key' => 'shkafy',    'label' => 'Шкафы управления GROSSEN',           'href' => null, 'images' => []],
            ],
        ],
    ];
}