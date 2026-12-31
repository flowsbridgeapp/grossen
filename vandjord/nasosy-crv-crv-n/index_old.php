<?php
/* ============================================================
   vandjord/nasosy-crv-crv-n/index.php
   Карточка серии: Вертикальные многоступенчатые насосы
   Vandjord CRV и CRV-N
   ------------------------------------------------------------
   Эстетика синхронизирована с referral/index.php.
   ============================================================ */

$base_path = '../../';   /* два уровня вверх до корня */

$page_title       = 'Вертикальные многоступенчатые насосы Vandjord CRV и CRV-N — купить в России | Grossen Group';
$page_description = 'Вертикальные многоступенчатые насосы Vandjord CRV и CRV-N. Расход до 360 м³/ч, напор до 330 м, IE2/IE3. Официальный дистрибьютор в России. Подбор, КП, сервис.';
$current_page     = 'vandjord';

require_once __DIR__ . '/../../admin/classes/ProductManager.php';
$pm = new ProductManager();

// Получаем данные серии CRV из products.json
$series = $pm->getSeriesById('crv');
$apps = $pm->getApplications();
$app_labels = array();
if ($series) {
    foreach ($series['applications'] ?? array() as $app_id) {
        foreach ($apps as $a) {
            if ($a['id'] === $app_id) { $app_labels[] = $a['label']; break; }
        }
    }
}

/* Page-specific стили */
$extra_head = '<link rel="stylesheet" href="css/crv.css?v=4">' . "\n" .
              '    <link rel="stylesheet" href="css/questionnaire.css?v=1">';


require __DIR__ . '/../../header.php';
?>

<!-- ХЛЕБНЫЕ КРОШКИ -->
<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <div class="breadcrumbs__inner">
        <a href="<?= $base_path ?>index.php">Главная</a>
        <span class="breadcrumbs__sep">/</span>
        <a href="<?= $base_path ?>vandjord-catalog.php">Продукция</a>
        <span class="breadcrumbs__sep">/</span>
        <a href="<?= $base_path ?>vandjord-catalog.php">Центробежные насосы</a>
        <span class="breadcrumbs__sep">/</span>
        <span class="breadcrumbs__current">CRV, CRV-N</span>
    </div>
</nav>

<!-- ============================================================
     HERO — светлый, в эстетике referral
     ============================================================ -->
<section class="crv-hero">
<div class="crv-container">
<div class="crv-hero__grid">
<div class="crv-hero__inner">
<div class="crv-hero__badge">
<span class="crv-hero__badge-dot"></span>
Официальный дистрибьютор Vandjord
</div>
<h1 class="crv-hero__title">
<?= $series ? htmlspecialchars($series['name']) : 'Вертикальные многоступенчатые насосы' ?>
<span><?= $series ? htmlspecialchars($series['code']) : 'Vandjord CRV и CRV-N' ?></span>
</h1>
<p class="crv-hero__lead">
Ин-лайн насосы для водоснабжения, теплоснабжения и промышленности.
Высокое давление, компактная установка, двигатели IE2/IE3.
<?php if ($series && !empty($series['analog'])): ?><?= htmlspecialchars($series['analog']) ?>.<?php endif; ?>
</p>
<div class="crv-hero__actions">
<a href="#cta" class="crv-btn crv-btn--primary">
Получить КП за 15 минут
<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
</a>
<a href="documents/МНОГОСТУПЕНЧАТЫЕ ЦЕНТРОБЕЖНЫЕ НАСОСЫ CRV-C, VCM-C.pdf"
class="crv-btn crv-btn--outline"
download>
Скачать каталог PDF
</a>
</div>
<div class="crv-hero__facts">
<?php if ($series && !empty($series['flow_label'])): ?><div class="crv-hero__fact"><strong><?= htmlspecialchars($series['flow_label']) ?></strong><span>Расход</span></div><?php endif; ?>
<?php if ($series && !empty($series['head_label'])): ?><div class="crv-hero__fact"><strong><?= htmlspecialchars($series['head_label']) ?></strong><span>Напор</span></div><?php endif; ?>
<?php if ($series && !empty($series['pressure_label'])): ?><div class="crv-hero__fact"><strong><?= htmlspecialchars($series['pressure_label']) ?></strong><span>Давление</span></div><?php endif; ?>
<?php if ($series && !empty($series['temp_range'])): ?><div class="crv-hero__fact"><strong><?= htmlspecialchars($series['temp_range']) ?></strong><span>Температура</span></div><?php endif; ?>
</div>
</div>
<div class="crv-hero__visual">
<div class="crv-hero__visual-img">
<img src="img/CRV_series-full.webp" alt="<?= $series ? htmlspecialchars($series['name']) : 'Насос Vandjord CRV' ?>">
</div>
<p class="crv-hero__visual-caption">Насос <?= $series ? htmlspecialchars($series['code']) : 'Vandjord CRV' ?> в ин-лайн исполнении</p>
</div>
</div>
</div>
</section>

