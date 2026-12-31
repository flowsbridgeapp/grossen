<?php
/* ============================================================
   about/index.php — «О компании» Grossen Group · v8
   ------------------------------------------------------------
   v7: зафиксирован шрифт Jost (аналог Futura).
       Убраны переключатель и лишние шрифтовые пресеты.
   v8: подключён leaflet.css — без него карта рендерилась
       без стилей (тайлы/маркеры/попапы не позиционировались).
   ============================================================ */

$base_path = '../';
$current_page = 'about';

$page_title       = 'О компании Grossen Group — инжиниринг полного цикла';
$page_description = 'Grossen Group — официальный дилер Grundfos с 1998 года. Инжиниринг, поставка, монтаж и сервис насосного оборудования. 2 офиса в России, 1000+ позиций на складе.';

/* ============================================================
   ДАННЫЕ
   ============================================================ */

$keyStats = [
    ['value' => 27,  'suffix' => '', 'label' => 'лет опыта',             'desc' => 'С 1998 года — официальный дилер Grundfos. За этим — тысячи реализованных проектов.'],
    ['value' => 178, 'suffix' => '', 'label' => 'средних продаж в месяц','desc' => 'Стабильный поток поставок — оборудование уезжает на объекты по всей стране.'],
    ['value' => 2,   'suffix' => '', 'label' => 'офиса в России',        'desc' => 'Москва — коммерция и логистика. Пермь — инжиниринг и сервисный центр.'],
    ['value' => 1000,'suffix' => '+','label' => 'позиций на складе',     'desc' => 'Склад в Москве и Перми поддерживает наличие для быстрых отгрузок.'],
    ['value' => 30,  'suffix' => '+','label' => 'серий в каталоге',      'desc' => 'Полный каталог Vandjord: центробежные, дренажные, дозировочные.'],
    ['value' => 5,   'suffix' => ' лет','label' => 'гарантия',           'desc' => 'Оборудование Vandjord рекомендовано Министерством ЖКХ Московской области.'],
];

$timeline = [
    ['year' => '1998',    'title' => 'Начало пути',              'text' => 'Компания становится официальным дилером Grundfos — мирового лидера насосостроения. Инженерное оборудование — главное дело.'],
    ['year' => '2000-е',  'title' => 'Расширение портфеля',      'text' => 'Партнёрства с Danfoss, BAXI, REHAU, VAG. Выход на рынки теплоснабжения, водоснабжения и промышленного оборудования.'],
    ['year' => '2013',    'title' => 'ООО «Гроссен Групп»',      'text' => 'Зарегистрировано юридическое лицо. Фокус — инжиниринг полного цикла: от подбора до пусконаладки.'],
    ['year' => '2014',    'title' => 'Первый инфраструктурный проект','text' => 'Поставка оборудования для автоцентра «Обухов-Урал». Начало работы с крупными объектами.'],
    ['year' => '2016',    'title' => 'Собственный сервис',       'text' => 'Открыт авторизованный сервисный центр в Перми. Компания выходит за пределы поставок.'],
    ['year' => '2018',    'title' => 'Официальный дилер VANDJORD','text' => 'Расширение линейки насосного оборудования. Открытие склада в Москве.'],
    ['year' => '2021',    'title' => 'Курорт «Усть-Качка»',      'text' => 'Комплексная модернизация инженерных сетей крупнейшего бальнеологического курорта Пермского края.'],
    ['year' => '2023',    'title' => 'Федеральный масштаб',      'text' => 'Референс-лист 2023–2026: 30+ проектов в 20+ регионах. РЖД, метрополитен, Мосводосток, рудники, водоканалы.'],
    ['year' => '2026',    'title' => 'Сегодня',                  'text' => 'Инжиниринговая компания полного цикла. Два офиса, склад, сертифицированный сервисный центр.'],
];

