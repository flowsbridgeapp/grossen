<?php
error_reporting(E_ALL); ini_set('display_errors', 1);
require_once __DIR__ . '/classes/ProductManager.php';
require_once __DIR__ . '/classes/DataManager.php';
$pm = new ProductManager();
$dm = new DataManager();

// 1. Точечный фикс: вернуть Vandjord Hydro MX в свою группу
$pm->updateSeries('hydro-mx', ['category_key' => 'ustanovki']);

// 2. Карта brand/key -> href из config.json
$map = [];
foreach ($dm->getBrands() as $b) {
    foreach ($b['categories'] ?? [] as $c) {
        if (($c['key'] ?? '') !== '') $map[$b['id']][$c['key']] = $c['href'] ?? null;
    }
}

$changed = 0;
foreach ($pm->getSeries() as $s) {
    $bid = $s['brand_id'] ?? '';
    $ck  = $s['category_key'] ?? '';
    if ($ck === '') continue;
    $href = $map[$bid][$ck] ?? null;
    $new = $href ? rtrim(str_replace('\\','/',dirname($href)),'/') . '/' : $bid . '/' . $ck . '/';
    if ($new !== ($s['page_url'] ?? '')) {
        $pm->updateSeries($s['id'], ['page_url' => $new]);
        echo "✓ {$s['code']}: {$s['page_url']} → {$new}<br>";
        $changed++;
    }
}
echo "<hr>Обновлено: {$changed}. <a href='?action=products'>В админку</a>";