<?php
/* ===== Параметры страницы ===== */
$page_title       = 'Насосное оборудование Vandjord — каталог серий | Официальный дистрибьютор Grossen Group';
$page_description = 'Полный каталог насосного оборудования Vandjord: центробежные, канализационные, дренажные, дозировочные насосы, установки повышения давления, автоматика. Официальный дистрибьютор в России. Подбор по параметрам, аналоги Grundfos, склад в Москве и Перми.';
$current_page     = 'vandjord';

/* ===== Стили, специфичные для этой страницы =====
   Hero и секция применения — собственные классы, которых нет
   в общем style.css. Паддинги 96px совпадают с секциями главной,
   компактный режим по высоте экрана — как в разделе 8 style.css. */
$extra_head = <<<'HTML'
<style>
/* Hero-секция каталога Vandjord */
.cat-hero {
    position: relative;
    overflow: hidden;
    /* Мягкий голубоватый градиент — канва для анимации */
    background: linear-gradient(180deg, #F7FAFD 0%, #FFFFFF 100%);
    padding: 96px 0;
}

/* ---------- Слой 1: Атмосфера (дрейфующие градиенты) ---------- */
.cat-hero__bg {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    overflow: hidden;
}
.cat-hero__bg::before {
    content: "";
    position: absolute;
    inset: -15%;
    background:
        radial-gradient(ellipse 700px 500px at 18% 30%, rgba(0,147,208,0.10), transparent 60%),
        radial-gradient(ellipse 600px 400px at 82% 70%, rgba(0,79,158,0.09),  transparent 60%),
        radial-gradient(ellipse 500px 380px at 55% 55%, rgba(0,147,208,0.06), transparent 60%);
    animation: heroAurora 22s ease-in-out infinite alternate;
    will-change: transform;
}
@keyframes heroAurora {
    0%   { transform: translate3d(-3%, -2%, 0) scale(1);    }
    50%  { transform: translate3d( 2%,  3%, 0) scale(1.06); }
    100% { transform: translate3d( 4%, -1%, 0) scale(1.02); }
}

/* ---------- Слой 2: Течение (SVG-волны) ---------- */
.cat-hero__waves {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    display: block;
}
.wave {
    fill: none;
    stroke: url(#catHeroWaveGrad);
    stroke-width: 0.5;
    stroke-linecap: round;
    /* 240 «комета» + 1400 пустоты. Итого цикл 1640 */
    stroke-dasharray: 800 1400;
    stroke-dashoffset: 0;
    animation: waveFlow 14s linear infinite;
    animation-delay: var(--delay, 0s);
    opacity: 0.45;
}
@keyframes waveFlow {
    to { stroke-dashoffset: -1640; }
}

/* ---------- Слой 3: Частицы ---------- */
.cat-hero__dot {
    position: absolute;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #0093D0;
    box-shadow: 0 0 14px 3px rgba(0,147,208,0.35);
    opacity: 0.5;
    animation: dotFloat 14s ease-in-out infinite;
    will-change: transform, opacity;
}
@keyframes dotFloat {
    0%, 100% { transform: translate3d(0, 0, 0);         opacity: 0.35; }
    50%      { transform: translate3d(40px, -25px, 0);  opacity: 0.75; }
}

/* Контент поверх фона */
.cat-hero .container {
    position: relative;
    z-index: 1;
}

/* Уважаем настройку «уменьшить движение» */
@media (prefers-reduced-motion: reduce) {
    .cat-hero__bg::before,
    .wave,
    .cat-hero__dot {
        animation: none;
    }
}

/* ---------- Статистика героя ---------- */
.cat-hero__stats {
    display: flex;
    gap: 48px;
    flex-wrap: wrap;
    margin-top: 48px;
}
.cat-hero__stat-num {
    font-size: 32px;
    font-weight: 800;
    line-height: 1;
    color: #004F9E;
    letter-spacing: -0.02em;
}
.cat-hero__stat-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: #9CA3AF;
    margin-top: 8px;
}
.cat-hero__actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 36px;
}

/* Секция применения */
.cat-applications {
    background: #fff;
    padding: 96px 0;
}
.cat-applications__tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 32px;
}