<!-- ============================================================
     OVERVIEW — обзор серии
     ------------------------------------------------------------
     Правый столбец с дублирующей картинкой убран.
     На фоне — деликатный паттерн из шестерёнок (opacity 0.08).
     ============================================================ -->
<section class="crv-overview" id="overview">
    <div class="crv-overview__bg" aria-hidden="true">
        <svg class="crv-overview__gear crv-overview__gear--1" viewBox="0 0 100 100" fill="none" stroke="currentColor">
            <circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/>
            <circle cx="50" cy="50" r="28" stroke-width="3"/>
            <circle cx="50" cy="50" r="8" stroke-width="3"/>
        </svg>
        <svg class="crv-overview__gear crv-overview__gear--2" viewBox="0 0 100 100" fill="none" stroke="currentColor">
            <circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/>
            <circle cx="50" cy="50" r="28" stroke-width="3"/>
            <circle cx="50" cy="50" r="8" stroke-width="3"/>
        </svg>
        <svg class="crv-overview__gear crv-overview__gear--3" viewBox="0 0 100 100" fill="none" stroke="currentColor">
            <circle cx="50" cy="50" r="35" stroke-width="12" stroke-dasharray="10 15"/>
            <circle cx="50" cy="50" r="28" stroke-width="3"/>
            <circle cx="50" cy="50" r="8" stroke-width="3"/>
        </svg>
    </div>

    <div class="crv-container">
        <div class="crv-section-head">
            <span class="crv-eyebrow">Обзор серии</span>
            <h2>Инженерное решение для систем с ограниченным пространством</h2>
        </div>

        <div class="crv-overview__inner">
            <p class="crv-overview__lead">
                Vandjord CRV — вертикальный центробежный насос с многоступенчатым механизмом,
                обеспечивающий высокое давление и превосходную производительность. Ин-лайн
                конструкция с горизонтальным расположением входного и выходного патрубков
                позволяет эффективно встраивать насос в однолинейные трубопроводные системы,
                экономить место и упрощать монтаж.
            </p>
            <div class="crv-overview__tags">
                <?php if (!empty($app_labels)): ?>
<div class="crv-overview__tags">
<?php foreach ($app_labels as $label): ?>
<span><?= htmlspecialchars($label) ?></span>
<?php endforeach; ?>
</div>
<?php else: ?>
<div class="crv-overview__tags">
<span>Водоснабжение</span>
<span>Теплоснабжение</span>
<span>Пожаротушение</span>
</div>
<?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     GALLERY — галерея
     ============================================================ -->
<section class="crv-gallery" id="gallery">
    <div class="crv-container">
        <div class="crv-section-head">
            <span class="crv-eyebrow">Фотогалерея</span>
            <h2>Внешний вид и конструкция насосов Vandjord CRV</h2>
            <p>Реальные фотографии насосных агрегатов серии CRV.</p>
        </div>

        <div class="crv-gallery__grid">
            <div class="crv-gallery__item">
                <div class="crv-gallery__media">
                    <img src="img/CRV_series-full.webp" alt="Насос Vandjord CRV — общий вид" loading="lazy">
                </div>
                <div class="crv-gallery__caption">Общий вид</div>
            </div>

            <div class="crv-gallery__item">
                <div class="crv-gallery__media">
                    <img src="img/CRV_series_1-full.webp" alt="Насос Vandjord CRV — исполнение 1" loading="lazy">
                </div>
                <div class="crv-gallery__caption">Исполнение 1</div>
            </div>

            <div class="crv-gallery__item">
                <div class="crv-gallery__media">
                    <img src="img/CRV_series_2-full.webp" alt="Насос Vandjord CRV — исполнение 2" loading="lazy">
                </div>
                <div class="crv-gallery__caption">Исполнение 2</div>
            </div>

            <div class="crv-gallery__item">
                <div class="crv-gallery__media">
                    <img src="img/CRV_series_3-full.webp" alt="Насос Vandjord CRV — исполнение 3" loading="lazy">
                </div>
                <div class="crv-gallery__caption">Исполнение 3</div>
            </div>

            <div class="crv-gallery__item">
                <div class="crv-gallery__media">
                    <img src="img/CRV_series_4-full.webp" alt="Насос Vandjord CRV — исполнение 4" loading="lazy">
                </div>
                <div class="crv-gallery__caption">Исполнение 4</div>
            </div>

            <div class="crv-gallery__item">
                <div class="crv-gallery__media">
                    <img src="img/CRV_series_5-full.webp" alt="Насос Vandjord CRV — исполнение 5" loading="lazy">
                </div>
                <div class="crv-gallery__caption">Исполнение 5</div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     ADVANTAGES — преимущества
     ============================================================ -->
