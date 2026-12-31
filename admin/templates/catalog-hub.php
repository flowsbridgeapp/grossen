<?php
/**
 * catalog-hub.php — шаблон страницы-каталога категории
 * Поддерживает два режима:
 *   1) $hub !== null  → рендер из admin/hubs.json (rich)
 *   2) $hub === null  → откат на упрощённый шаблон (legacy)
 *
 * Переменные из index.php:
 *   $brandId, $categoryKey, $categoryLabel, $seriesList, $apps, $base_path, $hub
 */

// Сканируем документы (для legacy и rich)
$docsDir = __DIR__ . '/documents';
$docs = array();
if (is_dir($docsDir)) {
    $docFiles = glob($docsDir . '/*.{pdf,doc,docx,xls,xlsx}', GLOB_BRACE);
    foreach ($docFiles as $doc) {
        $docs[] = array(
            'name' => pathinfo($doc, PATHINFO_FILENAME),
            'file' => 'documents/' . basename($doc),
            'type' => strtolower(pathinfo($doc, PATHINFO_EXTENSION)),
            'size' => round(filesize($doc) / 1024, 1) . ' КБ',
        );
    }
}

// Уникальные применения (для legacy)
$uniqueApps = array();
foreach ($seriesList as $s) {
    foreach ($s['applications'] ?? array() as $app_id) {
        foreach ($apps as $a) {
            if ($a['id'] === $app_id && !in_array($a['label'], $uniqueApps)) {
                $uniqueApps[] = $a['label'];
            }
        }
    }
}

// Вспомогательная: получить label применения по id
function hub_app_label($id, $apps) {
    foreach ($apps as $a) if ($a['id'] === $id) return $a['label'];
    return $id;
}

// Вспомогательная: путь к изображению серии (fallback на placeholder)
function hub_series_img($s) {
    $slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $s['code'] ?? ''));
    return 'img/' . ($slug ?: 'placeholder') . '.webp';
}
?>

<!-- ХЛЕБНЫЕ КРОШКИ -->
<nav class="breadcrumbs" aria-label="Хлебные крошки">
<div class="container">
<a href="<?= $base_path ?>index.php">Главная</a>
<span class="breadcrumbs__sep">/</span>
<a href="<?= $base_path ?>vandjord-catalog.php">Продукция</a>
<span class="breadcrumbs__sep">/</span>
<span class="breadcrumbs__current"><?= htmlspecialchars($categoryLabel) ?></span>
</div>
</nav>

<?php if ($hub): ?>
<!-- ==================== RICH MODE ==================== -->

<!-- HERO -->
<section class="crv-hero">
<div class="crv-container">
<div class="crv-hero__grid">
<div class="crv-hero__inner">
<div class="crv-hero__badge">
<span class="crv-hero__badge-dot"></span>
<?= htmlspecialchars($hub['hero']['badge'] ?? 'Категория оборудования') ?>
</div>
<h1 class="crv-hero__title"><?= htmlspecialchars($hub['hero']['title'] ?? $categoryLabel) ?></h1>
<p class="crv-hero__lead"><?= htmlspecialchars($hub['hero']['lead'] ?? '') ?></p>
<div class="crv-hero__actions">
<a href="#request" class="crv-btn crv-btn--primary">
Подобрать оборудование
<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
</a>
<a href="#request" class="crv-btn crv-btn--outline">Запросить каталог</a>
</div>
<?php if (!empty($hub['hero']['facts'])): ?>
<div class="crv-hero__facts">
<?php foreach ($hub['hero']['facts'] as $f): ?>
<div class="crv-hero__fact"><strong><?= htmlspecialchars($f['v']) ?></strong><span><?= htmlspecialchars($f['l']) ?></span></div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
<div class="crv-hero__visual">
<div class="crv-hero__visual-img">
<img src="<?= htmlspecialchars($hub['hero']['image'] ?? 'img/hero.webp') ?>"
     alt="<?= htmlspecialchars($hub['hero']['caption'] ?? $categoryLabel) ?>"
     onerror="this.style.display='none'">
