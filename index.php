<?php
/* ===== Параметры страницы ===== */
$page_title       = 'GROSSEN — Официальный дилер VANDJORD | Насосное оборудование';
$page_description = 'Поставка насосного оборудования VANDJORD, VAG, АДЛ. Проектирование, монтаж, сервис. Официальный дистрибьютор в России.';

/* ===== Свежие новости для главной — 6 последних ===== */
require_once __DIR__ . '/news/lib.php';

$homeNewsFile = __DIR__ . '/news/data/news.json';
$homeNewsAll  = news_normalize_all(news_load_data($homeNewsFile));
$homeNews     = array_slice($homeNewsAll, 0, 6);

/* Топ-3 — для бейджа в Hero */
$heroNewsTop3 = array_slice($homeNewsAll, 0, 3);

/* ============================================================
   Список «Нам доверяют» — 12 ключевых клиентов
   ------------------------------------------------------------
   Пути к логотипам — от корня проекта: referral/assets/logos/
   (главная находится в корне, поэтому префикс referral/ обязателен).
   Флаг 'light' = true — белый логотип на прозрачном фоне,
   в CSS к нему применяется invert + brightness для читаемости.
   ============================================================ */
$homeFeaturedClients = [
    ['name' => 'ОАО «РЖД»',                                'label' => 'ОАО «РЖД»',                    'logo' => 'logo_rzd.svg',                        'light' => true],
    ['name' => 'Московский метрополитен',                  'label' => 'Московский метрополитен',      'logo' => 'logo_mos_metro.svg',                  'light' => false],
    ['name' => 'ГК «А101»',                                'label' => 'ГК «А101»',                    'logo' => 'logo_a101.jpeg',                      'light' => false],
    ['name' => 'ГУП «МОСВОДОСТОК»',                        'label' => 'ГУП «Мосводосток»',            'logo' => 'logo_mosvodostok.svg',                'light' => false],
    ['name' => 'ООО «Водоканал», г. Соликамск',            'label' => 'Водоканал Соликамск',          'logo' => 'logo_vodokanal_solikamsk.webp',       'light' => false],
    ['name' => 'МУП г. Новосибирска «ГОРВОДОКАНАЛ»',       'label' => 'Горводоканал Новосибирск',     'logo' => 'logo_gorvodokanal_novosib.svg',       'light' => false],
    ['name' => 'ООО «Новогор-Прикамье», г. Пермь',         'label' => 'Новогор-Прикамье',             'logo' => 'logo_rks_novogor_prikamje.png',       'light' => false],
    ['name' => 'ПАО «Т Плюс» (Филиал «Пермский»)',         'label' => 'ПАО «Т Плюс»',                 'logo' => 'logo_tplus_group.png',                'light' => false],
    ['name' => 'АО «Электросигнал», г. Воронеж',           'label' => 'АО «Электросигнал»',           'logo' => 'logo_electrosignal.png',              'light' => false],
    ['name' => 'НПК «Химстройэнерго», г. Усть-Кут',        'label' => 'НПК «Химстройэнерго»',         'logo' => 'logo_himstroyenergo.png',             'light' => false],
    ['name' => 'АО «Ново-Широкинский рудник»',             'label' => 'АО «Ново-Широкинский рудник»', 'logo' => 'logo_ao_novoshirokinskij_rudnik.png', 'light' => false],
    ['name' => 'ООО «Фриктэк-М», г. Санкт-Петербург',       'label' => 'ООО «Фриктэк-М»',              'logo' => 'logo_fritech_m.svg',                  'light' => false],
];

$current_page     = '';
$extra_head       = <<<'HTML'
<style>
/* ============================================================
   Бейдж «Новости» в Hero-секции главной страницы
   ============================================================ */

.hero-news {
    position: absolute;
    top: 130px; /* синхронизируется JS с центром eyebrow активного слайда */
    /* right — как у кнопки «Оставить заявку» в хедере:
       контейнер 1240px, отступ 24px от его правого края. */
    right: max(24px, calc((100% - 1240px) / 2 + 24px));
    width: 320px;
    z-index: 6;
    font-family: 'Onest', sans-serif;
    /* Flex-колонка с выравниванием вправо: пилюля сидит по правому краю */
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    pointer-events: none;
}

/* ---------- Триггер (пилюля) ---------- */
.hero-news__trigger {
    position: relative;
    z-index: 2;
    pointer-events: auto;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px 10px 14px;
    background: #fff;
    border: 1px solid var(--gj-border);
    border-radius: 999px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 500;
    color: var(--gj-dark);
    cursor: pointer;
    box-shadow: 0 6px 20px -6px rgba(0, 0, 0, 0.12);
    transition: border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease,
                background 0.25s ease;
}
.hero-news__trigger:hover {
    border-color: #0093D0;
    color: #004F9E;
    box-shadow: 0 8px 24px -6px rgba(0, 147, 208, 0.25);
}

.hero-news__dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #0093D0;
    flex-shrink: 0;
    animation: heroNewsPulse 2.4s ease-in-out infinite;
}
@keyframes heroNewsPulse {
    0%   { box-shadow: 0 0 0 0 rgba(0, 147, 208, 0.5); }
    70%  { box-shadow: 0 0 0 8px rgba(0, 147, 208, 0); }
    100% { box-shadow: 0 0 0 0 rgba(0, 147, 208, 0); }
}
.hero-news__chevron {
    transition: transform 0.3s ease;
    opacity: 0.5;
    flex-shrink: 0;
}
.hero-news.is-open .hero-news__chevron {
    transform: rotate(180deg);
}

/* Когда открыто — пилюля теряет обводку/тень и сливается с верхом панели */
.hero-news.is-open .hero-news__trigger {
    background: transparent;
    border-color: transparent;
    box-shadow: none;
}

