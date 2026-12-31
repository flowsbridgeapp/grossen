/* ============================================================
   REFERRAL — скрипты страницы референц-листа Vandjord
   Версия: v16
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    /* ============================================================
       1. СЧЁТЧИКИ (статистика + meter таймлайна)
       ============================================================ */
    function animateCount(el) {
        if (el.dataset.animated === 'true') return;
        el.dataset.animated = 'true';
        const target = parseInt(el.dataset.count, 10) || 0;
        const duration = 1400;
        const start = performance.now();
        function update(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
            el.textContent = Math.round(eased * target);
            if (progress < 1) requestAnimationFrame(update);
            else el.textContent = target;
        }
        requestAnimationFrame(update);
    }

    document.querySelectorAll('.ref-stat-card [data-count]').forEach(animateCount);

    const meterCounters = document.querySelectorAll('.ref-timeline__meter-count');
    if (meterCounters.length) {
        const meterObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCount(entry.target);
                    meterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });
        meterCounters.forEach(function (el) { meterObserver.observe(el); });
    }

    /* ============================================================
       2. ФИЛЬТРАЦИЯ КЕЙСОВ
       ============================================================ */
    const filterBtns = document.querySelectorAll('.ref-filter-btn');
    const cards = document.querySelectorAll('.ref-case-card');
    const emptyState = document.getElementById('casesEmpty');
    const searchInput = document.getElementById('caseSearch');
    const activeFilterBox = document.getElementById('activeFilter');
    const activeFilterValue = document.getElementById('activeFilterValue');
    const activeFilterReset = document.getElementById('activeFilterReset');

    let activeCategory = 'all';
    let activePeriod = null;
    let searchQuery = '';

    function applyFilters() {
        let visibleCount = 0;
        cards.forEach(function (card) {
            const category = card.dataset.category;
            const period = card.dataset.period || '';
            const searchText = (card.dataset.search || '').toLowerCase();

            const matchesCategory = activeCategory === 'all' || category === activeCategory;
            const matchesPeriod = !activePeriod || period === activePeriod;
            const matchesSearch = !searchQuery || searchText.includes(searchQuery);

            if (matchesCategory && matchesPeriod && matchesSearch) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });
        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';

        if (activePeriod) {
            const [year, q] = activePeriod.split('-Q');
            const qNames = { '1': 'I кв.', '2': 'II кв.', '3': 'III кв.', '4': 'IV кв.' };
            activeFilterValue.textContent = year + ' · ' + (qNames[q] || q + ' кв.');
            activeFilterBox.style.display = 'inline-flex';
        } else {
            activeFilterBox.style.display = 'none';
        }

        document.querySelectorAll('.ref-timeline__node').forEach(function (node) {
            node.classList.toggle('is-active', node.dataset.period === activePeriod);
        });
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
       ВЫБОР КВАРТАЛА НА ТАЙМЛАЙНЕ
       ============================================================ */
    function selectTimelinePeriod(period) {
        activePeriod = (activePeriod === period) ? null : period;
        activeCategory = 'all';
        filterBtns.forEach(function (b) {
            b.classList.toggle('active', b.dataset.filter === 'all');
        });
        applyFilters();
        const casesSection = document.getElementById('cases');
        if (casesSection) {
            const offset = casesSection.getBoundingClientRect().top + window.pageYOffset - 80;
            window.scrollTo({ top: offset, behavior: 'smooth' });
        }
    }

    document.querySelectorAll('.ref-timeline__node').forEach(function (node) {
        node.addEventListener('click', function () {
            selectTimelinePeriod(node.dataset.period);
        });
        node.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                selectTimelinePeriod(node.dataset.period);
            }
        });
    });

    if (activeFilterReset) {
        activeFilterReset.addEventListener('click', function () {
            activePeriod = null;
            applyFilters();
        });
    }

    /* ============================================================
       3. ПОДСВЕТКА АКТИВНОГО ГОДА В METER
       ============================================================ */
    const yearBlocks = document.querySelectorAll('.ref-timeline__year-block');
    if (yearBlocks.length) {
        const yearObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const year = entry.target.dataset.year;

                    document.querySelectorAll('.ref-timeline__meter-item').forEach(function (item) {
                        item.classList.toggle('active', item.dataset.year === year);
                    });

                    if (!entry.target.classList.contains('is-visible')) {
                        entry.target.classList.add('is-visible');
                    }
                }
            });
        }, { threshold: 0.35, rootMargin: '-10% 0px -20% 0px' });

        yearBlocks.forEach(function (b, i) {
            b.style.setProperty('--rail-delay', (i * 0.15) + 's');
            yearObserver.observe(b);
        });
    }

    /* ============================================================
       4. ИНТЕРАКТИВНАЯ КАРТА (Leaflet)
       ============================================================ */

    var REGION_COORDS = {
        'Москва и МО':           [55.7558, 37.6173],
        'Санкт-Петербург':       [59.9343, 30.3351],
        'Пермский край':         [58.0105, 56.2502],
        'Новосибирская область': [55.0084, 82.9357],
        'Хабаровский край':      [48.4827, 135.0838],
        'Воронежская область':   [51.6720, 39.1843],
        'Амурская область':      [50.2907, 127.5272],
        'Забайкальский край':    [52.0340, 113.4994],
        'Иркутская область':     [56.7938, 105.7687],
        'Ярославская область':   [57.6261, 39.8845],
        'Тверская область':      [56.2621, 34.3282],
        'Мурманская область':    [68.9585, 33.0827],
        'Республика Карелия':    [61.7849, 34.3469],
        'ХМАО-Югра':             [62.2654, 74.4856],
        'Брянская область':      [53.5392, 33.7283],
        'Орловская область':     [52.9651, 36.0785],
        'Удмуртская Республика': [56.8527, 53.2115],
        'Камчатский край':       [53.0370, 158.6559]
    };

    var MAJOR_REGIONS = ['Москва и МО', 'Санкт-Петербург', 'Новосибирская область', 'Хабаровский край'];

    var geoMapEl = document.getElementById('geoMap');
    if (geoMapEl && typeof L !== 'undefined' && window.REF_REGIONS) {

        var map = L.map('geoMap', {
            center: [62, 90],
            zoom: 3,
            zoomControl: true,
            scrollWheelZoom: false,
            attributionControl: false
        });

        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 16,
            minZoom: 2,
            attribution: 'Tiles &copy; Esri'
        }).addTo(map);

        function pluralRu(n, f1, f2, f5) {
            n = Math.abs(n) % 100;
            var n1 = n % 10;
            if (n > 10 && n < 20) return f5;
            if (n1 > 1 && n1 < 5) return f2;
            if (n1 === 1) return f1;
            return f5;
        }

        window.REF_REGIONS.forEach(function (region) {
            var coords = REGION_COORDS[region.name];
            if (!coords) return;

            var isMajor = MAJOR_REGIONS.indexOf(region.name) !== -1;

            var icon = L.divIcon({
                className: '',
                html: '<div class="ref-map-marker' + (isMajor ? ' ref-map-marker--major' : '') + '"></div>',
                iconSize: isMajor ? [18, 18] : [14, 14],
                iconAnchor: isMajor ? [9, 9] : [7, 7]
            });

            var projectsText = region.count + ' ' + pluralRu(region.count, 'проект', 'проекта', 'проектов');

            var marker = L.marker(coords, { icon: icon }).addTo(map);
            marker.bindPopup(
                '<div style="font-weight:800;font-size:14px;color:#004F9E;margin-bottom:4px;">' + region.name + '</div>' +
                '<div style="color:#0093D0;font-weight:700;">' + projectsText + '</div>'
            );

            marker.on('click', function () {
                highlightRegion(region.name);
                map.flyTo(coords, Math.max(map.getZoom(), 4), { duration: 0.8 });
            });
        });

        var panelBody = document.getElementById('geoPanelBody');
        if (panelBody) {
            window.REF_REGIONS.forEach(function (r) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ref-geo__panel-item';
                btn.dataset.region = r.name;
                btn.innerHTML =
                    '<span class="ref-geo__panel-count">' + r.count + '</span>' +
                    '<span class="ref-geo__panel-name">' + r.name + '</span>';
                btn.addEventListener('click', function () {
                    highlightRegion(r.name, false);
                    var coords = REGION_COORDS[r.name];
                    if (coords) {
                        map.flyTo(coords, 6, { duration: 1.2 });
                    }
                });
                panelBody.appendChild(btn);
            });
        }

        function highlightRegion(regionName, shouldScroll) {
            if (!panelBody) return;

            var activeEl = null;
            panelBody.querySelectorAll('.ref-geo__panel-item').forEach(function (el) {
                var isActive = el.dataset.region === regionName;
                el.classList.toggle('is-active', isActive);
                if (isActive) activeEl = el;
            });

            openPanel();

            if (shouldScroll === false || !activeEl) return;

            setTimeout(function () {
                activeEl.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center',
                    inline: 'nearest'
                });
            }, 120);
        }

        var panel = document.getElementById('geoPanel');
        var panelClose = document.getElementById('geoPanelClose');
        var panelToggle = document.getElementById('geoPanelToggle');

        function setPanelState(isOpen) {
            if (!panel) return;
            panel.classList.toggle('is-open', isOpen);
            if (panelToggle) {
                panelToggle.classList.toggle('is-active', isOpen);
                var label = panelToggle.querySelector('.ref-geo__panel-toggle-label');
                if (label) {
                    label.textContent = isOpen ? 'Скрыть регионы' : 'Показать регионы';
                }
            }
        }

        function openPanel()  { setPanelState(true);  }
        function closePanel() { setPanelState(false); }

        if (panelClose)   panelClose.addEventListener('click', closePanel);
        if (panelToggle)  panelToggle.addEventListener('click', function () {
            if (panel.classList.contains('is-open')) closePanel();
            else openPanel();
        });

        if (window.matchMedia('(min-width: 641px)').matches) {
            openPanel();
        } else {
            setPanelState(false);
        }
    }

    /* ============================================================
       5. ПЛАВНЫЙ СКРОЛЛ ПО ЯКОРЯМ
       ============================================================ */
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                const offset = target.getBoundingClientRect().top + window.pageYOffset - 80;
                window.scrollTo({ top: offset, behavior: 'smooth' });
            }
        });
    });

    /* ============================================================
       6. МОДАЛЬНОЕ ОКНО КЕЙСА
       ============================================================ */

    var modal = document.getElementById('caseModal');
    var modalBody = document.getElementById('caseModalBody');
    var refData = window.REF_DATA || {};
    var modalCases = refData.cases || [];
    var logoBase = refData.logoBase || 'assets/logos/';
    var iconBase = refData.iconBase || 'assets/icons/';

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

        var toolbar = document.getElementById('caseModalToolbar');
        if (!toolbar) return;

        var logoHtml;
        if (caseItem.logo) {
            logoHtml = '<img src="' + logoBase + caseItem.logo + '" alt="' + escapeHtml(caseItem.client) + '"' +
                (caseItem.logo_light ? ' class="ref-logo--light"' : '') + '>';
        } else if (caseItem.icon) {
            logoHtml = '<img src="' + iconBase + caseItem.icon + '" alt="">';
        } else {
            logoHtml = '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0093D0" stroke-width="1.5">' +
                '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 9h6v6H9z"/></svg>';
        }

        var equipmentList = (caseItem.equipment || []).map(function (eq) {
            return '<li title="' + escapeHtml(eq) + '">' + escapeHtml(eq) + '</li>';
        }).join('');

        var refBasePath = window.REF_BASE_PATH || '../';

        var ctaUrl = refBasePath + 'index.php'
            + '?from=referral'
            + '&client=' + encodeURIComponent(caseItem.client || '')
            + '&category=' + encodeURIComponent(caseItem.category || '')
            + '&case=' + encodeURIComponent(caseItem.id || '')
            + '#contacts';

        var ctaMessage = 'Здравствуйте! Интересует решение, похожее на проект для '
            + (caseItem.client || '')
            + (caseItem.category ? ' (категория: ' + caseItem.category + ')' : '')
            + '. Источник: референц-лист, кейс #' + (caseItem.id || '');

        var shareUrl = window.location.origin + window.location.pathname + '?case=' + (caseItem.id || '');

        /* ========================================================
           ТУЛБАР: слева — CTA, справа — share + close
           ======================================================== */
        toolbar.innerHTML =
            '<a href="' + ctaUrl + '" ' +
               'data-cta-message="' + escapeHtml(ctaMessage) + '" ' +
               'target="_blank" rel="noopener" ' +
               'class="ref-modal__cta ref-modal-foot__cta">' +
                '<span>Обсудить проект</span>' +
                '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">' +
                    '<path d="M7 17L17 7M17 7H7M17 7V17"/>' +
                '</svg>' +
            '</a>' +

            '<div class="ref-modal__tools">' +

                '<button type="button" ' +
                        'class="ref-modal__tool ref-modal-share" ' +
                        'data-share-url="' + escapeHtml(shareUrl) + '" ' +
                        'aria-label="Скопировать ссылку на кейс">' +
                    '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
                        '<path d="M4 12v8a2 2 0 002 2h12a2 2 0 002-2v-8"/>' +
                        '<path d="M16 6l-4-4-4 4"/>' +
                        '<path d="M12 2v13"/>' +
                    '</svg>' +
                    '<span class="ref-modal__tooltip">Скопировать ссылку</span>' +
                '</button>' +

                '<button type="button" ' +
                        'class="ref-modal__tool ref-modal__close" ' +
                        'data-modal-close ' +
                        'aria-label="Закрыть">' +
                    '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">' +
                        '<path d="M18 6L6 18M6 6l12 12"/>' +
                    '</svg>' +
                    '<span class="ref-modal__tooltip">Закрыть</span>' +
                '</button>' +

            '</div>';

        /* ========================================================
           ТЕЛО: шапка + 3 секции
           ======================================================== */
        modalBody.innerHTML =
            '<div class="ref-modal-head">' +
                '<div class="ref-modal-head__logo">' + logoHtml + '</div>' +
                '<div class="ref-modal-head__info">' +
                    '<div class="ref-modal-head__meta">' +
                        '<span class="ref-case-card__category">' + escapeHtml(caseItem.category) + '</span>' +
                        '<span class="ref-case-card__date">' + escapeHtml(caseItem.date) + '</span>' +
                    '</div>' +
                    '<h3 class="ref-modal-head__client" id="caseModalTitle">' + escapeHtml(caseItem.client) + '</h3>' +
                    '<p class="ref-modal-head__project">' + escapeHtml(caseItem.project) + '</p>' +
                '</div>' +
            '</div>' +

            '<div class="ref-modal-section">' +
                '<div class="ref-modal-section__title">' +
                    '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
                    '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>' +
                    'Задача заказчика' +
                '</div>' +
                '<div class="ref-modal-pain">' + escapeHtml(caseItem.pain) + '</div>' +
            '</div>' +

            '<div class="ref-modal-section">' +
                '<div class="ref-modal-section__title">' +
                    '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
                    '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>' +
                    'Наше решение' +
                '</div>' +
                '<div class="ref-modal-solution">' + escapeHtml(caseItem.solution) + '</div>' +
            '</div>' +

            '<div class="ref-modal-section">' +
                '<div class="ref-modal-section__title">' +
                    '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
                    '<path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>' +
                    'Оборудование' +
                    '<span style="opacity:0.5;font-weight:600;">(' + (caseItem.equipment || []).length + ')</span>' +
                '</div>' +
                '<ul class="ref-modal-equipment">' + equipmentList + '</ul>' +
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
        document.body.classList.add('ref-modal-open');

        var closeBtn = modal.querySelector('.ref-modal__close');
        if (closeBtn) setTimeout(function () { closeBtn.focus(); }, 60);
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('ref-modal-open');
    }

    /* ============================================================
       КЛИК ПО КАРТОЧКЕ — открытие модалки
       ------------------------------------------------------------
       - Не открываем, если пользователь выделяет текст
       - Не открываем, если клик по ссылке
       - Клавиатурная доступность (Enter / Space)
       ============================================================ */
    function hasTextSelection() {
        if (!window.getSelection) return false;
        var sel = window.getSelection();
        return sel && sel.toString().length > 0;
    }

    document.querySelectorAll('.ref-case-card').forEach(function (card) {
        card.setAttribute('tabindex', '0');
        card.setAttribute('role', 'button');
        card.setAttribute('aria-label', 'Открыть кейс');

        card.addEventListener('click', function (e) {
            if (e.target.closest('a')) return;
            if (hasTextSelection()) return;
            var id = card.dataset.caseId;
            if (id) openModal(id);
        });

        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                var id = card.dataset.caseId;
                if (id) openModal(id);
            }
        });
    });

    // Закрытие: оверлей, кнопки [data-modal-close], Escape
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target.closest('[data-modal-close]')) {
                closeModal();
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });

        // Обработка клика по CTA-кнопке и кнопке «Скопировать ссылку»
        modal.addEventListener('click', function (e) {
            var cta = e.target.closest('.ref-modal-foot__cta');
            if (cta) {
                try {
                    localStorage.setItem('grossen_referral_message', cta.dataset.ctaMessage || '');
                    localStorage.setItem('grossen_referral_source', 'referral-list');
                } catch (err) { /* noop */ }
                return;
            }

            var shareBtn = e.target.closest('.ref-modal-share');
            if (shareBtn) {
                copyShareLink(shareBtn);
            }
        });
    }

    /* ============================================================
       ШАРИНГ ССЫЛКИ НА КЕЙС
       ============================================================ */
    function copyShareLink(btn) {
        var url = btn.dataset.shareUrl || window.location.href;

        function onSuccess() {
            var original = btn.innerHTML;
            btn.innerHTML = '✓ Скопировано';
            btn.classList.add('is-copied');
            setTimeout(function () {
                btn.innerHTML = original;
                btn.classList.remove('is-copied');
            }, 1800);
        }

        function fallbackCopy(text) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.top = '-9999px';
            ta.setAttribute('readonly', '');
            document.body.appendChild(ta);
            ta.select();
            ta.setSelectionRange(0, text.length);
            try {
                document.execCommand('copy');
                onSuccess();
            } catch (err) { /* noop */ }
            document.body.removeChild(ta);
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(onSuccess).catch(function () {
                fallbackCopy(url);
            });
        } else {
            fallbackCopy(url);
        }
    }

    /* ============================================================
       АВТОЗАПУСК МОДАЛКИ ИЗ URL
       ------------------------------------------------------------
       Если в адресе есть ?case=ID — открываем соответствующий кейс.
       Это делает кнопку «Скопировать ссылку» по-настоящему полезной.
       ============================================================ */
    (function autoOpenFromUrl() {
        try {
            var params = new URLSearchParams(window.location.search);
            var caseId = params.get('case');
            if (!caseId) return;
            setTimeout(function () {
                openModal(caseId);
                // Убираем ?case= из URL, чтобы перезагрузка не открывала модалку снова
                if (window.history && window.history.replaceState) {
                    window.history.replaceState({}, '', window.location.pathname);
                }
            }, 250);
        } catch (e) { /* noop */ }
    })();

    /* ============================================================
       7. КЛИЕНТЫ — активация карточек по клику/тапу
       ------------------------------------------------------------
       На desktop работает :hover через CSS.
       На тач-устройствах hover-состояния нет — используем JS:
       - тап по карточке → .is-active (подсветка + показ названия);
       - тап вне карточки → снятие .is-active со всех;
       - повторный тап по той же карточке → снятие;
       - клавиатурная доступность (Enter / Space).
       ============================================================ */
    (function initClientCards() {
        var clientCards = document.querySelectorAll('.ref-client-card');
        if (!clientCards.length) return;

        // Добавляем tabindex и role для доступности
        clientCards.forEach(function (card) {
            card.setAttribute('tabindex', '0');
            card.setAttribute('role', 'button');
        });

        function deactivateAll() {
            clientCards.forEach(function (c) { c.classList.remove('is-active'); });
        }

        clientCards.forEach(function (card) {
            card.addEventListener('click', function (e) {
                e.stopPropagation();
                var wasActive = card.classList.contains('is-active');
                deactivateAll();
                if (!wasActive) {
                    card.classList.add('is-active');
                }
            });

            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    var wasActive = card.classList.contains('is-active');
                    deactivateAll();
                    if (!wasActive) {
                        card.classList.add('is-active');
                    }
                }
            });
        });

                document.addEventListener('click', deactivateAll);
    })();

    /* ============================================================
       8. ТАЙМЛАЙН — СТРЕЛКИ НАВИГАЦИИ + DRAG-TO-SCROLL
       ------------------------------------------------------------
       - Стрелки ← → прокручивают rail на 80% ширины viewport.
       - Стрелки автоматически скрываются в начале/в конце.
       - Fade-маски по краям включаются классами
         .has-scroll-left / .has-scroll-right на .ref-timeline__scroll.
       - Drag-to-scroll: зажать ЛКМ на любой части rail и потянуть.
         Если был drag — клик по узлу квартала подавляется
         (иначе случайно сработает фильтр).
       ============================================================ */
    (function initTimelineScroll() {
        var scrollWrap = document.querySelector('.ref-timeline__scroll');
        var viewport = document.getElementById('timelineViewport');
        if (!scrollWrap || !viewport) return;

        var prevBtn = scrollWrap.querySelector('[data-timeline-prev]');
        var nextBtn = scrollWrap.querySelector('[data-timeline-next]');

        /* --- Обновление состояния стрелок и fade-масок --- */
        function updateArrows() {
            var maxScroll = viewport.scrollWidth - viewport.clientWidth;
            var scrollLeft = viewport.scrollLeft;

            // Прокрутка возможна влево?
            if (scrollLeft > 4) {
                scrollWrap.classList.add('has-scroll-left');
                if (prevBtn) prevBtn.classList.remove('is-disabled');
            } else {
                scrollWrap.classList.remove('has-scroll-left');
                if (prevBtn) prevBtn.classList.add('is-disabled');
            }

            // Прокрутка возможна вправо?
            if (scrollLeft < maxScroll - 4) {
                scrollWrap.classList.add('has-scroll-right');
                if (nextBtn) nextBtn.classList.remove('is-disabled');
            } else {
                scrollWrap.classList.remove('has-scroll-right');
                if (nextBtn) nextBtn.classList.add('is-disabled');
            }
        }

        /* --- Один шаг прокрутки = 80% ширины видимой области --- */
        function scrollByStep(direction) {
            var step = Math.round(viewport.clientWidth * 0.8);
            viewport.scrollBy({
                left: direction * step,
                behavior: 'smooth'
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                scrollByStep(-1);
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                scrollByStep(1);
            });
        }

        viewport.addEventListener('scroll', updateArrows, { passive: true });
        window.addEventListener('resize', updateArrows);

        // Инициализация после подгрузки раскладки
        updateArrows();
        setTimeout(updateArrows, 100);
        setTimeout(updateArrows, 400);

        /* --- Drag-to-scroll мышью --- */
        var isDown = false;
        var dragged = false;
        var startX = 0;
        var startScrollLeft = 0;

        viewport.addEventListener('mousedown', function (e) {
            if (e.button !== 0) return;              // только ЛКМ
            if (e.target.closest('a')) return;       // не блокируем ссылки

            isDown = true;
            dragged = false;
            startX = e.pageX;
            startScrollLeft = viewport.scrollLeft;
            viewport.style.cursor = 'grabbing';
        });

        document.addEventListener('mousemove', function (e) {
            if (!isDown) return;

            var dx = e.pageX - startX;

            // Порог 5px — чтобы отличить клик от drag
            if (!dragged && Math.abs(dx) > 5) {
                dragged = true;
                viewport.style.userSelect = 'none';
            }

            if (dragged) {
                e.preventDefault();
                viewport.scrollLeft = startScrollLeft - dx;
            }
        });

        document.addEventListener('mouseup', function () {
            if (!isDown) return;
            isDown = false;
            viewport.style.cursor = '';
            viewport.style.userSelect = '';
        });

        /* Перехватываем click в фазе capture — если был drag,
           подавляем его до того, как он долетит до узла квартала.
           Иначе случайное перетаскивание отфильтрует кейсы. */
        viewport.addEventListener('click', function (e) {
            if (dragged) {
                e.stopPropagation();
                e.preventDefault();
                dragged = false;
            }
        }, true);
    })();

});;