</div>
<p class="crv-hero__visual-caption"><?= htmlspecialchars($hub['hero']['caption'] ?? '') ?></p>
</div>
</div>
</div>
</section>

<!-- OVERVIEW с табами -->
<section class="crv-overview" id="overview">
<div class="crv-overview__bg" aria-hidden="true">
<svg class="crv-overview__gear crv-overview__gear--1" viewBox="0 0 100 100" fill="none" stroke="currentColor"><circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/><circle cx="50" cy="50" r="28" stroke-width="3"/><circle cx="50" cy="50" r="8" stroke-width="3"/></svg>
<svg class="crv-overview__gear crv-overview__gear--2" viewBox="0 0 100 100" fill="none" stroke="currentColor"><circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/><circle cx="50" cy="50" r="28" stroke-width="3"/><circle cx="50" cy="50" r="8" stroke-width="3"/></svg>
<svg class="crv-overview__gear crv-overview__gear--3" viewBox="0 0 100 100" fill="none" stroke="currentColor"><circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/><circle cx="50" cy="50" r="28" stroke-width="3"/><circle cx="50" cy="50" r="8" stroke-width="3"/></svg>
</div>
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow"><?= htmlspecialchars($hub['overview']['eyebrow'] ?? 'Обзор категории') ?></span>
<h2><?= htmlspecialchars($hub['overview']['title'] ?? $categoryLabel) ?></h2>
</div>
<div class="crv-overview__inner">
<?php foreach ($hub['overview']['paragraphs'] ?? array() as $p): ?>
<p class="crv-overview__lead"><?= htmlspecialchars($p) ?></p>
<?php endforeach; ?>
</div>

<?php if (!empty($hub['overview']['tabs'])): ?>
<div class="hub-tabs" id="hubTabs">
<div class="hub-tabs__nav">
<?php foreach ($hub['overview']['tabs'] as $i => $tab): ?>
<button type="button" class="hub-tabs__btn<?= $i === 0 ? ' hub-tabs__btn--active' : '' ?>"
        data-tab="<?= $i ?>"><?= htmlspecialchars($tab['name']) ?></button>
<?php endforeach; ?>
</div>
<?php foreach ($hub['overview']['tabs'] as $i => $tab): ?>
<div class="hub-tabs__panel<?= $i === 0 ? ' hub-tabs__panel--active' : '' ?>" data-panel="<?= $i ?>">
<div class="hub-tabs__grid">
<?php foreach ($tab['items'] as $it): ?>
<div class="hub-tab-card">
<div class="hub-tab-card__num"><?= htmlspecialchars($it['n']) ?></div>
<h3 class="hub-tab-card__title"><?= htmlspecialchars($it['title']) ?></h3>
<p class="hub-tab-card__text"><?= htmlspecialchars($it['text']) ?></p>
</div>
<?php endforeach; ?>
</div>
</div>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
</section>

<!-- QUICK PICK -->
<?php if (!empty($hub['quickpick'])): ?>
<section class="hub-quick" id="quickpick">
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow"><?= htmlspecialchars($hub['quickpick']['eyebrow']) ?></span>
<h2><?= htmlspecialchars($hub['quickpick']['title']) ?></h2>
<p><?= htmlspecialchars($hub['quickpick']['sub'] ?? '') ?></p>
</div>
<div class="hub-quick__grid">
<?php foreach ($hub['quickpick']['cards'] as $card): ?>
<div class="hub-quick-card">
<h3 class="hub-quick-card__title"><?= htmlspecialchars($card['title']) ?></h3>
<p class="hub-quick-card__text"><?= htmlspecialchars($card['text']) ?></p>
<div class="hub-quick-card__codes">
<?php foreach ($card['codes'] ?? array() as $code): ?>
<span class="hub-quick-card__code"><?= htmlspecialchars($code) ?></span>
<?php endforeach; ?>
</div>
<a href="#catalog" class="hub-quick-card__link">К сериям →</a>
</div>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<!-- CATALOG -->
<section class="crv-specs" id="catalog">
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow"><?= htmlspecialchars($hub['catalog']['eyebrow'] ?? 'Каталог серий') ?></span>
<h2><?= htmlspecialchars($hub['catalog']['title'] ?? 'Серии оборудования') ?></h2>
<p><?= htmlspecialchars($hub['catalog']['sub'] ?? '') ?></p>
<?php if (!empty($hub['catalog']['filters'])): ?>
<div class="hub-filters">
<?php foreach ($hub['catalog']['filters'] as $i => $f): ?>
<button type="button" class="hub-filter<?= $i === 0 ? ' hub-filter--active' : '' ?>"><?= htmlspecialchars($f) ?></button>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
<div class="crv-models__grid">
<?php foreach ($seriesList as $s): ?>
<article class="crv-model-card" data-series="<?= htmlspecialchars($s['id'] ?? '') ?>">
<div class="crv-model-card__media">
<img src="<?= hub_series_img($s) ?>"
     alt="<?= htmlspecialchars($s['name'] ?? '') ?>"
     loading="lazy"
     onerror="this.src='img/placeholder.webp'; this.onerror=null;">
