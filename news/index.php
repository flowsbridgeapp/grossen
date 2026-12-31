<?php
/* ============================================================
   news/index.php — список новостей
   Grossen Grupp
   ------------------------------------------------------------
   Шаг 4: разметка под news.css (эстетика referral).
   ============================================================ */

$base_path = '../';

$page_title       = 'Новости и события Grossen Grupp';
$page_description = 'Корпоративные новости, анонсы, релизы и события компании Grossen Grupp.';
$current_page     = 'news';

if (in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true)) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}

require_once __DIR__ . '/lib.php';

/* --- Данные --- */
$newsFile = __DIR__ . '/data/news.json';
$newsRaw  = news_load_data($newsFile);
if (empty($newsRaw)) {
    die('Не удалось загрузить новости. Файл: ' . htmlspecialchars($newsFile));
}

$newsAll = news_normalize_all($newsRaw);

/* --- Годы для чипов --- */
$yearsAll = [];
foreach ($newsAll as $item) {
    $yearsAll[$item['year']] = true;
}
$yearsAll = array_keys($yearsAll);
rsort($yearsAll);

/* --- Фильтры из GET --- */
$activeYear = isset($_GET['year']) ? (int)$_GET['year'] : 0;
$query      = trim((string)($_GET['q'] ?? ''));
$queryLower = function_exists('mb_strtolower') ? mb_strtolower($query) : strtolower($query);

/* --- Фильтрация --- */
$filtered = [];
foreach ($newsAll as $item) {
    if ($activeYear && $item['year'] !== $activeYear) continue;

    if ($queryLower !== '') {
        $haystack = $item['title'] . ' ' . $item['full_text'];
        $haystack = function_exists('mb_strtolower') ? mb_strtolower($haystack) : strtolower($haystack);
        if (strpos($haystack, $queryLower) === false) continue;
    }
    $filtered[] = $item;
}
$totalFound = count($filtered);

/* --- Пагинация --- */
$perPage    = 12;
$totalPages = max(1, (int)ceil($totalFound / $perPage));
$page       = isset($_GET['page']) ? max(1, min($totalPages, (int)$_GET['page'])) : 1;
$offset     = ($page - 1) * $perPage;
$pageItems  = array_slice($filtered, $offset, $perPage);

/* --- Базовые параметры URL для сохранения фильтров --- */
$baseParams = [];
if ($activeYear) $baseParams['year'] = $activeYear;
if ($query !== '') $baseParams['q'] = $query;

$extra_head = '<link rel="stylesheet" href="css/news.css?v=2">';

require __DIR__ . '/../header.php';
?>

<!-- ХЛЕБНЫЕ КРОШКИ -->
<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <div class="breadcrumbs__inner">
        <a href="<?= $base_path ?>index.php">Главная</a>
        <span class="breadcrumbs__sep">/</span>
        <span class="breadcrumbs__current">Новости</span>
    </div>
</nav>

