/* ============================================================
   objects.js — «Готовые объекты»
   Версия: 1.0
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    /* ============================================================
       1. СЧЁТЧИКИ СТАТИСТИКИ
       ============================================================ */
    function animateCount(el) {
        if (el.dataset.animated === 'true') return;
        el.dataset.animated = 'true';
        var target = parseInt(el.dataset.count, 10) || 0;
        var duration = 1400;
        var start = performance.now();
        function update(now) {
            var progress = Math.min((now - start) / duration, 1);
            var eased = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
            el.textContent = Math.round(eased * target).toLocaleString('ru-RU');
            if (progress < 1) requestAnimationFrame(update);
            else el.textContent = target.toLocaleString('ru-RU');
        }
        requestAnimationFrame(update);
    }

    var statValues = document.querySelectorAll('.obj-stat-card__value[data-count]');
    if (statValues.length) {
        var statObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCount(entry.target);
                    statObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });
        statValues.forEach(function (el) { statObserver.observe(el); });
    }

    /* ============================================================
       2. ФИЛЬТРАЦИЯ КАРТОЧЕК
       ============================================================ */
    var filterBtns = document.querySelectorAll('.obj-filter-btn');
    var cards = document.querySelectorAll('.obj-case-card');
    var emptyState = document.getElementById('objCasesEmpty');
    var searchInput = document.getElementById('objCaseSearch');

    var activeCategory = 'all';
    var searchQuery = '';

    function applyFilters() {
        var visibleCount = 0;
        cards.forEach(function (card) {
            var category = card.dataset.category;
            var searchText = (card.dataset.search || '').toLowerCase();

            var matchesCategory = activeCategory === 'all' || category === activeCategory;
            var matchesSearch = !searchQuery || searchText.indexOf(searchQuery) !== -1;

            if (matchesCategory && matchesSearch) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });
        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            filterBtns.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            activeCategory = btn.dataset.filter;
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            searchQuery = this.value.trim().toLowerCase();
            applyFilters();
        });
    }

    /* ============================================================
       3. АККОРДЕОН АДРЕСНЫХ СПИСКОВ
       ============================================================ */
    var accordionTriggers = document.querySelectorAll('.obj-accordion__trigger');
    accordionTriggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            var item = trigger.closest('.obj-accordion__item');
            var isOpen = item.classList.contains('is-open');
            var expanded = trigger.getAttribute('aria-expanded') === 'true';

            // На больших экранах можно оставить только один открытый — раскомментируйте при необходимости
            // document.querySelectorAll('.obj-accordion__item').forEach(function (it) {
            //     it.classList.remove('is-open');
            //     it.querySelector('.obj-accordion__trigger').setAttribute('aria-expanded', 'false');
            // });

            if (isOpen) {
                item.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
            } else {
                item.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });

    /* ============================================================
       4. МОДАЛЬНОЕ ОКНО КЕЙСА
       ============================================================ */
    var modal = document.getElementById('objCaseModal');
    var modalBody = document.getElementById('objModalBody');
    var modalClose = document.querySelectorAll('[data-modal-close]');

    var objData = window.OBJ_DATA || {};
    var modalCases = objData.cases || [];
    var logoBase = objData.logoBase || 'img/logos/';

    function escapeHtml(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function renderModal(caseItem) {
        if (!modalBody || !caseItem) return;

        var logoHtml = '';
        if (caseItem.logo) {
            logoHtml = '<img src="' + logoBase + caseItem.logo + '" alt="' + escapeHtml(caseItem.client) + '"' +
                (caseItem.logo_light ? ' class="obj-logo--light"' : '') + '>';
        } else {
            logoHtml = '<div class="obj-case-card__logo-fallback" style="width:64px;height:64px;font-size:24px;">' +
                escapeHtml((caseItem.client || '?').charAt(0)) + '</div>';
        }

        var equipmentList = (caseItem.equipment || []).map(function (eq) {
            return '<li>' + escapeHtml(eq) + '</li>';
        }).join('');

        modalBody.innerHTML =
            '<div class="obj-modal-head">' +
                '<div class="obj-modal-head__logo">' + logoHtml + '</div>' +
                '<div class="obj-modal-head__info">' +
                    '<h3 class="obj-modal-head__client" id="objModalTitle">' + escapeHtml(caseItem.client) + '</h3>' +
                    '<p class="obj-modal-head__project">' + escapeHtml(caseItem.project) + '</p>' +
                '</div>' +
            '</div>' +

            '<div class="obj-modal-section">' +
                '<div class="obj-modal-section__title">Краткое описание</div>' +
                '<p class="obj-modal-text">' + escapeHtml(caseItem.short_description || '') + '</p>' +
            '</div>' +

            '<div class="obj-modal-section">' +
                '<div class="obj-modal-section__title">Подробное описание работ</div>' +
                '<p class="obj-modal-text">' + escapeHtml(caseItem.full_description || '') + '</p>' +
            '</div>' +

            '<div class="obj-modal-section">' +
                '<div class="obj-modal-section__title">Оборудование (' + (caseItem.equipment || []).length + ')</div>' +
                '<ul class="obj-modal-equipment">' + equipmentList + '</ul>' +
            '</div>' +

            '<div class="obj-modal-section">' +
                '<div class="obj-modal-meta">' +
                    '<span><strong>Место:</strong> ' + escapeHtml(caseItem.city) + '</span>' +
                    '<span><strong>Срок:</strong> ' + escapeHtml(caseItem.duration || caseItem.duration_short || '—') + '</span>' +
                    '<span><strong>Дата:</strong> ' + escapeHtml(caseItem.date) + '</span>' +
                '</div>' +
            '</div>';
    }

    function openModal(caseId) {
        if (!modal) return;
        var caseItem = null;
        for (var i = 0; i < modalCases.length; i++) {
            if (String(modalCases[i].id) === String(caseId)) {
                caseItem = modalCases[i];
                break;
            }
        }
        if (!caseItem) return;

        renderModal(caseItem);
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('obj-modal-open');

        var closeBtn = modal.querySelector('.obj-modal__close');
        if (closeBtn) setTimeout(function () { closeBtn.focus(); }, 60);
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('obj-modal-open');
    }

    /* --- Клик по карточке и кнопке «Подробнее» --- */
    document.querySelectorAll('.obj-case-card').forEach(function (card) {
        card.addEventListener('click', function (e) {
            if (e.target.closest('a')) return;
            var id = card.dataset.caseId;
            if (id) openModal(id);
        });
    });

    document.querySelectorAll('.obj-case-card__more').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var id = btn.dataset.caseId;
            if (id) openModal(id);
        });
    });

    /* --- Закрытие --- */
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target.closest('[data-modal-close]')) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
        });
    }

    /* ============================================================
       5. ПЛАВНЫЙ СКРОЛЛ ПО ЯКОРЯМ
       ============================================================ */
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var targetId = this.getAttribute('href');
            if (targetId === '#') return;
            var target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                var offset = target.getBoundingClientRect().top + window.pageYOffset - 80;
                window.scrollTo({ top: offset, behavior: 'smooth' });
            }
        });
    });

});