/* Панель фильтров каталога */
.cat-filter-panel {
    background: #fff;
    border: 1px solid #E5E9ED;
    padding: 24px;
    margin-bottom: 32px;
}
.cat-filter-panel__row {
    display: flex;
    gap: 16px;
    align-items: center;
}
.cat-filter-panel__chips {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.cat-filter-panel__selects {
    display: flex;
    gap: 32px;
    align-items: center;
    flex-wrap: wrap;
    border-top: 1px solid #E5E9ED;
    padding-top: 20px;
}
.cat-filter-panel__select-group {
    display: flex;
    align-items: center;
    gap: 12px;
}
.cat-filter-panel__select-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #9CA3AF;
}
.cat-filter-panel__checks {
    display: flex;
    gap: 24px;
    margin-left: auto;
}

.cat-result {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}
.cat-result__count {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #9CA3AF;
}
.cat-result__count b {
    color: #004F9E;
}

.cat-series-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

.cat-empty {
    background: #fff;
    border: 1px solid #E5E9ED;
    padding: 64px 24px;
    text-align: center;
}
.cat-empty p {
    color: #6B7280;
    margin-bottom: 8px;
}
.cat-empty__hint {
    font-size: 13px;
    color: #9CA3AF;
}
.cat-empty__hint a {
    color: #004F9E;
    font-weight: 700;
    border-bottom: 1px solid #0093D0;
    padding-bottom: 1px;
}

/* Компактный режим по высоте вьюпорта — совпадает с разделом 8 style.css */
@media (max-height: 720px) {
    .cat-hero,
    .cat-applications {
        padding-top: 56px;
        padding-bottom: 56px;
    }
    .cat-hero__stats {
        margin-top: 32px;
    }
    .cat-hero__stat-num {
        font-size: 28px;
    }
}
@media (max-height: 600px) {
    .cat-hero,
    .cat-applications {
        padding-top: 40px;
        padding-bottom: 40px;
    }
}

/* Адаптив по ширине */
@media (max-width: 1024px) {
    .cat-series-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 768px) {
    .cat-hero,
    .cat-applications {
        padding: 56px 0;
    }
    .cat-hero__stats {
        gap: 32px;
    }
    .cat-hero__stat-num {
        font-size: 26px;
    }
    .cat-filter-panel__row {
        flex-direction: column;
        align-items: stretch;
    }
    .cat-filter-panel__selects {
        gap: 20px;
    }
    .cat-filter-panel__checks {
        margin-left: 0;
        width: 100%;
        justify-content: space-between;
    }
}
@media (max-width: 640px) {
    .cat-series-grid {
        grid-template-columns: 1fr;
    }
    .cat-hero__stats {
        gap: 24px;
    }
}
</style>
HTML;

require __DIR__ . '/header.php';
?>

<!-- ХЛЕБНЫЕ КРОШКИ — единый сквозной элемент (.breadcrumbs в css/style.css) -->
<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <div class="breadcrumbs__inner">
        <a href="index.php">Главная</a>
        <span class="breadcrumbs__sep">/</span>
        <a href="vandjord-catalog.php">Продукция</a>
        <span class="breadcrumbs__sep">/</span>
        <span class="breadcrumbs__current">Vandjord</span>
    </div>
</nav>

<!-- ============================================================
     HERO — светлый, в стиле referral, с анимированным фоном
     ============================================================ -->
