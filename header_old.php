<?php
/* ============================================================
   header.php — сквозной хедер GROSSEN GROUP
   ------------------------------------------------------------
   Подключается в начало каждой страницы:
       require __DIR__ . '/header.php';

   Ожидаемые (необязательные) переменные — задаются ДО подключения:
       $page_title       — <title>
       $page_description — <meta name="description">
       $current_page     — для подсветки активного пункта меню:
                           'catalog' | 'vandjord' | 'services' | 'projects'
                           | 'service' | 'news' | 'contacts'
       $extra_head       — дополнительный HTML в <head>
                           (page-specific <link>, <style>, <script>)
   ============================================================ */



$page_title       = $page_title       ?? 'GROSSEN — Официальный партнёр VANDJORD | Насосное оборудование';
$page_description = $page_description ?? 'Поставка насосного оборудования Vandjord, VAG, АДЛ. Проектирование, монтаж, сервис. Официальный дистрибьютор в России.';
$current_page     = $current_page     ?? '';
$extra_head       = $extra_head       ?? '';

/* Универсальные хелперы Grossen Group (склонение, форматирование) */
require_once __DIR__ . '/helpers.php';

/* Префикс для всех относительных URL.
   Из корня:   $base_path = ''      (по умолчанию)
   Из подпапки: $base_path = '../'  (задаётся на странице до require) */
$base_path = $base_path ?? '';
/* Данные для мега-меню «Продукция» */
require_once __DIR__ . '/mega-menu-data.php';

if (!function_exists('bp')) {
    function bp($path = '') {
        global $base_path;
        return $base_path . ltrim($path, '/');
    }
}

