/**
 * about.js — скрипты «О компании» · v9
 * ------------------------------------------------------------
 * - Анимация счётчиков
 * - Появление блоков при скролле
 * - Карта Leaflet на Esri ArcGIS Canvas (без ключа)
 * - Параллакс на hero
 * - Горизонтальный аккордеон «Почему мы»
 * - Линия прогресса таймлайна (v9)
 */

(function () {
    'use strict';

    /* ============================================================
       1. СЧЁТЧИКИ
       ============================================================ */
    function animateCounters() {
        var counters = document.querySelectorAll('.about-stat-card__num');
        if (!counters.length) return;
        counters.forEach(function (el) {
            var target = parseInt(el.dataset.count, 10);
            if (isNaN(target)) return;
            var duration = 2000, startTime = null;
            function step(ts) {
                if (!startTime) startTime = ts;
                var progress = Math.min((ts - startTime) / duration, 1);
                var eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(eased * target);
                if (progress < 1) requestAnimationFrame(step);
                else el.textContent = target;
            }
            requestAnimationFrame(step);
        });
    }

    var statsSection = document.getElementById('stats');
    if (statsSection && 'IntersectionObserver' in window) {
        var statsObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounters();
                    statsObserver.disconnect();
                }
            });
        }, { threshold: 0.3 });
        statsObserver.observe(statsSection);
    } else {
        animateCounters();
    }

    /* ============================================================
       2. ПОЯВЛЕНИЕ БЛОКОВ
       ============================================================ */
    var fadeElements = document.querySelectorAll('.fade-in');
    if (fadeElements.length && 'IntersectionObserver' in window) {
        var fadeObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    fadeObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });
        fadeElements.forEach(function (el) { fadeObserver.observe(el); });
    } else {
        fadeElements.forEach(function (el) { el.classList.add('is-visible'); });
    }

    /* ============================================================
       3. ПАРАЛЛАКС
       ============================================================ */
    var parallaxLayers = document.querySelectorAll('[data-parallax-layer]');
    if (parallaxLayers.length) {
        var ticking = false;
        function onScroll() {
            if (!ticking) {
                window.requestAnimationFrame(function () {
                    parallaxLayers.forEach(function (layer) {
                        var speed = parseFloat(layer.dataset.speed || '0.15');
                        var section = layer.closest('[data-parallax]');
                        if (!section) return;
                        var rect = section.getBoundingClientRect();
                        var viewportH = window.innerHeight;
                        if (rect.bottom < 0 || rect.top > viewportH) return;
                        var offset = (rect.top - viewportH / 2) * speed;
                        layer.style.transform = 'translate3d(0, ' + offset.toFixed(1) + 'px, 0)';
                    });
                    ticking = false;
                });
                ticking = true;
            }
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll);
        onScroll();
    }

    /* ============================================================
       4. ТАЙМЛАЙН — линия прогресса при скролле
       ============================================================ */
    var timelineWrap = document.querySelector('.about-timeline__wrap');
    var timelineProgress = document.querySelector('.about-timeline__progress');
    
    if (timelineWrap && timelineProgress) {
        var updateTimeline = function() {
            var rect = timelineWrap.getBoundingClientRect();
            var viewportH = window.innerHeight;
            
            // Начинаем заполнять, когда верх блока достигает 70% высоты экрана
            var startPoint = viewportH * 0.7; 
            var endPoint = -rect.height;
            
            // Вычисляем прогресс от 0 до 1
            var progress = (startPoint - rect.top) / (startPoint - endPoint);
            progress = Math.max(0, Math.min(1, progress));
            
            // Применяем высоту в процентах
            timelineProgress.style.height = (progress * 100) + '%';
        };
        
        window.addEventListener('scroll', updateTimeline, { passive: true });
        window.addEventListener('resize', updateTimeline);
        updateTimeline(); // Инициализация при загрузке
    }

    /* ============================================================
       5. АККОРДЕОН «Почему мы»
       ============================================================ */
    (function initWhyAccordion() {
        var accordion = document.getElementById('whyAccordion');
        if (!accordion) return;

        var segments = Array.prototype.slice.call(
            accordion.querySelectorAll('.why-segment')
        );
        if (!segments.length) return;

        var defaultIndex = segments.findIndex(function (s) {
            return s.classList.contains('is-active');
        });
        if (defaultIndex < 0) defaultIndex = 0;

        var pinnedIndex = defaultIndex;
        var hoverTimer = null;

        function setActive(idx) {
            segments.forEach(function (seg, i) {
                var isActive = (i === idx);
                seg.classList.toggle('is-active', isActive);
                seg.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
        }

        var canHover = window.matchMedia('(hover: hover) and (min-width: 769px)').matches;

        segments.forEach(function (seg, i) {
            seg.addEventListener('click', function () {
                pinnedIndex = i;
                if (hoverTimer) { clearTimeout(hoverTimer); hoverTimer = null; }
                setActive(i);
            });

            seg.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    pinnedIndex = i;
                    setActive(i);
                }
            });

            if (canHover) {
                seg.addEventListener('mouseenter', function () {
                    if (hoverTimer) clearTimeout(hoverTimer);
                    hoverTimer = setTimeout(function () {
                        setActive(i);
                    }, 80);
                });
            }
        });

        if (canHover) {
            accordion.addEventListener('mouseleave', function () {
                if (hoverTimer) { clearTimeout(hoverTimer); hoverTimer = null; }
                setActive(pinnedIndex);
            });
        }
    })();

    /* ============================================================
       6. КАРТА — Esri Canvas World Light Gray Base (без ключа)
       ============================================================ */
    function initMap() {
        var mapEl = document.getElementById('aboutMap');
        if (!mapEl || typeof L === 'undefined') return;

        var map = L.map(mapEl, {
            center: [62, 90],
            zoom: 3,
            zoomControl: true,
            scrollWheelZoom: false,
            attributionControl: false,
            tap: false
        });

        // Прозрачная gif-заглушка (1x1) — чтобы «отвалившийся» тайл не выглядел серым квадратом
        var transparentPixel = 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==';

        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 16,
            minZoom: 2,
            errorTileUrl: transparentPixel
        }).addTo(map);

        var rebuild = function () {
            if (map && typeof map.invalidateSize === 'function') {
                map.invalidateSize();
            }
        };
        [100, 300, 700, 1200, 2000].forEach(function (ms) {
            setTimeout(rebuild, ms);
        });
        window.addEventListener('load', rebuild);
        window.addEventListener('resize', rebuild);
        if (window.ResizeObserver) {
            try { new ResizeObserver(rebuild).observe(mapEl); } catch (e) {}
        }

        var dotIcon = L.divIcon({
            className: 'about-map__marker',
            html: '<div class="about-map__marker-inner"></div>',
            iconSize: [14, 14],
            iconAnchor: [7, 7],
            popupAnchor: [0, -10]
        });

        var cities = [
            { name: 'Москва',          coords: [55.7558, 37.6173], desc: 'Главный офис и склад' },
            { name: 'Пермь',           coords: [58.0105, 56.2502], desc: 'Инжиниринговый центр и сервис' },
            { name: 'Екатеринбург',    coords: [56.8389, 60.6057], desc: 'Автоцентр «Обухов-Урал»' },
            { name: 'Новый Уренгой',   coords: [66.0833, 76.6333], desc: 'ГТС «Ванкор»' },
            { name: 'Обнинск',         coords: [55.0968, 36.6103], desc: 'ГТС «Калужская сбытовая компания»' },
            { name: 'Череповец',       coords: [59.1225, 37.9026], desc: 'ОАО «Череповецкий Азот»' },
            { name: 'Усть-Кут',        coords: [56.7939, 105.7494], desc: 'НПК «Химстройэнерго»' },
            { name: 'Мирный',          coords: [62.5360, 113.9860], desc: 'АК «АЛРОСА»' },
            { name: 'Соликамск',       coords: [59.6390, 56.7647], desc: 'Водоканал Соликамск' },
            { name: 'Новосибирск',     coords: [55.0084, 82.9357], desc: 'Горводоканал Новосибирск' },
            { name: 'Санкт-Петербург', coords: [59.9343, 30.3351], desc: 'ООО «Фриктэк-М»' },
            { name: 'Воронеж',         coords: [51.6608, 39.2003], desc: 'АО «Электросигнал»' }
        ];

        cities.forEach(function (city) {
            var marker = L.marker(city.coords, { icon: dotIcon }).addTo(map);
            marker.bindPopup(
                '<div style="font-weight:700;font-size:14px;color:#1F1F1F;margin-bottom:4px;">' + city.name + '</div>' +
                '<div style="font-size:12px;color:#6B7280;">' + city.desc + '</div>'
            );
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMap);
    } else {
        initMap();
    }

})();