</div>
<div class="crv-model-card__name"><?= htmlspecialchars($s['code'] ?? '') ?></div>
<p class="crv-model-card__desc"><?= htmlspecialchars($s['name'] ?? '') ?></p>
<?php if (!empty($s['tags'])): ?>
<div class="crv-model-card__tags">
<?php foreach ($s['tags'] as $t): ?>
<span><?= htmlspecialchars($t) ?></span>
<?php endforeach; ?>
</div>
<?php endif; ?>
<div class="crv-model-card__params">
<?php if (!empty($s['flow_label'])): ?><div><strong><?= htmlspecialchars($s['flow_label']) ?></strong><span>Расход</span></div><?php endif; ?>
<?php if (!empty($s['head_label'])): ?><div><strong><?= htmlspecialchars($s['head_label']) ?></strong><span>Напор</span></div><?php endif; ?>
<?php if (!empty($s['pressure_label'])): ?><div><strong><?= htmlspecialchars($s['pressure_label']) ?></strong><span>Давление</span></div><?php endif; ?>
</div>
<?php if (!empty($s['analog'])): ?>
<p class="crv-model-card__analog"><?= htmlspecialchars($s['analog']) ?></p>
<?php endif; ?>
<div class="crv-model-card__actions">
<a href="<?= htmlspecialchars($s['page_url'] ?? '#') ?>" class="crv-btn crv-btn--outline" style="flex:1;">Подробнее</a>
<a href="#request" class="crv-btn crv-btn--primary" style="flex:1;">Запросить КП</a>
</div>
<?php if (!empty($s['in_stock'])): ?>
<span class="crv-model-card__stock">В наличии</span>
<?php endif; ?>
</article>
<?php endforeach; ?>
</div>
</div>
</section>

<!-- COMPARE -->
<?php if (!empty($hub['compare']) && !empty($seriesList)): ?>
<section class="hub-compare" id="compare">
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow"><?= htmlspecialchars($hub['compare']['eyebrow']) ?></span>
<h2><?= htmlspecialchars($hub['compare']['title']) ?></h2>
<p><?= htmlspecialchars($hub['compare']['sub'] ?? '') ?></p>
</div>
<div class="hub-compare__wrap">
<table class="hub-compare__table">
<thead>
<tr>
<?php foreach ($hub['compare']['columns'] as $col): ?>
<th><?= htmlspecialchars($col) ?></th>
<?php endforeach; ?>
</tr>
</thead>
<tbody>
<?php foreach ($seriesList as $s): ?>
<tr>
<th><?= htmlspecialchars($s['code'] ?? '') ?></th>
<td><?= htmlspecialchars($s['compare']['impeller'] ?? '—') ?></td>
<td><?= htmlspecialchars($s['compare']['dn'] ?? 'по каталогу') ?></td>
<td><?= htmlspecialchars($s['compare']['flow'] ?? '—') ?></td>
<td><?= htmlspecialchars($s['compare']['head'] ?? '—') ?></td>
<td><?= htmlspecialchars($s['compare']['power'] ?? 'по каталогу') ?></td>
<td><?= htmlspecialchars($s['compare']['free_pass'] ?? '—') ?></td>
<td><?= htmlspecialchars($s['compare']['medium'] ?? 'по каталогу') ?></td>
<td><?= htmlspecialchars($s['compare']['use'] ?? '—') ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
</section>
<?php endif; ?>

