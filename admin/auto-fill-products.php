<?php
/**
 * auto-fill-products.php — автозаполнение полей серий продукции
 * 
 * Запускается ОДИН РАЗ через браузер:
 * http://127.0.0.1:8081/admin/auto-fill-products.php
 * 
 * Что делает:
 * 1. Дополняет справочник applications недостающими id из серий
 * 2. Создаёт категории в config.json для брендов с импортированными сериями
 * 3. Генерирует page_url для серий с заполненным category_key
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/classes/ProductManager.php';
require_once __DIR__ . '/classes/DataManager.php';

$pm = new ProductManager();
$dm = new DataManager();

// Если уже выполнен — не запускать повторно
if (isset($_GET['done'])) {
    echo "<h1>✅ Автозаполнение завершено</h1>";
    echo "<p><a href='?action=products'>← Вернуться в админку</a></p>";
    exit;
}

$results = array();

/* ============================================================
1. ДОПОЛНЕНИЕ СПРАВОЧНИКА APPLICATIONS
============================================================ */
$results[] = "<h2>1. Дополнение справочника «Применение»</h2>";

// Собираем все application id из серий
$allAppIds = array();
foreach ($pm->getSeries() as $s) {
    foreach ($s['applications'] ?? array() as $aid) {
        if ($aid !== '') $allAppIds[$aid] = true;
    }
}

// Словарь названий для известных применений (если нет в справочнике — добавим)
$appLabels = array(
    'water-supply'       => 'Водоснабжение',
    'heating'            => 'Теплоснабжение и отопление',
    'cooling'            => 'Холодоснабжение',
    'drainage'           => 'Водоотведение и КНС',
    'firefighting'       => 'Пожаротушение',
    'industrial'         => 'Промышленные процессы',
    'chemical'           => 'Химические реагенты',
    'irrigation'         => 'Ирригация',
    'drinking-water'     => 'Питьевая вода',
    'pressure-boosting'  => 'Повышение давления',
    'hot-water'          => 'Горячее водоснабжение',
    'air-conditioning'   => 'Кондиционирование',
    'sewage'             => 'Канализация',
    'wastewater'         => 'Сточные воды',
    'municipal'          => 'Коммунальное хозяйство',
    'water-treatment'    => 'Водоподготовка',
    'washing'            => 'Мойка и очистка',
    'temperature-control'=> 'Температурный контроль',
    'machine-tool'       => 'Станочное оборудование',
);

$addedApps = 0;
foreach ($allAppIds as $aid => $_) {
    if (!$pm->getApplication($aid)) {
        $label = $appLabels[$aid] ?? ucfirst(str_replace('-', ' ', $aid));
        if ($pm->addApplication($aid, $label)) {
            $results[] = "<p style='color:green'>✓ Добавлено применение: <code>{$aid}</code> → {$label}</p>";
            $addedApps++;
        }
    } else {
        $results[] = "<p style='color:#888'>· Применение <code>{$aid}</code> уже есть</p>";
    }
}
$results[] = "<p><strong>Итого добавлено применений: {$addedApps}</strong></p>";

/* ============================================================
2. СОЗДАНИЕ КАТЕГОРИЙ В CONFIG.JSON ДЛЯ НОВЫХ БРЕНДОВ
============================================================ */
$results[] = "<h2>2. Создание категорий в config.json</h2>";

// Собираем уникальные (brand_id, category_key) пары из серий
$brandCats = array();
foreach ($pm->getSeries() as $s) {
    $bid = $s['brand_id'] ?? '';
    $ck  = $s['category_key'] ?? '';
    if ($bid !== '' && $ck !== '') {
        if (!isset($brandCats[$bid])) $brandCats[$bid] = array();
        $brandCats[$bid][$ck] = $s['name'] ?? $ck;
    }
}