$directions = [
    [
        'key' => 'sales', 'size' => 'lg', 'color' => '#E2099D', 'icon' => 'pump',
        'title' => 'Продажа насосного оборудования',
        'short' => 'Поставка инженерного оборудования для строительства и промышленности.',
        'items' => [
            'Промышленные циркуляционные насосы: моноблочные, консольные, вертикальные, горизонтальные',
            'Комплексные установки водоснабжения, повышения давления, пожаротушения',
            'Насосы для дренажа и канализации, мешалки, комплексные КНС',
            'Системы дозирования и дезинфекции',
            'Теплообменники пластинчатые, трубопроводная арматура и автоматика',
            'Емкости для хранения сред: металл и стеклопластик',
        ],
    ],
    [
        'key' => 'design', 'size' => 'md', 'color' => '#1F5FBF', 'icon' => 'design',
        'title' => 'Проектирование',
        'short' => 'Инженерные решения под объект любой сложности.',
        'items' => [
            'Команда профессионалов, готовых справиться с объектами любой сложности',
            'Гидравлические расчёты и подбор спецификаций',
            'Работа с проектными институтами, защита проектов',
            'Разработка ТЗ, агентские договоры с ПИ',
            'Доставка оборудования точно в срок',
            'Выгодная ценовая политика',
        ],
    ],
    [
        'key' => 'service', 'size' => 'md', 'color' => '#1F1F1F', 'icon' => 'service',
        'title' => 'Сервисное обслуживание',
        'short' => 'Инженерная поддержка и сервис европейского уровня.',
        'items' => [
            'Сертифицированный сервисный центр VANDJORD, GRUNDFOS, РИДАН',
            'Шеф-монтаж, пусконаладка, ввод в эксплуатацию',
            'Инженерная поддержка на всех этапах — от проекта до объекта',
            'ЗИП, ремонт, сервисные контракты',
            'Доставка оборудования точно в срок',
            'Выгодная ценовая политика',
        ],
    ],
];

$industries = [
    ['title' => 'Водоснабжение и водоотведение', 'desc' => 'Насосы, установки, арматура для водоканалов и очистных сооружений.',  'color' => '#E2099D', 'size' => 'lg'],
    ['title' => 'Тепло- и холодоснабжение',      'desc' => 'Циркуляционные насосы, теплообменники, автоматика.',              'color' => '#1F5FBF', 'size' => 'md'],
    ['title' => 'Нефтегаз и промышленность',     'desc' => 'Насосные станции для агрессивных сред и технологических процессов.','color' => '#3F3F3F', 'size' => 'md'],
    ['title' => 'ЖКХ и инфраструктура',          'desc' => 'Решения для метрополитенов, РЖД, аэропортов, стадионов.',          'color' => '#E2099D', 'size' => 'sm'],
    ['title' => 'Строительство и девелопмент',   'desc' => 'Комплексные поставки для жилых и коммерческих объектов.',          'color' => '#FFB800', 'size' => 'sm'],
    ['title' => 'Пищевая и фармацевтика',        'desc' => 'Санитарные насосы и оборудование для технологических линий.',      'color' => '#1F5FBF', 'size' => 'sm'],
];

$partners = [
    ['name' => 'GRUNDFOS', 'desc' => 'Официальный дилер с 1998 года. Сертифицированный сервис.'],
    ['name' => 'VANDJORD', 'desc' => 'Официальный дилер. Насосное оборудование премиум-класса.'],
    ['name' => 'VAG',      'desc' => 'Запорно-регулирующая арматура для инфраструктуры.'],
    ['name' => 'DANFOSS',  'desc' => 'Тепловая автоматика, оборудование для отопления.'],
    ['name' => 'АДЛ',      'desc' => 'Трубопроводная арматура и автоматика.'],
    ['name' => 'РИДАН',    'desc' => 'Сертифицированный сервисный центр. Теплообменники.'],
    ['name' => 'BAXI',     'desc' => 'Котлы и теплогенераторы.'],
    ['name' => 'REHAU',    'desc' => 'Трубопроводные системы.'],
];

