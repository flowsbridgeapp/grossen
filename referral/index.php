<?php
/* ============================================================
   referral/index.php — страница «Референц-лист Vandjord»
   Grossen Group × Vandjord
   Версия: v25 — явный список брендов в блоке «Нам доверяют»
   ============================================================ */


require_once __DIR__ . '/../helpers.php';

$base_path = '../';

$current_page = 'vandjord';

/* --- Ошибки только в dev --- */
if (in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true)) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}

/* --- Загрузка данных --- */
$dataFile = __DIR__ . '/data.json';
if (!file_exists($dataFile)) {
    die('Файл данных не найден');
}
$data = json_decode(file_get_contents($dataFile), true);
if (!$data || !isset($data['cases'])) {
    die('Ошибка загрузки данных');
}

$cases = $data['cases'];

/* ============================================================
   АВТОПОДСЧЁТ СТАТИСТИКИ И РЕГИОНОВ
   ============================================================ */

$regionsMap = $data['regions'] ?? [];
$regions = [];
foreach ($regionsMap as $regionName => $caseIds) {
    if (!is_array($caseIds) || count($caseIds) === 0) continue;
    $regions[] = [
        'name'  => $regionName,
        'count' => count($caseIds),
    ];
}
usort($regions, function ($a, $b) {
    return $b['count'] <=> $a['count'];
});

$categories = [];
foreach ($cases as $case) {
    $cat = $case['category'] ?? 'Другое';
    $categories[$cat] = ($categories[$cat] ?? 0) + 1;
}

$stats = [
    'total_projects'  => count($cases),
    'total_equipment' => (int)($data['stats']['total_equipment'] ?? 0),
    'regions'         => count($regions),
    'industries'      => count($categories),
];

/* ============================================================
   ХЕЛПЕРЫ — plural() подключены через header.php (helpers.php)
   ============================================================ */

$monthMap = [
    'Январь' => 1, 'Февраль' => 2, 'Март' => 3,
    'Апрель' => 4, 'Май' => 5, 'Июнь' => 6,
    'Июль' => 7, 'Август' => 8, 'Сентябрь' => 9,
    'Октябрь' => 10, 'Ноябрь' => 11, 'Декабрь' => 12,
];

if (!function_exists('getQuarterKey')) {
    function getQuarterKey($dateStr, $monthMap) {
        preg_match('/([А-Яа-я]+)\s+(\d{4})/u', $dateStr, $m);
        if (!$m) return null;
        $month = $monthMap[$m[1]] ?? 6;
        $year  = (int)$m[2];
        $q     = (int)ceil($month / 3);
        return $year . '-Q' . $q;
    }
}

$quarterLabels = [
    '2023-Q2' => 'II кв.', '2023-Q3' => 'III кв.', '2023-Q4' => 'IV кв.',
    '2024-Q1' => 'I кв.',  '2024-Q2' => 'II кв.', '2024-Q3' => 'III кв.', '2024-Q4' => 'IV кв.',
    '2025-Q1' => 'I кв.',  '2025-Q2' => 'II кв.', '2025-Q3' => 'III кв.', '2025-Q4' => 'IV кв.',
    '2026-Q1' => 'I кв.',  '2026-Q2' => 'II кв.', '2026-Q3' => 'III кв.',
];

/* ============ ЗАГОЛОВКИ И ОПИСАНИЕ — динамические ============ */

$totalProjects   = (int)($stats['total_projects'] ?? count($cases));
$totalEquipment  = (int)($stats['total_equipment'] ?? 0);
$totalRegions    = (int)($stats['regions'] ?? 0);
$totalIndustries = (int)($stats['industries'] ?? 0);

/* ============ ФАЙЛ ДЛЯ СКАЧИВАНИЯ ============ */

$referralDocRelative = 'documents/Референц лист Vandjord 2023-2026 (последний с выделением дренажа).docx';
$referralDocAbsPath  = __DIR__ . '/' . $referralDocRelative;
$referralDocExists   = file_exists($referralDocAbsPath);

$referralDocUrl = implode('/', array_map(
    'rawurlencode',
    explode('/', $referralDocRelative)
));

