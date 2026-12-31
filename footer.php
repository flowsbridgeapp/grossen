<?php
/* ============================================================
footer.php — сквозной футер GROSSEN GROUP
------------------------------------------------------------
Подключается в конец каждой страницы:
require __DIR__ . '/footer.php';
Ожидаемая (необязательная) переменная:
$extra_scripts — дополнительный HTML/JS перед </body>
(page-specific <script>)
============================================================ */

/* ===== Настройки сайта (контакты, адреса) ===== */
require_once __DIR__ . '/settings-loader.php';

$extra_scripts = $extra_scripts ?? '';
$base_path     = $base_path     ?? '';

if (!function_exists('bp')) {
    function bp($path = '') {
        global $base_path;
        return $base_path . ltrim($path, '/');
    }
}
?>
<!-- ================= СКВОЗНОЙ ФУТЕР (общий для всех страниц) ================= -->
<footer class="site-footer">
<div class="footer-inner">
<div class="footer-grid">
<div class="footer-brand">
<img src="<?= bp('image001.jpg') ?>" alt="Grossen Grupp">
<p>Поставка промышленного насосного оборудования, проектирование, монтаж и сервис. Официальный дистрибьютор Vandjord в России.</p>
<div class="footer-badges"><?= htmlspecialchars(gs('site_tagline', 'Официальный дилер VANDJORD, VAG, АДЛ')) ?> · Сервисный центр</div>
</div>
<div class="footer-col">
<h4>Продукция</h4>
<a href="<?= bp('vandjord-catalog.php') ?>">Каталог Vandjord — все серии</a>
<a href="<?= bp('vandjord/nasosy-crv-crv-n/index.php') ?>">Насосы Vandjord CRV и CRV-N</a>
<a href="<?= bp('vandjord-catalog.php') ?>">Центробежные насосы</a>
<a href="<?= bp('vandjord-catalog.php') ?>">Дренаж и канализация</a>
<a href="<?= bp('vandjord-catalog.php') ?>">Дозировочные насосы</a>
</div>
<div class="footer-col">
<h4>Компания</h4>
<a href="<?= bp('/about/') ?>">О компании</a>
<a href="<?= bp('/news/') ?>">Новости</a>
<a href="<?= bp('/doc-hub/') ?>">Doc-хаб</a>
<a href="<?= bp('/referral/') ?>">Проекты</a>
<a href="<?= bp('index.php#contacts') ?>">Контакты</a>
</div>
<div class="footer-col footer-contacts">
<h4>Контакты</h4>
<a href="tel:<?= gs_tel('phone_main') ?>" class="footer-phone"><?= htmlspecialchars(gs('phone_main', '8 495 580-95-89')) ?></a>
<a href="<?= gs_mailto('email_moscow') ?>"><?= htmlspecialchars(gs('email_moscow', 'moscow@grossen.ru')) ?></a>
<p><?= htmlspecialchars(gs('address_moscow', 'Москва, ул. Флотская, 5Б, оф. 203')) ?></p>
<p><?= htmlspecialchars(gs('address_perm', 'Пермь, ул. Дзержинского, 47')) ?></p>
</div>
</div>
<div class="footer-bottom">
<span>© <?= date('Y') ?> <?= htmlspecialchars(gs('site_name', 'Grossen Group')) ?>. Официальный дистрибьютор Vandjord в России.</span>
<span><?= htmlspecialchars(gs('work_hours', 'Пн-Пт / 09:00 — 18:00')) ?></span>
</div>
</div>
</footer>
<!-- ================= УНИВЕРСАЛЬНЫЕ СКРИПТЫ (работают на всех страницах) ================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {
// Анимация появления блоков .fade-in
if ('IntersectionObserver' in window) {
const observerOptions = { threshold: 0.1 };
const observer = new IntersectionObserver((entries) => {
entries.forEach(entry => {
if (entry.isIntersecting) entry.target.classList.add('visible');
});
}, observerOptions);
document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
} else {
// Fallback для старых браузеров
document.querySelectorAll('.fade-in').forEach(el => el.classList.add('visible'));
}
// Реакция шапки на скролл
const navbar = document.getElementById('navbar');
if (navbar) {
const onScroll = () => navbar.classList.toggle('header-scrolled', window.scrollY > 50);
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();
}
});
</script>

<script src="<?= bp('js/questionnaire.js') ?>?v=1" defer></script>
<?= $extra_scripts ?>
</body>
</html>