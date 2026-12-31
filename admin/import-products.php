<?php
/**
 * import-products.php — импорт данных из JSON-файлов производителей
 * 
 * Использование:
 * php admin/import-products.php
 * 
 * Или через браузер: http://127.0.0.1:8081/admin/import-products.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$root = __DIR__;
$productsFile = $root . '/products.json';

// Читаем текущий products.json
$products = json_decode(file_get_contents($productsFile), true);
if (!$products) {
    die("Ошибка чтения products.json\n");
}

$originalCount = count($products['series']);
echo "Текущее количество серий: {$originalCount}\n";

// Маппинг файлов → brand_id
$importFiles = array(
    'grundfos_pumps.json' => 'grundfos',
    'ridan_pumps.json' => 'ridan',
    'shinhoo_pumps.json' => 'shinhoo',
);

foreach ($importFiles as $file => $brandId) {
    $filePath = $root . '/' . $file;
    if (!file_exists($filePath)) {
        echo "⚠ Файл {$file} не найден, пропускаем\n";
        continue;
    }
    
    echo "\n=== Импорт {$file} (бренд: {$brandId}) ===\n";
    
    $data = json_decode(file_get_contents($filePath), true);
    if (!$data) {
        echo "⚠ Ошибка чтения {$file}\n";
        continue;
    }
    
    $imported = 0;
    foreach ($data as $item) {
        // Нормализуем структуру
        $series = array(
            'id' => strtolower(preg_replace('/[^a-zA-Z0-9_\-]/', '-', $item['id'] ?? $item['code'] ?? '')),
            'code' => $item['code'] ?? $item['id'] ?? '',
            'name' => $item['name'] ?? $item['title'] ?? '',
            'brand_id' => $brandId,
            'category_key' => $item['category_key'] ?? '',
            'equipment_type' => $item['equipment_type'] ?? 'centrifugal',
            'equipment_category' => $item['equipment_category'] ?? 'pumps',
            'applications' => $item['applications'] ?? array(),
            'in_stock' => !empty($item['in_stock']),
            'flow_max' => $item['flow_max'] ?? null,
            'flow_label' => $item['flow_label'] ?? '',
            'head_max' => $item['head_max'] ?? null,
            'head_label' => $item['head_label'] ?? '',
            'pressure_max' => $item['pressure_max'] ?? null,
            'pressure_label' => $item['pressure_label'] ?? '',
            'temp_range' => $item['temp_range'] ?? '',
            'analog' => $item['analog'] ?? '',
            'page_url' => $item['page_url'] ?? '',
            'specs' => $item['specs'] ?? array(),
        );
        
        // Проверяем, нет ли уже такой серии
        $exists = false;
        foreach ($products['series'] as $existing) {
            if ($existing['id'] === $series['id']) {
                $exists = true;
                break;
            }
        }
        
        if ($exists) {
            echo "  ⚠ Серия '{$series['id']}' уже существует, пропускаем\n";
            continue;
        }
        
        $products['series'][] = $series;
        $imported++;
        echo "  ✓ Добавлена: {$series['code']} — {$series['name']}\n";
    }
    
    echo "Импортировано: {$imported} серий\n";
}

// Сохраняем
$flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
if (file_put_contents($productsFile, json_encode($products, $flags))) {
    echo "\n✓ products.json обновлён\n";
    echo "Всего серий: " . count($products['series']) . " (было: {$originalCount})\n";
} else {
    echo "\n✗ Ошибка записи products.json\n";
}