$advantages = [
    ['icon' => 'dealer',     'title' => 'Официальный дилер',         'proof' => '5 брендов',  'text' => 'GRUNDFOS, VANDJORD, VAG, АДЛ, Спецнефтемаш — прямые контракты, лучшие цены и сроки.'],
    ['icon' => 'experience', 'title' => 'Многолетний опыт',          'proof' => 'с 1998',     'text' => '27 лет на промышленном рынке. Тысячи реализованных проектов от Калининграда до Камчатки.'],
    ['icon' => 'team',       'title' => 'Команда инженеров',         'proof' => 'штат',       'text' => 'Инженеры, проектировщики, сервисные специалисты — команда полного цикла, не подрядчики.'],
    ['icon' => 'price',      'title' => 'Гибкая цена',               'proof' => '−15%',       'text' => 'Индивидуальный подход к каждому проекту. Скидки на крупные поставки и долгосрочные контракты.'],
    ['icon' => 'logistics',  'title' => 'Логистика',                 'proof' => 'от 2 недель','text' => 'Собственная система логистики. Срочные позиции отгружаем за две недели по всей России.'],
    ['icon' => 'warehouse',  'title' => 'Склады в Москве и Перми',   'proof' => '1000+ SKU',  'text' => 'Поддерживаем наличие более 1000 позиций. Срочные отгрузки — в день обращения.'],
    ['icon' => 'service',    'title' => 'Сертифицированный сервис',  'proof' => '3 вендора',  'text' => 'VANDJORD, GRUNDFOS, РИДАН. Шеф-монтаж, пусконаладка, ЗИП, сервисные контракты.'],
    ['icon' => 'quality',    'title' => 'Гарантия качества',         'proof' => '5 лет',      'text' => 'Оборудование Vandjord рекомендовано Министерством ЖКХ Московской области.'],
];

/* ============================================================
   Фоновые изображения для аккордеона «Почему мы»
   ============================================================ */
$whyMediaDir  = __DIR__ . '/media/';
$whyImageExts = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'JPG', 'JPEG', 'PNG', 'WEBP', 'AVIF'];

foreach ($advantages as $i => &$adv) {
    $adv['bg'] = null;
    foreach ($whyImageExts as $ext) {
        $candidate = 'why-' . ($i + 1) . '.' . $ext;
        if (file_exists($whyMediaDir . $candidate)) {
            $adv['bg'] = $candidate;
            break;
        }
    }
}
unset($adv);

$advantagesCount = count($advantages);

/* ============================================================
   ПОДКЛЮЧЕНИЕ СТИЛЕЙ И ШРИФТА
   ------------------------------------------------------------
   Jost — геометрический шрифт, максимально близкий к Futura.
   Полная кириллица. Веса 300–700.

   v8: добавлен leaflet.css — без него тайлы/маркеры/попапы
       карты не позиционируются (карта «не работает»).
       Порядок важен: Leaflet → about.css.
   ============================================================ */
$extra_head  = '<link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">';
$extra_head .= '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>';
$extra_head .= '<link rel="stylesheet" href="css/about.css?v=8">';

require __DIR__ . '/../header.php';
?>

<!-- ХЛЕБНЫЕ КРОШКИ -->
<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <div class="breadcrumbs__inner">
        <a href="<?= $base_path ?>index.php">Главная</a>
        <span class="breadcrumbs__sep">/</span>
        <span class="breadcrumbs__current">О компании</span>
    </div>
</nav>

<!-- HERO -->
<section class="about-hero" data-parallax>
    <div class="about-hero__bg" data-parallax-layer data-speed="0.15" aria-hidden="true">
        <img src="media/hero.jpg" alt="" onerror="this.style.display='none'">
        <div class="about-hero__overlay"></div>
    </div>

    <div class="container">
        <div class="about-hero__inner">
            <div class="about-hero__badge">
                <span class="about-hero__badge-dot"></span>
                С 1998 года — официальный дилер Grundfos
            </div>
            <h1 class="about-hero__title">Делаем <span>сложное</span> — простым</h1>
            <p class="about-hero__lead">
                Мы берём на себя всё: от подбора оборудования до пусконаладки и сервиса.
                Инженеры Grossen Group решают задачи, которые стоят за каждой поставкой —
                чтобы у наших заказчиков всё работало.
            </p>
            <div class="about-hero__actions">
                <a href="#timeline" class="about-btn about-btn--primary">
                    Наша история
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                </a>
                <a href="#contacts" class="about-btn about-btn--outline">Связаться с нами</a>
            </div>
        </div>
    </div>
</section>

