<?php
/**
 * regroup-products.php — перегруппировка серий по типам оборудования
 * 
 * Что делает:
 * 1. Создаёт групповые категории в config.json для Grundfos, RIDAN, SHINHOO
 * 2. Обновляет category_key у серий (с индивидуального на групповой)
 * 3. Пересчитывает page_url по новым категориям
 * 
 * Запуск: http://127.0.0.1:8081/admin/regroup-products.php
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/classes/ProductManager.php';
require_once __DIR__ . '/classes/DataManager.php';

$pm = new ProductManager();
$dm = new DataManager();
$root = realpath(__DIR__ . '/..');

if (isset($_GET['done'])) {
    echo "<h1>✅ Перегруппировка завершена</h1>";
    echo "<p><a href='?action=products'>← В админку</a></p>";
    exit;
}

// ===== КАРТЫ ГРУПП =====
$maps = [
    'grundfos' => [
        'vertical-multi'    => ['cr','cre','cri','crie','crn','crne','crt','crte'],
        'inline-single'     => ['tp','tpd','tped','tpe2','tpe3'],
        'end-suction'       => ['nb','nbe','nbg','nbge','nk','nke','nkg','nkge'],
        'horizontal-multi'  => ['cm','cme','ls','lsv'],
        'circulators'       => ['magna3','magna1','up','ups-100','ups-200','upsd','alpha1-l','alpha2','alpha2-l','alpha2-n','alpha3'],
        'semi-submersible'  => ['mtr','mtre','spk','mth','mta','mts'],
        'booster-sets'      => ['hydro-mpc','hydro-multi','bm'],
        'firefighting'      => ['hydro-en','hydro-mx','fire-nkf','fire-hsef'],
        'dosing'            => ['dda','ddc','dde','dme','dmx','dmh'],
        'submersible'       => ['sq','sqe','sqflex','unilift','dp','ef','seg','sl','se','s','sololift2','multilift'],
    ],
    'ridan' => [
        'centrifugal' => ['rv','rmv','rmvi','rh','rhk','rmhi'],
        'circulators' => ['rw','rwe'],
        'drainage'    => ['rd','drainage-kit'],
    ],
    'shinhoo' => [
        'circulators' => ['shinhoo-mega','shinhoo-mega-s','shinhoo-mega-plus','shinhoo-basic'],
    ],
];

// Названия групп
$groupLabels = [
    'vertical-multi'    => 'Вертикальные многоступенчатые',
    'inline-single'     => 'Одноступенчатые «ин-лайн»',
    'end-suction'       => 'Консольные и консольно-моноблочные',
    'horizontal-multi'  => 'Горизонтальные многоступенчатые',
    'circulators'       => 'Циркуляционные насосы',
    'semi-submersible'  => 'Полупогружные насосы',
    'booster-sets'      => 'Установки повышения давления',
    'firefighting'      => 'Насосные установки пожаротушения',
    'dosing'            => 'Дозировочные насосы',
    'submersible'       => 'Погружные и канализационные',
    'centrifugal'       => 'Центробежные насосы',
    'drainage'          => 'Дренажные насосы',
];

// Обратная карта: id серии → group_key
$reverseMap = [];
foreach ($maps as $brandId => $groups) {
    foreach ($groups as $groupKey => $seriesIds) {
        foreach ($seriesIds as $sid) {
            $reverseMap[$sid] = ['brand' => $brandId, 'group' => $groupKey];
        }
    }
}

// ===== ШАГ 1: Создаём групповые категории в config.json =====
echo "<h2>1. Создание групповых категорий</h2>";
$createdCats = 0;

foreach ($maps as $brandId => $groups) {
    $brand = $dm->getBrand($brandId);
    if (!$brand) { echo "<p style='color:red'>⚠ Бренд '{$brandId}' не найден</p>"; continue; }
    
    foreach ($groups as $groupKey => $seriesIds) {
        // Проверяем, есть ли уже такая категория
        $exists = false;
        foreach ($brand['categories'] ?? [] as $c) {
            if ($c['key'] === $groupKey) { $exists = true; break; }
        }
        
        if (!$exists) {
            $label = $groupLabels[$groupKey] ?? ucfirst($groupKey);
            $href = $brandId . '/' . $groupKey . '/index.php';
            if ($dm->addCategory($brandId, $groupKey, $label, $href)) {
                // Создаём папку на диске
                $dir = $root . '/' . $brandId . '/' . $groupKey;
                if (!is_dir($dir)) @mkdir($dir, 0755, true);
                $imgDir = $dir . '/img';
                if (!is_dir($imgDir)) @mkdir($imgDir, 0755, true);
                echo "<p style='color:green'>✓ {$brandId}/{$groupKey} — {$label}</p>";
                $createdCats++;
            } else {
                echo "<p style='color:red'>✗ Ошибка создания {$brandId}/{$groupKey}</p>";
            }
        } else {
            echo "<p style='color:#888'>· {$brandId}/{$groupKey} уже есть</p>";
        }
    }
}
echo "<p><strong>Создано категорий: {$createdCats}</strong></p>";

// ===== ШАГ 2: Обновляем category_key у серий =====
echo "<h2>2. Обновление category_key у серий</h2>";
$updatedSeries = 0;

foreach ($pm->getSeries() as $s) {
    $sid = $s['id'] ?? '';
    if (!isset($reverseMap[$sid])) continue;
    
    $newGroup = $reverseMap[$sid]['group'];
    $newBrand = $reverseMap[$sid]['brand'];
    
    if ($s['category_key'] === $newGroup) continue; // уже правильно
    
    $pm->updateSeries($sid, [
        'category_key' => $newGroup,
        'page_url'     => $newBrand . '/' . $newGroup . '/',
    ]);
    echo "<p style='color:#004F9E'>→ {$s['code']}: {$s['category_key']} → {$newGroup}</p>";
    $updatedSeries++;
}
echo "<p><strong>Обновлено серий: {$updatedSeries}</strong></p>";

// ===== ШАГ 3: Удаляем старые индивидуальные категории =====
echo "<h2>3. Очистка старых индивидуальных категорий</h2>";
$deletedCats = 0;

foreach ($maps as $brandId => $groups) {
    $brand = $dm->getBrand($brandId);
    if (!$brand) continue;
    
    // Собираем все групповые ключи этого бренда
    $keepKeys = array_keys($groups);
    // Добавляем уже существующие "soon" категории, если есть
    foreach ($brand['categories'] ?? [] as $c) {
        if (strpos($c['key'], '-soon') !== false) $keepKeys[] = $c['key'];
    }
    
    foreach ($brand['categories'] ?? [] as $c) {
        if (in_array($c['key'], $keepKeys, true)) continue;
        
        // Удаляем категорию
        $dm->deleteCategory($brandId, $c['key']);
        
        // Удаляем папку, если она пуста
        $dir = $root . '/' . $brandId . '/' . $c['key'];
        if (is_dir($dir)) {
            $files = glob($dir . '/*');
            if (empty($files)) @rmdir($dir);
        }
        
        echo "<p style='color:#b45309'>✗ Удалена категория {$brandId}/{$c['key']}</p>";
        $deletedCats++;
    }
}
echo "<p><strong>Удалено категорий: {$deletedCats}</strong></p>";

?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Перегруппировка продукции</title>
<style>
body { font-family: -apple-system, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 20px; line-height: 1.6; }
h1 { color: #004F9E; }
h2 { color: #333; margin-top: 30px; border-bottom: 1px solid #e5e5e5; padding-bottom: 8px; }
code { background: #f4f7f9; padding: 2px 6px; border-radius: 3px; font-size: 13px; }
.btn { display: inline-block; padding: 12px 24px; background: #004F9E; color: #fff; text-decoration: none; border-radius: 4px; margin-top: 20px; }
</style>
</head>
<body>
<h1>🔄 Перегруппировка продукции</h1>
<p>Скрипт выполнил перегруппировку серий по типам оборудования.</p>

<h2>Итог</h2>
<ul>
<li>Создано групповых категорий: <strong><?= $createdCats ?></strong></li>
<li>Обновлено серий: <strong><?= $updatedSeries ?></strong></li>
<li>Удалено старых категорий: <strong><?= $deletedCats ?></strong></li>
</ul>

<p>⚠️ <strong>Важно:</strong> После перегруппировки нужно:</p>
<ol>
<li>Проверить мега-меню — должны отображаться группы, а не все серии</li>
<li>Запустить <code>generate-pages.php</code> для создания новых страниц</li>
<li>Проверить, что старые индивидуальные страницы не остались</li>
</ol>

<a href="?action=products" class="btn">← В админку</a>
<a href="?done=1" class="btn" style="background:#6c757d">Завершить</a>
</body>
</html>