<section class="crv-advantages" id="advantages">
    <div class="crv-container">
        <div class="crv-section-head">
            <span class="crv-eyebrow">Почему CRV</span>
            <h2>Ключевые преимущества серии</h2>
        </div>

        <div class="crv-advantages__grid">
            <div class="crv-adv-card">
                <div class="crv-adv-card__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                    </svg>
                </div>
                <h3>Двигатели IE2/IE3</h3>
                <p>Высокий КПД и минимальные энергозатраты при максимальной производительности.</p>
            </div>

            <div class="crv-adv-card">
                <div class="crv-adv-card__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="4 14 10 14 10 20"/>
                        <polyline points="20 10 14 10 14 4"/>
                        <line x1="14" y1="10" x2="21" y2="3"/>
                        <line x1="3" y1="21" x2="10" y2="14"/>
                    </svg>
                </div>
                <h3>Ин-лайн конструкция</h3>
                <p>Компактное размещение в однолинейных системах, простой монтаж и обслуживание.</p>
            </div>

            <div class="crv-adv-card">
                <div class="crv-adv-card__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                    </svg>
                </div>
                <h3>Оптимизированная гидравлика</h3>
                <p>Тщательно спроектированная проточная часть гарантирует долговечность.</p>
            </div>

            <div class="crv-adv-card">
                <div class="crv-adv-card__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <h3>AISI 304 / 316</h3>
                <p>Рабочее колесо из нержавеющей стали. Версия из AISI 316 — для особых условий.</p>
            </div>

            <div class="crv-adv-card">
                <div class="crv-adv-card__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="23 4 23 10 17 10"/>
                        <polyline points="1 20 1 14 7 14"/>
                        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                    </svg>
                </div>
                <h3>Аналог Grundfos CR</h3>
                <p>До 80% линейки CRV и CRV-N совместимо с насосами серии CR производства Grundfos.</p>
            </div>

            <div class="crv-adv-card">
                <div class="crv-adv-card__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" y1="21" x2="4" y2="14"/>
                        <line x1="4" y1="10" x2="4" y2="3"/>
                        <line x1="12" y1="21" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12" y2="3"/>
                        <line x1="20" y1="21" x2="20" y2="16"/>
                        <line x1="20" y1="12" x2="20" y2="3"/>
                        <line x1="1" y1="14" x2="7" y2="14"/>
                        <line x1="9" y1="8" x2="15" y2="8"/>
                        <line x1="17" y1="16" x2="23" y2="16"/>
                    </svg>
                </div>
                <h3>Гибкий подбор</h3>
                <p>Разные размеры и число ступеней — оптимальный расход и напор под задачу.</p>
            </div>

            <div class="crv-adv-card">
                <div class="crv-adv-card__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z"/>
                    </svg>
                </div>
                <h3>Широкий диапазон</h3>
                <p>Температура жидкости от −20 до +140 °C, рабочее давление до 33 бар.</p>
            </div>

            <div class="crv-adv-card">
                <div class="crv-adv-card__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"/>
                        <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/>
                    </svg>
                </div>
                <h3>Сервис в России</h3>
                <p>Официальная поддержка Grossen Group: подбор, поставка, монтаж, обслуживание.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SPECS — характеристики
     ============================================================ -->
