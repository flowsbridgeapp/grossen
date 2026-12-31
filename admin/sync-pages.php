<?php
/**
 * sync-pages.php — синхронизация pages.json с файловой системой + products.json + config.json
 *
 * Запуск: http://127.0.0.1:8081/admin/sync-pages.php
 *
 * Логика определения типа страницы:
 *   1 серия на URL            -> series-card,  id = id серии
 *   несколько серий на URL    -> catalog-hub,  id = {brand}-{category_key}
 *   {brand}/index.php         -> catalog-hub,  id = {brand}-catalog
 *   живой файл без меты       -> default,      id = из пути
 *
 * Файлы страниц НЕ изменяются — правится только pages.json.
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/classes/ProductManager.php';
require_once __DIR__ . '/classes/DataManager.php';

$pm = new ProductManager();
$dm = new DataManager();
$root = realpath(__DIR__ . '/..');

if (isset($_GET['done'])) {
    echo "<h1>Синхронизация завершена</h1>";
    echo "<p><a href='?action=pages'>← К страницам</a></p>";
    exit;
}

/* ---------- 1. Текущий pages.json ---------- */
$pagesFile = $root . '/admin/pages.json';
$pages = [];
if (file_exists($pagesFile)) {
    $pages = json_decode(file_get_contents($pagesFile), true) ?: [];
}
$pagesByPath = [];
foreach ($pages as $p) { $pagesByPath[$p['path']] = $p; }

/* ---------- 2. Группировка серий по page_url ---------- */
$seriesByUrl = [];
foreach ($pm->getSeries() as $s) {
    $url = $s['page_url'] ?? '';
    if ($url === '') continue;
    $path = rtrim($url, '/') . '/index.php';
    if (!isset($seriesByUrl[$path])) $seriesByUrl[$path] = [];
    $seriesByUrl[$path][] = $s;
}

/* ---------- 3. Категории из config.json (для названий хабов) ---------- */
$configFile = $root . '/admin/config.json';
$config = file_exists($configFile) ? (json_decode(file_get_contents($configFile), true) ?: []) : [];
$categoriesByUrl = [];
foreach ($config['brands'] ?? [] as $b) {
    foreach ($b['categories'] ?? [] as $c) {
        $href = $c['href'] ?? null;
        if (!$href) continue;
        $categoriesByUrl[$href] = [
            'brand_id' => $b['id'], 'category_key' => $c['key'], 'label' => $c['label'],
        ];
    }
}

/* ---------- 4. Карта метаданных ---------- */
$metaMap = [];
foreach ($seriesByUrl as $path => $list) {
    $cat = $categoriesByUrl[$path] ?? null;
    $count = count($list);
    if ($count === 1) {
        $s = $list[0];
        $metaMap[$path] = [
            'id' => $s['id'],
            'title' => trim($s['name'] . ' ' . $s['code']),
            'description' => $s['name'],
            'template_id' => 'series-card',
            'current_page' => 'catalog',
            'brand_id' => $s['brand_id'] ?? '',
            'category_key' => $s['category_key'] ?? '',
        ];
    } else {
        $s0 = $list[0];
        $bid = $cat['brand_id'] ?? ($s0['brand_id'] ?? '');
        $ck  = $cat['category_key'] ?? ($s0['category_key'] ?? '');
        $metaMap[$path] = [
            'id' => $bid . '-' . $ck,
            'title' => $cat['label'] ?? trim($s0['name'] . ' ' . $s0['code']),
            'description' => 'Категория: ' . ($cat['label'] ?? $ck),
            'template_id' => 'catalog-hub',
            'current_page' => 'catalog',
            'brand_id' => $bid,
            'category_key' => $ck,
        ];
    }
}

/* ---------- 5. Сканирование файловой системы ---------- */
function scanPhpFiles(string $dir, string $root): array {
    $out = [];
    if (!is_dir($dir)) return $out;
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($it as $f) {
        if ($f->isFile() && strtolower($f->getExtension()) === 'php') {
            $out[] = ltrim(str_replace($root, '', $f->getPathname()), '/\\');
        }
    }
    return $out;
}
$foundFiles = scanPhpFiles($root, $root);

/* ---------- 6. Фильтр «что считать страницей» ---------- */
function isPageFile(string $rel): bool {
    if (strpos($rel, 'admin/') === 0) return false;
    $rootExclude = ['header.php','footer.php','helpers.php','settings-loader.php',
        'mega-menu-data.php','mega-menu-data_old.php','header_old.php','footer_old.php','index_old.php'];
    if (in_array($rel, $rootExclude, true)) return false;
    if (strpos($rel, '_old.php') !== false) return false;
    if (strpos($rel, 'lib.php') !== false) return false;
    foreach (['api/','questionnaire/','css/','js/','img/','documents/','assets/','data/','rehau/','referral/setup_color/'] as $d) {
        if (strpos($rel, $d) !== false) return false;
    }
    return true;
}