<!-- WHY -->
<?php if (!empty($hub['why'])): ?>
<section class="hub-why" id="why">
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow"><?= htmlspecialchars($hub['why']['eyebrow']) ?></span>
<h2><?= htmlspecialchars($hub['why']['title']) ?></h2>
<p><?= htmlspecialchars($hub['why']['sub'] ?? '') ?></p>
</div>
<div class="hub-why__grid">
<?php foreach ($hub['why']['cards'] as $c): ?>
<div class="hub-why-card">
<div class="hub-why-card__icon">
<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
</svg>
</div>
<h3><?= htmlspecialchars($c['title']) ?></h3>
<p><?= htmlspecialchars($c['text']) ?></p>
</div>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<!-- DOCS -->
<?php if (!empty($docs)): ?>
<section class="crv-docs" id="docs">
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow">Документы</span>
<h2>Каталоги и документация</h2>
</div>
<div class="crv-docs__grid">
<?php foreach ($docs as $doc): ?>
<a href="<?= htmlspecialchars($doc['file']) ?>" class="crv-doc-card" download>
<div class="crv-doc-card__icon crv-doc-card__icon--<?= $doc['type'] ?>"><?= strtoupper($doc['type']) ?></div>
<div class="crv-doc-card__body">
<h4 class="crv-doc-card__title"><?= htmlspecialchars($doc['name']) ?></h4>
<span class="crv-doc-card__meta"><?= strtoupper($doc['type']) ?> · <?= $doc['size'] ?></span>
</div>
</a>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<!-- FAQ -->
<?php if (!empty($hub['faq'])): ?>
<section class="crv-faq" id="faq">
<div class="crv-container">
<div class="crv-section-head crv-section-head--center">
<span class="crv-eyebrow"><?= htmlspecialchars($hub['faq']['eyebrow']) ?></span>
<h2><?= htmlspecialchars($hub['faq']['title']) ?></h2>
</div>
<div class="crv-faq__list">
<?php foreach ($hub['faq']['items'] as $i => $item): ?>
<details class="crv-faq__item" <?= $i === 0 ? 'open' : '' ?>>
<summary><?= htmlspecialchars($item['q']) ?></summary>
<p><?= htmlspecialchars($item['a']) ?></p>
</details>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="crv-contacts" id="request">
<div class="crv-container">
<div class="crv-contacts__grid">
<div class="crv-contacts__info">
<h2 class="crv-contacts__title">Подберём оборудование под вашу систему</h2>
<p class="crv-contacts__lead">Пришлите расход, напор и характеристику среды — инженер вернётся с типоразмером, рабочей точкой и спецификацией.</p>
<ul class="crv-contacts__list">
<li>Проверка рабочей точки по кривым производителя</li>
<li>Комплектация: обвязка, арматура, автоматика, шкаф управления</li>
<li>Спецификация и опросный лист для проекта</li>
<li>Поставка со склада, шеф-монтаж и сервис</li>
</ul>
<div class="crv-contacts__cards">
<div>
<span class="crv-contacts__card-label">Телефон</span>
<a href="tel:84955809589" class="crv-contacts__card-value">8 (495) 580-95-89</a>
<p class="crv-contacts__card-note">Пн–Пт, 09:00–18:00</p>
</div>
<div>
<span class="crv-contacts__card-label">E-mail</span>
<a href="mailto:moscow@grossen.ru" class="crv-contacts__card-value">moscow@grossen.ru</a>
<p class="crv-contacts__card-note">Ответ в течение рабочего дня</p>
</div>
</div>
<div class="crv-contacts__office">
<span class="crv-contacts__card-label">Офис</span>
<p class="crv-contacts__office-line">Москва, ул. Флотская, 5Б, оф. 203</p>
<p class="crv-contacts__office-note">Инжиниринг: Пермь, ул. Дзержинского, 47</p>
</div>
</div>
<div class="crv-contacts__form-wrap">
<h3 class="crv-contacts__form-title">Получить консультацию</h3>
<p class="crv-contacts__form-lead">Заполните форму — свяжемся в течение рабочего дня.</p>
<form class="crv-contacts__form" onsubmit="event.preventDefault(); this.querySelector('button[type=submit]').textContent='Заявка отправлена';">
<input type="text" placeholder="Ваше имя" class="crv-contacts__input" required>
<input type="tel" placeholder="Телефон" class="crv-contacts__input" required>
<input type="email" placeholder="E-mail" class="crv-contacts__input">
<textarea rows="3" placeholder="Задача: расход, напор, среда, температура…" class="crv-contacts__input crv-contacts__textarea"></textarea>
<button type="submit" class="crv-contacts__submit">Отправить заявку</button>
<p class="crv-contacts__note">Нажимая кнопку, вы соглашаетесь с политикой обработки персональных данных</p>
</form>
</div>
</div>
</div>
</section>