<section class="crv-specs" id="specs">
    <div class="crv-container">
        <div class="crv-section-head">
            <span class="crv-eyebrow">Технические характеристики</span>
            <h2>Основные параметры Vandjord CRV</h2>
            <p>Полные данные по моделям — в каталоге и опросном листе. Ниже — сводные характеристики серии.</p>
        </div>

        <div class="crv-specs__wrap">
            <table class="crv-specs__table">
                <tbody>
                    <tr><th colspan="2" class="crv-specs__group">Общие параметры</th></tr>
                    <tr><th>Вид оборудования</th><td>Вертикальные насосы «ин-лайн»</td></tr>
                    <tr><th>Тип оборудования</th><td>CRV / CRV-N</td></tr>
                    <tr><th>Максимальный расход</th><td>до 360 м³/ч</td></tr>
                    <tr><th>Максимальный напор</th><td>до 330 м</td></tr>
                    <tr><th>Макс. рабочее давление</th><td>до 33 бар</td></tr>
                    <tr><th>Диапазон температур жидкости</th><td>−20 … +140 °C</td></tr>
                    <tr><th>Макс. температура окружающей среды</th><td>+50 °C</td></tr>

                    <tr><th colspan="2" class="crv-specs__group">Материалы и конструкция</th></tr>
                    <tr><th>Материал корпуса</th><td>Чугун ASTM25B</td></tr>
                    <tr><th>Материал рабочего колеса</th><td>Нерж. сталь AISI 304 (опция AISI 316)</td></tr>
                    <tr><th>Вал</th><td>Нержавеющая сталь</td></tr>
                    <tr><th>Размер всасывающего патрубка</th><td>DN 25 – DN 150</td></tr>
                    <tr><th>Размер напорного патрубка</th><td>DN 25 – DN 150</td></tr>

                    <tr><th colspan="2" class="crv-specs__group">Электродвигатель</th></tr>
                    <tr><th>Стандарт</th><td>IEC</td></tr>
                    <tr><th>Номинальная мощность P2</th><td>0,37 – 110 кВт</td></tr>
                    <tr><th>Частота питающей сети</th><td>50 Гц</td></tr>
                    <tr><th>Номинальный ток</th><td>1,2 – 205 А</td></tr>
                    <tr><th>Скорость вращения</th><td>2900 об/мин</td></tr>
                    <tr><th>Количество полюсов</th><td>2</td></tr>
                    <tr><th>Степень защиты (IEC 34-5)</th><td>IP55</td></tr>
                    <tr><th>Класс изоляции (IEC 85)</th><td>F</td></tr>
                    <tr><th>Класс энергоэффективности</th><td>IE2 / IE3</td></tr>
                </tbody>
            </table>
        </div>

        <div class="crv-specs__chart">
            <div class="crv-specs__chart-head">
                <div>
                    <h3>График рабочих характеристик серии CRV</h3>
                    <p>Зависимость напора и мощности от расхода для типоразмерного ряда CRV 1–200</p>
                </div>
                <a href="img/CRV_series_grafik.png" target="_blank" class="crv-btn crv-btn--outline" style="padding:10px 18px;font-size:11px;">
                    Открыть в полном размере
                </a>
            </div>
            <img src="img/CRV_series_grafik-full.webp" alt="График рабочих характеристик насосов Vandjord CRV" loading="lazy">
        </div>

        <div class="crv-specs__actions">
            <a href="#cta" class="crv-btn crv-btn--primary">Запросить подробные данные</a>
            <a href="documents/МНОГОСТУПЕНЧАТЫЕ ЦЕНТРОБЕЖНЫЕ НАСОСЫ CRV-C, VCM-C.pdf" class="crv-btn crv-btn--outline" download>Скачать полный каталог</a>
        </div>
    </div>
</section>

<!-- ============================================================
     MODELS — модельный ряд
     ============================================================ -->