$referralDocName = basename($referralDocRelative);

/* ============================================================
   БЛОК «НАМ ДОВЕРЯЮТ» — ЯВНЫЙ СПИСОК 12 БРЕНДОВ
   ------------------------------------------------------------
   Порядок отображения задаётся здесь. Каждая запись:
     name  — полное название (для title/alt)
     label — короткая подпись под логотипом в карточке
     logo  — файл из assets/logos/
     light — true, если логотип белый на прозрачном фоне
             (применяется .ref-logo--light → invert(1) brightness(0.3))
   ============================================================ */

$featuredClients = [
    [
        'name'  => 'ОАО «РЖД»',
        'label' => 'ОАО «РЖД»',
        'logo'  => 'logo_rzd.svg',
        'light' => true,
    ],
    [
        'name'  => 'Московский метрополитен',
        'label' => 'Московский метрополитен',
        'logo'  => 'logo_mos_metro.svg',
        'light' => false,
    ],
    [
        'name'  => 'ГК «А101»',
        'label' => 'ГК «А101»',
        'logo'  => 'logo_a101.jpeg',
        'light' => false,
    ],
    [
        'name'  => 'ГУП «МОСВОДОСТОК»',
        'label' => 'ГУП «Мосводосток»',
        'logo'  => 'logo_mosvodostok.svg',
        'light' => false,
    ],
    [
        'name'  => 'ООО «Водоканал», г. Соликамск',
        'label' => 'Водоканал Соликамск',
        'logo'  => 'logo_vodokanal_solikamsk.webp',
        'light' => false,
    ],
    [
        'name'  => 'МУП г. Новосибирска «ГОРВОДОКАНАЛ»',
        'label' => 'Горводоканал Новосибирск',
        'logo'  => 'logo_gorvodokanal_novosib.svg',
        'light' => false,
    ],
    [
        'name'  => 'ООО «Новогор-Прикамье», г. Пермь',
        'label' => 'Новогор-Прикамье',
        'logo'  => 'logo_rks_novogor_prikamje.png',
        'light' => false,
    ],
    [
        'name'  => 'ПАО «Т Плюс» (Филиал «Пермский»)',
        'label' => 'ПАО «Т Плюс»',
        'logo'  => 'logo_tplus_group.png',
        'light' => false,
    ],
    [
        'name'  => 'АО «Электросигнал», г. Воронеж',
        'label' => 'АО «Электросигнал»',
        'logo'  => 'logo_electrosignal.png',
        'light' => false,
    ],
    [
        'name'  => 'НПК «Химстройэнерго», г. Усть-Кут',
        'label' => 'НПК «Химстройэнерго»',
        'logo'  => 'logo_himstroyenergo.png',
        'light' => false,
    ],
    [
        'name'  => 'АО «Ново-Широкинский рудник»',
        'label' => 'АО «Ново-Широкинский рудник»',
        'logo'  => 'logo_ao_novoshirokinskij_rudnik.png',
        'light' => false,
    ],
    [
        'name'  => 'ООО «Фриктэк-М», г. Санкт-Петербург',
        'label' => 'ООО «Фриктэк-М»',
        'logo'  => 'logo_fritech_m.svg',
        'light' => false,
    ],
];

$page_title = 'Референц-лист 2023–2026 — Grossen Group × Vandjord';

$page_description = 'Референц-лист поставок насосного оборудования Vandjord за 2023–2026: '
    . plural_with_num($totalProjects, 'проект', 'проекта', 'проектов')
    . ', ' . plural_with_num($totalRegions, 'регион', 'региона', 'регионов')
    . ', от Калининграда до Камчатки. РЖД, метрополитен, Мосводосток, рудники, водоканалы.';

/* ============ JSON-LD ============ */
$jsonLdData = [
    '@context'        => 'https://schema.org',
    '@type'           => 'ItemList',
    'name'            => 'Референц-лист Vandjord 2023–2026 — Grossen Group',
    'description'     => 'Проекты поставки насосного оборудования Vandjord: '
                         . plural_with_num($totalProjects, 'объект', 'объекта', 'объектов')
                         . ' в ' . plural_with_num($totalRegions, 'регионе', 'регионах', 'регионах'),
    'numberOfItems'   => count($cases),
    'itemListElement' => [],
];