/* ---------- Панель с анонсами ---------- */
.hero-news__panel {
    position: absolute;
    top: 0;
    right: 0;
    width: 100%;
    z-index: 1;
    box-sizing: border-box;
    padding-top: 56px; /* место под пилюлю */
    background: #fff;
    border: 1px solid var(--gj-border);
    border-radius: 12px;
    box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.18);
    overflow: hidden;
    max-height: 0;
    opacity: 0;
    pointer-events: none;
    display: flex;
    flex-direction: column;
    transition: max-height 0.45s cubic-bezier(0.4, 0, 0.2, 1),
                opacity 0.3s ease;
}
.hero-news.is-open .hero-news__panel {
    pointer-events: auto;
    max-height: 720px;
    opacity: 1;
}

/* ---------- Полоса прогресса ---------- */
.hero-news__progress {
    position: relative;
    width: 100%;
    height: 2px;
    background: #F1F3F5;
    overflow: hidden;
}
.hero-news__progress-bar {
    position: absolute;
    inset: 0 auto 0 0;
    height: 100%;
    width: 100%;
    background: #0093D0;
    transition: width 0.08s linear, opacity 0.3s ease;
}

/* ---------- Список анонсов ---------- */
.hero-news__list {
    list-style: none;
    margin: 0;
    padding: 0;
}
.hero-news__item + .hero-news__item {
    border-top: 1px solid var(--gj-border);
}
.hero-news__link {
    display: grid;
    grid-template-columns: 1fr 72px;
    gap: 12px;
    align-items: center;
    padding: 14px 16px;
    color: var(--gj-dark);
    text-decoration: none;
    transition: background 0.15s ease;
}
.hero-news__link:hover {
    background: #F7F8FA;
}
.hero-news__text {
    min-width: 0;
    display: block;
}
.hero-news__date {
    display: block;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #9CA3AF;
    margin-bottom: 4px;
}
.hero-news__title {
    display: block;
    font-size: 13px;
    font-weight: 500;
    line-height: 1.4;
    color: var(--gj-dark);
    overflow: hidden;
    max-height: 2.8em; /* две строки */
}
.hero-news__thumb {
    width: 72px;
    height: 72px;
    border-radius: 8px;
    background: #F7F8FA;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.hero-news__thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.hero-news__thumb svg {
    width: 26px;
    height: 26px;
    color: #C0C7D0;
}

/* ---------- Нижняя панель ---------- */
.hero-news__foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 14px;
    background: #F7F8FA;
    border-top: 1px solid var(--gj-border);
}
.hero-news__all {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #004F9E;
    text-decoration: none;
    transition: color 0.15s ease;
}
.hero-news__all:hover {
    color: #0093D0;
}
.hero-news__all svg {
    transition: transform 0.2s ease;
}
.hero-news__all:hover svg {
    transform: translateX(3px);
}

.hero-news__right {
    display: inline-flex;
    align-items: center;
    gap: 10px;
}
.hero-news__countdown {
    font-size: 11px;
    font-weight: 600;
    color: #9CA3AF;
    letter-spacing: 0.06em;
    font-variant-numeric: tabular-nums;
    min-width: 22px;
    text-align: right;
    transition: opacity 0.25s ease;
}
.hero-news__countdown.is-off {
    opacity: 0;
}
.hero-news__close {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 2px;
    background: transparent;
    border: none;
    font-family: inherit;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #6B7280;
    cursor: pointer;
    transition: color 0.15s ease;
}
.hero-news__close:hover {
    color: var(--gj-dark);
}
.hero-news__close svg {
    flex-shrink: 0;
}

/* На планшетах и мобильных бейдж скрываем */
@media (max-width: 900px) {
    .hero-news { display: none; }
}

@media (prefers-reduced-motion: reduce) {
    .hero-news__dot { animation: none; }
    .hero-news__panel,
    .hero-news__chevron,
    .hero-news__trigger,
    .hero-news__progress-bar,
    .hero-news__countdown { transition: none; }
}
/* ============================================================
   СЕКЦИЯ «НАМ ДОВЕРЯЮТ» — сетка логотипов клиентов
   Эстетика — как у остальных секций главной:
   серый фон, 96px вертикали, компактный режим по высоте экрана.
   ============================================================ */

.home-clients {
    background: #fff;
    padding: 96px 0;
    border-top: 1px solid var(--gj-border);
}

.home-clients__grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 16px;
}

.home-client {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    gap: 12px;
    padding: 24px 16px;
    background: #fff;
    border: 1px solid var(--gj-border);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}

.home-client:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
    border-color: rgba(0, 147, 208, 0.35);
}

.home-client__logo {
    width: 100%;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.home-client__logo img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    display: block;
}

/* Белый логотип на светлом фоне — инвертируем в тёмный */
.home-client__logo img.home-logo--light {
    filter: invert(1) brightness(0.25);
}

.home-client__name {
    font-size: 11px;
    font-weight: 500;
    line-height: 1.3;
    letter-spacing: 0.01em;
    text-align: center;
    color: #6B7280;
    min-height: 2.6em; /* выравнивание по нижнему краю */
}