<section class="cat-hero">
    <!-- Анимированный фон: атмосфера + волны + частицы -->
    <div class="cat-hero__bg" aria-hidden="true">
        <svg class="cat-hero__waves" viewBox="0 0 1440 600" preserveAspectRatio="none">
            <defs>
                <linearGradient id="catHeroWaveGrad" x1="0" y1="0" x2="1" y2="0">
                    <stop offset="0%"  stop-color="#0093D0" stop-opacity="0"/>
                    <stop offset="35%" stop-color="#0093D0" stop-opacity="1"/>
                    <stop offset="65%" stop-color="#004F9E" stop-opacity="1"/>
                    <stop offset="100%" stop-color="#004F9E" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <path class="wave" style="--delay: 0s;"    d="M0,90  C300,40  500,140 720,90  C940,40  1140,140 1440,90"/>
            <path class="wave" style="--delay: -1.6s;" d="M0,200 C300,150 500,250 720,200 C940,150 1140,250 1440,200"/>
            <path class="wave" style="--delay: -3.2s;" d="M0,300 C300,250 500,350 720,300 C940,250 1140,350 1440,300"/>
            <path class="wave" style="--delay: -4.8s;" d="M0,400 C300,350 500,450 720,400 C940,350 1140,450 1440,400"/>
            <path class="wave" style="--delay: -6.4s;" d="M0,500 C300,450 500,550 720,500 C940,450 1140,550 1440,500"/>
        </svg>
        <span class="cat-hero__dot" style="top: 18%; left: 12%; animation-delay: 0s;"></span>
        <span class="cat-hero__dot" style="top: 62%; left: 78%; animation-delay: -3s;"></span>
        <span class="cat-hero__dot" style="top: 38%; left: 48%; animation-delay: -6s;"></span>
        <span class="cat-hero__dot" style="top: 78%; left: 22%; animation-delay: -9s;"></span>
    </div>

    <div class="container">
        <div class="home-section-head fade-in" style="max-width: 780px;">
            <span class="home-eyebrow">Каталог Vandjord</span>
            <h1 class="home-title home-title--lg">Насосное оборудование Vandjord</h1>
            <p class="home-lead">
                Полный каталог серий: центробежные, канализационные, дренажные и дозировочные насосы,
                установки повышения давления и пожаротушения, автоматика. Подбор по параметрам,
                аналоги Grundfos, склад в Москве и Перми.
            </p>
        </div>

        <div class="cat-hero__actions fade-in">
            <a href="#catalog" class="home-btn home-btn--primary">
                Подобрать по параметрам
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
            </a>
            <a href="#" class="home-btn home-btn--outline">Скачать каталог PDF</a>
        </div>

        <div class="cat-hero__stats fade-in">
            <div>
                <div class="cat-hero__stat-num">30+</div>
                <div class="cat-hero__stat-label">Серий в каталоге</div>
            </div>
            <div>
                <div class="cat-hero__stat-num">6</div>
                <div class="cat-hero__stat-label">Категорий</div>
            </div>
            <div>
                <div class="cat-hero__stat-num">80%</div>
                <div class="cat-hero__stat-label">Совместимость с Grundfos</div>
            </div>
            <div>
                <div class="cat-hero__stat-num">2</div>
                <div class="cat-hero__stat-label">Склада: МСК и Пермь</div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     КАТАЛОГ СЕРИЙ — обёртка .home-catalog даёт серый фон,
     паддинг 96px и компактный режим по высоте экрана.
     ============================================================ -->
<section id="catalog" class="home-catalog">
    <div class="container">

        <div class="home-catalog__head fade-in">
            <div class="home-catalog__head-text">
                <span class="home-eyebrow">Каталог Vandjord</span>
                <h2 class="home-title">Серии оборудования</h2>
                <p class="home-lead">Фильтруйте по параметрам и запрашивайте КП в один клик.</p>
            </div>
        </div>

        <!-- ПАНЕЛЬ ФИЛЬТРА -->
        <div class="cat-filter-panel fade-in">
            <div class="cat-filter-panel__row">
                <input id="searchInput" type="text" class="catalog-search" placeholder="Поиск по серии или названию: CRV, канализационный, дозировочный…">
                <button id="resetBtn" class="cat-chip">Сбросить</button>
            </div>
            <div class="cat-filter-panel__row" style="margin-top: 20px;">
                <div class="cat-filter-panel__chips" id="chipsRow"></div>
            </div>
            <div class="cat-filter-panel__selects">
                <label class="cat-filter-panel__select-group">
                    <span class="cat-filter-panel__select-label">Расход</span>
                    <select id="flowSelect" class="filter-select">
                        <option value="any">Любой, м³/ч</option>
                        <option value="s">до 50</option>
                        <option value="m">50 — 400</option>
                        <option value="l">400 — 2000</option>
                        <option value="xl">свыше 2000</option>
                    </select>
                </label>
                <label class="cat-filter-panel__select-group">
                    <span class="cat-filter-panel__select-label">Напор</span>
                    <select id="headSelect" class="filter-select">
                        <option value="any">Любой, м</option>
                        <option value="s">до 60</option>
                        <option value="m">60 — 170</option>
                        <option value="l">свыше 170</option>
                    </select>
                </label>
                <div class="cat-filter-panel__checks">
                    <label class="filter-label"><input type="checkbox" id="stockCheck" class="filter-check"> На складе</label>
                    <label class="filter-label"><input type="checkbox" id="analogCheck" class="filter-check"> Аналог Grundfos</label>
                </div>
            </div>
        </div>

        <div class="cat-result">
            <span class="cat-result__count">Найдено серий: <b id="resultCount">30</b></span>
        </div>

        <!-- СЕТКА КАРТОЧЕК -->
        <div id="seriesGrid" class="cat-series-grid"></div>

        <div id="emptyState" class="cat-empty hidden">
            <p>По заданным параметрам ничего не найдено.</p>
            <p class="cat-empty__hint">Сбросьте фильтры или <a href="#contacts">запросите подбор у инженера</a> — мы подберём решение под вашу задачу.</p>
        </div>
    </div>
