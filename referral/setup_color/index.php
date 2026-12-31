<?php
/* ============================================================
   setup_color/index.php — интерфейс настройки цветовой схемы
   ------------------------------------------------------------
   Открывается по адресу /referral/setup_color/
   Не входит в публичную навигацию.
   ============================================================ */

$presets     = require __DIR__ . '/presets.php';
$themeFile   = __DIR__ . '/theme.json';

/* Текущая схема: из theme.json или дефолт. */
$current = [
    'preset' => 'default',
    'colors' => $presets['default']['colors'],
];

if (file_exists($themeFile)) {
    $saved = json_decode(file_get_contents($themeFile), true);
    if (is_array($saved) && !empty($saved['colors'])) {
        $current['preset'] = $saved['preset'] ?? 'custom';
        $current['colors'] = $saved['colors'];
    }
}

/* Список переменных с человекочитаемыми подписями. */
$labels = [
    '--ref-ink'         => 'Основной текст / заголовки',
    '--ref-ink-muted'   => 'Вторичный текст',
    '--ref-ink-soft'    => 'Приглушённый текст / meta',
    '--ref-bg'          => 'Холст (основной фон)',
    '--ref-bg-soft'     => 'Мягкий фон секций',
    '--ref-bg-tint'     => 'Подложки / чипы',
    '--ref-border'      => 'Границы и разделители',
    '--ref-accent'      => 'Акцент (кнопки, ссылки)',
    '--ref-accent-ink'  => 'Акцент для текста',
    '--ref-warn'        => 'Тёплый маркер («Запрос»)',
    '--ref-ok'          => 'Зелёный маркер («Решение»)',
    '--ref-fuchsia'     => 'Фуксия (смелый акцент)',
    '--ref-fuchsia-ink' => 'Фуксия для текста',
    '--ref-inverse'     => 'Обратный фуксии',
    '--ref-inverse-ink' => 'Обратный для текста',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Настройка цветовой схемы — Референц-лист</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="setup.css?v=1">
</head>
<body>

<header class="sc-header">
    <div class="sc-header__inner">
        <div>
            <h1 class="sc-title">Настройка цветовой схемы</h1>
            <p class="sc-subtitle">Референц-лист Vandjord — визуальный редактор палитры</p>
        </div>
        <div class="sc-header__actions">
            <a href="../" class="sc-btn sc-btn--ghost" target="_blank">Открыть страницу</a>
        </div>
    </div>
</header>

<main class="sc-main">

    <!-- ============================================================
         Пресеты
         ============================================================ -->
    <section class="sc-section">
        <h2 class="sc-section__title">Пресеты</h2>
        <p class="sc-section__hint">Нажмите на пресет — цвета применятся ко всем полям.</p>

        <div class="sc-presets">
            <?php foreach ($presets as $key => $preset): ?>
                <button type="button"
                        class="sc-preset"
                        data-preset="<?= htmlspecialchars($key) ?>">
                    <span class="sc-preset__label"><?= htmlspecialchars($preset['label']) ?></span>
                    <span class="sc-preset__hint"><?= htmlspecialchars($preset['hint']) ?></span>
                    <span class="sc-preset__swatch">
                        <i style="background:<?= htmlspecialchars($preset['colors']['--ref-accent']) ?>"></i>
                        <i style="background:<?= htmlspecialchars($preset['colors']['--ref-fuchsia']) ?>"></i>
                        <i style="background:<?= htmlspecialchars($preset['colors']['--ref-inverse']) ?>"></i>
                    </span>
                </button>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ============================================================
         Поля цветов
         ============================================================ -->
    <section class="sc-section">
        <h2 class="sc-section__title">Цвета</h2>
        <p class="sc-section__hint">Меняйте по одному — превью обновляется в реальном времени.</p>

        <div class="sc-grid" id="scColorGrid">
            <?php foreach ($labels as $key => $label): ?>
                <label class="sc-field">
                    <span class="sc-field__label"><?= htmlspecialchars($label) ?></span>
                    <span class="sc-field__controls">
                        <input type="color"
                               class="sc-field__color"
                               data-key="<?= htmlspecialchars($key) ?>"
                               value="<?= htmlspecialchars($current['colors'][$key] ?? '#000000') ?>">
                        <input type="text"
                               class="sc-field__hex"
                               data-key="<?= htmlspecialchars($key) ?>"
                               value="<?= htmlspecialchars($current['colors'][$key] ?? '#000000') ?>"
                               maxlength="9"
                               spellcheck="false">
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ============================================================
         Превью — мини-демонстрация интерфейса
         ============================================================ -->
    <section class="sc-section">
        <h2 class="sc-section__title">Превью</h2>
        <p class="sc-section__hint">Так выглядит интерфейс с применённой схемой.</p>

        <div class="sc-preview" id="scPreview">
            <div class="sc-preview__hero">
                <span class="sc-preview__badge">Референц-лист 2023–2026</span>
                <h3 class="sc-preview__h1">Нам доверяют крупнейшие объекты России</h3>
                <p class="sc-preview__lead">За 3 года мы поставили насосное оборудование Vandjord более чем на 61 объект.</p>
                <div class="sc-preview__actions">
                    <span class="sc-preview__btn sc-preview__btn--primary">Смотреть кейсы</span>
                    <span class="sc-preview__btn sc-preview__btn--outline">География поставок</span>
                </div>
            </div>

            <div class="sc-preview__card">
                <div class="sc-preview__card-head">
                    <span class="sc-preview__category">Транспорт</span>
                    <span class="sc-preview__date">Май 2023</span>
                </div>
                <h4 class="sc-preview__client">ОАО «РЖД»</h4>
                <p class="sc-preview__project">III и IV главные пути Москва-Пассажирская-Курская</p>
                <div class="sc-preview__equip">
                    <span>Установка Hydro-FS-A — 2 шт.</span>
                    <span>Насос Hydro-ME — 1 шт.</span>
                </div>
                <div class="sc-preview__pain">
                    <span class="sc-preview__pain-label">Запрос</span>
                    <p>Обеспечение бесперебойной работы систем пожаротушения.</p>
                </div>
                <div class="sc-preview__solution">
                    <span class="sc-preview__solution-label">Решение</span>
                    <p>Поставка сертифицированного оборудования Vandjord.</p>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- ============================================================
     Нижняя панель — действия
     ============================================================ -->
<footer class="sc-actions" id="scActions">
    <div class="sc-actions__inner">
        <div class="sc-actions__status" id="scStatus">Готово к сохранению</div>
        <div class="sc-actions__buttons">
            <button type="button" class="sc-btn sc-btn--ghost" id="scReset">Сбросить к «По умолчанию»</button>
            <button type="button" class="sc-btn sc-btn--primary" id="scSave">Сохранить схему</button>
        </div>
    </div>
</footer>

<!-- Данные для JS -->
<script>
    window.SC_PRESETS = <?= json_encode($presets, JSON_UNESCAPED_UNICODE) ?>;
    window.SC_CURRENT = <?= json_encode($current, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="setup.js?v=1"></script>

</body>
</html>