<?php
/* ============================================================
   objects/index.php — «Готовые объекты» Grossen Group
   Версия: 1.0
   ============================================================ */

$base_path    = '../';
$current_page = 'objects';

/* ---------- Загрузка данных ---------- */
$dataFile = __DIR__ . '/data/objects.json';
if (!file_exists($dataFile)) {
    die('Файл данных не найден');
}
$data = json_decode(file_get_contents($dataFile), true);
if (!$data || !isset($data['cases'])) {
    die('Ошибка загрузки данных');
}

$cases     = $data['cases'];
$stats     = $data['stats'];
$addresses = $data['address_lists'] ?? [];
$clients   = $data['clients'] ?? [];

/* ---------- Категории для фильтра ---------- */
$categories = [];
foreach ($cases as $case) {
    $cat = $case['category'] ?? 'Другое';
    $categories[$cat] = ($categories[$cat] ?? 0) + 1;
}
ksort($categories);

/* ---------- Мета страницы ---------- */
$page_title       = 'Готовые объекты — Grossen Group';
$page_description = 'Реализованные проекты Grossen Group: '
    . $stats['total_objects'] . ' объектов в ' . $stats['total_cities']
    . ' населённых пунктах, ' . $stats['total_equipment'] . ' единиц оборудования. '
    . 'Водоснабжение, водоотведение, теплоснабжение, промышленность.';

/* ---------- Дополнительные стили и скрипты ---------- */
$extra_head = '<link rel="stylesheet" href="css/objects.css?v=1.0">';

require __DIR__ . '/../header.php';
?>

<!-- ХЛЕБНЫЕ КРОШКИ -->
<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <div class="breadcrumbs__inner">
        <a href="<?= $base_path ?>index.php">Главная</a>
        <span class="breadcrumbs__sep">/</span>
        <span class="breadcrumbs__current">Готовые объекты</span>
    </div>
</nav>

<!-- ============================================================
     HERO — с фоновым изображением объекта
     ============================================================ -->
<section class="obj-hero">
    <!-- Фон: фото + градиент для читаемости текста -->
    <div class="obj-hero__bg" aria-hidden="true"></div>

    <div class="container">
        <div class="obj-hero__inner">

            <div class="obj-hero__badge">
                <span class="obj-hero__badge-dot"></span>
                Реализованные проекты
            </div>

            <h1 class="obj-hero__title">
                Готовые объекты<br>
                <span>от Калининграда до Камчатки</span>
            </h1>
            <p class="obj-hero__lead">
                Более <strong><?= number_format($stats['total_objects'], 0, '.', ' ') ?></strong> завершённых проектов
                с <strong><?= $stats['since_year'] ?></strong> года.
                <strong><?= number_format($stats['total_equipment'], 0, '.', ' ') ?></strong> единиц оборудования
                поставлено и введено в эксплуатацию.
            </p>
            <div class="obj-hero__actions">
                <a href="#cases" class="obj-btn obj-btn--primary">
                    Смотреть кейсы
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                </a>
                <a href="#addresses" class="obj-btn obj-btn--outline">Адресные списки</a>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     СТАТИСТИКА
     ============================================================ -->
<section class="obj-stats" id="stats">
    <div class="container">
        <div class="obj-stats__grid">
            <div class="obj-stat-card">
                <div class="obj-stat-card__value" data-count="<?= $stats['total_objects'] ?>">0</div>
                <div class="obj-stat-card__label">готовых объектов</div>
            </div>
            <div class="obj-stat-card">
                <div class="obj-stat-card__value" data-count="<?= $stats['total_equipment'] ?>">0</div>
                <div class="obj-stat-card__label">единиц оборудования</div>
            </div>
            <div class="obj-stat-card">
                <div class="obj-stat-card__value" data-count="<?= $stats['total_cities'] ?>">0</div>
                <div class="obj-stat-card__label">населённых пунктов</div>
            </div>
            <div class="obj-stat-card">
                <div class="obj-stat-card__value" data-count="<?= $stats['total_clients'] ?>">0</div>
                <div class="obj-stat-card__label">клиентов</div>
            </div>
        </div>
        <p class="obj-stats__note">
            С <?= $stats['since_year'] ?> года — официальный дилер Grundfos, Vandjord, VAG, АДЛ.
        </p>
    </div>
</section>

<!-- ============================================================
     ФИЛЬТРЫ И КАРТОЧКИ ОБЪЕКТОВ
     ============================================================ -->
