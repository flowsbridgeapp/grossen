<?php
/**
 * Хаб категории: Горизонтальные многоступенчатые
 * Автогенерировано generate-pages.php
 */
require_once __DIR__ . '/../../admin/classes/ProductManager.php';
require_once __DIR__ . '/../../admin/classes/DataManager.php';
$pm = new ProductManager();
$dm = new DataManager();

$brandId = 'grundfos';
$categoryKey = 'horizontal-multi';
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