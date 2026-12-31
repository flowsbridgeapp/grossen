<?php
/**
 * generate-pages.php — массовая генерация страниц серий продукции
 *
 * Запуск: http://127.0.0.1:8081/admin/generate-pages.php
 *
 * Логика:
 * 1. Читает products.json и config.json
 * 2. Группирует серии по page_url
 * 3. Если для page_url несколько серий → генерирует страницу-хаб
 * 4. Если одна серия → генерирует карточку серии
 * 5. Создаёт папки и подпапку img/ при необходимости
 * 6. Существующие файлы НЕ перезаписывает
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/classes/ProductManager.php';
require_once __DIR__ . '/classes/DataManager.php';

$pm = new ProductManager();
$dm = new DataManager();
$root = realpath(__DIR__ . '/..');

if (isset($_GET['done'])) {
    echo "<h1>Генерация завершена</h1>";
    echo "<p><a href='?action=products'>Вернуться в админку</a></p>";
    exit;
}

$results = array();
$created = 0;
$skipped = 0;
$errors = 0;
$dirsCreated = 0;
$hubCount = 0;
$cardCount = 0;

/* ---------- Группировка серий по page_url ---------- */
$urlGroups = array();
foreach ($pm->getSeries() as $s) {
    $url = $s['page_url'] ?? '';
    if ($url === '' || ($s['id'] ?? '') === '') continue;
    if (!isset($urlGroups[$url])) $urlGroups[$url] = array();
    $urlGroups[$url][] = $s;
}

/* ---------- Шаблон: карточка одной серии ---------- */
$templateCard = <<<'PHP'
<?php
/**
 * {CODE} - {NAME}
 * Автогенерировано generate-pages.php
 */
require_once __DIR__ . '/../../admin/classes/ProductManager.php';
$pm = new ProductManager();

$series = $pm->getSeriesById('{SERIES_ID}');
$apps = $pm->getApplications();
$app_labels = array();
if ($series) {
    foreach ($series['applications'] ?? array() as $app_id) {
        foreach ($apps as $a) {
            if ($a['id'] === $app_id) { $app_labels[] = $a['label']; break; }
        }
    }
}

$page_title = $series ? ($series['name'] . ' ' . $series['code'] . ' | GROSSEN GROUP') : 'Страница серии';
$page_description = $series ? $series['name'] : '';
$current_page = 'catalog';
$base_path = '../../';

require __DIR__ . '/../../header.php';
?>

<nav class="breadcrumbs" aria-label="Хлебные крошки" style="padding:20px 0;background:#f8f9fa">
<div style="max-width:1200px;margin:0 auto;padding:0 20px">
<a href="<?= $base_path ?>index.php" style="color:#004F9E;text-decoration:none">Главная</a>
<span style="margin:0 8px;color:#888">/</span>
<a href="<?= $base_path ?>vandjord-catalog.php" style="color:#004F9E;text-decoration:none">Продукция</a>
<span style="margin:0 8px;color:#888">/</span>
<span style="color:#555"><?= $series ? htmlspecialchars($series['code']) : '' ?></span>
</div>
</nav>