<!-- CROSSLINKS -->
<?php if (!empty($hub['crosslinks'])): ?>
<section class="hub-cross">
<div class="crv-container">
<div class="crv-section-head">
<h2><?= htmlspecialchars($hub['crosslinks']['title']) ?></h2>
</div>
<div class="hub-cross__grid">
<?php foreach ($hub['crosslinks']['items'] as $link): ?>
<a href="<?= htmlspecialchars($link['href']) ?>" class="hub-cross-card">
<span class="hub-cross-card__label"><?= htmlspecialchars($link['label']) ?></span>
<span class="hub-cross-card__meta"><?= htmlspecialchars($link['meta'] ?? '') ?></span>
</a>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<?php else: ?>
<!-- ==================== LEGACY MODE (откат) ==================== -->

<section class="crv-hero">
<div class="crv-container">
<div class="crv-hero__grid">
<div class="crv-hero__inner">
<div class="crv-hero__badge"><span class="crv-hero__badge-dot"></span>Категория оборудования</div>
<h1 class="crv-hero__title"><?= htmlspecialchars($categoryLabel) ?></h1>
<p class="crv-hero__lead">Полный каталог серий оборудования категории «<?= htmlspecialchars($categoryLabel) ?>». Подбор по параметрам, запрос КП в один клик. <?= count($seriesList) ?> серий в наличии.</p>
<div class="crv-hero__actions">
<a href="#catalog" class="crv-btn crv-btn--primary">Смотреть каталог
<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg></a>
<a href="#cta" class="crv-btn crv-btn--outline">Получить консультацию</a>
</div>
<div class="crv-hero__facts">
<div class="crv-hero__fact"><strong><?= count($seriesList) ?></strong><span>Серий</span></div>
<div class="crv-hero__fact"><strong><?= count(array_filter($seriesList, function($s){return !empty($s['in_stock']);})) ?></strong><span>На складе</span></div>
<div class="crv-hero__fact"><strong><?= count($uniqueApps) ?></strong><span>Применений</span></div>
</div>
</div>
<div class="crv-hero__visual">
<div class="crv-hero__visual-img">
<img src="img/hero.webp" alt="<?= htmlspecialchars($categoryLabel) ?>" onerror="this.style.display='none'">
</div>
<p class="crv-hero__visual-caption">Категория <?= htmlspecialchars($categoryLabel) ?></p>
</div>
</div>
</div>
</section>