$createdCats = 0;
foreach ($brandCats as $bid => $cats) {
    $brand = $dm->getBrand($bid);
    if (!$brand) {
        $results[] = "<p style='color:orange'>⚠ Бренд '{$bid}' не найден в config.json — категории не созданы</p>";
        continue;
    }
    
    $existingKeys = array();
    foreach ($brand['categories'] ?? array() as $c) {
        $existingKeys[$c['key']] = true;
    }
    
    foreach ($cats as $ck => $name) {
        if (isset($existingKeys[$ck])) {
            $results[] = "<p style='color:#888'>· Категория '{$ck}' у бренда '{$bid}' уже есть</p>";
            continue;
        }
        
        // Создаём категорию
        $href = $bid . '/' . $ck . '/index.php';
        if ($dm->addCategory($bid, $ck, $name, $href)) {
            // Создаём папку на диске
            $root = realpath(__DIR__ . '/..');
            $dir = $root . '/' . $bid . '/' . $ck;
            if (!is_dir($dir)) @mkdir($dir, 0755, true);
            $imgDir = $dir . '/img';
            if (!is_dir($imgDir)) @mkdir($imgDir, 0755, true);
            
            $results[] = "<p style='color:green'>✓ Создана категория: <code>{$bid}/{$ck}</code> — {$name}</p>";
            $createdCats++;
        } else {
            $results[] = "<p style='color:red'>✗ Ошибка создания категории '{$ck}' у бренда '{$bid}'</p>";
        }
    }
}
$results[] = "<p><strong>Итого создано категорий: {$createdCats}</strong></p>";

/* ============================================================
3. ГЕНЕРАЦИЯ PAGE_URL
============================================================ */
$results[] = "<h2>3. Генерация page_url</h2>";

$updatedUrls = 0;
foreach ($pm->getSeries() as $s) {
    $id  = $s['id'] ?? '';
    $bid = $s['brand_id'] ?? '';
    $ck  = $s['category_key'] ?? '';
    $url = $s['page_url'] ?? '';
    
    if ($id === '' || $ck === '') continue;
    if ($url !== '') {
        $results[] = "<p style='color:#888'>· Серия '{$id}': page_url уже заполнен</p>";
        continue;
    }
    
    // Генерируем page_url
    $newUrl = $bid . '/' . $ck . '/';
    $pm->updateSeries($id, array('page_url' => $newUrl));
    $results[] = "<p style='color:green'>✓ Серия '{$id}': page_url = <code>{$newUrl}</code></p>";
    $updatedUrls++;
}
$results[] = "<p><strong>Итого обновлено page_url: {$updatedUrls}</strong></p>";

/* ============================================================
ИТОГ
============================================================ */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Автозаполнение продукции</title>
<style>
body { font-family: -apple-system, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 20px; line-height: 1.6; }
h1 { color: #004F9E; }
h2 { color: #333; margin-top: 30px; border-bottom: 1px solid #e5e5e5; padding-bottom: 8px; }
code { background: #f4f7f9; padding: 2px 6px; border-radius: 3px; font-size: 13px; }
.btn { display: inline-block; padding: 12px 24px; background: #004F9E; color: #fff; text-decoration: none; border-radius: 4px; margin-top: 20px; }
.btn:hover { background: #003d7a; }
</style>
</head>
<body>
<h1>🔄 Автозаполнение продукции</h1>
<p>Скрипт выполнил следующие действия:</p>
<?php foreach ($results as $r) echo $r; ?>

<h2>Итог</h2>
<ul>
<li>Добавлено применений в справочник: <strong><?= $addedApps ?></strong></li>
<li>Создано категорий в config.json: <strong><?= $createdCats ?></strong></li>
<li>Сгенерировано page_url: <strong><?= $updatedUrls ?></strong></li>
</ul>

<p>⚠️ <strong>Внимание:</strong> category_key у серий с пустым значением не заполнялся автоматически — это требует ручной привязки к категориям.</p>

<a href="?action=products" class="btn">← Вернуться в админку</a>
<a href="?done=1" class="btn" style="background:#6c757d">Завершить (не запускать повторно)</a>
</body>
</html>