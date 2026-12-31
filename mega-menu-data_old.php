<?php
/* ============================================================
   mega-menu-data.php — данные для мега-меню «Продукция»
   ------------------------------------------------------------
   Сканирует папки img/ каждой категории и собирает галереи.
   Результат передаётся в JS через window.MEGA_MENU_DATA.
   ============================================================ */

if (!function_exists('mm_scan_gallery')) {
    /**
     * Сканирует папку и возвращает список относительных путей к картинкам.
     * Пути — от корня проекта, без ведущего слэша (например,
     * "vandjord/nasosy-crv-crv-n/img/CRV_series.png").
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

/* ============================================================
   Структура мега-меню
   ------------------------------------------------------------
   Каждый бренд:
     label       — название
     ready       — true/false (есть ли реальные страницы)
     categories  — список категорий:
         key     — идентификатор
         label   — название пункта
         href    — ссылка (null → пункт «скоро»)
         images  — массив путей к картинкам
   ============================================================ */

$megaMenuBrands = [

    'vandjord' => [
        'label' => 'Vandjord',
        'ready' => true,
        'categories' => [
            [
                'key'    => 'crv',
                'label'  => 'Вертикальные многоступенчатые CRV, CRV-N',
                'href'   => 'vandjord/nasosy-crv-crv-n/index.php',
                'images' => mm_scan_gallery('vandjord/nasosy-crv-crv-n/img'),
            ],
            [
                'key'    => 'centro',
                'label'  => 'Центробежные насосы',
                'href'   => 'vandjord-catalog.php',
                'images' => mm_scan_gallery('vandjord/centrobezhnye-nasosy/img'),
            ],
            [
                'key'    => 'drenazh',
                'label'  => 'Дренажные и канализационные насосы',
                'href'   => 'vandjord-catalog.php',
                'images' => mm_scan_gallery('vandjord/drenazh-kanalizatsiya/img'),
            ],
            [
                'key'    => 'ustanovki',
                'label'  => 'Установки повышения давления',
                'href'   => 'vandjord-catalog.php',
                'images' => mm_scan_gallery('vandjord/ustanovki-povysheniya-davleniya/img'),
            ],
            [
                'key'    => 'dozirovanie',
                'label'  => 'Дозировочные насосы',
                'href'   => 'vandjord-catalog.php',
                'images' => mm_scan_gallery('vandjord/dozirovochnye-nasosy/img'),
            ],
            [
                'key'    => 'avtomatika',
                'label'  => 'Автоматика и принадлежности',
                'href'   => 'vandjord-catalog.php',
                'images' => mm_scan_gallery('vandjord/avtomatica-i-prinadlezhnosti/img'),
            ],
        ],
    ],

    'grossen' => [
        'label' => 'GROSSEN',
        'ready' => false,
        'categories' => [
            ['key' => 'emkosti',   'label' => 'Емкости стальные РГСМ',              'href' => null, 'images' => []],
            ['key' => 'stanc-дав', 'label' => 'Станции повышения давления GROSSEN',  'href' => null, 'images' => []],
            ['key' => 'vodootliv', 'label' => 'Водоотливные установки GROSSEN',      'href' => null, 'images' => []],
            ['key' => 'shkafy',    'label' => 'Шкафы управления GROSSEN',            'href' => null, 'images' => []],
        ],
    ],

    'grundfos' => [
        'label' => 'Grundfos',
        'ready' => false,
        'categories' => [
            ['key' => 'grundfos-soon', 'label' => 'Раздел в разработке', 'href' => null, 'images' => []],
        ],
    ],

    'ridan' => [
        'label' => 'РИДАН',
        'ready' => false,
        'categories' => [
            ['key' => 'ridan-soon', 'label' => 'Раздел в разработке', 'href' => null, 'images' => []],
        ],
    ],

    'vag' => [
        'label' => 'VAG Armaturen',
        'ready' => false,
        'categories' => [
            ['key' => 'vag-soon', 'label' => 'Раздел в разработке', 'href' => null, 'images' => []],
        ],
    ],

    'adl' => [
        'label' => 'АДЛ',
        'ready' => false,
        'categories' => [
            ['key' => 'adl-soon', 'label' => 'Раздел в разработке', 'href' => null, 'images' => []],
        ],
    ],

    'tecofi' => [
        'label' => 'TECOFI',
        'ready' => false,
        'categories' => [
            ['key' => 'tecofi-soon', 'label' => 'Раздел в разработке', 'href' => null, 'images' => []],
        ],
    ],

];