<section class="obj-cases" id="cases">
    <div class="container">
        <div class="obj-section-head">
            <span class="obj-eyebrow">Портфолио</span>
            <h2>Каждый объект — решённая задача</h2>
            <p>Фильтруйте по отрасли или ищите по названию заказчика, города или оборудования.</p>
        </div>

        <!-- Фильтры -->
        <div class="obj-filters">
            <div class="obj-filters__tabs" id="objFilterTabs">
                <button class="obj-filter-btn active" data-filter="all">
                    Все <span class="obj-filter-count"><?= count($cases) ?></span>
                </button>
                <?php foreach ($categories as $cat => $count): ?>
                    <button class="obj-filter-btn" data-filter="<?= htmlspecialchars($cat) ?>">
                        <?= htmlspecialchars($cat) ?> <span class="obj-filter-count"><?= $count ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="obj-filters__search">
                <input type="text" id="objCaseSearch" placeholder="Поиск по заказчику, объекту, городу..." class="obj-search">
                <svg class="obj-search__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            </div>
        </div>

        <!-- Сетка карточек -->
        <div class="obj-cases__grid" id="objCasesGrid">
            <?php foreach ($cases as $case):
                $logoPath = !empty($case['logo']) ? 'img/logos/' . $case['logo'] : null;
                $hasLogo  = $logoPath && file_exists(__DIR__ . '/' . $logoPath);
                $equipmentShow   = array_slice($case['equipment'], 0, 3);
                $equipmentHidden = ($case['equipment_total'] ?? count($case['equipment'])) - count($equipmentShow);
            ?>
            <article class="obj-case-card"
                data-case-id="<?= (int)$case['id'] ?>"
                data-category="<?= htmlspecialchars($case['category'], ENT_QUOTES, 'UTF-8') ?>"
                data-search="<?= htmlspecialchars(
                    $case['client'] . ' ' . $case['project'] . ' ' . $case['city'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>">

                <!-- HEAD -->
                <div class="obj-case-card__head">
                    <div class="obj-case-card__logo-wrap">
                        <?php if ($hasLogo): ?>
                            <img src="<?= htmlspecialchars($logoPath) ?>"
                                 alt="<?= htmlspecialchars($case['client']) ?>"
                                 class="obj-case-card__logo<?= !empty($case['logo_light']) ? ' obj-logo--light' : '' ?>"
                                 loading="lazy">
                        <?php else: ?>
                            <div class="obj-case-card__logo-fallback">
                                <?= htmlspecialchars(mb_substr($case['client'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="obj-case-card__meta">
                        <span class="obj-case-card__category"><?= htmlspecialchars($case['category']) ?></span>
                        <span class="obj-case-card__date"><?= htmlspecialchars($case['date']) ?></span>
                    </div>
                </div>

                <!-- ЗАКАЗЧИК + ОБЪЕКТ -->
                <h3 class="obj-case-card__client"><?= htmlspecialchars($case['client']) ?></h3>
                <p class="obj-case-card__project"><?= htmlspecialchars($case['project']) ?></p>

                <!-- МЕСТО + СРОК -->
                <div class="obj-case-card__meta-row">
                    <span class="obj-case-card__city">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?= htmlspecialchars($case['city']) ?>
                    </span>
                    <span class="obj-case-card__duration">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        <?= htmlspecialchars($case['duration_short']) ?>
                    </span>
                </div>

                <!-- УСЛУГИ -->
                <div class="obj-case-card__services">
                    <?php foreach ($case['services'] as $service): ?>
                        <span class="obj-service-tag"><?= htmlspecialchars($service) ?></span>
                    <?php endforeach; ?>
                </div>

                <!-- ОБОРУДОВАНИЕ -->
                <div class="obj-case-card__equipment">
                    <div class="obj-case-card__equipment-head">
                        <span class="obj-case-card__equipment-label">Оборудование</span>
                        <span class="obj-case-card__equipment-total"><?= (int)($case['equipment_total'] ?? count($case['equipment'])) ?></span>
                    </div>
                    <ul class="obj-case-card__equipment-list">
                        <?php foreach ($equipmentShow as $eq): ?>
                            <li><?= htmlspecialchars($eq) ?></li>
                        <?php endforeach; ?>
                        <?php if ($equipmentHidden > 0): ?>
                            <li class="obj-case-card__equipment-more">+<?= $equipmentHidden ?> ещё</li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- КРАТКОЕ ОПИСАНИЕ -->
                <p class="obj-case-card__short"><?= htmlspecialchars($case['short_description']) ?></p>

                <!-- CTA: подробнее -->
                <button type="button" class="obj-case-card__more" data-case-id="<?= (int)$case['id'] ?>">
                    Подробнее
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
                </button>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="obj-cases__empty" id="objCasesEmpty" style="display:none;">
            <p>По вашему запросу ничего не найдено.</p>
        </div>
    </div>
</section>

<!-- ============================================================
     АДРЕСНЫЕ СПИСКИ — АККОРДЕОН
     ============================================================ -->
<?php if (!empty($addresses)): ?>
<section class="obj-addresses" id="addresses">
    <div class="container">
        <div class="obj-section-head">
            <span class="obj-eyebrow">Адресные списки</span>
            <h2>Объекты с типовыми решениями</h2>
            <p>Сгруппированные списки адресов, где применены однотипные инженерные решения. Раскройте группу, чтобы увидеть адреса.</p>
        </div>

        <div class="obj-accordion" id="addressAccordion">
            <?php foreach ($addresses as $i => $group): ?>
            <div class="obj-accordion__item<?= $i === 0 ? ' is-open' : '' ?>">
                <button type="button" class="obj-accordion__trigger" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                    <span class="obj-accordion__icon">
                        <?php if (($group['icon'] ?? '') === 'heat'): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
                        <?php else: ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                        <?php endif; ?>
                    </span>
                    <span class="obj-accordion__title-wrap">
                        <span class="obj-accordion__title"><?= htmlspecialchars($group['title']) ?></span>
                        <span class="obj-accordion__subtitle"><?= htmlspecialchars($group['subtitle'] ?? '') ?></span>
                    </span>
                    <span class="obj-accordion__count"><?= (int)($group['total'] ?? count($group['items'])) ?> объектов</span>
                    <svg class="obj-accordion__chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg>
                </button>
                <div class="obj-accordion__panel">
                    <ul class="obj-accordion__list">
                        <?php foreach ($group['items'] as $address): ?>
                            <li><?= htmlspecialchars($address) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if (!empty($group['total']) && $group['total'] > count($group['items'])): ?>
                        <p class="obj-accordion__more-note">
                            Показаны первые <?= count($group['items']) ?> из <?= (int)$group['total'] ?> адресов.
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     «НАМ ДОВЕРЯЮТ»
     ============================================================ -->
<?php if (!empty($clients)): ?>
<section class="obj-clients" id="clients">
    <div class="container">
        <div class="obj-section-head">
            <span class="obj-eyebrow">Нам доверяют</span>
            <h2>Крупнейшие заказчики</h2>
        </div>
        <div class="obj-clients__grid">
            <?php foreach ($clients as $client): ?>
                <div class="obj-client-card" title="<?= htmlspecialchars($client['name']) ?>">
                    <div class="obj-client-card__logo">
                        <img src="img/logos/<?= htmlspecialchars($client['logo']) ?>"
                             alt="<?= htmlspecialchars($client['name']) ?>"
                             class="<?= !empty($client['light']) ? 'obj-logo--light' : '' ?>"
                             loading="lazy">
                    </div>
                    <div class="obj-client-card__name"><?= htmlspecialchars($client['name']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     CTA
     ============================================================ -->
<section class="obj-cta" id="contacts">
    <div class="container">
        <div class="obj-cta__grid">
            <div class="obj-cta__info">
                <h2 class="obj-cta__title">Хотите, чтобы ваш объект был следующим?</h2>
                <p class="obj-cta__lead">Расскажите о задаче — подберём оборудование, рассчитаем стоимость и сроки.</p>
                <div class="obj-cta__contacts">
                    <a href="tel:84955809589" class="obj-cta__phone">8 495 580-95-89</a>
                    <a href="mailto:moscow@grossen.ru" class="obj-cta__email">moscow@grossen.ru</a>
                </div>
            </div>
            <div class="obj-cta__form-wrap">
                <form class="obj-cta__form" onsubmit="event.preventDefault(); this.querySelector('button[type=submit]').textContent='Заявка отправлена';">
                    <input type="text" placeholder="Ваше имя" class="obj-cta__input" required>
                    <input type="tel" placeholder="Телефон" class="obj-cta__input" required>
                    <input type="text" placeholder="Компания" class="obj-cta__input">
                    <textarea placeholder="Кратко опишите задачу" rows="3" class="obj-cta__input obj-cta__textarea"></textarea>
                    <button type="submit" class="obj-cta__submit">Получить консультацию</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     МОДАЛЬНОЕ ОКНО КЕЙСА
     ============================================================ -->
<div class="obj-modal" id="objCaseModal" aria-hidden="true">
    <div class="obj-modal__overlay" data-modal-close></div>
    <div class="obj-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="objModalTitle">
        <div class="obj-modal__toolbar">
            <span class="obj-modal__toolbar-title">Детали объекта</span>
            <button type="button" class="obj-modal__close" data-modal-close aria-label="Закрыть">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="obj-modal__body" id="objModalBody"></div>
    </div>
</div>

<?php
/* ---------- Скрипты ---------- */
$extra_scripts  = '<script>window.OBJ_DATA = ' . json_encode([
    'cases'    => $cases,
    'logoBase' => 'img/logos/',
], JSON_UNESCAPED_UNICODE) . ';</script>';
$extra_scripts .= '<script src="js/objects.js?v=1.0"></script>';

require __DIR__ . '/../footer.php';
?>