<section class="crv-overview" id="overview">
<div class="crv-overview__bg" aria-hidden="true">
<svg class="crv-overview__gear crv-overview__gear--1" viewBox="0 0 100 100" fill="none" stroke="currentColor"><circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/><circle cx="50" cy="50" r="28" stroke-width="3"/><circle cx="50" cy="50" r="8" stroke-width="3"/></svg>
<svg class="crv-overview__gear crv-overview__gear--2" viewBox="0 0 100 100" fill="none" stroke="currentColor"><circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/><circle cx="50" cy="50" r="28" stroke-width="3"/><circle cx="50" cy="50" r="8" stroke-width="3"/></svg>
<svg class="crv-overview__gear crv-overview__gear--3" viewBox="0 0 100 100" fill="none" stroke="currentColor"><circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/><circle cx="50" cy="50" r="28" stroke-width="3"/><circle cx="50" cy="50" r="8" stroke-width="3"/></svg>
</div>
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow">Обзор категории</span>
<h2>Оборудование для различных задач</h2>
</div>
<div class="crv-overview__inner">
<p class="crv-overview__lead">Категория «<?= htmlspecialchars($categoryLabel) ?>» включает <?= count($seriesList) ?> серий оборудования для различных областей применения. Подбор конкретной модели выполняется по расходу, напору, температуре и свойствам перекачиваемой среды.</p>
<?php if (!empty($uniqueApps)): ?>
<div class="crv-overview__tags">
<?php foreach ($uniqueApps as $label): ?>
<span><?= htmlspecialchars($label) ?></span>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
</div>
</section>