<!-- ЦИФРЫ -->
<section class="about-stats" id="stats">
    <div class="container">
        <div class="about-stats__grid">
            <?php foreach ($keyStats as $i => $stat): ?>
                <div class="about-stat-card fade-in" style="--i: <?= $i ?>">
                    <div class="about-stat-card__value">
                        <span class="about-stat-card__num" data-count="<?= $stat['value'] ?>">0</span><span class="about-stat-card__suffix"><?= $stat['suffix'] ?></span>
                    </div>
                    <div class="about-stat-card__label"><?= htmlspecialchars($stat['label']) ?></div>
                    <p class="about-stat-card__desc"><?= htmlspecialchars($stat['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- МИССИЯ -->
<section class="about-mission" id="mission">
    <div class="container">
        <div class="about-section-head">
            <span class="about-eyebrow">Миссия и стратегия</span>
            <h2 class="about-title">Эффективность и надежность в приоритете</h2>
        </div>

        <div class="about-mission__grid">
            <div class="about-mission__tile about-mission__tile--quote fade-in">
                <div class="about-mission__tile-bg" style="background: linear-gradient(135deg, #E2099D 0%, #B80780 100%);"></div>
                <div class="about-mission__tile-content">
                    <svg class="about-mission__quote-mark" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" opacity="0.35">
                        <path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2-2-2H4c-1.25 0-2 .75-2 2v6c0 1.25.75 2 2 2h2c0 4-2 5-3 5zm14 0c3 0 7-1 7-8V5c0-1.25-.756-2-2-2h-4c-1.25 0-2 .75-2 2v6c0 1.25.75 2 2 2h2c0 4-2 5-3 5z"/>
                    </svg>
                    <blockquote class="about-mission__quote-text">
                        Мы не просто поставляем оборудование. Мы решаем задачи, которые стоят за каждой поставкой — чтобы у наших заказчиков работало тепло, вода и инфраструктура по всей России.
                    </blockquote>
                </div>
            </div>

            <div class="about-mission__tile about-mission__tile--mission fade-in" style="--i:1;">
                <div class="about-mission__tile-bg" style="background: #1F1F1F;"></div>
                <div class="about-mission__tile-content">
                    <div class="about-mission__tile-label">Миссия</div>
                    <h3 class="about-mission__tile-title">Делать инженерные системы надёжнее и эффективнее</h3>
                    <p class="about-mission__tile-text">Объединяем мировые технологии и российскую инженерную школу.</p>
                </div>
            </div>

            <div class="about-mission__tile about-mission__tile--strategy fade-in" style="--i:2;">
                <div class="about-mission__tile-bg" style="background: #1F5FBF;"></div>
                <div class="about-mission__tile-content">
                    <div class="about-mission__tile-label">Стратегия</div>
                    <h3 class="about-mission__tile-title">Полный цикл: от консультации до монтажа и сервиса</h3>
                    <p class="about-mission__tile-text">Один поставщик — одна ответственность за результат.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ТАЙМЛАЙН -->
<section class="about-timeline" id="timeline">
    <div class="container">
        <div class="about-section-head">
            <span class="about-eyebrow">История</span>
            <h2 class="about-title">27 лет в B2B промышленном секторе</h2>
            <p class="about-lead">От статуса дилера Grundfos до федерального масштаба — путь, в котором каждый год добавлял компетенцию.</p>
        </div>

        <div class="about-timeline__wrap">
            <div class="about-timeline__line"></div>
            <?php foreach ($timeline as $i => $item): ?>
                <div class="about-timeline__item fade-in" data-index="<?= $i ?>">
                    <div class="about-timeline__marker"><div class="about-timeline__dot"></div></div>
                    <div class="about-timeline__card">
                        <div class="about-timeline__year"><?= htmlspecialchars($item['year']) ?></div>
                        <h3 class="about-timeline__title"><?= htmlspecialchars($item['title']) ?></h3>
                        <p class="about-timeline__text"><?= htmlspecialchars($item['text']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ЧТО МЫ ДЕЛАЕМ -->
<section class="about-directions" id="directions">
    <div class="container">
        <div class="about-section-head">
            <span class="about-eyebrow">Что мы делаем</span>
            <h2 class="about-title">Три направления — одна цель</h2>
            <p class="about-lead">Инженерное оборудование для строительства, промышленности и инфраструктуры.</p>
        </div>

        <div class="about-directions__grid">
            <?php foreach ($directions as $dir): ?>
                <article class="about-direction-tile about-direction-tile--<?= $dir['size'] ?> fade-in"
                         data-direction="<?= $dir['key'] ?>"
                         style="--tile-color: <?= htmlspecialchars($dir['color']) ?>;"
                         tabindex="0">
                    <div class="about-direction-tile__bg" aria-hidden="true">
                        <div class="about-direction-tile__icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                                <?php if ($dir['icon'] === 'pump'): ?>
                                    <circle cx="12" cy="12" r="3"/>
                                    <path d="M12 2v4M12 18v4M2 12h4M18 12h4"/>
                                    <path d="M5 5l3 3M16 16l3 3M5 19l3-3M16 8l3-3"/>
                                <?php elseif ($dir['icon'] === 'design'): ?>
                                    <rect x="3" y="3" width="18" height="18" rx="1"/>
                                    <path d="M3 9h18M9 3v18"/>
                                <?php else: ?>
                                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                                <?php endif; ?>
                            </svg>
                        </div>
                    </div>

                    <div class="about-direction-tile__front">
                        <h3 class="about-direction-tile__title"><?= htmlspecialchars($dir['title']) ?></h3>
                        <p class="about-direction-tile__short"><?= htmlspecialchars($dir['short']) ?></p>
                    </div>

                    <div class="about-direction-tile__overlay">
                        <h3 class="about-direction-tile__overlay-title"><?= htmlspecialchars($dir['title']) ?></h3>
                        <ul class="about-direction-tile__list">
                            <?php foreach ($dir['items'] as $item): ?>
                                <li><?= htmlspecialchars($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ОТРАСЛИ -->
<section class="about-industries" id="industries">
    <div class="container">
        <div class="about-section-head">
            <span class="about-eyebrow">Отрасли</span>
            <h2 class="about-title">Решения Grossen по отраслям</h2>
            <p class="about-lead">Мы работаем там, где надёжность инженерных систем критична.</p>
        </div>

        <div class="about-industries__grid">
            <?php foreach ($industries as $ind): ?>
                <a href="#contacts" class="about-industry-tile about-industry-tile--<?= $ind['size'] ?> fade-in"
                   style="--tile-color: <?= htmlspecialchars($ind['color']) ?>;">
                    <div class="about-industry-tile__bg" aria-hidden="true"></div>
                    <div class="about-industry-tile__content">
                        <h3 class="about-industry-tile__title"><?= htmlspecialchars($ind['title']) ?></h3>
                        <p class="about-industry-tile__desc"><?= htmlspecialchars($ind['desc']) ?></p>
                    </div>
                    <div class="about-industry-tile__arrow" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- КАРТА -->
<section class="about-map" id="map">
    <div class="container">
        <div class="about-section-head">
            <span class="about-eyebrow">География</span>
            <h2 class="about-title">От Калининграда до Камчатки</h2>
            <p class="about-lead">Проекты в 20+ регионах России. Кликните по точке, чтобы увидеть детали.</p>
        </div>
    </div>
    <div class="about-map__wrap">
        <div id="aboutMap" class="about-map__leaflet"></div>
    </div>
</section>

<!-- ПОЧЕМУ МЫ — аккордеон -->
<section class="about-why" id="why">
    <div class="container">
        <div class="about-section-head">
            <span class="about-eyebrow">Почему мы</span>
            <h2 class="about-title">Что стоит за результатом</h2>
            <p class="about-lead">Наведите или кликните по сегменту, чтобы раскрыть.</p>
        </div>

        <div class="about-why__accordion"
             id="whyAccordion"
             style="--seg-n: <?= $advantagesCount ?>;">

            <?php foreach ($advantages as $i => $adv): ?>
                <div class="why-segment<?= $i === 0 ? ' is-active' : '' ?><?= $adv['bg'] ? ' has-bg' : '' ?>"
                     data-index="<?= $i ?>"
                     tabindex="0"
                     role="button"
                     aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">

                    <?php if ($adv['bg']): ?>
                        <div class="why-segment__bg"
                             aria-hidden="true"
                             style="background-image: url('media/<?= htmlspecialchars($adv['bg']) ?>');"></div>
                    <?php endif; ?>

                    <div class="why-segment__num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></div>

                    <div class="why-segment__head">
                        <div class="why-segment__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <?php if ($adv['icon'] === 'dealer'): ?>
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                                <?php elseif ($adv['icon'] === 'experience'): ?>
                                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                <?php elseif ($adv['icon'] === 'team'): ?>
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                <?php elseif ($adv['icon'] === 'price'): ?>
                                    <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                <?php elseif ($adv['icon'] === 'logistics'): ?>
                                    <rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
                                <?php elseif ($adv['icon'] === 'warehouse'): ?>
                                    <path d="M3 21h18M3 10h18M3 7l9-4 9 4M4 10v11M20 10v11M8 10v11M16 10v11M12 10v11"/>
                                <?php elseif ($adv['icon'] === 'service'): ?>
                                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                                <?php else: ?>
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                <?php endif; ?>
                            </svg>
                        </div>
                        <div class="why-segment__label"><?= htmlspecialchars($adv['title']) ?></div>
                    </div>

                    <div class="why-segment__body">
                        <div class="why-segment__proof"><?= htmlspecialchars($adv['proof']) ?></div>
                        <h3 class="why-segment__title"><?= htmlspecialchars($adv['title']) ?></h3>
                        <p class="why-segment__text"><?= htmlspecialchars($adv['text']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ПАРТНЁРЫ -->
<section class="about-partners" id="partners">
    <div class="container">
        <div class="about-section-head">
            <span class="about-eyebrow">Партнёры</span>
            <h2 class="about-title">Бренды, которым мы доверяем</h2>
            <p class="about-lead">Официальные дилеры и сертифицированные сервисные центры ведущих производителей.</p>
        </div>

        <div class="about-partners__grid">
            <?php foreach ($partners as $partner): ?>
                <div class="about-partner-card fade-in">
                    <div class="about-partner-card__name"><?= htmlspecialchars($partner['name']) ?></div>
                    <p class="about-partner-card__desc"><?= htmlspecialchars($partner['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="about-cta" id="contacts">
    <div class="container">
        <div class="about-cta__grid">
            <div class="about-cta__info">
                <h2 class="about-cta__title">Свяжитесь с экспертами Grossen</h2>
                <p class="about-cta__lead">Ответим на вопросы, подберём оборудование, рассчитаем стоимость.</p>

                <div class="about-cta__cards">
                    <div class="about-cta__card">
                        <span class="about-cta__card-label">Телефон</span>
                        <a href="tel:84955809589" class="about-cta__card-value">8 495 580-95-89</a>
                        <p class="about-cta__card-note">Круглосуточная техподдержка</p>
                    </div>
                    <div class="about-cta__card">
                        <span class="about-cta__card-label">Email</span>
                        <a href="mailto:moscow@grossen.ru" class="about-cta__card-value">moscow@grossen.ru</a>
                        <p class="about-cta__card-note">Запросы на подбор и КП</p>
                    </div>
                </div>

                <div class="about-cta__office">
                    <span class="about-cta__card-label">Главный офис</span>
                    <p class="about-cta__office-line">Москва, ул. Флотская, 5Б, оф. 203</p>
                    <p class="about-cta__office-note">Инжиниринговый центр: Пермь, ул. Дзержинского, 47</p>
                </div>
            </div>

            <div class="about-cta__form-wrap">
                <h3 class="about-cta__form-title">Оставить заявку</h3>
                <p class="about-cta__form-lead">Ответим в течение 15 минут в рабочее время</p>
                <form class="about-cta__form" onsubmit="event.preventDefault(); this.querySelector('button[type=submit]').textContent='Заявка отправлена';">
                    <input type="text" placeholder="Ваше имя" class="about-cta__input" required>
                    <input type="tel" placeholder="Номер телефона" class="about-cta__input" required>
                    <input type="text" name="company" placeholder="Компания" class="about-cta__input">
                    <textarea name="message" rows="3" placeholder="Сообщение или модель оборудования" class="about-cta__input about-cta__textarea"></textarea>
                    <button type="submit" class="about-cta__submit">Получить консультацию</button>
                    <p class="about-cta__note">Нажимая кнопку, вы соглашаетесь с политикой обработки персональных данных</p>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
$extra_scripts  = '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>';
$extra_scripts .= '<script>window.ABOUT_BASE_PATH = ' . json_encode($base_path, JSON_UNESCAPED_UNICODE) . ';</script>';
$extra_scripts .= '<script src="js/about.js?v=8"></script>';

require __DIR__ . '/../footer.php';
?>