<section style="padding:60px 0;background:linear-gradient(135deg,#f8f9fa 0%,#e9ecef 100%)">
<div style="max-width:1200px;margin:0 auto;padding:0 20px">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:center">
<div>
<div style="display:inline-block;padding:6px 12px;background:#004F9E;color:#fff;border-radius:4px;font-size:12px;margin-bottom:16px">Официальный дистрибьютор</div>
<h1 style="font-size:42px;margin:0 0 16px;color:#1a1a1b"><?= $series ? htmlspecialchars($series['name']) : 'Название серии' ?><span style="display:block;font-size:24px;color:#004F9E;margin-top:8px"><?= $series ? htmlspecialchars($series['code']) : '' ?></span></h1>
<p style="font-size:18px;color:#555;margin-bottom:24px"><?= $series && !empty($series['analog']) ? htmlspecialchars($series['analog']) . '.' : '' ?></p>
<a href="#cta" style="display:inline-block;padding:14px 28px;background:#004F9E;color:#fff;text-decoration:none;border-radius:4px;font-weight:600">Получить КП за 15 минут</a>
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:32px">
<?php if ($series && !empty($series['flow_label'])): ?><div style="text-align:center"><strong style="display:block;font-size:20px;color:#004F9E"><?= htmlspecialchars($series['flow_label']) ?></strong><span style="font-size:12px;color:#888">Расход</span></div><?php endif; ?>
<?php if ($series && !empty($series['head_label'])): ?><div style="text-align:center"><strong style="display:block;font-size:20px;color:#004F9E"><?= htmlspecialchars($series['head_label']) ?></strong><span style="font-size:12px;color:#888">Напор</span></div><?php endif; ?>
<?php if ($series && !empty($series['pressure_label'])): ?><div style="text-align:center"><strong style="display:block;font-size:20px;color:#004F9E"><?= htmlspecialchars($series['pressure_label']) ?></strong><span style="font-size:12px;color:#888">Давление</span></div><?php endif; ?>
<?php if ($series && !empty($series['temp_range'])): ?><div style="text-align:center"><strong style="display:block;font-size:20px;color:#004F9E"><?= htmlspecialchars($series['temp_range']) ?></strong><span style="font-size:12px;color:#888">Температура</span></div><?php endif; ?>
</div>
</div>
<div style="text-align:center"><img src="img/hero.webp" alt="<?= $series ? htmlspecialchars($series['name']) : '' ?>" style="max-width:100%;height:auto;border-radius:8px"><p style="font-size:12px;color:#888;margin-top:8px">Изображение серии</p></div>
</div>
</div>
</section>

<section style="padding:60px 0">
<div style="max-width:1200px;margin:0 auto;padding:0 20px">
<span style="display:block;color:#004F9E;font-size:12px;font-weight:600;text-transform:uppercase;margin-bottom:8px">Обзор серии</span>
<h2 style="font-size:32px;margin:0 0 24px">Инженерное решение для промышленных систем</h2>
<p style="font-size:18px;color:#555;margin-bottom:24px"><?= $series ? htmlspecialchars($series['name']) : '' ?> - высокоэффективное оборудование для различных областей применения.</p>
<?php if (!empty($app_labels)): ?>
<div style="display:flex;flex-wrap:wrap;gap:8px"><?php foreach ($app_labels as $label): ?><span style="padding:8px 16px;background:#e6f0fb;color:#004F9E;border-radius:4px;font-size:14px"><?= htmlspecialchars($label) ?></span><?php endforeach; ?></div>
<?php endif; ?>
</div>
</section>

<section style="padding:60px 0;background:#f8f9fa">
<div style="max-width:1200px;margin:0 auto;padding:0 20px">
<span style="display:block;color:#004F9E;font-size:12px;font-weight:600;text-transform:uppercase;margin-bottom:8px">Фотогалерея</span>
<h2 style="font-size:32px;margin:0 0 24px">Внешний вид и конструкция</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:16px">
<?php $img_dir = __DIR__ . '/img'; if (is_dir($img_dir)) { $images = glob($img_dir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE); foreach ($images as $i => $img): $img_name = basename($img); ?>
<div style="border:1px solid #e5e5e5;border-radius:8px;overflow:hidden;background:#fff"><img src="img/<?= htmlspecialchars($img_name) ?>" alt="<?= $series ? htmlspecialchars($series['name']) : '' ?>" style="width:100%;height:200px;object-fit:cover"><div style="padding:12px;font-size:12px;color:#888">Фото <?= $i + 1 ?></div></div>
<?php endforeach; } else { ?><p style="color:#888">Изображения не загружены</p><?php } ?>
</div>
</div>
</section>