/* ---------- Адаптив по ширине ---------- */
@media (max-width: 1024px) {
    .home-clients__grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
}
@media (max-width: 768px) {
    .home-clients { padding: 56px 0; }
    .home-clients__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .home-client { padding: 20px 12px; }
    .home-client__logo { height: 48px; }
}
@media (max-width: 480px) {
    .home-clients__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

/* ---------- Компактный режим по высоте (как у остальных секций) ---------- */
@media (max-height: 720px) {
    .home-clients { padding-top: 56px; padding-bottom: 56px; }
}
@media (max-height: 600px) {
    .home-clients { padding-top: 40px; padding-bottom: 40px; }
}
</style>
HTML;

require __DIR__ . '/header.php';
?>

    <!-- ============================================================
     HERO-КАРУСЕЛЬ — светлая, в эстетике referral
     ============================================================ -->
<section class="hero-carousel" id="mainCarousel">

    <!-- Слайд 1 -->
    <div class="hero-carousel__slide active" data-index="0">
        <div class="hero-carousel__bg" style="background-image: url('slide-1.webp');"></div>
        <div class="hero-carousel__overlay"></div>
        <div class="hero-carousel__inner">
            <div class="hero-carousel__content">
                <span class="hero-carousel__eyebrow">Официальный дилер</span>
                <h2 class="hero-carousel__title">Официальный дилер Vandjord</h2>
                <p class="hero-carousel__lead">
                    Насосное оборудование нового поколения.
                    Для строительства и промышленности. Водоотведение, повышение давления,
                    отопление. Российское и зарубежное производство.
                </p>
                <div class="hero-carousel__actions">
                    <a href="vandjord-catalog.php" class="home-btn home-btn--primary">
                        Каталог Vandjord
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                    </a>
                    <a href="#contacts" class="home-btn home-btn--outline">Оставить заявку</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Слайд 2 -->
    <div class="hero-carousel__slide" data-index="1">
        <div class="hero-carousel__bg" style="background-image: url('slide-2.webp');"></div>
        <div class="hero-carousel__overlay"></div>
        <div class="hero-carousel__inner">
            <div class="hero-carousel__content">
                <span class="hero-carousel__eyebrow">Инженерные решения</span>
                <h2 class="hero-carousel__title">Проектирование и подбор</h2>
                <p class="hero-carousel__lead">
                    Работа с проектными институтами: гидравлические расчёты, подбор спецификаций,
                    разработка ТЗ. Защита проектов перед экспертизой.
                </p>
                <div class="hero-carousel__actions">
                    <a href="#services" class="home-btn home-btn--primary">
                        Наши услуги
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                    </a>
                    <a href="#contacts" class="home-btn home-btn--outline">Оставить заявку</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Слайд 3 -->
    <div class="hero-carousel__slide" data-index="2">
        <div class="hero-carousel__bg" style="background-image: url('slide-3.webp');"></div>
        <div class="hero-carousel__overlay"></div>
        <div class="hero-carousel__inner">
            <div class="hero-carousel__content">
                <span class="hero-carousel__eyebrow">Инжиниринг полного цикла</span>
                <h2 class="hero-carousel__title">От проекта до пусконаладки</h2>
                <p class="hero-carousel__lead">
                    Подбор оборудования, монтаж, ввод в эксплуатацию и обслуживание —
                    силами сертифицированных специалистов Grossen Group.
                </p>
                <div class="hero-carousel__actions">
                    <a href="#services" class="home-btn home-btn--primary">
                        Подробнее
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                    </a>
                    <a href="#contacts" class="home-btn home-btn--outline">Оставить заявку</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================
         БЕЙДЖ «НОВОСТИ» — топ-3 из news/data/news.json
         ============================================================ -->
    <?php if (!empty($heroNewsTop3)): ?>
    <aside class="hero-news" id="heroNews" aria-label="Последние новости">
        <button type="button"
                class="hero-news__trigger"
                aria-expanded="false"
                aria-controls="heroNewsPanel">
            <span class="hero-news__dot" aria-hidden="true"></span>
            <span class="hero-news__label">Новости</span>
            <svg class="hero-news__chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 9l6 6 6-6"/>
            </svg>
        </button>

        <div class="hero-news__panel" id="heroNewsPanel">

            <!-- Полоса обратного отсчёта -->
            <div class="hero-news__progress" aria-hidden="true">
                <div class="hero-news__progress-bar" id="heroNewsProgressBar"></div>
            </div>

            <ul class="hero-news__list">
                <?php foreach ($heroNewsTop3 as $item):
                    $hasImage = !empty($item['has_image']);
                    $thumb = null;
                    if ($hasImage) {
                        $thumbSrc = $item['image_thumb'] ?: $item['image_url'];
                        $thumb = '/news/' . ltrim($thumbSrc, '/');
                    }
                ?>
                    <li class="hero-news__item">
                        <a class="hero-news__link" href="news/detail.php?id=<?= (int)$item['id'] ?>">
                            <span class="hero-news__text">
                                <span class="hero-news__date"><?= htmlspecialchars($item['date_human']) ?></span>
                                <span class="hero-news__title"><?= htmlspecialchars(news_excerpt($item['title'], 90)) ?></span>
                            </span>
                            <span class="hero-news__thumb">
                                <?php if ($hasImage && $thumb): ?>
                                    <img src="<?= htmlspecialchars($thumb) ?>" alt="" loading="lazy">
                                <?php else: ?>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path d="M21 15l-5-5L5 21"/>
                                    </svg>
                                <?php endif; ?>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="hero-news__foot">
                <a class="hero-news__all" href="news/">
                    Все новости
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
                <div class="hero-news__right">
                    <span class="hero-news__countdown" id="heroNewsCountdown"></span>
                    <button type="button" class="hero-news__close" id="heroNewsClose">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18"/>
                        </svg>
                        Закрыть
                    </button>
                </div>
            </div>
        </div>
    </aside>
    <?php endif; ?>

    <!-- Управление -->
    <div class="hero-carousel__controls">
        <div class="hero-carousel__dots" id="carouselDots">
            <button class="hero-carousel__dot active" data-index="0" aria-label="Слайд 1"></button>
            <button class="hero-carousel__dot" data-index="1" aria-label="Слайд 2"></button>
            <button class="hero-carousel__dot" data-index="2" aria-label="Слайд 3"></button>
        </div>
        <div class="hero-carousel__arrows">
            <button class="hero-carousel__arrow" id="mainPrev" aria-label="Назад">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button class="hero-carousel__arrow" id="mainNext" aria-label="Вперёд">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>

</section>



    <!-- ============================================================
         БЛОК «ПРЯМО СЕЙЧАС» — Live-проект
         ============================================================ -->
    <section class="home-live-section">
        <div class="max-w-7xl mx-auto px-6">
            <div class="home-live-card">
                
                <!-- Левая часть: Медиа-тайл (25-30% ширины) -->
                <div class="home-live-media">
                    <!-- Если есть видео, используйте этот тег (замените путь): -->
                    
                    <video autoplay loop muted playsinline poster="img/live-project.jpg">
                        <source src="img/live-project.mp4" type="video/mp4">
                    </video>
                   
                    <div class="home-live-media__overlay"></div>
                    
                    <div class="home-live-media__content">
                        <div class="home-live-badge">
                            <span class="home-live-badge__dot"></span>
                            В работе
                        </div>
                        <h3 class="home-live-media__title">ТЛК «Север»</h3>
                        <p class="home-live-media__desc">Водоканал, г. Москва</p>
                    </div>
                </div>

                <!-- Правая часть: Информация и прогресс -->
                <div class="home-live-content">
                    <div class="home-live-header">
                        <div class="home-live-title-wrap">
                            <div class="home-live-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M8.5 14.5A2.5 2.5 0 0011 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 11-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 002.5 2.5z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="home-live-title">Прямо сейчас</h2>
                                <p class="home-live-subtitle">Внедрение инженерного решения на объекте</p>
                            </div>
                        </div>
                        <div class="home-live-updated">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                            Обновлено сегодня
                        </div>
                    </div>

                    <!-- Прогресс-бар -->
                    <div class="home-live-progress">
                        <div class="home-live-progress__labels">
                            <span>Стадия реализации проекта</span>
                            <strong class="home-live-progress__value" id="liveProgressText">68%</strong>
                        </div>
                        <div class="home-live-progress__track">
                            <div class="home-live-progress__fill" id="liveProgressBar" data-progress="68"></div>
                        </div>
                    </div>

                    <!-- Две колонки с деталями -->
                    <div class="home-live-grid">
                        <!-- Колонка 1: Текущие работы -->
                        <div class="home-live-item">
                            <span class="home-live-item__label">Текущий этап</span>
                            <div class="home-live-item__value">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0093D0" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                Пусконаладка и шеф-монтаж
                            </div>
                            <p class="home-live-item__text">Установка 4 насосных агрегатов Vandjord завершена. Идет проверка автоматики и гидравлические испытания.</p>
                        </div>
                        
                        <!-- Колонка 2: Сроки и объем -->
                        <div class="home-live-item">
                            <span class="home-live-item__label">План-график</span>
                            <div class="home-live-item__value">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0093D0" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                До сдачи: 24 дня
                            </div>
                            <div class="home-live-dates">
                                <span class="home-live-date-item">Старт: <strong>12.08.2026</strong></span>
                                <span class="home-live-date-item">Сдача: <strong>15.12.2026</strong></span>
                            </div>
                        </div>
                    </div>

                    <!-- Подвал: CTA -->
                    <div class="home-live-footer">
                        <p class="home-live-footer__text">Хотите, чтобы ваш объект был следующим в списке наших приоритетов?</p>
                        <a href="#contacts" class="home-live-footer__link">
                            Обсудить ваш проект
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </section>
    

        <!-- ============================================================
         УСЛУГИ — Bento Grid
         ============================================================ -->
    <section id="services" class="services-bento">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="services-bento__head">
                <span class="home-eyebrow">Инжиниринг полного цикла</span>
                <h2 class="home-title">Услуги компании Grossen</h2>
                <p class="home-lead">Полный цикл — от подбора оборудования до пусконаладки и сервисного сопровождения.</p>
            </div>

            <div class="services-bento__grid">
                
                <!-- 1. Поставка (Большая карточка с фото) -->
                <div class="service-card service-card--large service-card--has-bg">
                    <div class="service-card__bg">
                        <!-- Сюда вы сможете добавить фото позже, просто раскомментировав: -->
                        <img src="img/usl_postavka_oborudovaniya.webp" alt="Складское помещение с оборудованием">
                    </div>
                    <div class="service-card__overlay"></div>
                    <div class="service-card__content">
                        <h3>Поставка</h3>
                        <p>Поставка насосного оборудования, запорно-регулирующей арматуры, станций повышения давления, блочных КНС.</p>
                    </div>
                </div>

                <!-- 2. Проектирование (Маленькая карточка) -->
                <div class="service-card service-card--small">
                    <div class="service-card__icon">
                        <!-- Иконка: Перо / Чертеж (Feather) -->
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l7-7 3 3-7 7-3-3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 2l7.586 7.586"/>
                            <circle cx="11" cy="11" r="2"/>
                        </svg>
                    </div>
                    <div class="service-card__content">
                        <h3>Проектирование и подбор</h3>
                        <p>Работа с проектными институтами, гидравлические расчёты, подбор оптимальных технических решений. Защита проектов. Агентские договоры с ПИ.</p>
                    </div>
                </div>

                <!-- 3. Монтаж и сервис (Маленькая карточка) -->
                <div class="service-card service-card--small">
                    <div class="service-card__icon">
                        <!-- Иконка: Инструменты / Настройки (Feather) -->
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                        </svg>
                    </div>
                    <div class="service-card__content">
                        <h3>Монтаж и сервис</h3>
                        <p>Собственный авторизованный сервисный центр VANDJORD, GRUNDFOS, РИДАН. Шеф-монтаж, пусконаладка, ЗИП, сервисные контракты.</p>
                    </div>
                </div>

                <!-- 4. Референс объектов (Большая карточка с фото) -->
                <div class="service-card service-card--large service-card--has-bg">
                    <div class="service-card__bg">
                        <!-- Сюда вы сможете добавить фото позже: -->
                        <img src="img/sustainablity-water-action-ind-regular-wide_768x430.avif" alt="Промышленный объект">
                    </div>
                    <div class="service-card__overlay"></div>
                    <div class="service-card__content">
                        <h3>Референс объектов</h3>
                        <p>Многолетний опыт поставок насосного оборудования GRUNDFOS, VANDJORD, CNP на объекты по всей России. Ввод в эксплуатацию. Ремонт.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    

        <!-- ============================================================
         КАТАЛОГ ПРОДУКЦИИ — плоские карточки
         ============================================================ -->
    <section id="catalog" class="home-catalog">
        <div class="max-w-7xl mx-auto px-6">

            <div class="home-catalog__head">
                <div class="home-catalog__head-text">
                    <span class="home-eyebrow">Продукция Vandjord</span>
                    <h2 class="home-title">Насосное оборудование</h2>
                    <p class="home-lead">Основные категории оборудования в наличии на складах Москвы и Перми.</p>
                </div>
                <a href="vandjord-catalog.php" class="home-catalog__all-link">
                    Весь каталог
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                </a>
            </div>

            <div class="home-catalog__grid">

                <!-- Центробежные -->
                <div class="home-catalog-card">
                    <div class="home-catalog-card__media">
                        <img src="/img/centrobezhnyje_sistemy-full.webp" alt="Центробежные системы" loading="lazy">
                    </div>
                    <div class="home-catalog-card__eyebrow">Промышленные насосы</div>
                    <h3 class="home-catalog-card__title">Центробежные системы</h3>
                    <ul class="home-catalog-card__list">
                        <li>
                            <a href="vandjord-catalog.php" class="home-catalog-card__item">
                                Одноступенчатые TPV
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="vandjord-catalog.php" class="home-catalog-card__item">
                                Моноблочные NBV
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="vandjord/nasosy-crv-crv-n/index.php" class="home-catalog-card__item">
                                Вертикальные CRV
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Водоотведение -->
                <div class="home-catalog-card">
                    <div class="home-catalog-card__media">
                        <img src="/img/vodootvedenie-full.webp" alt="Канализация и дренаж" loading="lazy">
                    </div>
                    <div class="home-catalog-card__eyebrow">Водоотведение</div>
                    <h3 class="home-catalog-card__title">Канализация и дренаж</h3>
                    <ul class="home-catalog-card__list">
                        <li>
                            <a href="vandjord-catalog.php" class="home-catalog-card__item">
                                Насосы серии VSL
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="vandjord-catalog.php" class="home-catalog-card__item">
                                Установки PROLIFT
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="vandjord-catalog.php" class="home-catalog-card__item">
                                Режущие VSG
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Насосные станции -->
                <div class="home-catalog-card">
                    <div class="home-catalog-card__media">
                        <img src="/img/povyshenie_davleniya-full.webp" alt="Установки повышения давления" loading="lazy">
                    </div>
                    <div class="home-catalog-card__eyebrow">Насосные станции</div>
                    <h3 class="home-catalog-card__title">Установки повышения давления</h3>
                    <ul class="home-catalog-card__list">
                        <li>
                            <a href="vandjord-catalog.php" class="home-catalog-card__item">
                                Пожаротушение MX
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="vandjord-catalog.php" class="home-catalog-card__item">
                                Давление Hydro ME
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="vandjord-catalog.php" class="home-catalog-card__item">
                                Дозирование LIGAO
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

        <!-- ============================================================
         ОБЪЕКТЫ — горизонтальная лента
         ============================================================ -->
    <section id="projects" class="home-projects">
        <div class="home-projects__head">
            <div class="home-projects__head-text">
                <span class="home-eyebrow">Портфолио</span>
                <h2 class="home-title">Знаковые объекты</h2>
                <p class="home-lead">Надёжные инженерные решения для лидеров промышленности и крупнейших инфраструктурных узлов России.</p>
            </div>
            <div class="home-projects__controls">
                <button type="button" id="prevBtn" class="home-projects__arrow" aria-label="Назад">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button type="button" id="nextBtn" class="home-projects__arrow" aria-label="Вперёд">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="home-projects__scroll project-scroll">

            <!-- Объект 1 -->
            <a href="#contacts" class="home-project-card">
                <div class="home-project-card__media">
                    <img src="/img/obukhov_ural-full.webp" alt="VOLVO автоцентр «Обухов-Урал»" loading="lazy">
                    <span class="home-project-card__badge">Автоцентры</span>
                </div>
                <div class="home-project-card__body">
                    <span class="home-project-card__region">Екатеринбург / Пермь</span>
                    <h3 class="home-project-card__title">VOLVO автоцентр «Обухов-Урал»</h3>
                    <p class="home-project-card__text">Поставка и проектирование систем водоснабжения и отопления для сервисных зон и шоу-румов премиум-класса.</p>
                    <div class="home-project-card__tags">
                        <span class="home-project-card__tag">Насосные узлы</span>
                        <span class="home-project-card__tag">Сервис</span>
                    </div>
                </div>
            </a>

            <!-- Объект 2 -->
            <a href="#contacts" class="home-project-card">
                <div class="home-project-card__media">
                    <img src="/img/kurort_ust_kachka-full.webp" alt="Курорт Усть-Качка" loading="lazy">
                    <span class="home-project-card__badge">Курорты</span>
                </div>
                <div class="home-project-card__body">
                    <span class="home-project-card__region">Пермский край</span>
                    <h3 class="home-project-card__title">Курорт «Усть-Качка»</h3>
                    <p class="home-project-card__text">Комплексная модернизация инженерных сетей крупнейшего бальнеологического курорта. Стабильное водоснабжение и водоотведение корпусов.</p>
                    <div class="home-project-card__tags">
                        <span class="home-project-card__tag">Vandjord CRV</span>
                        <span class="home-project-card__tag">Магистральные сети</span>
                    </div>
                </div>
            </a>

            <!-- Объект 3 -->
            <a href="#contacts" class="home-project-card">
                <div class="home-project-card__media">
                    <img src="/img/vankor_novyj_urengoj-full.webp" alt="ГТС месторождения «Ванкор»" loading="lazy">
                    <span class="home-project-card__badge">Нефтегаз</span>
                </div>
                <div class="home-project-card__body">
                    <span class="home-project-card__region">Новый Уренгой</span>
                    <h3 class="home-project-card__title">ГТС месторождения «Ванкор»</h3>
                    <p class="home-project-card__text">Участие в реконструкции газотурбинной станции. Поставка надёжного оборудования для работы в экстремальных климатических условиях.</p>
                    <div class="home-project-card__tags">
                        <span class="home-project-card__tag">Промышленный холод</span>
                        <span class="home-project-card__tag">Шеф-монтаж</span>
                    </div>
                </div>
            </a>

            <!-- Объект 4 -->
            <a href="#contacts" class="home-project-card">
                <div class="home-project-card__media">
                    <img src="/img/cherepovetskij_azot-full.webp" alt="ОАО «Череповецкий Азот»" loading="lazy">
                    <span class="home-project-card__badge">Химия</span>
                </div>
                <div class="home-project-card__body">
                    <span class="home-project-card__region">Череповец</span>
                    <h3 class="home-project-card__title">ОАО «Череповецкий Азот»</h3>
                    <p class="home-project-card__text">Поставка специализированного насосного оборудования для агрессивных сред и химических производственных линий предприятия.</p>
                    <div class="home-project-card__tags">
                        <span class="home-project-card__tag">Химостойкие насосы</span>
                        <span class="home-project-card__tag">Vandjord Special</span>
                    </div>
                </div>
            </a>

            <!-- Объект 5 -->
            <a href="#contacts" class="home-project-card">
                <div class="home-project-card__media">
                    <img src="/img/kaluzhskaya_sbytovaya_kompaniya-full.webp" alt="ГТС ОАО «Калужская сбытовая компания»" loading="lazy">
                    <span class="home-project-card__badge">Энергетика</span>
                </div>
                <div class="home-project-card__body">
                    <span class="home-project-card__region">Обнинск</span>
                    <h3 class="home-project-card__title">ГТС ОАО «Калужская сбытовая компания»</h3>
                    <p class="home-project-card__text">Оснащение газотурбинной электростанции высоконапорными насосными системами и запорной арматурой VAG.</p>
                    <div class="home-project-card__tags">
                        <span class="home-project-card__tag">VAG Armaturen</span>
                        <span class="home-project-card__tag">Питательные насосы</span>
                    </div>
                </div>
            </a>

        </div>
    </section>

      <!-- ============================================================
         НОВОСТИ — Компактная лента, из news.json
         ============================================================ -->
    <?php if (!empty($homeNews)): ?>
    <section id="news" class="home-news">
        <div class="home-news__inner">

            <div class="home-news__head">
                <div class="home-news__head-text">
                    <span class="home-eyebrow">Медиа-центр</span>
                    <h2 class="home-title">Новости и события</h2>
                    <p class="home-lead">Корпоративные события, релизы и технические материалы компании.</p>
                </div>
                <a href="news/" class="home-news__all-link">
                    Все новости
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                </a>
            </div>

            <div class="home-news__slider">
                <?php foreach ($homeNews as $item):
                    $thumb = null;
                    if (!empty($item['image_thumb'])) {
                        $thumb = '/news/' . ltrim($item['image_thumb'], '/');
                    } elseif (!empty($item['image_url'])) {
                        $thumb = '/news/' . ltrim($item['image_url'], '/');
                    }
                    $hasImage = $item['has_image'] && $thumb;
                ?>
                    <a href="news/detail.php?id=<?= (int)$item['id'] ?>" class="home-news__mini-card">
                        <div class="home-news__mini-media<?= $hasImage ? '' : ' home-news__mini-media--empty' ?>">
                            <?php if ($hasImage): ?>
                                <img src="<?= htmlspecialchars($thumb) ?>" 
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
                        <div class="home-news__mini-body">
                            <div class="home-news__mini-date"><?= htmlspecialchars($item['date_human']) ?></div>
                            <h3 class="home-news__mini-title"><?= htmlspecialchars($item['title']) ?></h3>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

        </div>
    </section>
    <?php endif; ?>

        <!-- ============================================================
         «НАМ ДОВЕРЯЮТ» — сетка ключевых клиентов
         ============================================================ -->
    <?php if (!empty($homeFeaturedClients)): ?>
    <section class="home-clients" id="clients">
        <div class="max-w-7xl mx-auto px-6">
            <div class="home-section-head fade-in">
                <span class="home-eyebrow">Нам доверяют</span>
                <h2 class="home-title">Крупнейшие заказчики России</h2>
                <p class="home-lead">Инфраструктурные операторы, промышленные предприятия и застройщики, с которыми мы работаем.</p>
            </div>

            <div class="home-clients__grid">
                <?php foreach ($homeFeaturedClients as $client): ?>
                    <div class="home-client" title="<?= htmlspecialchars($client['name']) ?>">
                        <div class="home-client__logo">
                            <img src="referral/assets/logos/<?= htmlspecialchars($client['logo']) ?>"
                                 alt="<?= htmlspecialchars($client['name']) ?>"
                                 class="<?= !empty($client['light']) ? 'home-logo--light' : '' ?>"
                                 loading="lazy">
                        </div>
                        <div class="home-client__name"><?= htmlspecialchars($client['label']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>


    <!-- ============================================================
     КОНТАКТЫ / CTA — в эстетике referral
     ============================================================ -->
    <section id="contacts" class="cta-light">
        <div class="cta-light__inner">
            <div class="cta-light__grid">
                <div>
                    <h2 class="cta-light__title">Свяжитесь с экспертами Grossen</h2>

                    <div class="cta-light__cards">
                        <div>
                            <span class="cta-light__card-label">Телефон</span>
                            <a href="tel:84955809589" class="cta-light__card-value">8 495 580-95-89</a>
                            <p class="cta-light__card-note">Круглосуточная техническая поддержка</p>
                        </div>
                        <div>
                            <span class="cta-light__card-label">Email</span>
                            <a href="mailto:moscow@grossen.ru" class="cta-light__card-value">moscow@grossen.ru</a>
                            <p class="cta-light__card-note">Запросы на подбор и КП</p>
                        </div>
                    </div>

                    <div class="cta-light__office">
                        <span class="cta-light__card-label">Главный офис</span>
                        <p class="cta-light__office-line">Москва, ул. Флотская, 5Б, оф. 203</p>
                        <p class="cta-light__office-note">Инжиниринговый центр: Пермь, ул. Дзержинского, 47</p>
                    </div>
                </div>

                <div class="cta-light__form-wrap">
                    <h3 class="cta-light__form-title">Оставить заявку</h3>
                    <p class="cta-light__form-lead">Ответим в течение 15 минут в рабочее время</p>

                    <form class="cta-light__form" id="ctaForm" onsubmit="event.preventDefault(); this.querySelector('button[type=submit]').textContent='Заявка отправлена';">
                        <input type="text" placeholder="Ваше имя" class="cta-light__input" required>
                        <input type="tel" placeholder="Номер телефона" class="cta-light__input" required>
                        <input type="text" id="ctaCompany" name="company" placeholder="Компания" class="cta-light__input">
                        <textarea id="ctaMessage" name="message" rows="3" placeholder="Сообщение или модель оборудования" class="cta-light__input cta-light__textarea"></textarea>
                        <button type="submit" class="cta-light__submit">Получить консультацию</button>
                        <p class="cta-light__note">Нажимая кнопку, вы соглашаетесь с политикой обработки персональных данных</p>
                    </form>
                </div>
            </div>
        </div>
    </section>
    

<?php

/* ===== Page-specific скрипты: слайдер проектов + карусель главной + бейдж новостей ===== */
$extra_scripts = <<<'HTML'
<script>
    // Слайдер проектов (только на главной)
    (function () {
        const slider  = document.querySelector('.project-scroll');
        const nextBtn = document.getElementById('nextBtn');
        const prevBtn = document.getElementById('prevBtn');
        if (!slider || !nextBtn || !prevBtn) return;

        nextBtn.addEventListener('click', () => slider.scrollBy({ left:  350, behavior: 'smooth' }));
        prevBtn.addEventListener('click', () => slider.scrollBy({ left: -350, behavior: 'smooth' }));
    })();

        // Главная карусель (только на главной)
    document.addEventListener('DOMContentLoaded', function () {
        const items   = document.querySelectorAll('.hero-carousel__slide');
        const dots    = document.querySelectorAll('.hero-carousel__dot');
        const nextBtn = document.getElementById('mainNext');
        const prevBtn = document.getElementById('mainPrev');
        if (!items.length || !nextBtn || !prevBtn) return;

        let currentIndex = 0;
        let timer;

        function showSlide(index) {
            items.forEach(item => item.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            currentIndex = (index + items.length) % items.length;

            items[currentIndex].classList.add('active');
            if (dots[currentIndex]) dots[currentIndex].classList.add('active');

            resetTimer();
        }

        function nextSlide() { showSlide(currentIndex + 1); }
        function prevSlide() { showSlide(currentIndex - 1); }

        function resetTimer() {
            clearInterval(timer);
            timer = setInterval(nextSlide, 7000);
        }

        nextBtn.addEventListener('click', nextSlide);
        prevBtn.addEventListener('click', prevSlide);
        dots.forEach(dot => dot.addEventListener('click', function () {
            showSlide(parseInt(this.dataset.index, 10));
        }));

        resetTimer();
    });

    // ============================================================
    // Бейдж «Новости» в Hero-секции
    // ------------------------------------------------------------
    // УПРОЩЁННАЯ ЛОГИКА:
    // 1. Автораскрытие через 1 s после загрузки — если не закрыт
    //    в рамках сессии (флаг в sessionStorage).
    // 2. При этом запускается ЕДИНСТВЕННЫЙ 10-секундный отсчёт,
    //    который автоматически закроет бейдж.
    // 3. Больше автозакрытие за всю жизнь страницы НЕ запускается.
    //    Кнопка-пилюля и «Закрыть» просто открывают / закрывают —
    //    без всяких таймеров.
    // 4. Если пользователь закрыл вручную во время отсчёта —
    //    отсчёт просто отменяется.
    // 5. Позиция badge.top синхронизируется с центром eyebrow
    //    активного слайда через MutationObserver.
    // ============================================================
    (function () {
        'use strict';
        var badge = document.getElementById('heroNews');
        if (!badge) return;

        var trigger     = badge.querySelector('.hero-news__trigger');
        var closeBtn    = document.getElementById('heroNewsClose');
        var progressBar = document.getElementById('heroNewsProgressBar');
        var countLabel  = document.getElementById('heroNewsCountdown');
        var hero        = badge.closest('.hero-carousel');

        var STORAGE_KEY   = 'heroNewsClosed_v1';
        var OPEN_DELAY_MS = 1000;
        var COUNTDOWN_MS  = 10000;

        var timerStarted     = false; // запускался ли автотаймер за всю жизнь страницы
        var countdownTimeout = null;
        var progressInterval = null;
        var startTs          = 0;

        function isClosedForSession() {
            try { return sessionStorage.getItem(STORAGE_KEY) === '1'; }
            catch (e) { return false; }
        }
        function markClosedForSession() {
            try { sessionStorage.setItem(STORAGE_KEY, '1'); } catch (e) {}
        }

        /* --- Индикаторы --- */
        function resetIndicators() {
            if (progressBar) {
                progressBar.style.width = '100%';
                progressBar.style.opacity = '1';
            }
            if (countLabel) {
                countLabel.textContent = Math.round(COUNTDOWN_MS / 1000) + 'с';
                countLabel.classList.remove('is-off');
            }
        }
        function hideIndicators() {
            if (progressBar) {
                progressBar.style.width = '0%';
                progressBar.style.opacity = '0';
            }
            if (countLabel) {
                countLabel.textContent = '';
                countLabel.classList.add('is-off');
            }
        }

        /* --- Запуск / отмена отсчёта --- */
        function startCountdown() {
            resetIndicators();
            startTs = Date.now();

            progressInterval = setInterval(function () {
                var elapsed = Date.now() - startTs;
                var left = Math.max(0, COUNTDOWN_MS - elapsed);
                var ratio = left / COUNTDOWN_MS;
                if (progressBar) progressBar.style.width = (ratio * 100).toFixed(1) + '%';
                if (countLabel) countLabel.textContent = Math.ceil(left / 1000) + 'с';
            }, 100);

            countdownTimeout = setTimeout(function () {
                closeBadge();
                markClosedForSession();
            }, COUNTDOWN_MS);
        }
        function cancelCountdown() {
            if (countdownTimeout) { clearTimeout(countdownTimeout); countdownTimeout = null; }
            if (progressInterval) { clearInterval(progressInterval); progressInterval = null; }
            hideIndicators();
        }

        /* --- Открытие / закрытие --- */
        function openBadge() {
            badge.classList.add('is-open');
            if (trigger) trigger.setAttribute('aria-expanded', 'true');

            /* Автотаймер — ТОЛЬКО один раз за всю жизнь страницы */
            if (!timerStarted) {
                timerStarted = true;
                startCountdown();
            }
        }
        function closeBadge() {
            badge.classList.remove('is-open');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
            cancelCountdown();
        }

        /* --- Кнопка-пилюля: toggle --- */
        if (trigger) {
            trigger.addEventListener('click', function () {
                if (badge.classList.contains('is-open')) {
                    closeBadge();
                    markClosedForSession();
                } else {
                    openBadge();
                }
            });
        }

        /* --- Кнопка «Закрыть» --- */
        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                closeBadge();
                markClosedForSession();
            });
        }

        /* --- Автозапуск при загрузке --- */
        if (!isClosedForSession()) {
            setTimeout(openBadge, OPEN_DELAY_MS);
        }

        /* --- Синхронизация top с eyebrow активного слайда --- */
        function syncBadgePosition() {
            if (!hero) return;
            var activeEyebrow = hero.querySelector('.hero-carousel__slide.active .hero-carousel__eyebrow');
            if (!activeEyebrow) return;
            var heroRect    = hero.getBoundingClientRect();
            var eyebrowRect = activeEyebrow.getBoundingClientRect();
            var eyebrowCenterFromHeroTop = (eyebrowRect.top + eyebrowRect.height / 2) - heroRect.top;
            var triggerH = trigger ? trigger.offsetHeight : 40;
            var desiredTop = eyebrowCenterFromHeroTop - triggerH / 2;
            badge.style.top = Math.max(16, Math.round(desiredTop)) + 'px';
        }

        syncBadgePosition();
        window.addEventListener('load', syncBadgePosition);
        window.addEventListener('resize', syncBadgePosition);
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(syncBadgePosition);
        }

        if ('MutationObserver' in window && hero) {
            var slides = hero.querySelectorAll('.hero-carousel__slide');
            var obs = new MutationObserver(function () { syncBadgePosition(); });
            slides.forEach(function (s) {
                obs.observe(s, { attributes: true, attributeFilter: ['class'] });
            });
        }
    })();

    // Анимация прогресс-бара в блоке "Прямо сейчас"
    (function() {
        var progressBar = document.getElementById('liveProgressBar');
        var progressText = document.getElementById('liveProgressText');
        
        if (!progressBar || !progressText) return;

        var targetProgress = parseInt(progressBar.getAttribute('data-progress'), 10);
        var animated = false;

        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting && !animated) {
                    animated = true;
                    
                    // Запускаем заполнение полосы (через CSS transition)
                    setTimeout(function() {
                        progressBar.style.width = targetProgress + '%';
                    }, 200);

                    // Анимация цифры (от 0 до target)
                    var start = null;
                    var duration = 1500;
                    
                    function step(timestamp) {
                        if (!start) start = timestamp;
                        var progress = Math.min((timestamp - start) / duration, 1);
                        // Ease out cubic
                        var eased = 1 - Math.pow(1 - progress, 3);
                        progressText.textContent = Math.floor(eased * targetProgress) + '%';
                        if (progress < 1) {
                            window.requestAnimationFrame(step);
                        }
                    }
                    window.requestAnimationFrame(step);
                }
            });
        }, { threshold: 0.5 });

        observer.observe(progressBar);
    })();
</script>
HTML;

require __DIR__ . '/footer.php';
?>