foreach ($cases as $i => $case) {
    $desc = $case['solution'] ?? '';
    if (function_exists('mb_substr')) {
        $desc = mb_strlen($desc) > 200 ? mb_substr($desc, 0, 200) . '…' : $desc;
    }

    $jsonLdData['itemListElement'][] = [
        '@type'    => 'ListItem',
        'position' => $i + 1,
        'item'     => [
            '@type'       => 'Service',
            'name'        => $case['project'],
            'description' => $desc,
            'serviceType' => $case['category'] ?? 'Поставка насосного оборудования',
            'provider'    => [
                '@type' => 'Organization',
                'name'  => 'Grossen Group',
                'url'   => 'https://grossen.ru',
            ],
            'customer' => [
                '@type' => 'Organization',
                'name'  => $case['client'],
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name'  => 'Россия',
            ],
        ],
    ];
}

$jsonLd = json_encode($jsonLdData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

/* ============ HEAD ============ */
/* ============ ПОДКЛЮЧЕНИЕ ПОЛЬЗОВАТЕЛЬСКОЙ ТЕМЫ ============
   Если в /referral/setup_color/theme.json сохранена схема —
   инжектим её поверх referral.css как inline-стиль с CSS-переменными.
   Селектор :root с большей специфичностью не нужен — переменные
   в :root работают как и в referral.css, но правило идёт позже,
   поэтому переопределяет. */

$themeCss = '';
$themeFile = __DIR__ . '/setup_color/theme.json';

if (file_exists($themeFile)) {
    $theme = json_decode(file_get_contents($themeFile), true);
    if (is_array($theme) && !empty($theme['colors']) && is_array($theme['colors'])) {
        $safeColors = [];
        foreach ($theme['colors'] as $key => $value) {
            if (!preg_match('/^--ref-[a-z0-9-]+$/', (string)$key)) continue;
            if (!preg_match('/^#[0-9A-Fa-f]{3,8}$/', (string)$value)) continue;
            $safeColors[] = htmlspecialchars($key, ENT_QUOTES, 'UTF-8')
                          . ':' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . ';';
        }
        if (!empty($safeColors)) {
            $themeCss = '<style id="ref-theme-override">:root{' . implode('', $safeColors) . '}</style>';
        }
    }
}

/* ============ HEAD ============ */
$extra_head = <<<HTML
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<link rel="stylesheet" href="assets/css/referral.css?v=24">
{$themeCss}
<meta property="og:title" content="Референц-лист 2023–2026 — Grossen Group × Vandjord">
<meta property="og:description" content="{$totalProjects} проектов в {$totalRegions} регионах: от Калининграда до Камчатки. РЖД, метрополитен, Мосводосток, рудники, водоканалы.">
<meta property="og:type" content="website">
<meta property="og:image" content="https://grossen.ru/image001.jpg">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="data:,">
<script type="application/ld+json">$jsonLd</script>
HTML;

require __DIR__ . '/../header.php';
?>

<!-- ХЛЕБНЫЕ КРОШКИ -->
<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <div class="breadcrumbs__inner">
        <a href="<?= htmlspecialchars($base_path) ?>index.php">Главная</a>
        <span class="breadcrumbs__sep">/</span>
        <a href="<?= htmlspecialchars($base_path) ?>vandjord-catalog.php">Продукция</a>
        <span class="breadcrumbs__sep">/</span>
        <span class="breadcrumbs__current">Референц-лист</span>
    </div>
</nav>

<!-- ============================================================
     HERO — светлый, без декоративных слоёв
     ============================================================ -->
<section class="ref-hero">
    <div class="container">
        <div class="ref-hero__inner">

            <div class="ref-hero__badge">
                <span class="ref-hero__badge-dot"></span>
                Референц-лист 2023–2026
            </div>

            <h1 class="ref-hero__title">
                Нам доверяют<br>
                <span>крупнейшие объекты России</span>
            </h1>
            <p class="ref-hero__lead">
                За 3 года мы поставили насосное оборудование <strong>Vandjord</strong> более чем на
                <strong><?= plural_with_num($totalProjects, 'объект', 'объекта', 'объектов') ?></strong> по всей стране —
                от Калининграда до Хабаровска. Каждый проект — это решённая задача,
                закрытая потребность и работающий механизм.
            </p>

            <div class="ref-hero__actions">
                <a href="#cases" class="ref-btn ref-btn--primary">
                    Смотреть кейсы
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                </a>
                <a href="#geography" class="ref-btn ref-btn--outline">География поставок</a>
                <?php if ($referralDocExists): ?>
                    <a href="<?= htmlspecialchars($referralDocUrl) ?>"
                       download="<?= htmlspecialchars($referralDocName) ?>"
                       class="ref-btn ref-btn--outline ref-btn--download"
                       title="Скачать документ Word (.docx)">
                        Референц-лист
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                    </a>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     СТАТИСТИКА
     ============================================================ -->
<section class="ref-stats" id="stats">
    <div class="container">
        <div class="ref-stats__grid">
            <div class="ref-stat-card">
                <div class="ref-stat-card__value" data-count="<?= $totalProjects ?>">0</div>
                <div class="ref-stat-card__label"><?= plural($totalProjects, 'проект', 'проекта', 'проектов') ?></div>
            </div>
            <div class="ref-stat-card">
                <div class="ref-stat-card__value" data-count="<?= $totalEquipment ?>">0</div>
                <div class="ref-stat-card__label"><?= plural($totalEquipment, 'единица', 'единицы', 'единиц') ?> оборудования</div>
            </div>
            <div class="ref-stat-card">
                <div class="ref-stat-card__value" data-count="<?= $totalRegions ?>">0</div>
                <div class="ref-stat-card__label"><?= plural($totalRegions, 'регион', 'региона', 'регионов') ?></div>
            </div>
            <div class="ref-stat-card">
                <div class="ref-stat-card__value" data-count="<?= $totalIndustries ?>">0</div>
                <div class="ref-stat-card__label"><?= plural($totalIndustries, 'отрасль', 'отрасли', 'отраслей') ?></div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     ГЕОГРАФИЯ — интерактивная карта Leaflet
     ============================================================ -->
<section class="ref-geo" id="geography">
    <div class="container">
        <div class="ref-section-head">
            <span class="ref-eyebrow">География</span>
            <h2>Наши проекты — от Калининграда до Камчатки</h2>
            <p>Решения Vandjord работают в самых разных климатических зонах — от субтропиков до Крайнего Севера. Кликните по точке, чтобы увидеть детали.</p>
        </div>
    </div>

    <div class="ref-geo__map-wrap">
        <div id="geoMap" class="ref-geo__map-leaflet"></div>

        <button type="button" class="ref-geo__panel-toggle" id="geoPanelToggle" aria-label="Показать/скрыть список регионов">
            <svg class="ref-geo__panel-toggle-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                <circle cx="12" cy="10" r="3"/>
            </svg>
            <span class="ref-geo__panel-toggle-label">Показать регионы</span>
        </button>

        <aside class="ref-geo__panel" id="geoPanel">
            <div class="ref-geo__panel-head">
                <span class="ref-geo__panel-title">Регионы поставок</span>
                <button class="ref-geo__panel-close" id="geoPanelClose" type="button" aria-label="Закрыть">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="ref-geo__panel-body" id="geoPanelBody"></div>
        </aside>
    </div>
</section>

<!-- ============================================================
     ТАЙМЛАЙН 2023 → 2026
     ============================================================ -->
<section class="ref-timeline" id="timeline">
    <div class="container">
        <div class="ref-section-head">
            <span class="ref-eyebrow">Хронология</span>
            <h2>Три года — <?= plural_with_num(count($cases), 'проект', 'проекта', 'проектов') ?></h2>
            <p>Каждый год — рост масштаба и географии. Кликните по кварталу, чтобы отфильтровать кейсы ниже.</p>
        </div>
    </div>

    <?php
    $quarters = [];
    foreach ($cases as $case) {
        $key = getQuarterKey($case['date'], $monthMap);
        if (!$key) continue;
        if (!isset($quarters[$key])) $quarters[$key] = ['label' => $quarterLabels[$key] ?? $key, 'items' => []];
        $quarters[$key]['items'][] = $case;
    }
    ksort($quarters);

    $years = [];
    foreach ($quarters as $key => $q) {
        $year = substr($key, 0, 4);
        if (!isset($years[$year])) $years[$year] = ['quarters' => [], 'total' => 0];
        $years[$year]['quarters'][$key] = $q;
        $years[$year]['total'] += count($q['items']);
    }
    ?>

    <div class="container">
        <div class="ref-timeline__summary">
            <div class="ref-timeline__summary-item">
                <span class="ref-timeline__summary-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
                <span class="ref-timeline__summary-text">С <strong>2023</strong> по <strong>2026</strong></span>
            </div>
            <div class="ref-timeline__summary-item">
                <span class="ref-timeline__summary-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg></span>
                <span class="ref-timeline__summary-text"><strong><?= count($cases) ?></strong> <?= plural(count($cases), 'проект', 'проекта', 'проектов') ?></span>
            </div>
            <div class="ref-timeline__summary-item">
                <span class="ref-timeline__summary-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
                <span class="ref-timeline__summary-text"><strong><?= $totalRegions ?></strong> <?= plural($totalRegions, 'регион', 'региона', 'регионов') ?></span>
            </div>
            <div class="ref-timeline__summary-item ref-timeline__summary-item--accent">
                <span class="ref-timeline__summary-text">От Калининграда до Камчатки</span>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="ref-timeline__meter" id="timelineMeter">
            <?php foreach ($years as $year => $ydata): ?>
                <div class="ref-timeline__meter-item" data-year="<?= $year ?>">
                    <div class="ref-timeline__meter-year"><?= $year ?></div>
                    <div class="ref-timeline__meter-count" data-count="<?= $ydata['total'] ?>">0</div>
                    <div class="ref-timeline__meter-label"><?= plural($ydata['total'], 'проект', 'проекта', 'проектов') ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="ref-timeline__scroll">
        <button type="button" class="ref-timeline__arrow ref-timeline__arrow--prev is-disabled" aria-label="Прокрутить влево" data-timeline-prev>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </button>

        <div class="ref-timeline__viewport" id="timelineViewport">
            <div class="ref-timeline__rail" id="timelineRail">
                <?php foreach ($years as $year => $ydata): ?>
                    <div class="ref-timeline__year-block" data-year="<?= $year ?>">
                        <div class="ref-timeline__year-head">
                            <div class="ref-timeline__year-marker"><span class="ref-timeline__year-num"><?= $year ?></span></div>
                            <div class="ref-timeline__year-total"><?= plural_with_num($ydata['total'], 'проект', 'проекта', 'проектов') ?></div>
                        </div>
                        <div class="ref-timeline__quarters">
                            <?php foreach ($ydata['quarters'] as $qkey => $qdata):
                                $clients = [];
                                foreach ($qdata['items'] as $it) {
                                    $short = preg_replace('/^ООО |^АО |^ОАО |^ГУП |^МУП |^ПАО /u', '', $it['client']);
                                    $clients[$short] = true;
                                }
                                $clientList = array_slice(array_keys($clients), 0, 3);
                            ?>
                            <div class="ref-timeline__node" data-period="<?= $qkey ?>" role="button" tabindex="0" aria-label="Показать проекты за <?= htmlspecialchars($year . ' ' . $qdata['label']) ?>">
                                <div class="ref-timeline__marker"><span class="ref-timeline__count"><?= count($qdata['items']) ?></span></div>
                                <div class="ref-timeline__card">
                                    <div class="ref-timeline__period"><?= htmlspecialchars($year . ' · ' . $qdata['label']) ?></div>
                                    <ul class="ref-timeline__list">
                                        <?php foreach ($clientList as $cl): ?><li><?= htmlspecialchars($cl) ?></li><?php endforeach; ?>
                                        <?php if (count($clients) > 3): ?><li class="ref-timeline__more">+<?= count($clients) - 3 ?> ещё</li><?php endif; ?>
                                    </ul>
                                    <div class="ref-timeline__hint">Показать кейсы →</div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <button type="button" class="ref-timeline__arrow ref-timeline__arrow--next" aria-label="Прокрутить вправо" data-timeline-next>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
        </button>
    </div>
</section>

<!-- ============================================================
     ФИЛЬТРЫ И КЕЙСЫ
     ============================================================ -->
<section class="ref-cases" id="cases">
    <div class="container">
        <div class="ref-section-head">
            <span class="ref-eyebrow">Кейсы</span>
            <h2>Каждый проект — решённая задача</h2>
            <p>Мы не просто поставляем оборудование. Мы закрываем «боли» заказчиков: от засоров и перегрева до сжатых сроков и сложных условий эксплуатации.</p>
        </div>

        <div class="ref-active-filter" id="activeFilter" style="display:none;">
            <span class="ref-active-filter__label">Фильтр:</span>
            <span class="ref-active-filter__value" id="activeFilterValue"></span>
            <button class="ref-active-filter__reset" id="activeFilterReset" type="button" aria-label="Сбросить фильтр">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="ref-filters">
            <div class="ref-filters__tabs">
                <button class="ref-filter-btn active" data-filter="all">Все <span class="ref-filter-count"><?= count($cases) ?></span></button>
                <?php foreach ($categories as $cat => $count): ?>
                    <button class="ref-filter-btn" data-filter="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?> <span class="ref-filter-count"><?= $count ?></span></button>
                <?php endforeach; ?>
            </div>
            <div class="ref-filters__search">
                <input type="text" id="caseSearch" placeholder="Поиск по заказчику, объекту или оборудованию..." class="ref-search">
                <svg class="ref-search__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            </div>
        </div>

        <div class="ref-cases__grid" id="casesGrid">
        <?php foreach ($cases as $index => $case):
            $logoPath = $case['logo'] ? 'assets/logos/' . $case['logo'] : null;
            $hasLogo  = $logoPath && file_exists(__DIR__ . '/' . $logoPath);
            $iconPath = $case['icon'] ? 'assets/icons/' . $case['icon'] : null;
            $hasIcon  = $iconPath && file_exists(__DIR__ . '/' . $iconPath);
            $periodKey = getQuarterKey($case['date'], $monthMap);
            $equipmentTotal  = count($case['equipment']);
            $equipmentShow   = array_slice($case['equipment'], 0, 3);
            $equipmentHidden = $equipmentTotal - count($equipmentShow);
        ?>
        <article class="ref-case-card"
            data-case-id="<?= (int)$case['id'] ?>"
            data-category="<?= htmlspecialchars($case['category'], ENT_QUOTES, 'UTF-8') ?>"
            data-period="<?= htmlspecialchars($periodKey ?? '', ENT_QUOTES, 'UTF-8') ?>"
            data-search="<?= htmlspecialchars($case['client'] . ' ' . $case['project'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="ref-case-card__head">
                <div class="ref-case-card__logo-wrap">
                    <?php if ($hasLogo): ?>
                        <img src="<?= htmlspecialchars($logoPath) ?>" alt="<?= htmlspecialchars($case['client']) ?>" class="ref-case-card__logo<?= !empty($case['logo_light']) ? ' ref-logo--light' : '' ?>" loading="lazy">
                    <?php elseif ($hasIcon): ?>
                        <img src="<?= htmlspecialchars($iconPath) ?>" alt="" class="ref-case-card__icon" loading="lazy">
                    <?php else: ?>
                        <div class="ref-case-card__icon-placeholder">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 9h6v6H9z"/></svg>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="ref-case-card__meta">
                    <span class="ref-case-card__category" data-cat="<?= htmlspecialchars($case['category']) ?>"><?= htmlspecialchars($case['category']) ?></span>
                    <span class="ref-case-card__date"><?= htmlspecialchars($case['date']) ?></span>
                </div>
            </div>

            <h3 class="ref-case-card__client"><?= htmlspecialchars($case['client']) ?></h3>
            <p class="ref-case-card__project"><?= htmlspecialchars($case['project']) ?></p>

            <div class="ref-case-card__equipment">
                <div class="ref-case-card__equipment-head">
                    <span class="ref-case-card__equipment-label">Оборудование</span>
                    <span class="ref-case-card__equipment-total"><?= $equipmentTotal ?></span>
                </div>
                <ul class="ref-case-card__equipment-list">
                    <?php foreach ($equipmentShow as $eq): ?>
                        <li title="<?= htmlspecialchars($eq) ?>"><?= htmlspecialchars($eq) ?></li>
                    <?php endforeach; ?>
                    <?php if ($equipmentHidden > 0): ?>
                        <li class="ref-case-card__equipment-more" title="Показать все позиции">+<?= $equipmentHidden ?> ещё</li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="ref-case-card__pain">
                <div class="ref-case-card__pain-label">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                    Запрос
                </div>
                <p><?= htmlspecialchars($case['pain']) ?></p>
            </div>

            <div class="ref-case-card__solution">
                <div class="ref-case-card__solution-label">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
                    Решение
                </div>
                <p><?= htmlspecialchars($case['solution']) ?></p>
            </div>
        </article>
        <?php endforeach; ?>
        </div>

        <div class="ref-cases__empty" id="casesEmpty" style="display:none;">
            <p>По вашему запросу ничего не найдено.</p>
        </div>
    </div>
</section>

<!-- ============================================================
     «ПОЧЕМУ VANDJORD»
     ============================================================ -->
<section class="ref-advantages" id="advantages">
    <div class="container">
        <div class="ref-section-head">
            <span class="ref-eyebrow">Почему Vandjord</span>
            <h2>Мы выбираем оборудование, которое не подводит</h2>
            <p>Каждый насос перед поставкой проходит тщательную проверку — испытание давлением и полное испытание функциональных возможностей.</p>
        </div>
        <div class="ref-advantages__grid">
            <div class="ref-adv-card">
                <div class="ref-adv-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg></div>
                <h3>Энергоэффективность</h3>
                <p>Насосы Vandjord потребляют до 30% меньше электроэнергии по сравнению с аналогами. Это подтверждено сравнительными испытаниями.</p>
            </div>
            <div class="ref-adv-card">
                <div class="ref-adv-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                <h3>Надежность</h3>
                <p>Оборудование Vandjord рекомендовано Министерством ЖКХ Московской области как энергоэффективное и надежное. Гарантия до 5 лет.</p>
            </div>
            <div class="ref-adv-card">
                <div class="ref-adv-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg></div>
                <h3>Скорость поставки</h3>
                <p>Склад в Москве. Срочные позиции — от 2 недель. Производство в г. Истра (Московская область) позволяет быстро реагировать на запросы.</p>
            </div>
            <div class="ref-adv-card">
                <div class="ref-adv-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
                <h3>Полный цикл</h3>
                <p>Не просто поставка: подбор, шеф-монтаж, пусконаладка, обучение персонала. Один поставщик — одна ответственность.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     НАМ ДОВЕРЯЮТ — сетка ключевых клиентов
     ------------------------------------------------------------
     Состав и порядок задаются в PHP ($featuredClients).
     12 брендов, у каждого — собственный логотип.
     ============================================================ -->
<?php if (!empty($featuredClients)): ?>
<section class="ref-clients" id="clients">
    <div class="container">
        <div class="ref-section-head">
            <span class="ref-eyebrow">Нам доверяют</span>
            <h2>Крупнейшие заказчики России</h2>
            <p>Инфраструктурные операторы, промышленные предприятия и застройщики, с которыми мы работаем.</p>
        </div>

        <div class="ref-clients__grid">
            <?php foreach ($featuredClients as $client): ?>
                <div class="ref-client-card" title="<?= htmlspecialchars($client['name']) ?>">
                    <div class="ref-client-card__logo">
                        <img src="assets/logos/<?= htmlspecialchars($client['logo']) ?>"
                             alt="<?= htmlspecialchars($client['name']) ?>"
                             class="<?= !empty($client['light']) ? 'ref-logo--light' : '' ?>"
                             loading="lazy">
                    </div>
                    <div class="ref-client-card__name"><?= htmlspecialchars($client['label']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- ============================================================
     КОНТАКТЫ / CTA
     ============================================================ -->
<section id="contacts" class="ref-contacts">
    <div class="container">
        <div class="ref-contacts__grid">
            <div class="ref-contacts__info">
                <h2 class="ref-contacts__title">Свяжитесь с экспертами Grossen</h2>

                <div class="ref-contacts__cards">
                    <div class="ref-contacts__card">
                        <span class="ref-contacts__card-label">Телефон</span>
                        <a href="tel:84955809589" class="ref-contacts__card-value">8 495 580-95-89</a>
                        <p class="ref-contacts__card-note">Круглосуточная техническая поддержка</p>
                    </div>
                    <div class="ref-contacts__card">
                        <span class="ref-contacts__card-label">Email</span>
                        <a href="mailto:moscow@grossen.ru" class="ref-contacts__card-value">moscow@grossen.ru</a>
                        <p class="ref-contacts__card-note">Запросы на подбор и КП</p>
                    </div>
                </div>

                <div class="ref-contacts__office">
                    <span class="ref-contacts__card-label">Главный офис</span>
                    <p class="ref-contacts__office-line">Москва, ул. Флотская, 5Б, оф. 203</p>
                    <p class="ref-contacts__office-note">Инжиниринговый центр: Пермь, ул. Дзержинского, 47</p>
                </div>
            </div>

            <div class="ref-contacts__form-wrap">
                <h3 class="ref-contacts__form-title">Оставить заявку</h3>
                <p class="ref-contacts__form-lead">Ответим в течение 15 минут в рабочее время</p>
                <form class="ref-contacts__form" id="ctaForm" onsubmit="event.preventDefault(); this.querySelector('button[type=submit]').textContent='Заявка отправлена';">
                    <input type="text" placeholder="Ваше имя" class="ref-contacts__input">
                    <input type="tel" placeholder="Номер телефона" class="ref-contacts__input">
                    <input type="text" id="ctaCompany" name="company" placeholder="Компания" class="ref-contacts__input">
                    <textarea id="ctaMessage" name="message" rows="3" placeholder="Сообщение или модель оборудования" class="ref-contacts__input ref-contacts__textarea"></textarea>
                    <button type="submit" class="ref-contacts__submit">Получить консультацию</button>
                    <p class="ref-contacts__note">Нажимая кнопку, вы соглашаетесь с политикой обработки персональных данных</p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     МОДАЛЬНОЕ ОКНО КЕЙСА
     ============================================================ -->
<div class="ref-modal" id="caseModal" aria-hidden="true">
    <div class="ref-modal__overlay" data-modal-close></div>
    <div class="ref-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="caseModalTitle">
        <div class="ref-modal__toolbar" id="caseModalToolbar"></div>
        <div class="ref-modal__body" id="caseModalBody"></div>
    </div>
</div>

<?php

/* ============ ДОПОЛНИТЕЛЬНЫЕ СКРИПТЫ ============ */
$extra_scripts  = '<script>window.REF_BASE_PATH = ' . json_encode($base_path, JSON_UNESCAPED_UNICODE) . ';</script>';
$extra_scripts .= '<script>window.REF_REGIONS = ' . json_encode($regions, JSON_UNESCAPED_UNICODE) . ';</script>';
$extra_scripts .= '<script>window.REF_DATA = ' . json_encode([
    'cases'    => $cases,
    'logoBase' => 'assets/logos/',
    'iconBase' => 'assets/icons/',
], JSON_UNESCAPED_UNICODE) . ';</script>';
$extra_scripts .= <<<HTML
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="assets/js/referral.js?v=18"></script>
HTML;
require __DIR__ . '/../footer.php';
?>