</section>

<!-- ============================================================
     ОБЛАСТИ ПРИМЕНЕНИЯ — белая секция, 96px по вертикали
     ============================================================ -->
<section class="cat-applications">
    <div class="container">
        <div class="home-section-head fade-in">
            <span class="home-eyebrow">Подбор по задаче</span>
            <h2 class="home-title">Области применения</h2>
        </div>
        <div class="cat-applications__tags fade-in">
            <a href="#" class="app-tag">Водоснабжение</a>
            <a href="#" class="app-tag">Теплоснабжение и отопление</a>
            <a href="#" class="app-tag">Холодоснабжение</a>
            <a href="#" class="app-tag">Водоотведение и КНС</a>
            <a href="#" class="app-tag">Пожаротушение</a>
            <a href="#" class="app-tag">Промышленные процессы</a>
            <a href="#" class="app-tag">Химические реагенты</a>
            <a href="#" class="app-tag">Ирригация</a>
        </div>
        <p class="home-lead fade-in" style="max-width: 780px;">
            Не нашли свою задачу? Инженеры Grossen Group выполнят гидравлический расчет и подберут
            оборудование под спецификацию — от одного насоса до насосной станции в сборе.
        </p>
    </div>
</section>

<!-- ============================================================
     КОНТАКТЫ / CTA — в эстетике referral (как на главной)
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
/* ===== Page-specific скрипты: фильтры каталога Vandjord ===== */
$extra_scripts = <<<'HTML'
<script>
/* ================= ДАННЫЕ КАТАЛОГА =================
   [0] код серии, [1] название, [2] id категории,
   [3] расход числом (м³/ч) или null, [4] напор числом (м) или null,
   [5] расход строкой, [6] напор строкой,
   [7] бейдж аналога или '', [8] на складе (0/1), [9] URL страницы серии */
