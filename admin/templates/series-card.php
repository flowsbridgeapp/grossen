<?php
/**
 * series-card.php — шаблон карточки серии
 * Используется для генерации страниц категорий.
 * 
 * Переменные:
 * $series — данные серии из products.json
 * $brand — данные бренда из config.json
 * $category — данные категории из config.json
 * $base_path — путь к корню сайта
 */

$code = $series['code'] ?? '';
$name = $series['name'] ?? '';
$flow_label = $series['flow_label'] ?? '';
$head_label = $series['head_label'] ?? '';
$pressure_label = $series['pressure_label'] ?? '';
$temp_range = $series['temp_range'] ?? '';
$analog = $series['analog'] ?? '';
$page_url = $series['page_url'] ?? '';

// Получаем применения
$apps = $pm->getApplications();
$app_labels = array();
foreach ($series['applications'] ?? array() as $app_id) {
    foreach ($apps as $a) {
        if ($a['id'] === $app_id) { $app_labels[] = $a['label']; break; }
    }
}
?>
<?php require __DIR__ . '/../../header.php'; ?>

<!-- ХЛЕБНЫЕ КРОШКИ -->
<nav class="breadcrumbs" aria-label="Хлебные крошки">
<div class="breadcrumbs__inner">
<a href="<?= $base_path ?>index.php">Главная</a>
<span class="breadcrumbs__sep">/</span>
<a href="<?= $base_path ?>vandjord-catalog.php">Продукция</a>
<span class="breadcrumbs__sep">/</span>
<span class="breadcrumbs__current"><?= htmlspecialchars($code) ?></span>
</div>
</nav>

<!-- HERO -->
<section class="crv-hero">
<div class="crv-container">
<div class="crv-hero__grid">
<div class="crv-hero__inner">
<div class="crv-hero__badge">
<span class="crv-hero__badge-dot"></span>
Официальный дистрибьютор Vandjord
</div>
<h1 class="crv-hero__title">
<?= htmlspecialchars($name) ?> <span><?= htmlspecialchars($code) ?></span>
</h1>
<p class="crv-hero__lead">
Ин-лайн насосы для водоснабжения, теплоснабжения и промышленности.
Высокое давление, компактная установка, двигатели IE2/IE3.
<?php if ($analog): ?><?= htmlspecialchars($analog) ?>.<?php endif; ?>
</p>
<div class="crv-hero__actions">
<a href="#cta" class="crv-btn crv-btn--primary">
Получить КП за 15 минут
<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
</a>
</div>
<div class="crv-hero__facts">
<?php if ($flow_label): ?><div class="crv-hero__fact"><strong><?= htmlspecialchars($flow_label) ?></strong><span>Расход</span></div><?php endif; ?>
<?php if ($head_label): ?><div class="crv-hero__fact"><strong><?= htmlspecialchars($head_label) ?></strong><span>Напор</span></div><?php endif; ?>
<?php if ($pressure_label): ?><div class="crv-hero__fact"><strong><?= htmlspecialchars($pressure_label) ?></strong><span>Давление</span></div><?php endif; ?>
<?php if ($temp_range): ?><div class="crv-hero__fact"><strong><?= htmlspecialchars($temp_range) ?></strong><span>Температура</span></div><?php endif; ?>
</div>
</div>
<div class="crv-hero__visual">
<div class="crv-hero__visual-img">
<img src="img/CRV_series-full.webp" alt="<?= htmlspecialchars($name) ?>">
</div>
<p class="crv-hero__visual-caption">Насос <?= htmlspecialchars($code) ?></p>
</div>
</div>
</div>
</section>

<!-- OVERVIEW -->
<section class="crv-overview" id="overview">
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow">Обзор серии</span>
<h2>Инженерное решение для систем с ограниченным пространством</h2>
</div>
<div class="crv-overview__inner">
<p class="crv-overview__lead">
<?= htmlspecialchars($name) ?> — вертикальный центробежный насос с многоступенчатым механизмом,
обеспечивающий высокое давление и превосходную производительность.
</p>
<?php if (!empty($app_labels)): ?>
<div class="crv-overview__tags">
<?php foreach ($app_labels as $label): ?>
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
<h2>Внешний вид и конструкция</h2>
</div>
<div class="crv-gallery__grid">
<?php
$img_dir = __DIR__ . '/img';
if (is_dir($img_dir)) {
    $images = glob($img_dir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
    foreach ($images as $i => $img):
        $img_name = basename($img);
?>
<div class="crv-gallery__item">
<div class="crv-gallery__media">
<img src="img/<?= htmlspecialchars($img_name) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy">
</div>
<div class="crv-gallery__caption">Фото <?= $i + 1 ?></div>
</div>
<?php endforeach; } ?>
</div>
</div>
</section>

<!-- MODELS — хардкод -->
<section class="crv-models" id="models">
<div class="crv-container">
<div class="crv-section-head">
<span class="crv-eyebrow">Модельный ряд</span>
<h2>Типовые исполнения</h2>
</div>
<div class="crv-models__grid">
<!-- Здесь будет хардкод моделей для каждой серии -->
<p>Модели будут добавлены вручную.</p>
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
</div>
<div>
<span class="crv-contacts__card-label">Email</span>
<a href="mailto:moscow@grossen.ru" class="crv-contacts__card-value">moscow@grossen.ru</a>
</div>
</div>
</div>
<div class="crv-contacts__form-wrap">
<h3 class="crv-contacts__form-title">Получить консультацию</h3>
<form class="crv-contacts__form" onsubmit="event.preventDefault(); this.querySelector('button[type=submit]').textContent='Заявка отправлена';">
<input type="text" placeholder="Ваше имя" class="crv-contacts__input" required>
<input type="tel" placeholder="Телефон" class="crv-contacts__input" required>
<button type="submit" class="crv-contacts__submit">Отправить заявку</button>
</form>
</div>
</div>
</div>
</section>

<?php require __DIR__ . '/../../footer.php'; ?>