<section class="crv-models" id="models">
    <div class="crv-container">
        <div class="crv-section-head">
            <span class="crv-eyebrow">Модельный ряд</span>
            <h2>Типовые исполнения CRV</h2>
            <p>Подбор конкретной модели выполняется по расходу, напору, температуре и свойствам жидкости.</p>
        </div>

        <div class="crv-models__grid">
            <article class="crv-model-card">
                <div class="crv-model-card__media">
                    <img src="img/CRV_series_1-full.webp" alt="Насос Vandjord CRV базовой серии" loading="lazy">
                </div>
                <div class="crv-model-card__name">CRV</div>
                <p class="crv-model-card__desc">
                    Базовая серия вертикальных многоступенчатых ин-лайн насосов из нержавеющей стали AISI 304. Для водоснабжения, отопления, промышленных процессов.
                </p>
                <div class="crv-model-card__params">
                    <div><strong>до 360 м³/ч</strong><span>Расход</span></div>
                    <div><strong>до 330 м</strong><span>Напор</span></div>
                </div>
                <a href="#cta" class="crv-btn crv-btn--outline" style="width:100%;">Подобрать CRV</a>
            </article>

            <article class="crv-model-card">
                <div class="crv-model-card__media">
                    <img src="img/CRV_series_2-full.webp" alt="Насос Vandjord CRV-N из AISI 316" loading="lazy">
                </div>
                <div class="crv-model-card__name">CRV-N</div>
                <p class="crv-model-card__desc">
                    Исполнение из нержавеющей стали AISI 316 для особых условий эксплуатации: агрессивные среды, повышенные требования к коррозионной стойкости.
                </p>
                <div class="crv-model-card__params">
                    <div><strong>AISI 316</strong><span>Материал</span></div>
                    <div><strong>до 33 бар</strong><span>Давление</span></div>
                </div>
                <a href="#cta" class="crv-btn crv-btn--outline" style="width:100%;">Подобрать CRV-N</a>
            </article>

            <article class="crv-model-card">
                <div class="crv-model-card__media">
                    <img src="img/CRV_series_3-full.webp" alt="Насос Vandjord CRV-C / VCM-C" loading="lazy">
                </div>
                <div class="crv-model-card__name">CRV-C / VCM-C</div>
                <p class="crv-model-card__desc">
                    Модификации с различным числом ступеней и типоразмеров. Позволяют точно подобрать насос под требуемый расход и напор системы.
                </p>
                <div class="crv-model-card__params">
                    <div><strong>DN 25–150</strong><span>Патрубки</span></div>
                    <div><strong>IE2/IE3</strong><span>Двигатель</span></div>
                </div>
                <a href="#docs" class="crv-btn crv-btn--outline" style="width:100%;">Смотреть каталог</a>
            </article>
        </div>
    </div>
</section>

<!-- ============================================================
     DOCS — документы
     ============================================================ -->
<section class="crv-docs" id="docs">
    <div class="crv-container">
        <div class="crv-section-head">
            <span class="crv-eyebrow">Документы</span>
            <h2>Каталоги и опросные листы</h2>
            <p>Скачайте техническую документацию Vandjord CRV или заполните опросный лист для подбора.</p>
        </div>

        <div class="crv-docs__grid">
            <a href="documents/МНОГОСТУПЕНЧАТЫЕ ЦЕНТРОБЕЖНЫЕ НАСОСЫ CRV-C, VCM-C.pdf" class="crv-doc-card" download>
                <div class="crv-doc-card__icon crv-doc-card__icon--pdf">PDF</div>
                <div class="crv-doc-card__body">
                    <h4 class="crv-doc-card__title">Каталог CRV-C, VCM-C</h4>
                    <p class="crv-doc-card__desc">Многоступенчатые центробежные насосы</p>
                    <span class="crv-doc-card__meta">PDF · 13.2 МБ</span>
                </div>
            </a>

            <a href="documents/ПАСПОРТ, РУКОВОДСТВО ПО МОНТАЖУ И ЭКСПЛУАТАЦИИ_CRV.pdf" class="crv-doc-card" download>
                <div class="crv-doc-card__icon crv-doc-card__icon--pdf">PDF</div>
                <div class="crv-doc-card__body">
                    <h4 class="crv-doc-card__title">Паспорт и руководство по эксплуатации</h4>
                    <p class="crv-doc-card__desc">Монтаж, эксплуатация, обслуживание CRV</p>
                    <span class="crv-doc-card__meta">PDF · 3.3 МБ</span>
                </div>
            </a>

            <button type="button" class="crv-doc-card" data-vjq-open style="font-family:inherit;text-align:left;cursor:pointer;width:100%;">
            <div class="crv-doc-card__icon crv-doc-card__icon--doc">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
            </div>
            <div class="crv-doc-card__body">
                <h4 class="crv-doc-card__title">Опросный лист</h4>
                <p class="crv-doc-card__desc">Заполните онлайн для точного подбора</p>
            </div>
            </button>
        </div>
    </div>
</section>

<!-- ============================================================
     FAQ
     ============================================================ -->
