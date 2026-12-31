/* ============================================================
   mega-menu.js — интерактив для мега-меню «Продукция»
   ------------------------------------------------------------
   - Клик по бренду в левой колонке меняет активную категорию
     и галерею в правой части.
   - Галерея автоматически переключает изображения каждые 3 с.
   - При наведении на пункт категории — галерея меняется на
     картинки этой категории с плавным fade-in.

   Изменения (v2):
   - Картинка теперь обёрнута в .mega-menu__gallery-frame —
     белую карточку со скруглением и тенью.
   - Класс .is-active переехал с <img> на frame.
   - Для срабатывания CSS-transition при смене категории
     форсируется reflow (void offsetWidth) перед добавлением
     .is-active — иначе браузер не успевает «увидеть» элемент
     с opacity: 0 и transition не запускается.
   ============================================================ */

(function () {
    'use strict';

    var data = window.MEGA_MENU_DATA || {};
    var root = window.MEGA_MENU_ROOT || '';

    var brandsEl  = document.getElementById('megaBrands');
    var catsEl    = document.getElementById('megaCategories');
    var galleryEl = document.getElementById('megaGallery');

    if (!brandsEl || !catsEl || !galleryEl) return;
    if (!Object.keys(data).length) return;

    /* ---------- Состояние ---------- */
    var currentBrand     = 'vandjord';
    var currentCatKey    = null;
    var galleryTimer     = null;
    var galleryIndex     = 0;
    var galleryImages    = [];

    /* ---------- Утилиты ---------- */
    function escapeHtml(str) {
        return String(str == null ? '' : str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    /* ---------- Рендер колонки брендов ---------- */
    function renderBrands() {
        var html = '';
        Object.keys(data).forEach(function (key) {
            var b = data[key];
            html += '<button type="button" '
                 +  'class="mega-menu__brand' + (key === currentBrand ? ' is-active' : '') + '" '
                 +  'data-brand="' + escapeHtml(key) + '">'
                 +  escapeHtml(b.label)
                 +  '</button>';
        });
        brandsEl.innerHTML = html;

        brandsEl.querySelectorAll('.mega-menu__brand').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var key = btn.dataset.brand;
                if (key === currentBrand) return;
                currentBrand  = key;
                currentCatKey = null;
                renderBrands();
                renderCategories();
                renderGallery();
            });
        });
    }

    /* ---------- Рендер колонки категорий ---------- */
    function renderCategories() {
        var brand = data[currentBrand];
        if (!brand) { catsEl.innerHTML = ''; return; }

        var cats = brand.categories || [];
        var html = '<ul class="mega-menu__cats-list">';

        cats.forEach(function (cat) {
            var isReady = !!cat.href;
            if (isReady) {
                html += '<li>'
                     +    '<a class="mega-menu__cat-link" '
                     +       'href="' + root + escapeHtml(cat.href) + '" '
                     +       'data-cat="' + escapeHtml(cat.key) + '">'
                     +      escapeHtml(cat.label)
                     +      '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">'
                     +        '<path d="M9 5l7 7-7 7"/>'
                     +      '</svg>'
                     +    '</a>'
                     +  '</li>';
            } else {
                html += '<li>'
                     +    '<span class="mega-menu__cat-link mega-menu__cat-link--soon" '
                     +          'data-cat="' + escapeHtml(cat.key) + '">'
                     +      escapeHtml(cat.label)
                     +      '<em>скоро</em>'
                     +    '</span>'
                     +  '</li>';
            }
        });

        html += '</ul>';
        catsEl.innerHTML = html;

        /* Hover на категорию — показываем фото именно этой категории */
        catsEl.querySelectorAll('[data-cat]').forEach(function (el) {
            el.addEventListener('mouseenter', function () {
                currentCatKey = el.dataset.cat;
                renderGallery();
            });
        });

        /* Mouseleave всей колонки — возвращаем миксу бренда */
        catsEl.addEventListener('mouseleave', function () {
            currentCatKey = null;
            renderGallery();
        });
    }

    /* ---------- Собираем картинки для галереи ---------- */
    function collectGalleryImages() {
        var brand = data[currentBrand];
        if (!brand) return [];

        var cats = brand.categories || [];
        var target = null;

        if (currentCatKey) {
            cats.forEach(function (c) { if (c.key === currentCatKey) target = c; });
        }

        var pool = [];
        if (target && target.images && target.images.length) {
            pool = target.images.slice();
        } else {
            /* общий микс по всем категориям бренда */
            cats.forEach(function (c) {
                (c.images || []).forEach(function (img) { pool.push(img); });
            });
        }

        /* Ограничим 6 картинками — больше не нужно */
        return pool.slice(0, 6);
    }

    /* ---------- Рендер галереи ---------- */
    function renderGallery() {
        if (galleryTimer) { clearInterval(galleryTimer); galleryTimer = null; }

        galleryImages = collectGalleryImages();
        galleryIndex  = 0;

        /* Нет картинок — показываем заглушку */
        if (!galleryImages.length) {
            galleryEl.innerHTML =
                '<div class="mega-menu__gallery-empty">'
              +   '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">'
              +     '<rect x="3" y="3" width="18" height="18" rx="2"/>'
              +     '<circle cx="8.5" cy="8.5" r="1.5"/>'
              +     '<path d="M21 15l-5-5L5 21"/>'
              +   '</svg>'
              +   '<span>Фотографии появятся позже</span>'
              + '</div>';
            return;
        }

        /* Собираем разметку — БЕЗ класса is-active на первой карточке.
           Класс добавим вручную после reflow, чтобы CSS-transition сработал. */
        var html = '';
        galleryImages.forEach(function (img) {
            html += '<div class="mega-menu__gallery-frame">'
                 +   '<img class="mega-menu__gallery-img" '
                 +        'src="' + root + escapeHtml(img) + '" '
                 +        'alt="" loading="lazy">'
                 + '</div>';
        });

        html += '<div class="mega-menu__gallery-dots">';
        galleryImages.forEach(function (_, i) {
            html += '<button type="button" '
                 +  'class="mega-menu__gallery-dot" '
                 +  'data-index="' + i + '" '
                 +  'aria-label="Кадр ' + (i + 1) + '"></button>';
        });
        html += '</div>';

        galleryEl.innerHTML = html;

        /* Клик по точке — мгновенный переход */
        galleryEl.querySelectorAll('.mega-menu__gallery-dot').forEach(function (dot) {
            dot.addEventListener('click', function () {
                var idx = parseInt(dot.dataset.index, 10);
                if (!isNaN(idx)) { showGalleryFrame(idx); resetGalleryTimer(); }
            });
        });

        /* Форсируем reflow: браузер должен «увидеть» кадры с opacity: 0
           до того, как мы навесим is-active. Только так сработает
           CSS-transition и кадр появится плавно. */
        void galleryEl.offsetWidth;

        var firstFrame = galleryEl.querySelector('.mega-menu__gallery-frame');
        var firstDot   = galleryEl.querySelector('.mega-menu__gallery-dot');
        if (firstFrame) firstFrame.classList.add('is-active');
        if (firstDot)   firstDot.classList.add('is-active');

        /* Автосмена */
        if (galleryImages.length > 1) {
            galleryTimer = setInterval(function () {
                showGalleryFrame((galleryIndex + 1) % galleryImages.length);
            }, 3000);
        }
    }

    /* Переключение активного кадра внутри уже отрисованной галереи.
       Работает с .mega-menu__gallery-frame (не с img). */
    function showGalleryFrame(idx) {
        var frames = galleryEl.querySelectorAll('.mega-menu__gallery-frame');
        var dots   = galleryEl.querySelectorAll('.mega-menu__gallery-dot');
        if (!frames.length) return;

        frames[galleryIndex].classList.remove('is-active');
        if (dots[galleryIndex]) dots[galleryIndex].classList.remove('is-active');

        galleryIndex = idx;

        frames[galleryIndex].classList.add('is-active');
        if (dots[galleryIndex]) dots[galleryIndex].classList.add('is-active');
    }

    function resetGalleryTimer() {
        if (galleryTimer) { clearInterval(galleryTimer); galleryTimer = null; }
        if (galleryImages.length > 1) {
            galleryTimer = setInterval(function () {
                showGalleryFrame((galleryIndex + 1) % galleryImages.length);
            }, 3000);
        }
    }

    /* ---------- Инициализация ---------- */
    function init() {
        if (!data[currentBrand]) {
            currentBrand = Object.keys(data)[0];
        }
        renderBrands();
        renderCategories();
        renderGallery();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();