<div class="news-page">

    <!-- ============================================================
         HERO
         ============================================================ -->
    <section class="news-hero">
        <div class="news-container">
            <div class="news-hero__inner">
                <span class="news-hero__eyebrow">Новости</span>
                <h1 class="news-hero__title">Новости и события Grossen Grupp</h1>
                <p class="news-hero__lead">
                    Корпоративные события, релизы, технические материалы и анонсы.
                    Всё, что происходит в Grossen Grupp и вокруг отрасли насосного оборудования.
                </p>
            </div>
        </div>
    </section>

    <!-- ============================================================
         ФИЛЬТРЫ
         ============================================================ -->
    <section class="news-filters">
        <div class="news-container">
            <div class="news-filters__row">

                <div class="news-filters__chips">
                    <a href="<?= htmlspecialchars(news_build_url($baseParams, ['year' => null, 'page' => null])) ?>"
                       class="news-chip<?= $activeYear === 0 ? ' is-active' : '' ?>">Все</a>
                    <?php foreach ($yearsAll as $y): ?>
                        <a href="<?= htmlspecialchars(news_build_url($baseParams, ['year' => $y, 'page' => null])) ?>"
                           class="news-chip<?= $activeYear === $y ? ' is-active' : '' ?>"><?= (int)$y ?></a>
                    <?php endforeach; ?>
                </div>

                <form method="get" action="index.php" class="news-filters__search">
                    <?php if ($activeYear): ?>
                        <input type="hidden" name="year" value="<?= (int)$activeYear ?>">
                    <?php endif; ?>
                    <input type="text" name="q" class="news-search"
                           value="<?= htmlspecialchars($query) ?>"
                           placeholder="Поиск по новостям…">
                    <button type="submit" class="news-search-btn">Найти</button>
                    <?php if ($query !== ''): ?>
                        <a href="<?= htmlspecialchars(news_build_url($baseParams, ['q' => null, 'page' => null])) ?>"
                           class="news-search-reset">Сброс</a>
                    <?php endif; ?>
                </form>

            </div>
        </div>
    </section>

    <!-- ============================================================
         СПИСОК
         ============================================================ -->
    <section class="news-list">
        <div class="news-container">

            <div class="news-meta">
                <span class="news-meta__count">
                    Найдено: <strong><?= (int)$totalFound ?></strong>
                    <?php
                    $word = 'новостей';
                    $n = $totalFound % 100;
                    $n1 = $n % 10;
                    if ($n < 11 || $n > 19) {
                        if ($n1 === 1) $word = 'новость';
                        elseif ($n1 >= 2 && $n1 <= 4) $word = 'новости';
                    }
                    echo $word;
                    ?>
                </span>
            </div>

            <?php if (empty($pageItems)): ?>
                <div class="news-empty" style="margin-top: 24px;">
                    <h2 class="news-empty__title">Ничего не найдено</h2>
                    <p class="news-empty__text">Попробуйте изменить параметры фильтра или сбросить поиск.</p>
                    <a href="index.php" class="news-btn news-btn--primary">Показать все новости</a>
                </div>
            <?php else: ?>
                <div class="news-grid" style="margin-top: 24px;">
                    <?php foreach ($pageItems as $item): ?>
                        <a href="detail.php?id=<?= (int)$item['id'] ?>" class="news-card">
                            <div class="news-card__media<?= $item['has_image'] ? '' : ' news-card__media--empty' ?>">
                            <?php if ($item['has_image']): ?>
                                <img src="<?= htmlspecialchars($item['image_thumb'] ?: $item['image_url']) ?>"
                                    alt="<?= htmlspecialchars($item['title']) ?>"
                                         loading="lazy">
                                <?php else: ?>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path d="M21 15l-5-5L5 21"/>
                                    </svg>
                                <?php endif; ?>
                            </div>

                            <div class="news-card__body">
                                <div class="news-card__date"><?= htmlspecialchars($item['date_human']) ?></div>
                                <h3 class="news-card__title"><?= htmlspecialchars($item['title']) ?></h3>
                                <p class="news-card__excerpt"><?= htmlspecialchars($item['excerpt']) ?></p>
                                <span class="news-card__link">
                                    Читать
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <?php
                    /* Компактная пагинация: 1 … 4 5 [6] 7 8 … N */
                    $range = [];
                    $show = 5;
                    $half = (int)floor($show / 2);
                    $start = max(1, $page - $half);
                    $end   = min($totalPages, $start + $show - 1);
                    if ($end - $start + 1 < $show) {
                        $start = max(1, $end - $show + 1);
                    }
                    ?>
                    <nav class="news-pagination" aria-label="Навигация по страницам">
                        <?php if ($page > 1): ?>
                            <a href="<?= htmlspecialchars(news_build_url($baseParams, ['page' => $page - 1])) ?>"
                               class="news-pagination__item" aria-label="Предыдущая">←</a>
                        <?php endif; ?>

                        <?php if ($start > 1): ?>
                            <a href="<?= htmlspecialchars(news_build_url($baseParams, ['page' => 1])) ?>"
                               class="news-pagination__item">1</a>
                            <?php if ($start > 2): ?>
                                <span class="news-pagination__dots">…</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($i = $start; $i <= $end; $i++): ?>
                            <a href="<?= htmlspecialchars(news_build_url($baseParams, ['page' => $i])) ?>"
                               class="news-pagination__item<?= $i === $page ? ' is-active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>

                        <?php if ($end < $totalPages): ?>
                            <?php if ($end < $totalPages - 1): ?>
                                <span class="news-pagination__dots">…</span>
                            <?php endif; ?>
                            <a href="<?= htmlspecialchars(news_build_url($baseParams, ['page' => $totalPages])) ?>"
                               class="news-pagination__item"><?= $totalPages ?></a>
                        <?php endif; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="<?= htmlspecialchars(news_build_url($baseParams, ['page' => $page + 1])) ?>"
                               class="news-pagination__item" aria-label="Следующая">→</a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </section>

</div>

<?php require __DIR__ . '/../footer.php'; ?>