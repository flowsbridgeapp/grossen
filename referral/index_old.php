<?php
//проверка на ошибки вывода
if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}


// Загрузка данных
$dataFile = __DIR__ . '/data.json';
if (!file_exists($dataFile)) {
    die('Файл данных не найден');
}
$data = json_decode(file_get_contents($dataFile), true);
if (!$data || !isset($data['cases'])) {
    die('Ошибка загрузки данных');
}

$cases = $data['cases'];
$stats = $data['stats'];
$regions = $data['regions'];

// Группировка по категориям для фильтров
$categories = [];
foreach ($cases as $case) {
    $cat = $case['category'] ?? 'Другое';
    if (!isset($categories[$cat])) {
        $categories[$cat] = 0;
    }
    $categories[$cat]++;
}

// Уникальные заказчики (для счётчика)
$uniqueClients = [];
foreach ($cases as $case) {
    $client = $case['client'];
    if (!isset($uniqueClients[$client])) {
        $uniqueClients[$client] = 0;
    }
    $uniqueClients[$client]++;
}
// ============ ХЕЛПЕРЫ ДЛЯ ТАЙМЛАЙНА ============

// Склонение: 1 проект, 2 проекта, 5 проектов
if (!function_exists('plural')) {
    function plural($n, $form1, $form2, $form5) {
        $n = abs((int)$n) % 100;
        $n1 = $n % 10;
        if ($n > 10 && $n < 20) return $form5;
        if ($n1 > 1 && $n1 < 5) return $form2;
        if ($n1 == 1) return $form1;
        return $form5;
    }
}

// Месяцы → номер
$monthMap = [
    'Январь' => 1, 'Февраль' => 2, 'Март' => 3,
    'Апрель' => 4, 'Май' => 5, 'Июнь' => 6,
    'Июль' => 7, 'Август' => 8, 'Сентябрь' => 9,
    'Октябрь' => 10, 'Ноябрь' => 11, 'Декабрь' => 12,
];

// Строка даты → ключ квартала "2024-Q3"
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

