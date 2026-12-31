<?php
/**
 * Хаб категории: Горизонтальные многоступенчатые
 * Контент берётся из admin/hubs.json (ключ grundfos/horizontal-multi).
 */
$base_path = '../../';
require_once __DIR__ . '/../../admin/classes/ProductManager.php';
require_once __DIR__ . '/../../admin/classes/DataManager.php';
$pm = new ProductManager();
$dm = new DataManager();

$brandId = 'grundfos';
$categoryKey = 'horizontal-multi';
$hub = $dm->getHub($brandId, $categoryKey);
$seriesList = $pm->getSeriesByBrandCategory($brandId, $categoryKey);
$apps = $pm->getApplications();

$categoryLabel = 'Горизонтальные многоступенчатые';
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