var CATS = ['', 'Центробежные насосы', 'Установки давления', 'Дренаж и канализация', 'Насосы с мокрым ротором', 'Автоматика', 'Дозировочные насосы'];
var CAT_SHORT = ['', 'Центробежные', 'Установки давления', 'Дренаж и канализация', 'Shinhoo', 'Автоматика', 'Дозировочные'];
var DATA = [
    ['CRV, CRV-N', 'Вертикальные многоступенчатые насосы', 1, 360, 330, 'до 360 м³/ч', 'до 330 м', 'Аналог Grundfos CR', 1, 'vandjord/nasosy-crv-crv-n/'],
    ['TPV', 'Одноступенчатые насосы «ин-лайн»', 1, 1870, 150, 'до 1870 м³/ч', 'до 150 м', '', 1],
    ['TPE', 'Частотно-регулируемые насосы «ин-лайн»', 1, null, null, '—', '—', 'Аналог Grundfos TPE', 0],
    ['NBV, VNK, NBV INOX', 'Консольные и консольно-моноблочные насосы', 1, 1750, 150, 'до 1750 м³/ч', 'до 150 м', 'Аналог Grundfos NBG', 1],
    ['VLS (V)', 'Насосы двухстороннего хода', 1, 25000, 250, 'до 25000 м³/ч', 'до 250 м', '', 0],
    ['Hydro-ME', 'Установки повышения давления', 2, 110, 167, 'до 110 м³/ч', 'до 167 м', 'Аналог Grundfos Hydro MPC', 1],
    ['Hydro MX', 'Установки пожаротушения', 2, null, null, '—', '—', '', 0],
    ['APV', 'Дренажные насосы', 3, 157, 57, 'до 157 м³/ч', 'до 57 м', '', 1],
    ['VDW, VDS', 'Промышленные дренажные насосы для тяжёлых условий', 3, 408, 200, 'до 408 м³/ч', 'до 200 м', '', 0],
    ['VSL-T', 'Погружные насосы для высокотемпературных стоков', 3, 26, 16, 'до 26 м³/ч', 'до 16 м', '', 0],
    ['SG', 'Канализационные насосы с режущим механизмом', 3, 25, 42, 'до 25 м³/ч', 'до 42 м', '', 1],
    ['VSL', 'Канализационные насосы с закрытым рабочим колесом', 3, 1900, 66, 'до 1900 м³/ч', 'до 66 м', '', 0],
    ['VSV', 'Канализационные насосы с вихревым рабочим колесом', 3, null, null, '—', '—', '', 0],
    ['VSE', 'Канализационные насосы с рубашкой охлаждения', 3, null, null, '—', '—', '', 0],
    ['VS.S, VSE.S', 'Канализационные насосы с винтовым рабочим колесом', 3, null, null, '—', '—', '', 0],
    ['PROLIFT PS/PD', 'Канализационные насосные установки', 3, 71, 27, 'до 71 м³/ч', 'до 26,5 м', '', 1],
    ['CITILIFT TRIO', 'Канализационные насосные установки', 3, null, null, '—', '—', '', 0],
    ['BASIC', 'Циркуляционные насосы', 4, 49, 20, 'до 49 м³/ч', 'до 20 м', '', 1],
    ['MASTER-S', 'Энергоэффективные циркуляционные насосы', 4, 4, 8, 'до 4 м³/ч', 'до 7,5 м', 'EEI ≤ 0,20', 1],
    ['MEGA, MEGA+, MEGA S', 'Регулируемые высокоэффективные циркуляционные насосы', 4, 36, 18, 'до 36 м³/ч', 'до 18 м', 'EEI ≤ 0,23', 0],
    ['CONTROL LCV', 'Шкафы управления', 5, null, null, '—', '—', '', 0],
    ['CUE', 'Частотные преобразователи', 5, null, null, '—', '—', '', 1],
    ['IO 111/113', 'Модули ввода/вывода', 5, null, null, '—', '—', '', 0],
    ['MS1, KR1', 'Поплавковые выключатели', 5, null, null, '—', '—', '', 1],
    ['NCT-21', 'Датчик уровня', 5, null, null, '—', '—', '', 0],
    ['DM, JM', 'Цифровые дозировочные насосы', 6, null, null, '—', '—', '', 1],
    ['JLM (-P, -S)', 'Соленоидные дозировочные насосы', 6, null, null, '—', '—', '', 0],
    ['JBB, KD, GM, GB (-S)', 'Механические дозировочные насосы', 6, null, null, '—', '—', '', 0],
    ['JPX, JPZ, JPR, JPD, JPG', 'Плунжерные дозировочные насосы', 6, null, null, '—', '—', '', 0],
    ['JYPX, JYPZ, JYPR, JYPD, JYPG', 'Гидромеханические дозировочные насосы', 6, null, null, '—', '—', '', 0]
];

var state = { cat: 0, q: '', flow: 'any', head: 'any', stock: false, analog: false };

/* Чипы категорий */
var chipsRow = document.getElementById('chipsRow');
['Все'].concat(CAT_SHORT.slice(1)).forEach(function (label, i) {
    var b = document.createElement('button');
    b.className = 'cat-chip' + (i === 0 ? ' active' : '');
    b.textContent = label;
    b.onclick = function () {
        state.cat = i;
        Array.prototype.forEach.call(chipsRow.children, function (x, j) { x.classList.toggle('active', j === i); });
        render();
    };
    chipsRow.appendChild(b);
});

/* Элементы фильтра */
document.getElementById('searchInput').addEventListener('input', function (e) { state.q = e.target.value.toLowerCase(); render(); });
document.getElementById('flowSelect').addEventListener('change', function (e) { state.flow = e.target.value; render(); });
document.getElementById('headSelect').addEventListener('change', function (e) { state.head = e.target.value; render(); });
document.getElementById('stockCheck').addEventListener('change', function (e) { state.stock = e.target.checked; render(); });
document.getElementById('analogCheck').addEventListener('change', function (e) { state.analog = e.target.checked; render(); });
document.getElementById('resetBtn').onclick = function () {
    state = { cat: 0, q: '', flow: 'any', head: 'any', stock: false, analog: false };
    document.getElementById('searchInput').value = '';
    document.getElementById('flowSelect').value = 'any';
    document.getElementById('headSelect').value = 'any';
    document.getElementById('stockCheck').checked = false;
    document.getElementById('analogCheck').checked = false;
    Array.prototype.forEach.call(chipsRow.children, function (x, j) { x.classList.toggle('active', j === 0); });
    render();
};