/* ---------- 7. Сборка ---------- */
$newPages = [];
$added = $updated = $kept = 0;
$report = [];
$usedIds = [];

foreach ($foundFiles as $rel) {
    if (!isPageFile($rel)) continue;

    $meta = $metaMap[$rel] ?? null;

    // Спец-случай: {brand}/index.php -> {brand}-catalog
    if (!$meta && preg_match('#^([a-z0-9\-]+)/index\.php$#', $rel, $m)) {
        $brand = null;
        foreach ($dm->getBrands() as $b) { if ($b['id'] === $m[1]) { $brand = $b; break; } }
        if ($brand) {
            $meta = [
                'id' => $m[1] . '-catalog',
                'title' => $brand['label'] . ' — каталог',
                'description' => 'Каталог оборудования ' . $brand['label'],
                'template_id' => 'catalog-hub',
                'current_page' => 'catalog',
                'brand_id' => $m[1],
                'category_key' => null,
            ];
        }
    }

    if (isset($pagesByPath[$rel])) {
    $existing = $pagesByPath[$rel];
    if ($meta) {
        $existing['id'] = $meta['id'];  // ← ДОБАВИТЬ ЭТУ СТРОКУ
        $existing['title'] = $meta['title'];
        $existing['description'] = $meta['description'];
        $existing['template_id'] = $meta['template_id'];
        $existing['brand_id'] = $meta['brand_id'] ?? $existing['brand_id'] ?? null;
        $existing['category_key'] = $meta['category_key'] ?? $existing['category_key'] ?? null;
        $updated++;
            $report[] = "<p style='color:#004F9E'>↻ <code>{$rel}</code> → {$meta['title']} ({$meta['template_id']})</p>";
        } else { $kept++; }
        $newPages[] = $existing;
        unset($pagesByPath[$rel]);
    } else {
        if ($meta) {
            $id = $meta['id']; $base = $id; $c = 1;
            while (in_array($id, $usedIds, true)) { $id = $base . '-' . $c++; }
            $usedIds[] = $id;
            $newPages[] = array_merge(['id'=>$id,'path'=>$rel,'created_at'=>date('Y-m-d H:i:s')], $meta);
            $added++;
            $report[] = "<p style='color:green'>+ <code>{$rel}</code> → {$meta['title']} ({$meta['template_id']})</p>";
        } else {
            $id = trim(preg_replace('/[^a-zA-Z0-9_\-]/','-', str_replace(['/','.php'],['-',''],$rel)),'-');
            $base = $id; $c = 1;
            while (in_array($id, $usedIds, true)) { $id = $base . '-' . $c++; }
            $usedIds[] = $id;
            $newPages[] = ['id'=>$id,'title'=>ucfirst(str_replace('-',' ',$id)),'description'=>'',
                'path'=>$rel,'template_id'=>'default','current_page'=>'','brand_id'=>null,
                'category_key'=>null,'created_at'=>date('Y-m-d H:i:s')];
            $added++;
            $report[] = "<p style='color:#888'>+ (без меты) <code>{$rel}</code></p>";
        }
    }
}

file_put_contents($pagesFile, json_encode($newPages, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
?>
<!DOCTYPE html>
<html lang="ru"><head><meta charset="UTF-8"><title>Синхронизация</title>
<style>body{font-family:-apple-system,sans-serif;max-width:900px;margin:40px auto;padding:0 20px;line-height:1.6}
h1{color:#004F9E}code{background:#f4f7f9;padding:2px 6px;border-radius:3px;font-size:13px}
.btn{display:inline-block;padding:12px 24px;background:#004F9E;color:#fff;text-decoration:none;border-radius:4px;margin-top:20px}</style>
</head><body>
<h1>Синхронизация страниц</h1>
<?= implode("\n",$report) ?>
<h2>Итог</h2>
<ul><li>Добавлено: <strong><?= $added ?></strong></li>
<li>Обновлено: <strong><?= $updated ?></strong></li>
<li>Без изменений: <strong><?= $kept ?></strong></li>
<li>Всего в pages.json: <strong><?= count($newPages) ?></strong></li></ul>
<a href="?action=pages" class="btn">← К страницам</a>
<a href="?done=1" class="btn" style="background:#6c757d">Завершить</a>
</body></html>