<?php if ($series && !empty($series['specs'])): ?>
<section style="padding:60px 0">
<div style="max-width:1200px;margin:0 auto;padding:0 20px">
<span style="display:block;color:#004F9E;font-size:12px;font-weight:600;text-transform:uppercase;margin-bottom:8px">Технические характеристики</span>
<h2 style="font-size:32px;margin:0 0 24px">Спецификация оборудования</h2>
<?php foreach ($series['specs'] as $group): ?>
<h3 style="font-size:20px;margin:24px 0 16px;color:#1a1a1b"><?= htmlspecialchars($group['group']) ?></h3>
<table style="width:100%;border-collapse:collapse;margin-bottom:24px"><tbody><?php foreach ($group['items'] as $item): ?>
<tr style="border-bottom:1px solid #e5e5e5"><td style="padding:12px 16px;font-weight:600;color:#555"><?= htmlspecialchars($item['label']) ?></td><td style="padding:12px 16px;color:#1a1a1b"><?= htmlspecialchars($item['value']) ?></td></tr>
<?php endforeach; ?></tbody></table>
<?php endforeach; ?>
</div>
</section>
<?php endif; ?>

<section style="padding:60px 0;background:#f8f9fa">
<div style="max-width:1200px;margin:0 auto;padding:0 20px">
<span style="display:block;color:#004F9E;font-size:12px;font-weight:600;text-transform:uppercase;margin-bottom:8px">Модельный ряд</span>
<h2 style="font-size:32px;margin:0 0 24px">Типовые исполнения</h2>
<p style="color:#888">Модели будут добавлены вручную.</p>
</div>
</section>

<section id="cta" style="padding:60px 0;background:#004F9E;color:#fff">
<div style="max-width:1200px;margin:0 auto;padding:0 20px">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:40px">
<div><h2 style="font-size:32px;margin:0 0 16px">Подберём оборудование под вашу систему</h2>
<div style="margin-top:24px">
<div style="margin-bottom:16px"><span style="display:block;font-size:12px;color:rgba(255,255,255,0.7);margin-bottom:4px">Телефон</span><a href="tel:84955809589" style="color:#fff;font-size:20px;text-decoration:none">8 495 580-95-89</a></div>
<div><span style="display:block;font-size:12px;color:rgba(255,255,255,0.7);margin-bottom:4px">Email</span><a href="mailto:moscow@grossen.ru" style="color:#fff;font-size:20px;text-decoration:none">moscow@grossen.ru</a></div>
</div></div>
<div><h3 style="font-size:24px;margin:0 0 16px">Получить консультацию</h3>
<form onsubmit="event.preventDefault(); this.querySelector('button[type=submit]').textContent='Заявка отправлена';">
<input type="text" placeholder="Ваше имя" required style="width:100%;padding:12px;margin-bottom:12px;border:none;border-radius:4px">
<input type="tel" placeholder="Телефон" required style="width:100%;padding:12px;margin-bottom:12px;border:none;border-radius:4px">
<button type="submit" style="width:100%;padding:14px;background:#fff;color:#004F9E;border:none;border-radius:4px;font-weight:600;cursor:pointer">Отправить заявку</button>
</form></div>
</div>
</div>
</section>

<?php require __DIR__ . '/../../footer.php'; ?>
PHP;

/* ---------- Шаблон: хаб категории ---------- */
$templateHub = <<<'PHP'
<?php
/**
 * Хаб категории: {CATEGORY_LABEL}
 * Автогенерировано generate-pages.php
 */
require_once __DIR__ . '/../../admin/classes/ProductManager.php';
require_once __DIR__ . '/../../admin/classes/DataManager.php';
$pm = new ProductManager();
$dm = new DataManager();

$brandId = '{BRAND_ID}';
$categoryKey = '{CATEGORY_KEY}';
$category = null;
foreach ($dm->getBrands() as $b) {
    if ($b['id'] === $brandId) {
        foreach ($b['categories'] ?? array() as $c) {
            if ($c['key'] === $categoryKey) { $category = $c; break; }
        }
        break;
    }
}

$seriesList = $pm->getSeriesByBrandCategory($brandId, $categoryKey);
$apps = $pm->getApplications();
$categoryLabel = $category ? $category['label'] : 'Категория';

$page_title = $categoryLabel . ' | GROSSEN GROUP';
$page_description = 'Каталог серий категории ' . $categoryLabel;
$current_page = 'catalog';
$base_path = '../../';