/* Хелпер активного пункта меню */
if (!function_exists('nav_active')) {
    function nav_active($key, $current) {
        return $key === $current ? ' nav-active' : '';
    }
}
?>
<!DOCTYPE html>
<html lang="ru" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        vandjord: {
                            blue: '#004F9E',
                            lightBlue: '#0093D0',
                            dark: '#1A1A1B',
                            gray: '#F4F7F9',
                            border: '#E5E9ED'
                        }
                    },
                    fontFamily: { sans: ['Onest', 'sans-serif'] },
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?= bp('css/style.css') ?>">
    <script>
    window.MEGA_MENU_ROOT = <?= json_encode($base_path, JSON_UNESCAPED_UNICODE) ?>;
    window.MEGA_MENU_DATA = <?= json_encode($megaMenuBrands, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    </script>
    
    <?= $extra_head ?>
    <script src="<?= bp('js/mega-menu.js') ?>?v=1" defer></script>
</head>
<body class="bg-white">

<!-- ================= СКВОЗНОЙ ХЕДЕР (общий для всех страниц) ================= -->
<!-- ВЕРХНЯЯ ПАНЕЛЬ -->
<div class="site-topbar">
    <div class="site-topbar-inner">
        <div class="site-topbar-left">
            <span>Официальный дилер VANDJORD, VAG, АДЛ</span>
            <span class="dim">Сертифицированный сервисный центр</span>
        </div>
        <div class="site-topbar-right">
            <a href="mailto:info@grossen.ru">info@grossen.ru</a>
            <span>Пн-Пт 9:00 — 18:00</span>
        </div>
    </div>
</div>

<!-- НАВИГАЦИЯ -->
<nav id="navbar" class="site-header">
    <div class="header-inner">
        <div class="header-left">
            <a href="<?= bp('index.php') ?>" class="site-logo">
                <img src="<?= bp('image001.jpg') ?>" alt="Grossen Grupp — инженерная группа">
            </a>
            <a href="<?= bp('/referral/') ?>" class="nav-pill<?= nav_active('vandjord', $current_page) ?>">
                <span class="nav-pill__dot" aria-hidden="true"></span>
                    Кейсы
            </a>
        </div>
        <div class="main-nav">
            <div class="nav-item has-drop">
                <a href="<?= bp('vandjord-catalog.php') ?>" class="nav-link<?= nav_active('catalog', $current_page) ?>">
                    Продукция
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </a>
                
                                <div class="nav-drop">
                    <div class="mega-menu" id="megaMenu">
                        <div class="mega-menu__cols">
                            <aside class="mega-menu__brands" id="megaBrands"></aside>
                            <section class="mega-menu__cats" id="megaCategories"></section>
                            <aside class="mega-menu__gallery" id="megaGallery"></aside>
                        </div>

                        <div class="mega-menu__foot">
                            <div class="mega-menu__foot-notes">
                                <span class="mega-menu__note">
                                    <span class="mega-menu__note-dot"></span>
                                    Большинство позиций в наличии на складах Москвы и Перми
                                </span>
                                <span class="mega-menu__note">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                        <polyline points="14 2 14 8 20 8"/>
                                        <line x1="16" y1="13" x2="8" y2="13"/>
                                        <line x1="16" y1="17" x2="8" y2="17"/>
                                    </svg>
                                    Доступны 3D-модели и чертежи
                                </span>
                            </div>
                            <a href="<?= bp('vandjord-catalog.php') ?>" class="mega-menu__foot-btn">
                                Скачать каталог PDF
                            </a>
                        </div>
                    </div>
                </div>

            </div>
            
            <a href="<?= bp('index.php#services') ?>" class="nav-link<?= nav_active('services', $current_page) ?>">Услуги</a>
            <a href="<?= bp('/objects/') ?>" class="nav-link<?= nav_active('projects', $current_page) ?>">Объекты</a>
            <a href="<?= bp('index.php#services') ?>" class="nav-link<?= nav_active('service', $current_page) ?>">Сервис</a>
            <a href="<?= bp('/news/') ?>" class="nav-link<?= nav_active('news', $current_page) ?>">Новости</a>

            <div class="nav-item has-drop">
                <a href="<?= bp('index.php#contacts') ?>" class="nav-link<?= nav_active('contacts', $current_page) ?>">
                    Контакты
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </a>

                <div class="nav-drop nav-drop--contacts">
                    <div class="mega-menu mega-menu--contacts">
                        <div class="mega-menu__cols mega-menu__cols--contacts">

                            <!-- Колонка 1: Москва -->
                            <div class="mega-menu__contact-col">
                                <div class="mega-menu__contact-head">
                                    <span class="mega-menu__note-dot" aria-hidden="true"></span>
                                    ГРОССЕН ГРУПП МОСКВА
                                </div>

                                <div class="mega-menu__contact-block">
                                    <span class="mega-menu__contact-label">ОФИС</span>
                                    <p class="mega-menu__contact-text">г. Москва,<br>ул. Флотская, 5Б, оф. 203</p>
                                </div>

                                <div class="mega-menu__contact-block">
                                    <span class="mega-menu__contact-label">ТЕЛЕФОН</span>
                                    <a href="tel:84955809589" class="mega-menu__contact-value">8 (495) 580-95-89</a>
                                </div>

                                <div class="mega-menu__contact-block">
                                    <span class="mega-menu__contact-label">EMAIL</span>
                                    <a href="mailto:moscow@grossen.ru" class="mega-menu__contact-value mega-menu__contact-value--link">moscow@grossen.ru</a>
                                </div>
                            </div>

                            <!-- Колонка 2: Пермь -->
                            <div class="mega-menu__contact-col">
                                <div class="mega-menu__contact-head">
                                    <span class="mega-menu__note-dot" aria-hidden="true"></span>
                                    ГРОССЕН ГРУПП ПЕРМЬ
                                    <span class="mega-menu__contact-badge">СЕРВИС GRUNDFOS</span>
                                </div>

                                <div class="mega-menu__contact-block">
                                    <span class="mega-menu__contact-label">ИНЖИНИРИНГОВЫЙ ЦЕНТР</span>
                                    <p class="mega-menu__contact-text">г. Пермь,<br>ул. Дзержинского, 47</p>
                                </div>

                                <div class="mega-menu__contact-block">
                                    <span class="mega-menu__contact-label">ТЕЛЕФОН</span>
                                    <a href="tel:83422142114" class="mega-menu__contact-value">8 (342) 214-21-14</a>
                                </div>

                                <div class="mega-menu__contact-block">
                                    <span class="mega-menu__contact-label">EMAIL</span>
                                    <a href="mailto:service@grossen.ru" class="mega-menu__contact-value mega-menu__contact-value--link">service@grossen.ru</a>
                                </div>
                            </div>

                            <!-- Колонка 3: Всегда на связи -->
                            <div class="mega-menu__contact-col">
                                <div class="mega-menu__contact-head">
                                    <span class="mega-menu__note-dot" aria-hidden="true"></span>
                                    ВСЕГДА НА СВЯЗИ
                                </div>

                                <div class="mega-menu__contact-block">
                                    <span class="mega-menu__contact-label">ТЕЛЕФОН</span>
                                    <a href="tel:89152603519" class="mega-menu__contact-value">8 915 260-35-19</a>
                                </div>

                                <div class="mega-menu__contact-block">
                                    <span class="mega-menu__contact-label">TELEGRAM</span>
                                    <a href="https://t.me/A_leksey27" class="mega-menu__contact-value mega-menu__contact-value--link" target="_blank" rel="noopener">@A_leksey27</a>
                                </div>

                                <div class="mega-menu__contact-block">
                                    <span class="mega-menu__contact-label">ОТДЕЛ ЛОГИСТИКИ</span>
                                    <a href="mailto:ermakov@grossen.ru" class="mega-menu__contact-value mega-menu__contact-value--link">ermakov@grossen.ru</a>
                                </div>

                                <div class="mega-menu__contact-block">
                                    <span class="mega-menu__contact-label">СЕРВИСНЫЙ ЦЕНТР</span>
                                    <a href="mailto:kkuzvacheva@grossen.ru" class="mega-menu__contact-value mega-menu__contact-value--link">kkuzvacheva@grossen.ru</a>
                                </div>
                            </div>

                        </div>

                        <div class="mega-menu__foot">
                            <div class="mega-menu__foot-notes">
                                <span class="mega-menu__note">
                                    Промышленное оборудование и сервис
                                </span>
                            </div>
                            <span class="mega-menu__note">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                График работы офисов: Пн-Пт / 09:00 — 18:00
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-cta">
            <div class="header-phone">
                <a href="tel:84955809589" class="phone-num">8 495 580-95-89</a>
            </div>
            <a href="<?= bp('index.php#contacts') ?>" class="btn-primary btn-header">Оставить заявку</a>
        </div>
    </div>
</nav>