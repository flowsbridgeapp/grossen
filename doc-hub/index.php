<?php
/* ============================================================
   doc-hub/doc-hub.php — База документов (DOC-хаб)
   ------------------------------------------------------------
   Расположение: /doc-hub/doc-hub.php
   ============================================================ */

$base_path = '../';
$current_page = 'doc-hub';
$page_title       = 'База документов — Grossen Grupp';
$page_description = 'Скачать каталоги насосного оборудования, опросные листы, сертификаты, реквизиты и образцы договоров.';

/* ============================================================
ДАННЫЕ (Массив документов) — читаются из admin/doc-hub.json
Fallback — встроенный хардкод, если JSON недоступен.
============================================================ */
$docHubJson = __DIR__ . '/../admin/doc-hub.json';
$docCategories = array();
if (file_exists($docHubJson)) {
    $decoded = json_decode(file_get_contents($docHubJson), true);
    if (is_array($decoded) && isset($decoded['categories'])) {
        $docCategories = $decoded['categories'];
    }
}
// Форматирование размера файла
if (!function_exists('dh_size')) {
    function dh_size($bytes) {
        if ($bytes <= 0) return '';
        $units = array('Б','КБ','МБ','ГБ');
        $i = (int)floor(log($bytes, 1024));
        if ($i >= count($units)) $i = count($units) - 1;
        return round($bytes / pow(1024, $i), 1) . ' ' . $units[$i];
    }
}
// Fallback на хардкод, если JSON пуст
if (empty($docCategories)) {
    $docCategories = array(
        array('id'=>'catalogs','title'=>'Каталоги оборудования','docs'=>array()),
        array('id'=>'questionnaires','title'=>'Опросные листы','docs'=>array()),
        array('id'=>'certificates','title'=>'Сертификаты и разрешения','docs'=>array()),
        array('id'=>'company','title'=>'Реквизиты и договоры','docs'=>array()),
    );
}

/* ============================================================
   ПОДКЛЮЧЕНИЕ СТИЛЕЙ
   ============================================================ */
$extra_head  = '<link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">';
$extra_head .= '<link rel="stylesheet" href="css/doc-hub.css?v=1.0">';

require __DIR__ . '/../header.php';
?>

<!-- ХЛЕБНЫЕ КРОШКИ -->
<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <div class="breadcrumbs__inner">
        <a href="<?= $base_path ?>index.php">Главная</a>
        <span class="breadcrumbs__sep">/</span>
        <span class="breadcrumbs__current">База документов</span>
    </div>
</nav>

<main class="doc-hub-page">
    <div class="container">
        
        <!-- ЗАГОЛОВОК -->
        <div class="doc-hub-header">
            <span class="doc-hub-eyebrow">Документация</span>
            <h1 class="doc-hub-title">База документов Grossen Grupp</h1>
            <p class="doc-hub-lead">Все необходимые материалы для проектировщиков, снабженцев и партнеров: каталоги оборудования, опросные листы, сертификаты и реквизиты.</p>
        </div>

        <!-- ПАНЕЛЬ ПОИСКА И ФИЛЬТРОВ -->
        <div class="doc-hub-toolbar">
            <div class="doc-hub-search">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="docSearch" placeholder="Поиск по названию документа...">
            </div>
            <div class="doc-hub-filters" id="docFilters">
                <button class="doc-filter-btn is-active" data-filter="all">Все документы</button>
                <?php foreach ($docCategories as $cat): ?>
                    <button class="doc-filter-btn" data-filter="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['title']) ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- СЕТКА ДОКУМЕНТОВ -->
        <div class="doc-hub-grid" id="docGrid">
            <?php foreach ($docCategories as $cat): ?>
                <div class="doc-category" data-category="<?= $cat['id'] ?>">
                    <div class="doc-category__header">
                        <h2 class="doc-category__title"><?= htmlspecialchars($cat['title']) ?></h2>
                        <span class="doc-category__count"><?= count($cat['docs']) ?> файла(ов)</span>
                    </div>
                    <ul class="doc-list">
                        <?php foreach ($cat['docs'] as $doc): ?>
                            <?php
$docFile = basename($doc['file']);
$docPath = __DIR__ . '/docs/' . $docFile;
$docType = isset($doc['type']) ? $doc['type'] : strtolower(pathinfo($docFile, PATHINFO_EXTENSION));
$docSize = is_file($docPath) ? dh_size(filesize($docPath)) : '';
$docUrl  = 'docs/' . $docFile;
?>
<li class="doc-item">
<div class="doc-item__info">
<span class="doc-item__type doc-item__type--<?= htmlspecialchars($docType) ?>"><?= strtoupper(htmlspecialchars($docType)) ?></span>
<div class="doc-item__meta">
<span class="doc-item__name"><?= htmlspecialchars($doc['name']) ?></span>
<span class="doc-item__size"><?= htmlspecialchars($docSize) ?></span>
</div>
</div>
<a href="<?= htmlspecialchars($docUrl) ?>" class="doc-item__download" download title="Скачать файл">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>
                                    </svg>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Заглушка, если ничего не найдено -->
        <div class="doc-hub-empty" id="docEmpty" style="display: none;">
            <p>По вашему запросу ничего не найдено.</p>
            <button onclick="document.getElementById('docSearch').value=''; document.getElementById('docSearch').dispatchEvent(new Event('input'));">Сбросить поиск</button>
        </div>

    </div>
</main>

<?php
$extra_scripts = '<script src="js/doc-hub.js?v=1.0"></script>';
require __DIR__ . '/../footer.php';
?>