// Русские названия кварталов
$quarterLabels = [
    '2023-Q2' => 'II кв.', '2023-Q3' => 'III кв.', '2023-Q4' => 'IV кв.',
    '2024-Q1' => 'I кв.',  '2024-Q2' => 'II кв.', '2024-Q3' => 'III кв.', '2024-Q4' => 'IV кв.',
    '2025-Q1' => 'I кв.',  '2025-Q2' => 'II кв.', '2025-Q3' => 'III кв.', '2025-Q4' => 'IV кв.',
    '2026-Q1' => 'I кв.',  '2026-Q2' => 'II кв.', '2026-Q3' => 'III кв.',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Референц-лист — Grossen Group × Vandjord</title>
    <link rel="stylesheet" href="assets/css/referral.css?v=8">
</head>
<body>

<!-- ============================================================
     HERO
     ============================================================ -->
<section class="ref-hero">
    <div class="ref-hero__bg">
        <div class="ref-hero__grid"></div>
        <div class="ref-hero__glow"></div>
    </div>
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
                <strong><?= $stats['total_projects'] ?> объектов</strong> по всей стране — 
                от Калининграда до Хабаровска. Каждый проект — это решённая задача, 
                закрытая потребность и работающий механизм.
            </p>
            <div class="ref-hero__actions">
                <a href="#cases" class="ref-btn ref-btn--primary">
                    Смотреть кейсы
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                </a>
                <a href="#geography" class="ref-btn ref-btn--outline">География поставок</a>
            </div>
            <div class="ref-hero__logos">
                <span class="ref-hero__logos-label">Нам доверяют:</span>
                <div class="ref-hero__logos-track">
                    <div class="ref-hero__logos-scroll">
                        <?php
                        $shownClients = [];
                        foreach ($cases as $case) {
                            if (isset($shownClients[$case['client']])) continue;
                            $shownClients[$case['client']] = true;
                            $logoPath = $case['logo'] ? 'assets/logos/' . $case['logo'] : null;
                            if ($logoPath && file_exists(__DIR__ . '/' . $logoPath)): ?>
                                <img src="<?= htmlspecialchars($logoPath) ?>" alt="<?= htmlspecialchars($case['client']) ?>" class="ref-hero__logo" loading="lazy">
                            <?php endif;
                        } ?>
                    </div>
                </div>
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
            <div class="ref-stat-card fade-in" data-delay="0">
                <div class="ref-stat-card__value" data-count="<?= $stats['total_projects'] ?>">0</div>
                <div class="ref-stat-card__label">проектов</div>
                <div class="ref-stat-card__bar">
                    <div class="ref-stat-card__bar-fill" style="--target: 100%"></div>
                </div>
            </div>
            <div class="ref-stat-card fade-in" data-delay="100">
                <div class="ref-stat-card__value" data-count="<?= $stats['total_equipment'] ?>">0</div>
                <div class="ref-stat-card__label">единиц оборудования</div>
                <div class="ref-stat-card__bar">
                    <div class="ref-stat-card__bar-fill" style="--target: 100%"></div>
                </div>
            </div>
            <div class="ref-stat-card fade-in" data-delay="200">
                <div class="ref-stat-card__value" data-count="<?= $stats['regions'] ?>">0</div>
                <div class="ref-stat-card__label">регионов</div>
                <div class="ref-stat-card__bar">
                    <div class="ref-stat-card__bar-fill" style="--target: 100%"></div>
                </div>
            </div>
            <div class="ref-stat-card fade-in" data-delay="300">
                <div class="ref-stat-card__value" data-count="<?= $stats['industries'] ?>">0</div>
                <div class="ref-stat-card__label">отраслей</div>
                <div class="ref-stat-card__bar">
                    <div class="ref-stat-card__bar-fill" style="--target: 100%"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     ГЕОГРАФИЯ
     ============================================================ -->
<section class="ref-geo" id="geography">
    <div class="container">
        <div class="ref-section-head">
            <span class="ref-eyebrow">География</span>
            <h2>Наши проекты — от Калининграда до Камчатки</h2>
            <p>Наши решения работают в самых разных климатических зонах — от субтропиков до Крайнего Севера.</p>
        </div>
        <div class="ref-geo__layout">
            <div class="ref-geo__map">
                <!-- SVG-карта России (упрощённая) -->
                <svg viewBox="0 0 1000 550" class="ref-map" xmlns="http://www.w3.org/2000/svg">
                    <!-- Контур России (упрощённый стилизованный) -->
                    <path d="M 92 205 L 120 178 L 158 162 L 190 155 L 218 168 L 245 158 L 262 172 L 285 168 L 312 178 L 335 172 L 358 158 L 378 152 L 402 158 L 425 148 L 448 155 L 478 148 L 512 145 L 548 148 L 578 142 L 612 138 L 645 145 L 672 158 L 698 168 L 725 178 L 748 192 L 772 205 L 792 222 L 808 245 L 818 268 L 822 295 L 818 322 L 805 348 L 788 372 L 762 392 L 735 408 L 705 420 L 672 428 L 638 432 L 602 428 L 568 422 L 535 412 L 502 400 L 472 385 L 442 368 L 415 350 L 388 332 L 362 312 L 340 292 L 318 268 L 298 245 L 280 222 L 262 202 L 245 185 L 228 172 L 210 165 L 192 168 L 178 182 L 168 198 L 158 212 L 145 222 L 128 228 L 110 225 L 96 218 Z"
                    fill="rgba(0,147,208,0.06)"
                    stroke="rgba(0,147,208,0.28)"
                    stroke-width="1.5"
                    stroke-linejoin="round"/>
                    <!-- Точки городов -->
                    <circle cx="180" cy="210" r="6" fill="#0093D0" class="map-dot" data-city="Калининград"><title>Калининград</title></circle>
                    <circle cx="280" cy="260" r="8" fill="#004F9E" class="map-dot map-dot--major" data-city="Санкт-Петербург"><title>Санкт-Петербург</title></circle>
                    <circle cx="320" cy="280" r="10" fill="#0093D0" class="map-dot map-dot--major" data-city="Москва"><title>Москва</title></circle>
                    <circle cx="350" cy="290" r="5" fill="#0093D0" class="map-dot" data-city="Ярославль"><title>Ярославль</title></circle>
                    <circle cx="370" cy="310" r="5" fill="#0093D0" class="map-dot" data-city="Воронеж"><title>Воронеж</title></circle>
                    <circle cx="430" cy="320" r="6" fill="#0093D0" class="map-dot" data-city="Пермь"><title>Пермь</title></circle>
                    <circle cx="460" cy="340" r="5" fill="#0093D0" class="map-dot" data-city="Ижевск"><title>Ижевск</title></circle>
                    <circle cx="500" cy="330" r="5" fill="#0093D0" class="map-dot" data-city="Соликамск"><title>Соликамск</title></circle>
                    <circle cx="520" cy="350" r="6" fill="#0093D0" class="map-dot" data-city="Новосибирск"><title>Новосибирск</title></circle>
                    <circle cx="580" cy="340" r="6" fill="#0093D0" class="map-dot" data-city="Красноярск"><title>Красноярск</title></circle>
                    <circle cx="640" cy="350" r="5" fill="#0093D0" class="map-dot" data-city="Усть-Кут"><title>Усть-Кут</title></circle>
                    <circle cx="700" cy="360" r="6" fill="#0093D0" class="map-dot" data-city="Чита"><title>Чита</title></circle>
                    <circle cx="750" cy="370" r="6" fill="#0093D0" class="map-dot" data-city="Хабаровск"><title>Хабаровск</title></circle>
                    <circle cx="800" cy="390" r="5" fill="#0093D0" class="map-dot" data-city="Комсомольск-на-Амуре"><title>Комсомольск-на-Амуре</title></circle>
                    <circle cx="850" cy="410" r="5" fill="#0093D0" class="map-dot" data-city="Петропавловск-Камчатский"><title>Петропавловск-Камчатский</title></circle>
                    <circle cx="420" cy="240" r="5" fill="#0093D0" class="map-dot" data-city="Мурманск"><title>Мурманск</title></circle>
                    <circle cx="400" cy="270" r="5" fill="#0093D0" class="map-dot" data-city="Петрозаводск"><title>Петрозаводск</title></circle>
                </svg>
                <div class="ref-map__legend">
                    <span><span class="ref-map__dot ref-map__dot--major"></span> Крупный хаб</span>
                    <span><span class="ref-map__dot"></span> Проект</span>
                </div>
            </div>
            <div class="ref-geo__list">
                <?php foreach ($regions as $region): ?>
                    <div class="ref-geo__item">
                        <span class="ref-geo__count"><?= $region['count'] ?></span>
                        <span class="ref-geo__name"><?= htmlspecialchars($region['name']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>



<!-- ============================================================
     ТАЙМЛАЙН 2023 → 2026
     ============================================================ -->
<!-- ============================================================
     ТАЙМЛАЙН 2023 → 2026 (интерактивный)
     ============================================================ -->
<section class="ref-timeline" id="timeline">
    <div class="container">
        <div class="ref-section-head">
            <span class="ref-eyebrow">Хронология</span>
            <h2>Три года — <?= count($cases) ?> проектов</h2>
            <p>Каждый год — рост масштаба и географии. Кликните по кварталу, чтобы отфильтровать кейсы ниже.</p>
        </div>
    </div>

    <?php
    // Готовим данные по кварталам и годам
    $quarters = [];
    foreach ($cases as $case) {
        $key = getQuarterKey($case['date'], $monthMap);
        if (!$key) continue;
        if (!isset($quarters[$key])) {
            $quarters[$key] = ['label' => $quarterLabels[$key] ?? $key, 'items' => []];
        }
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

    <!-- НОВОЕ: Мини-дашборд с общей сводкой -->
<div class="container">
    <div class="ref-timeline__summary">
        <div class="ref-timeline__summary-item">
            <span class="ref-timeline__summary-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            </span>
            <span class="ref-timeline__summary-text">
                С <strong>2023</strong> по <strong>2026</strong>
            </span>
        </div>
        <div class="ref-timeline__summary-item">
            <span class="ref-timeline__summary-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
            </span>
            <span class="ref-timeline__summary-text">
                <strong><?= count($cases) ?></strong> <?= plural(count($cases), 'проект', 'проекта', 'проектов') ?>
            </span>
        </div>
        <div class="ref-timeline__summary-item">
            <span class="ref-timeline__summary-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <span class="ref-timeline__summary-text">
                <strong><?= $stats['regions'] ?></strong> <?= plural($stats['regions'], 'регион', 'региона', 'регионов') ?>
            </span>
        </div>
        <div class="ref-timeline__summary-item ref-timeline__summary-item--accent">
            <span class="ref-timeline__summary-text">
                От Калининграда до Камчатки
            </span>
        </div>
    </div>
</div>

    <!-- E: Счётчик прогресса по годам -->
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

    <!-- B: Таймлайн с годовыми и квартальными маркерами -->
    <div class="ref-timeline__viewport">
        <div class="ref-timeline__rail" id="timelineRail">
            <?php foreach ($years as $year => $ydata): ?>
                <div class="ref-timeline__year-block" data-year="<?= $year ?>">
                    <div class="ref-timeline__year-head">
                        <div class="ref-timeline__year-marker">
                            <span class="ref-timeline__year-num"><?= $year ?></span>
                        </div>
                        <div class="ref-timeline__year-total">
                            <?= $ydata['total'] ?> <?= plural($ydata['total'], 'проект', 'проекта', 'проектов') ?>
                        </div>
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
                        <div class="ref-timeline__node"
                             data-period="<?= $qkey ?>"
                             role="button"
                             tabindex="0"
                             aria-label="Показать проекты за <?= htmlspecialchars($year . ' ' . $qdata['label']) ?>">
                            <div class="ref-timeline__marker">
                                <span class="ref-timeline__count"><?= count($qdata['items']) ?></span>
                            </div>
                            <div class="ref-timeline__card">
                                <div class="ref-timeline__period"><?= htmlspecialchars($year . ' · ' . $qdata['label']) ?></div>
                                <ul class="ref-timeline__list">
                                    <?php foreach ($clientList as $cl): ?>
                                        <li><?= htmlspecialchars($cl) ?></li>
                                    <?php endforeach; ?>
                                    <?php if (count($clients) > 3): ?>
                                        <li class="ref-timeline__more">+<?= count($clients) - 3 ?> ещё</li>
                                    <?php endif; ?>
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

        <!-- Плашка активного фильтра (появляется при клике на таймлайн) -->
        <div class="ref-active-filter" id="activeFilter" style="display:none;">
            <span class="ref-active-filter__label">Фильтр:</span>
            <span class="ref-active-filter__value" id="activeFilterValue"></span>
            <button class="ref-active-filter__reset" id="activeFilterReset" type="button" aria-label="Сбросить фильтр">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Фильтры -->
        <div class="ref-filters">
            <div class="ref-filters__tabs">
                <button class="ref-filter-btn active" data-filter="all">Все <span class="ref-filter-count"><?= count($cases) ?></span></button>
                <?php foreach ($categories as $cat => $count): ?>
                    <button class="ref-filter-btn" data-filter="<?= htmlspecialchars($cat) ?>">
                        <?= htmlspecialchars($cat) ?> <span class="ref-filter-count"><?= $count ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="ref-filters__search">
                <input type="text" id="caseSearch" placeholder="Поиск по заказчику, объекту или оборудованию..." class="ref-search">
                <svg class="ref-search__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            </div>
        </div>

        <!-- Сетка кейсов -->
        <div class="ref-cases__grid" id="casesGrid">
        <?php foreach ($cases as $index => $case):
        $logoPath = $case['logo'] ? 'assets/logos/' . $case['logo'] : null;
        $hasLogo = $logoPath && file_exists(__DIR__ . '/' . $logoPath);
        $iconPath = $case['icon'] ? 'assets/icons/' . $case['icon'] : null;
        $hasIcon = $iconPath && file_exists(__DIR__ . '/' . $iconPath);
        $periodKey = getQuarterKey($case['date'], $monthMap);
        ?>
        <article class="ref-case-card"
            data-category="<?= htmlspecialchars($case['category'], ENT_QUOTES, 'UTF-8') ?>"
            data-period="<?= htmlspecialchars($periodKey ?? '', ENT_QUOTES, 'UTF-8') ?>"
            data-search="<?= htmlspecialchars($case['client'] . ' ' . $case['project'], ENT_QUOTES, 'UTF-8') ?>">

                <div class="ref-case-card__head">
                    <div class="ref-case-card__logo-wrap">
                        <?php if ($hasLogo): ?>
                            <img src="<?= htmlspecialchars($logoPath) ?>" alt="<?= htmlspecialchars($case['client']) ?>" class="ref-case-card__logo" loading="lazy">
                        <?php elseif ($hasIcon): ?>
                            <img src="<?= htmlspecialchars($iconPath) ?>" alt="" class="ref-case-card__icon" loading="lazy">
                        <?php else: ?>
                            <div class="ref-case-card__icon-placeholder">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 9h6v6H9z"/></svg>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="ref-case-card__meta">
                        <span class="ref-case-card__category"><?= htmlspecialchars($case['category']) ?></span>
                        <span class="ref-case-card__date"><?= htmlspecialchars($case['date']) ?></span>
                    </div>
                </div>

                <h3 class="ref-case-card__client"><?= htmlspecialchars($case['client']) ?></h3>
                <p class="ref-case-card__project"><?= htmlspecialchars($case['project']) ?></p>

                <?php
    $equipmentTotal = count($case['equipment']);
    $equipmentShow  = array_slice($case['equipment'], 0, 3);
    $equipmentHidden = $equipmentTotal - count($equipmentShow);
?>
        <div class="ref-case-card__equipment">
            <div class="ref-case-card__equipment-head">
                <span class="ref-case-card__equipment-label">Оборудование</span>
                <span class="ref-case-card__equipment-total"><?= $equipmentTotal ?></span>
            </div>
            <ul class="ref-case-card__equipment-list">
                <?php foreach ($equipmentShow as $eq): ?>
                    <li><?= htmlspecialchars($eq) ?></li>
                <?php endforeach; ?>
                <?php if ($equipmentHidden > 0): ?>
                    <li class="ref-case-card__equipment-more">+<?= $equipmentHidden ?> ещё</li>
                <?php endif; ?>
            </ul>

            <?php if ($equipmentHidden > 0): ?>
            <div class="ref-case-card__equipment-overlay" aria-hidden="true">
                <div class="ref-case-card__equipment-overlay-title">
                    Всё оборудование <span>(<?= $equipmentTotal ?>)</span>
                </div>
                <ul class="ref-case-card__equipment-overlay-list">
                    <?php foreach ($case['equipment'] as $eq): ?>
                        <li><?= htmlspecialchars($eq) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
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
     ПРЕИМУЩЕСТВА VANDJORD
     ============================================================ -->
<section class="ref-advantages" id="advantages">
    <div class="container">
        <div class="ref-section-head">
            <span class="ref-eyebrow">Почему Vandjord</span>
            <h2>Мы выбираем оборудование, которое не подводит</h2>
            <p>Каждый насос перед поставкой проходит тщательную проверку — испытание давлением и полное испытание функциональных возможностей.</p>
        </div>
        <div class="ref-advantages__grid">
            <div class="ref-adv-card fade-in" data-delay="0">
                <div class="ref-adv-card__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </div>
                <h3>Энергоэффективность</h3>
                <p>Насосы Vandjord потребляют до 30% меньше электроэнергии по сравнению с аналогами. Это подтверждено сравнительными испытаниями.</p>
                <div class="ref-adv-card__bar">
                    <div class="ref-adv-card__bar-fill" style="--target: 70%"></div>
                    <span class="ref-adv-card__bar-label">-30% энергопотребление</span>
                </div>
            </div>
            <div class="ref-adv-card fade-in" data-delay="100">
                <div class="ref-adv-card__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>Надежность</h3>
                <p>Оборудование Vandjord рекомендовано Министерством ЖКХ Московской области как энергоэффективное и надежное. Гарантия до 5 лет.</p>
                <div class="ref-adv-card__bar">
                    <div class="ref-adv-card__bar-fill" style="--target: 100%"></div>
                    <span class="ref-adv-card__bar-label">до 5 лет гарантии</span>
                </div>
            </div>
            <div class="ref-adv-card fade-in" data-delay="200">
                <div class="ref-adv-card__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                </div>
                <h3>Скорость поставки</h3>
                <p>Склад в Москве. Срочные позиции — от 2 недель. Производство в г. Истра (Московская область) позволяет быстро реагировать на запросы.</p>
                <div class="ref-adv-card__bar">
                    <div class="ref-adv-card__bar-fill" style="--target: 85%"></div>
                    <span class="ref-adv-card__bar-label">от 2 недель</span>
                </div>
            </div>
            <div class="ref-adv-card fade-in" data-delay="300">
                <div class="ref-adv-card__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <h3>Полный цикл</h3>
                <p>Не просто поставка: подбор, шеф-монтаж, пусконаладка, обучение персонала. Один поставщик — одна ответственность.</p>
                <div class="ref-adv-card__bar">
                    <div class="ref-adv-card__bar-fill" style="--target: 95%"></div>
                    <span class="ref-adv-card__bar-label">от проекта до пуска</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     CTA (заглушка, чтобы потом заменить)
     ============================================================ -->
<section class="ref-cta" id="cta">
    <div class="container">
        <div class="ref-cta__inner">
            <h2>Обсудим ваш проект?</h2>
            <p>Подберём оборудование под задачу, рассчитаем стоимость и сроки. Ответим в течение рабочего дня.</p>
            <a href="https://grossen.ru/" class="ref-btn ref-btn--primary ref-btn--lg" target="_blank" rel="noopener">
                Связаться с Grossen Group
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
            </a>
        </div>
    </div>
</section>

<script src="assets/js/referral.js?v=8"></script>
</body>
</html>