function flowOk(f) {
    if (state.flow === 'any') return true;
    if (f === null) return false;
    if (state.flow === 's') return f <= 50;
    if (state.flow === 'm') return f > 50 && f <= 400;
    if (state.flow === 'l') return f > 400 && f <= 2000;
    if (state.flow === 'xl') return f > 2000;
    return true;
}
function headOk(h) {
    if (state.head === 'any') return true;
    if (h === null) return false;
    if (state.head === 's') return h <= 60;
    if (state.head === 'm') return h > 60 && h <= 170;
    if (state.head === 'l') return h > 170;
    return true;
}

function requestQuote(series) {
    var msg = document.getElementById('ctaMessage');
    msg.value = 'Запрос КП: насосы Vandjord ' + series + '. ';
    document.getElementById('contacts').scrollIntoView({ behavior: 'smooth' });
    setTimeout(function () { msg.focus(); }, 600);
}

function render() {
    var grid = document.getElementById('seriesGrid');
    var html = '', n = 0;
    DATA.forEach(function (d) {
        if (state.cat > 0 && d[2] !== state.cat) return;
        if (state.q && (d[0] + ' ' + d[1]).toLowerCase().indexOf(state.q) < 0) return;
        if (!flowOk(d[3]) || !headOk(d[4])) return;
        if (state.stock && !d[8]) return;
        if (state.analog && !d[7]) return;
        n++;
        html += '<div class="series-card p-6 flex flex-col">'
            + '<div class="flex justify-between items-start gap-2 mb-3">'
            + '<span class="badge badge-cat">' + CAT_SHORT[d[2]] + '</span>'
            + (d[8] ? '<span class="badge badge-stock"><span class="w-1.5 h-1.5 rounded-full bg-[#1E8A4C] inline-block"></span>На складе</span>' : '')
            + '</div>'
            + '<div class="text-2xl font-extrabold text-vandjord-blue uppercase tracking-tight leading-tight mb-1">' + d[0] + '</div>'
            + '<p class="text-[13px] text-gray-500 flex-grow">' + d[1] + '</p>'
            + (d[5] !== '—' ? '<div class="flex gap-6 mt-4 pt-4 border-t border-vandjord-border text-[12px] text-gray-400">'
                + '<span>Расход<br><b class="text-vandjord-dark text-[14px] font-bold">' + d[5] + '</b></span>'
                + '<span>Напор<br><b class="text-vandjord-dark text-[14px] font-bold">' + d[6] + '</b></span>'
                + '</div>' : '<div class="mt-4 pt-4 border-t border-vandjord-border"></div>')
            + '<div class="min-h-[26px] mt-3">' + (d[7] ? '<span class="badge badge-analog">⟷ ' + d[7] + '</span>' : '') + '</div>'
            + '<div class="flex gap-3 mt-4">'
            + (d[9]
                ? '<a href="' + d[9] + '" class="btn-outline-blue flex-1 text-center px-4 py-3 text-[11px] font-bold uppercase tracking-widest rounded-sm">Подробнее</a>'
                : '<a href="#" class="btn-outline-blue flex-1 text-center px-4 py-3 text-[11px] font-bold uppercase tracking-widest rounded-sm opacity-50 cursor-not-allowed" onclick="return false;" title="Страница серии в разработке">Подробнее</a>')
            + '<button class="btn-primary flex-1 text-white px-4 py-3 text-[11px] font-bold uppercase tracking-widest rounded-sm" onclick="requestQuote(\'' + d[0].replace(/'/g, '') + '\')">Запросить КП</button>'
            + '</div></div>';
    });
    grid.innerHTML = html;
    document.getElementById('resultCount').textContent = n;
    document.getElementById('emptyState').classList.toggle('hidden', n > 0);
}

render();
</script>
HTML;

require __DIR__ . '/footer.php';
?>