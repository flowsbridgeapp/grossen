<?php
/**
 * batch-image-loader.php — распределение изображений по папкам категорий
 * Имена: {brand}_{category_translit}_{series_code}-full.webp
 * php admin/batch-image-loader.php --dry-run
 * php admin/batch-image-loader.php
 */

if (php_sapi_name() !== 'cli') { die("Запуск из командной строки.\n"); }

$root = __DIR__;
$projectRoot = dirname($root);
$sourceDir = $projectRoot . '/downloaded_images';
$productsFile = $root . '/products.json';
$configFile = $root . '/config.json';
$dryRun = in_array('--dry-run', $argv);

if (!is_dir($sourceDir)) { die("❌ Папка не найдена: $sourceDir\n"); }

$products = json_decode(file_get_contents($productsFile), true) ?: array();
$config = json_decode(file_get_contents($configFile), true) ?: array('brands' => array());

// Ручные переопределения: "имя_без_-full.webp" => "id_серии"
$manualMap = array(
    'vandjord_dozirovochnye_nasosy_jbb_kd_gm_gb' => 'jbb',
    'vandjord_tsentrobezhnye_nasosy_mega_plus' => 'mega',
    'vandjord_tsentrobezhnye_nasosy_mega_s' => 'mega',
    'vandjord_vertikal_nye_mnogostupenchatye_crv_crv_n_crv' => 'crv',
    'vandjord_vertikal_nye_mnogostupenchatye_crv_crv_n_crv_n' => 'crv',
);

// 1. Карта категорий (все варианты транслитерации)
$categoryMap = array();
foreach ($config['brands'] as $brand) {
    $brandId = $brand['id'];
    foreach ($brand['categories'] as $cat) {
        $folder = getCategoryFolderName($cat['href'] ?? '');
        if (!$folder) continue;
        foreach (transliterateVariants($cat['label']) as $tr) {
            $categoryMap[$brandId . '_' . $tr] = array(
                'brand_id' => $brandId, 'category_key' => $cat['key'],
                'folder' => $folder, 'label' => $cat['label'],
            );
        }
    }
}

// 2. Карта серий
$seriesMap = array();
foreach ($products['series'] as $s) {
    $seriesMap[($s['brand_id'] ?? '') . '/' . ($s['category_key'] ?? '')][] = $s;
}

// 3. Обработка файлов
$files = glob($sourceDir . '/*.webp');
if (empty($files)) { die("❌ Нет файлов .webp в $sourceDir\n"); }

$copied = 0; $skipped = 0; $notFound = array(); $perCategory = array();
$usedIds = array(); // для суффиксов -2, -3 при дублях серии

echo "📂 Источник: $sourceDir\n📄 Файлов: " . count($files) . "\n";
if ($dryRun) echo "🔍 Режим: DRY RUN\n\n"; else echo "\n";

foreach ($files as $file) {
    $basename = basename($file);
    $name = preg_replace('/-full\.webp$/i', '', $basename);
    $parts = explode('_', $name);
    $brand = $parts[0];

    // Ручное переопределение
    if (isset($manualMap[$name])) {
        $targetId = $manualMap[$name];
        $done = false;
        foreach ($seriesMap as $key => $list) {
            foreach ($list as $s) {
                if (($s['id'] ?? '') === $targetId) {
                    $catInfo = categoryFromSeriesKey($key, $config);
                    if ($catInfo) {
                        placeFile($file, $catInfo, $s, $projectRoot, $dryRun, $copied, $skipped, $perCategory, $usedIds);
                        $done = true; break 2;
                    }
                }
            }
        }
        if ($done) continue;
    }

    $matched = false;
    for ($catLen = count($parts) - 2; $catLen >= 1; $catLen--) {
        $catTranslit = implode('_', array_slice($parts, 1, $catLen));
        $seriesPart = implode('_', array_slice($parts, 1 + $catLen));
        $lookupKey = $brand . '_' . $catTranslit;

        if (isset($categoryMap[$lookupKey])) {
            $catInfo = $categoryMap[$lookupKey];
            $seriesKey = $catInfo['brand_id'] . '/' . $catInfo['category_key'];
            foreach ($seriesMap[$seriesKey] ?? array() as $s) {
                $idNorm = str_replace('-', '_', $s['id'] ?? '');
                $codeNorm = normalizeCode($s['code'] ?? '');
                // совпадение по id, нормализованному коду, или коду без суффиксов
                if ($idNorm === $seriesPart || $codeNorm === $seriesPart || ($s['id'] ?? '') === $seriesPart
                    || strpos($codeNorm, $seriesPart) === 0) {
                    placeFile($file, $catInfo, $s, $projectRoot, $dryRun, $copied, $skipped, $perCategory, $usedIds);
                    $matched = true; break;
                }
            }
            if ($matched) break;
            echo "❓ $basename — категория «{$catInfo['label']}» найдена, серия '$seriesPart' не совпала.\n";
            $avail = array();
            foreach ($seriesMap[$seriesKey] ?? array() as $s) { $avail[] = $s['id'] . ' (' . $s['code'] . ')'; }
            echo "   Доступные: " . implode(', ', $avail) . "\n";
            $notFound[] = $basename; $skipped++; $matched = true; break;
        }
    }
    if (!$matched) { echo "❓ $basename — не найдено соответствие категории (пропуск)\n"; $notFound[] = $basename; $skipped++; }
}

