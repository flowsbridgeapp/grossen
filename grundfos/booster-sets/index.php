<?php
/**
 * Хаб категории: Установки повышения давления
 * Контент берётся из admin/hubs.json (ключ grundfos/booster-sets).
 */
$base_path = '../../';
require_once __DIR__ . '/../../admin/classes/ProductManager.php';
require_once __DIR__ . '/../../admin/classes/DataManager.php';
$pm = new ProductManager();
$dm = new DataManager();

$brandId = 'grundfos';
$categoryKey = 'booster-sets';
$hub = $dm->getHub($brandId, $categoryKey);
$seriesList = $pm->getSeriesByBrandCategory($brandId, $categoryKey);
$apps = $pm->getApplications();

$categoryLabel = 'Установки повышения давления';
foreach ($dm->getBrands() as $b) {
    if ($b['id'] === $brandId) {
        foreach ($b['categories'] ?? array() as $c) {
            if ($c['key'] === $categoryKey) { $categoryLabel = $c['label']; break; }
        }
        break;
    }
}

$page_title = ($hub['hero']['title'] ?? $categoryLabel) . ' | Grossen Group';
$page_description = $hub['hero']['lead'] ?? 'Каталог серий категории ' . $categoryLabel;
$current_page = 'catalog';

require __DIR__ . '/../../header.php';
require __DIR__ . '/../../admin/templates/catalog-hub.php';
require __DIR__ . '/../../footer.php';
?>