require __DIR__ . '/../../header.php';
require __DIR__ . '/../../admin/templates/catalog-hub.php';
require __DIR__ . '/../../footer.php';
?>
PHP;

/* ---------- Основной цикл ---------- */
foreach ($urlGroups as $pageUrl => $seriesGroup) {
    $filePath = $root . '/' . rtrim($pageUrl, '/') . '/index.php';
    $dir = dirname($filePath);

    if (file_exists($filePath)) {
        $results[] = "<p style='color:#888'>· <code>{$pageUrl}</code> — файл уже существует, пропуск</p>";
        $skipped++;
        continue;
    }

    if (!is_dir($dir)) {
        if (!@mkdir($dir, 0755, true)) {
            $results[] = "<p style='color:red'>✗ <code>{$pageUrl}</code> — не удалось создать папку</p>";
            $errors++;
            continue;
        }
        $dirsCreated++;
    }

    $imgDir = $dir . '/img';
    if (!is_dir($imgDir)) @mkdir($imgDir, 0755, true);

    $isHub = count($seriesGroup) > 1;

    if ($isHub) {
        $firstSeries = $seriesGroup[0];
        $brandId = $firstSeries['brand_id'] ?? '';
        $categoryKey = $firstSeries['category_key'] ?? '';

        $categoryLabel = $categoryKey;
        foreach ($dm->getBrands() as $b) {
            if ($b['id'] === $brandId) {
                foreach ($b['categories'] ?? array() as $c) {
                    if ($c['key'] === $categoryKey) { $categoryLabel = $c['label']; break; }
                }
                break;
            }
        }

        $content = str_replace(
            array('{BRAND_ID}', '{CATEGORY_KEY}', '{CATEGORY_LABEL}'),
            array($brandId, $categoryKey, htmlspecialchars($categoryLabel, ENT_QUOTES)),
            $templateHub
        );
        $results[] = "<p style='color:green'>✓ ХАБ <code>{$pageUrl}</code> — " . count($seriesGroup) . " серий, категория: {$categoryLabel}</p>";
        $hubCount++;
    } else {
        $s = $seriesGroup[0];
        $content = str_replace(
            array('{SERIES_ID}', '{CODE}', '{NAME}'),
            array($s['id'], htmlspecialchars($s['code'], ENT_QUOTES), htmlspecialchars($s['name'], ENT_QUOTES)),
            $templateCard
        );
        $results[] = "<p style='color:green'>✓ КАРТОЧКА <code>{$pageUrl}</code> — {$s['code']}</p>";
        $cardCount++;
    }

    if (file_put_contents($filePath, $content)) {
        $created++;
    } else {
        $results[] = "<p style='color:red'>✗ Ошибка записи <code>{$pageUrl}</code></p>";
        $errors++;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Генерация страниц</title>
<style>
body { font-family: -apple-system, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 20px; line-height: 1.6; }
h1 { color: #004F9E; }
h2 { color: #333; margin-top: 30px; border-bottom: 1px solid #e5e5e5; padding-bottom: 8px; }
code { background: #f4f7f9; padding: 2px 6px; border-radius: 3px; font-size: 13px; }
.btn { display: inline-block; padding: 12px 24px; background: #004F9E; color: #fff; text-decoration: none; border-radius: 4px; margin-top: 20px; }
</style>
</head>
<body>
<h1>Генерация страниц серий</h1>
<p>Обработано уникальных page_url: <?= count($urlGroups) ?></p>
<?php foreach ($results as $r) echo $r; ?>

<h2>Итог</h2>
<ul>
<li>Создано страниц: <strong><?= $created ?></strong></li>
<li>Из них хабов: <strong><?= $hubCount ?></strong>, карточек: <strong><?= $cardCount ?></strong></li>
<li>Создано папок: <strong><?= $dirsCreated ?></strong></li>
<li>Пропущено (уже есть): <strong><?= $skipped ?></strong></li>
<li>Ошибок: <strong><?= $errors ?></strong></li>
</ul>

<a href="?action=products" class="btn">В админку</a>
<a href="?done=1" class="btn" style="background:#6c757d">Завершить</a>
</body>
</html>