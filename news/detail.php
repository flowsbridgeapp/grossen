<?php
/* ============================================================
   news/detail.php — детальная страница новости
   Grossen Group
   ------------------------------------------------------------
   Открывается по адресу detail.php?id=N
   ============================================================ */

$base_path = '../';

if (in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true)) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}

require_once __DIR__ . '/lib.php';

/* --- Данные --- */
$newsFile = __DIR__ . '/data/news.json';
$newsRaw  = news_load_data($newsFile);
$newsAll  = news_normalize_all($newsRaw);

$total = count($newsAll);

/* --- Поиск нужной новости --- */
$targetId = isset($_GET['id']) ? (int)$_GET['id'] : -1;

$currentItem = null;
$currentIdx  = null;
foreach ($newsAll as $i => $item) {
    if ((int)$item['id'] === $targetId) {
        $currentItem = $item;
        $currentIdx  = $i;
        break;
    }
}

/* ============================================================
   404
   ============================================================ */
if ($currentItem === null) {
    http_response_code(404);
    $page_title       = 'Новость не найдена — Grossen Group';
    $page_description = 'Запрашиваемая новость не найдена.';
    $current_page     = 'news';
    $extra_head       = '<link rel="stylesheet" href="css/news.css?v=1">';
    require __DIR__ . '/../header.php';
    ?>
    <div class="news-page">
        <div class="news-container">
            <div class="news-404">
                <div class="news-404__code">404</div>
                <h1 class="news-404__title">Новость не найдена</h1>
                <p class="news-404__text">
                    Возможно, ссылка устарела или содержит опечатку.
                    Загляните в список всех новостей — там есть свежие материалы.
                </p>
                <a href="index.php" class="news-btn news-btn--primary">← Все новости</a>
            </div>
        </div>
    </div>
    <?php
    require __DIR__ . '/../footer.php';
    exit;
}

/* --- Родственные (соседние) новости --- */
$related = [];
if ($currentIdx !== null) {
    $candidates = [];
    if ($currentIdx > 0)        $candidates[] = $newsAll[$currentIdx - 1];
    if ($currentIdx < $total-1) $candidates[] = $newsAll[$currentIdx + 1];
    if ($currentIdx > 1)        $candidates[] = $newsAll[$currentIdx - 2];
    if ($currentIdx < $total-2) $candidates[] = $newsAll[$currentIdx + 2];
    $related = array_slice($candidates, 0, 3);
}

/* --- SEO --- */
$page_title       = $currentItem['title'] . ' — Новости Grossen Group';
$page_description = news_excerpt($currentItem['full_text'], 160);
$current_page     = 'news';
$extra_head       = '<link rel="stylesheet" href="css/news.css?v=1">';

require __DIR__ . '/../header.php';
?>

<!-- ХЛЕБНЫЕ КРОШКИ — единый сквозной элемент -->
<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <div class="breadcrumbs__inner">
        <a href="<?= $base_path ?>index.php">Главная</a>
        <span class="breadcrumbs__sep">/</span>
        <a href="index.php">Новости</a>
        <span class="breadcrumbs__sep">/</span>
        <span class="breadcrumbs__current"><?= htmlspecialchars(news_excerpt($currentItem['title'], 60)) ?></span>
    </div>
</nav>

<div class="news-detail">

    <!-- ============================================================
         ШАПКА + МЕДИА + КОНТЕНТ
         ============================================================ -->
    <section class="news-detail__top">
        <div class="news-container">

            <div class="news-detail__back">
                <a href="index.php" class="news-detail__back-link">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    Все новости
                </a>
            </div>

            <header class="news-detail__header">
                <div class="news-detail__date"><?= htmlspecialchars($currentItem['date_human']) ?></div>
                <h1 class="news-detail__title"><?= htmlspecialchars($currentItem['title']) ?></h1>
            </header>

            <!-- Медиа -->
            <?php if ($currentItem['has_image']): ?>
                <div class="news-detail__media">
                    <img src="<?= htmlspecialchars($currentItem['image_url']) ?>"
                         alt="<?= htmlspecialchars($currentItem['title']) ?>"
                         loading="lazy">
                </div>
            <?php else: ?>
                <div class="news-detail__media--empty">
                    <div class="news-detail__media--empty-inner">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <path d="M21 15l-5-5L5 21"/>
                        </svg>
                        <span>Изображение отсутствует</span>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Контент -->
            <div class="news-detail__content">
                <?php
                /* Разбиваем текст по двойному \n на абзацы */
                $paragraphs = preg_split('/\n\s*\n/u', $currentItem['full_text']);
                foreach ($paragraphs as $p):
                    $p = trim($p);
                    if ($p === '') continue;
                ?>
                    <p><?= nl2br(htmlspecialchars($p)) ?></p>
                <?php endforeach; ?>
            </div>

            <!-- Источник -->
            <?php if ($currentItem['source_url'] !== ''): ?>
                <div class="news-detail__source">
                    Источник:
                    <a href="<?= htmlspecialchars($currentItem['source_url']) ?>" target="_blank" rel="noopener">
                        <?= htmlspecialchars($currentItem['source_url']) ?>
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <!-- ============================================================
         ДРУГИЕ НОВОСТИ
         ============================================================ -->
    <?php if (!empty($related)): ?>
        <section class="news-related">
            <div class="news-container">
                <div class="news-related__head">
                    <h2 class="news-related__title">Другие новости</h2>
                </div>

                <div class="news-related__grid">
                    <?php foreach ($related as $r): ?>
                        <a href="detail.php?id=<?= (int)$r['id'] ?>" class="news-card">
                            <div class="news-card__media<?= $r['has_image'] ? '' : ' news-card__media--empty' ?>">
                                <?php if ($r['has_image']): ?>
                                    <img src="<?= htmlspecialchars($r['image_thumb'] ?: $r['image_url']) ?>"
                                         alt="<?= htmlspecialchars($r['title']) ?>"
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
                                <div class="news-card__date"><?= htmlspecialchars($r['date_human']) ?></div>
                                <h3 class="news-card__title"><?= htmlspecialchars($r['title']) ?></h3>
                                <span class="news-card__link">
                                    Читать
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div>

<?php require __DIR__ . '/../footer.php'; ?>