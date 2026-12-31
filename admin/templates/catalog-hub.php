<?php
/**
 * catalog-hub.php — шаблон страницы-каталога категории
 * Используется для генерации хабов (grundfos/circulators/, ridan/centrifugal/ и т.д.)
 * 
 * Переменные:
 * $brandId — id бренда (grundfos, ridan, shinhoo, vandjord)
 * $categoryKey — ключ категории (circulators, centrifugal и т.д.)
 * $categoryLabel — название категории
 * $seriesList — массив серий этой категории
 * $appLabels — массив уникальных применений
 * $base_path — путь к корню сайта
 */

// Получаем уникальные применения из всех серий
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

// Сканируем документы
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

<!-- HERO -->
<section class="crv-hero">
<div class="crv-container">
<div class="crv-hero__grid">
<div class="crv-hero__inner">
<div class="crv-hero__badge">
<span class="crv-hero__badge-dot"></span>
Категория оборудования
</div>
<h1 class="crv-hero__title">
<?= htmlspecialchars($categoryLabel) ?>
</h1>
<p class="crv-hero__lead">
Полный каталог серий оборудования категории «<?= htmlspecialchars($categoryLabel) ?>».
Подбор по параметрам, запрос КП в один клик.
<?= count($seriesList) ?> серий в наличии.
</p>
<div class="crv-hero__actions">
<a href="#catalog" class="crv-btn crv-btn--primary">
Смотреть каталог
<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
</a>
<a href="#cta" class="crv-btn crv-btn--outline">
Получить консультацию
</a>
</div>
<div class="crv-hero__facts">
<div class="crv-hero__fact"><strong><?= count($seriesList) ?></strong><span>Серий</span></div>
<div class="crv-hero__fact"><strong><?= count(array_filter($seriesList, function($s) { return !empty($s['in_stock']); })) ?></strong><span>На складе</span></div>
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

<!-- OVERVIEW -->
<section class="crv-overview" id="overview">
<div class="crv-overview__bg" aria-hidden="true">
<svg class="crv-overview__gear crv-overview__gear--1" viewBox="0 0 100 100" fill="none" stroke="currentColor">
<circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/>
<circle cx="50" cy="50" r="28" stroke-width="3"/>
<circle cx="50" cy="50" r="8" stroke-width="3"/>
</svg>
<svg class="crv-overview__gear crv-overview__gear--2" viewBox="0 0 100 100" fill="none" stroke="currentColor">
<circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/>
<circle cx="50" cy="50" r="28" stroke-width="3"/>
<circle cx="50" cy="50" r="8" stroke-width="3"/>
</svg>
<svg class="crv-overview__gear crv-overview__gear--3" viewBox="0 0 100 100" fill="none" stroke="currentColor">
<circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/>
<circle cx="50" cy="50" r="28" stroke-width="3"/>
<circle cx="50" cy="50" r="8" stroke-width="3"/>
</svg>
</div>
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow">Обзор категории</span>
<h2>Оборудование для различных задач</h2>
</div>
<div class="crv-overview__inner">
<p class="crv-overview__lead">
Категория «<?= htmlspecialchars($categoryLabel) ?>» включает <?= count($seriesList) ?> серий оборудования
для различных областей применения. Подбор конкретной модели выполняется по расходу, напору,
температуре и свойствам перекачиваемой среды.
</p>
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

<!-- GALLERY -->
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

<!-- CATALOG — список серий -->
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
<img src="img/<?= strtolower(str_replace([' ', ','], ['', ''], $s['code'])) ?>.webp" 
     alt="<?= htmlspecialchars($s['name']) ?>" 
     loading="lazy"
     onerror="this.src='img/placeholder.webp'; this.onerror=null;">
</div>
<div class="crv-model-card__name"><?= htmlspecialchars($s['code']) ?></div>
<p class="crv-model-card__desc"><?= htmlspecialchars($s['name']) ?></p>
<div class="crv-model-card__params">
<?php if (!empty($s['flow_label'])): ?><div><strong><?= htmlspecialchars($s['flow_label']) ?></strong><span>Расход</span></div><?php endif; ?>
<?php if (!empty($s['head_label'])): ?><div><strong><?= htmlspecialchars($s['head_label']) ?></strong><span>Напор</span></div><?php endif; ?>
<?php if (!empty($s['pressure_label'])): ?><div><strong><?= htmlspecialchars($s['pressure_label']) ?></strong><span>Давление</span></div><?php endif; ?>
</div>
<?php if (!empty($s['analog'])): ?>
<p style="font-size:12px;color:#004F9E;background:#E6F3FA;padding:8px 12px;border-radius:4px;margin-bottom:16px"><?= htmlspecialchars($s['analog']) ?></p>
<?php endif; ?>
<a href="<?= htmlspecialchars($s['page_url']) ?>" class="crv-btn crv-btn--outline" style="width:100%;">Подробнее</a>
</article>
<?php endforeach; ?>
</div>
</div>
</section>

<!-- DOCS -->
<?php if (!empty($docs)): ?>
<section class="crv-docs" id="docs">
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow">Документы</span>
<h2>Каталоги и документация</h2>
<p>Скачайте техническую документацию по категории «<?= htmlspecialchars($categoryLabel) ?>».</p>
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

<!-- CTA -->
<section class="crv-contacts" id="cta">
<div class="crv-container">
<div class="crv-contacts__grid">
<div class="crv-contacts__info">
<h2 class="crv-contacts__title">Подберём оборудование под вашу систему</h2>
<div class="crv-contacts__cards">
<div>
<span class="crv-contacts__card-label">Телефон</span>
<a href="tel:84955809589" class="crv-contacts__card-value">8 495 580-95-89</a>
<p class="crv-contacts__card-note">Круглосуточная техническая поддержка</p>
</div>
<div>
<span class="crv-contacts__card-label">Email</span>
<a href="mailto:moscow@grossen.ru" class="crv-contacts__card-value">moscow@grossen.ru</a>
<p class="crv-contacts__card-note">Запросы на подбор и КП</p>
</div>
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