<section class="crv-faq" id="faq">
    <div class="crv-container">
        <div class="crv-section-head crv-section-head--center">
            <span class="crv-eyebrow">FAQ</span>
            <h2>Часто задаваемые вопросы</h2>
        </div>

        <div class="crv-faq__list">
            <details class="crv-faq__item" open>
                <summary>Чем Vandjord CRV отличается от Grundfos CR?</summary>
                <p>До 80% линейки вертикальных насосных агрегатов Vandjord CRV и CRV-N пересекается с линейкой CR производства Grundfos по присоединительным размерам и характеристикам. Это позволяет использовать CRV как совместимую альтернативу при сохранении высокого качества и снижении стоимости владения.</p>
            </details>
            <details class="crv-faq__item">
                <summary>Для каких задач подходит серия CRV?</summary>
                <p>Водоснабжение, теплоснабжение, пожаротушение, системы охлаждения, промышленные процессы, перекачивание химических реагентов и питьевой воды. Насос транспортирует чистые жидкости без абразивных включений.</p>
            </details>
            <details class="crv-faq__item">
                <summary>Есть ли исполнение из нержавеющей стали AISI 316?</summary>
                <p>Да. Помимо базового исполнения с рабочим колесом из AISI 304, мы готовы предложить агрегаты из нержавеющей стали AISI 316 для особых условий эксплуатации (агрессивные среды, повышенные требования к коррозионной стойкости).</p>
            </details>
            <details class="crv-faq__item">
                <summary>Какой максимальный расход и напор у CRV?</summary>
                <p>Максимальный расход — до 360 м³/ч, максимальный напор — до 330 м. Максимальное рабочее давление — до 33 бар. Точные параметры зависят от типоразмера и числа ступеней.</p>
            </details>
            <details class="crv-faq__item">
                <summary>Как получить подбор и коммерческое предложение?</summary>
                <p>Заполните опросный лист или оставьте заявку на сайте. Специалисты Grossen Group оперативно подберут насосный агрегат под вашу систему и подготовят коммерческое предложение. Телефон: +7 495 580-95-89, e-mail: Moscow@grossen.ru.</p>
            </details>
        </div>
    </div>
</section>

<!-- ============================================================
     CTA — точная копия блока контактов из referral
     ============================================================ -->
<section class="crv-contacts" id="cta">
    <div class="crv-container">
        <div class="crv-contacts__grid">
            <div class="crv-contacts__info">
                <h2 class="crv-contacts__title">Подберём насос Vandjord CRV под вашу систему</h2>

                <div class="crv-contacts__cards">
                    <div>
                        <span class="crv-contacts__card-label">Телефон</span>
                        <a href="tel:84955809589" class="crv-contacts__card-value">8 495 580-95-89</a>
                        <p class="crv-contacts__card-note">Круглосуточная техническая поддержка</p>
                    </div>
                    <div>
                        <span class="crv-contacts__card-label">Email</span>
                        <a href="mailto:moscow@grossen.ru" class="crv-contacts__card-value">moscow@grossen.ru</a>
                        <p class="crv-contacts__card-note">Запросы на подбор и КП</p>
                    </div>
                </div>

                <div class="crv-contacts__office">
                    <span class="crv-contacts__card-label">Главный офис</span>
                    <p class="crv-contacts__office-line">Москва, ул. Флотская, 5Б, оф. 203</p>
                    <p class="crv-contacts__office-note">Инжиниринговый центр: Пермь, ул. Дзержинского, 47</p>
                </div>
            </div>

            <div class="crv-contacts__form-wrap">
                <h3 class="crv-contacts__form-title">Получить консультацию</h3>
                <p class="crv-contacts__form-lead">Заполните форму — мы свяжемся с вами в течение рабочего дня</p>
                <form class="crv-contacts__form" onsubmit="event.preventDefault(); this.querySelector('button[type=submit]').textContent='Заявка отправлена';">
                    <input type="text" placeholder="Ваше имя" class="crv-contacts__input" required>
                    <input type="tel" placeholder="Телефон" class="crv-contacts__input" required>
                    <input type="email" placeholder="E-mail" class="crv-contacts__input">
                    <textarea rows="3" placeholder="Задача: расход, напор, среда, температура…" class="crv-contacts__input crv-contacts__textarea"></textarea>
                    <button type="submit" class="crv-contacts__submit">Отправить заявку</button>
                    <p class="crv-contacts__note">Нажимая кнопку, вы соглашаетесь с политикой обработки персональных данных</p>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/questionnaire/overlay.php'; ?>
<script src="js/questionnaire.js?v=1" defer></script>

<?php require __DIR__ . '/../../footer.php'; ?>