<section class="crv-gallery" id="gallery">
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow">Фотогалерея</span>
<h2>Внешний вид оборудования</h2>
<p>Фотографии оборудования категории «<?= htmlspecialchars($categoryLabel) ?>».</p>
</div>
<div class="crv-gallery__grid">
<?php
$img_dir = __DIR__ . '/img';
if (is_dir($img_dir)) {
    $images = glob($img_dir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
    if (!empty($images)) {
        foreach ($images as $i => $img):
            $img_name = basename($img);
?>
<div class="crv-gallery__item">
<div class="crv-gallery__media">
<img src="img/<?= htmlspecialchars($img_name) ?>" alt="<?= htmlspecialchars($categoryLabel) ?>" loading="lazy">
</div>
<div class="crv-gallery__caption">Фото <?= $i + 1 ?></div>
</div>
<?php endforeach;
    } else { ?>
<p style="color:#888;grid-column:1/-1;text-align:center;padding:40px">Изображения не загружены</p>
<?php }
} else { ?>
<p style="color:#888;grid-column:1/-1;text-align:center;padding:40px">Изображения не загружены</p>
<?php } ?>
</div>
</div>
</section>

<section class="crv-specs" id="catalog">
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow">Каталог серий</span>
<h2>Серии оборудования</h2>
<p>Выберите серию для просмотра подробных характеристик или запросите подбор у инженера.</p>
</div>
<div class="crv-models__grid">
<?php foreach ($seriesList as $s): ?>
<article class="crv-model-card">
<div class="crv-model-card__media">
<img src="<?= hub_series_img($s) ?>" alt="<?= htmlspecialchars($s['name'] ?? '') ?>" loading="lazy" onerror="this.src='img/placeholder.webp'; this.onerror=null;">
</div>
<div class="crv-model-card__name"><?= htmlspecialchars($s['code'] ?? '') ?></div>
<p class="crv-model-card__desc"><?= htmlspecialchars($s['name'] ?? '') ?></p>
<div class="crv-model-card__params">
<?php if (!empty($s['flow_label'])): ?><div><strong><?= htmlspecialchars($s['flow_label']) ?></strong><span>Расход</span></div><?php endif; ?>
<?php if (!empty($s['head_label'])): ?><div><strong><?= htmlspecialchars($s['head_label']) ?></strong><span>Напор</span></div><?php endif; ?>
<?php if (!empty($s['pressure_label'])): ?><div><strong><?= htmlspecialchars($s['pressure_label']) ?></strong><span>Давление</span></div><?php endif; ?>
</div>
<?php if (!empty($s['analog'])): ?>
<p style="font-size:12px;color:#004F9E;background:#E6F3FA;padding:8px 12px;border-radius:4px;margin-bottom:16px"><?= htmlspecialchars($s['analog']) ?></p>
<?php endif; ?>
<a href="<?= htmlspecialchars($s['page_url'] ?? '#') ?>" class="crv-btn crv-btn--outline" style="width:100%;">Подробнее</a>
</article>
<?php endforeach; ?>
</div>
</div>
</section>

<?php if (!empty($docs)): ?>
<section class="crv-docs" id="docs">
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow">Документы</span>
<h2>Каталоги и документация</h2>
</div>
<div class="crv-docs__grid">
<?php foreach ($docs as $doc): ?>
<a href="<?= htmlspecialchars($doc['file']) ?>" class="crv-doc-card" download>
<div class="crv-doc-card__icon crv-doc-card__icon--<?= $doc['type'] ?>"><?= strtoupper($doc['type']) ?></div>
<div class="crv-doc-card__body">
<h4 class="crv-doc-card__title"><?= htmlspecialchars($doc['name']) ?></h4>
<span class="crv-doc-card__meta"><?= strtoupper($doc['type']) ?> · <?= $doc['size'] ?></span>
</div>
</a>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<section class="crv-faq" id="faq">
<div class="crv-container">
<div class="crv-section-head crv-section-head--center">
<span class="crv-eyebrow">FAQ</span>
<h2>Часто задаваемые вопросы</h2>
</div>
<div class="crv-faq__list">
<details class="crv-faq__item" open>
<summary>Как подобрать оборудование из категории «<?= htmlspecialchars($categoryLabel) ?>»?</summary>
<p>Для точного подбора необходимо знать расход, напор, температуру и свойства перекачиваемой среды. Заполните опросный лист или свяжитесь с инженером — мы подберём оптимальную модель под вашу задачу.</p>
</details>
<details class="crv-faq__item">
<summary>Какие серии есть в наличии на складе?</summary>
<p>Актуальную информацию о наличии уточняйте у менеджеров. Большинство популярных серий поддерживается на складах в Москве и Перми.</p>
</details>
<details class="crv-faq__item">
<summary>Можно ли получить коммерческое предложение?</summary>
<p>Да. Оставьте заявку на сайте или свяжитесь по телефону 8 495 580-95-89. Инженеры подготовят КП в течение 15 минут в рабочее время.</p>
</details>
<details class="crv-faq__item">
<summary>Есть ли сервис и гарантийная поддержка?</summary>
<p>Grossen Group — сертифицированный сервисный центр. Мы обеспечиваем гарантийное и постгарантийное обслуживание, поставку запасных частей.</p>
</details>
</div>
</div>
</section>

<section class="crv-contacts" id="cta">
<div class="crv-container">
<div class="crv-contacts__grid">
<div class="crv-contacts__info">
<h2 class="crv-contacts__title">Подберём оборудование под вашу систему</h2>
<div class="crv-contacts__cards">
<div><span class="crv-contacts__card-label">Телефон</span><a href="tel:84955809589" class="crv-contacts__card-value">8 495 580-95-89</a><p class="crv-contacts__card-note">Круглосуточная техническая поддержка</p></div>
<div><span class="crv-contacts__card-label">Email</span><a href="mailto:moscow@grossen.ru" class="crv-contacts__card-value">moscow@grossen.ru</a><p class="crv-contacts__card-note">Запросы на подбор и КП</p></div>
</div>
<div class="crv-contacts__office">
<span class="crv-contacts__card-label">Главный офис</span>
<p class="crv-contacts__office-line">Москва, ул. Флотская, 5Б, оф. 203</p>
<p class="crv-contacts__office-note">Инжиниринговый центр: Пермь, ул. Дзержинского, 47</p>
</div>
</div>
<div class="crv-contacts__form-wrap">
<h3 class="crv-contacts__form-title">Получить консультацию</h3>
<p class="crv-contacts__form-lead">Заполните форму — мы свяжемся с вами в течение рабочего дня</p>
<form class="crv-contacts__form" onsubmit="event.preventDefault(); this.querySelector('button[type=submit]').textContent='Заявка отправлена';">
<input type="text" placeholder="Ваше имя" class="crv-contacts__input" required>
<input type="tel" placeholder="Телефон" class="crv-contacts__input" required>
<input type="email" placeholder="E-mail" class="crv-contacts__input">
<textarea rows="3" placeholder="Задача: расход, напор, среда, температура…" class="crv-contacts__input crv-contacts__textarea"></textarea>
<button type="submit" class="crv-contacts__submit">Отправить заявку</button>
<p class="crv-contacts__note">Нажимая кнопку, вы соглашаетесь с политикой обработки персональных данных</p>
</form>
</div>
</div>
</div>
</section>

<?php endif; ?>