// 4. hero.webp
echo "\n🖼️  hero.webp:\n";
foreach ($perCategory as $catPath => $firstImage) {
    $heroPath = $projectRoot . '/' . $catPath . '/img/hero.webp';
    if (file_exists($heroPath) && !$dryRun) { echo "   ℹ️  $heroPath уже есть\n"; continue; }
    echo "   ✅ $heroPath (копия " . basename($firstImage) . ")\n";
    if (!$dryRun) copy($firstImage, $heroPath);
}

echo "\n" . str_repeat('=', 60) . "\n📊 Скопировано: $copied | Пропущено: $skipped | hero: " . count($perCategory) . "\n";
if ($dryRun) echo "\n🔍 DRY RUN. Применить: php admin/batch-image-loader.php\n"; else echo "\n✅ Готово!\n";

// ==================== Функции ====================
function placeFile($file, $catInfo, $s, $projectRoot, $dryRun, &$copied, &$skipped, &$perCategory, &$usedIds) {
    $catKey = $catInfo['brand_id'] . '/' . $catInfo['folder'];
    $id = $s['id'];
    // суффикс при повторе серии (галерея: mega, mega-2, mega-3)
    if (!isset($usedIds[$catKey][$id])) {
        $usedIds[$catKey][$id] = 1;
        $filename = $id . '.webp';
    } else {
        $usedIds[$catKey][$id]++;
        $filename = $id . '-' . $usedIds[$catKey][$id] . '.webp';
    }
    $destDir = $projectRoot . '/' . $catKey . '/img';
    $destFile = $destDir . '/' . $filename;
    if (!is_dir($destDir) && !$dryRun) mkdir($destDir, 0755, true);
    echo "✅ " . basename($file) . " → {$catKey}/img/$filename\n";
    if (!$dryRun) copy($file, $destFile);
    $copied++;
    if (!isset($perCategory[$catKey])) $perCategory[$catKey] = $destFile;
}

function categoryFromSeriesKey($key, $config) {
    list($b, $c) = explode('/', $key);
    foreach ($config['brands'] as $brand) {
        if ($brand['id'] !== $b) continue;
        foreach ($brand['categories'] as $cat) {
            if ($cat['key'] === $c) return array('brand_id'=>$b,'category_key'=>$c,'folder'=>getCategoryFolderName($cat['href'] ?? ''),'label'=>$cat['label']);
        }
    }
    return null;
}

/** Варианты транслитерации с заглавными кириллическими буквами */
function transliterateVariants($str) {
    $base = array(
        'а'=>'a','А'=>'a','б'=>'b','Б'=>'b','в'=>'v','В'=>'v','г'=>'g','Г'=>'g',
        'д'=>'d','Д'=>'d','е'=>'e','Е'=>'e','ё'=>'yo','Ё'=>'yo','ж'=>'zh','Ж'=>'zh',
        'з'=>'z','З'=>'z','и'=>'i','И'=>'i','й'=>'y','Й'=>'y','к'=>'k','К'=>'k',
        'л'=>'l','Л'=>'l','м'=>'m','М'=>'m','н'=>'n','Н'=>'n','о'=>'o','О'=>'o',
        'п'=>'p','П'=>'p','р'=>'r','Р'=>'r','с'=>'s','С'=>'s','т'=>'t','Т'=>'t',
        'у'=>'u','У'=>'u','ф'=>'f','Ф'=>'f','х'=>'kh','Х'=>'kh','ц'=>'ts','Ц'=>'ts',
        'ч'=>'ch','Ч'=>'ch','ш'=>'sh','Ш'=>'sh','щ'=>'shch','Щ'=>'shch',
        'ы'=>'y','Ы'=>'y','э'=>'e','Э'=>'e',
    );
    $chars = preg_split('//u', (string)$str, -1, PREG_SPLIT_NO_EMPTY);
    $variants = array('' => '');
    foreach ($chars as $ch) {
        $newVariants = array();
        foreach ($variants as $cur => $_) {
            if (isset($base[$ch])) { $newVariants[$cur . $base[$ch]] = 1; }
            elseif ($ch === 'я' || $ch === 'Я') { $newVariants[$cur . 'ya'] = 1; $newVariants[$cur . 'ja'] = 1; }
            elseif ($ch === 'ю' || $ch === 'Ю') { $newVariants[$cur . 'yu'] = 1; $newVariants[$cur . 'ju'] = 1; }
            elseif ($ch === 'ь' || $ch === 'Ь' || $ch === 'ъ' || $ch === 'Ъ') { $newVariants[$cur] = 1; $newVariants[$cur . '_'] = 1; }
            elseif (preg_match('/[a-zA-Z0-9]/', $ch)) { $newVariants[$cur . strtolower($ch)] = 1; }
            elseif ($ch === ' ' || $ch === '-') { $newVariants[$cur . '_'] = 1; }
        }
        $variants = array_combine(array_keys($newVariants), array_keys($newVariants));
    }
    $out = array();
    foreach (array_keys($variants) as $v) {
        $v = trim(preg_replace('/_+/', '_', $v), '_');
        if ($v !== '') $out[] = $v;
    }
    return array_unique($out);
}

function normalizeCode($code) {
    $code = strtolower($code);
    $code = str_replace('+', ' plus ', $code);
    $code = preg_replace('/[^a-z0-9]+/', '_', $code);
    return trim($code, '_');
}

function getCategoryFolderName($href) {
    if (empty($href)) return null;
    $parts = explode('/', rtrim($href, '/'));
    return count($parts) >= 2 ? $parts[count($parts) - 2] : null;
}