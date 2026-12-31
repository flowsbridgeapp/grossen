/* ============================================================
   setup.js — логика интерфейса настройки цветовой схемы
   ============================================================ */

(function () {
    'use strict';

    /* ---- Ссылки на DOM ---- */
    var grid         = document.getElementById('scColorGrid');
    var preview      = document.getElementById('scPreview');
    var presetBtns   = document.querySelectorAll('.sc-preset');
    var saveBtn      = document.getElementById('scSave');
    var resetBtn     = document.getElementById('scReset');
    var statusEl     = document.getElementById('scStatus');
    var presets      = window.SC_PRESETS || {};
    var current      = window.SC_CURRENT || { preset: 'default', colors: {} };

    /* ---- Текущее состояние ---- */
    var state = {
        preset: current.preset || 'custom',
        colors: Object.assign({}, current.colors),
    };

    /* ---- Утилиты ---- */
    function setStatus(text, kind) {
        statusEl.textContent = text;
        statusEl.classList.remove('is-ok', 'is-error');
        if (kind === 'ok')    statusEl.classList.add('is-ok');
        if (kind === 'error') statusEl.classList.add('is-error');
    }

    function isValidHex(value) {
        return /^#([0-9A-Fa-f]{3}|[0-9A-Fa-f]{4}|[0-9A-Fa-f]{6}|[0-9A-Fa-f]{8})$/.test(value);
    }

    /* ---- Применение темы к превью ---- */
    function applyToPreview() {
        Object.keys(state.colors).forEach(function (key) {
            /* Преобразуем --ref-ink в --p-ink, --ref-bg-soft в --p-bg-soft, и т.д. */
            var previewKey = key.replace(/^--ref-/, '--p-');
            preview.style.setProperty(previewKey, state.colors[key]);
        });

        /* Особые случаи — категория, маркеры и т.п. */
        preview.style.setProperty('--p-accent', state.colors['--ref-accent'] || '#0093D0');
        preview.style.setProperty('--p-accent-ink', state.colors['--ref-accent-ink'] || '#004F9E');
    }

    /* ---- Синхронизация input'ов ---- */
    function syncInputs() {
        Object.keys(state.colors).forEach(function (key) {
            var colorInput = grid.querySelector('.sc-field__color[data-key="' + key + '"]');
            var hexInput   = grid.querySelector('.sc-field__hex[data-key="' + key + '"]');
            if (colorInput) colorInput.value = state.colors[key];
            if (hexInput)   hexInput.value   = state.colors[key];
        });
    }

    /* ---- Синхронизация активного пресета ---- */
    function syncPresetButtons() {
        presetBtns.forEach(function (btn) {
            btn.classList.toggle('is-active', btn.dataset.preset === state.preset);
        });
    }

    /* ---- Применить пресет ---- */
    function applyPreset(presetKey) {
        var preset = presets[presetKey];
        if (!preset) return;
        state.preset = presetKey;
        state.colors = Object.assign({}, preset.colors);
        syncInputs();
        syncPresetButtons();
        applyToPreview();
        setStatus('Применён пресет «' + preset.label + '». Не забудьте сохранить.', 'ok');
    }

    /* ---- Ручной ввод ---- */
    grid.addEventListener('input', function (e) {
        var input = e.target;
        var key = input.dataset.key;
        if (!key) return;

        var value = input.value;

        if (input.classList.contains('sc-field__color')) {
            /* Пришло из color-picker — всегда валидное. */
            state.colors[key] = value.toUpperCase();
            var hexInput = grid.querySelector('.sc-field__hex[data-key="' + key + '"]');
            if (hexInput) hexInput.value = value.toUpperCase();
        } else if (input.classList.contains('sc-field__hex')) {
            /* Пришло из текстового поля — валидируем. */
            var normalized = value.trim().toUpperCase();
            if (!normalized.startsWith('#')) normalized = '#' + normalized;
            if (isValidHex(normalized)) {
                state.colors[key] = normalized;
                var colorInput = grid.querySelector('.sc-field__color[data-key="' + key + '"]');
                if (colorInput) colorInput.value = normalized;
            } else {
                return; /* не трогаем — ждём дальнейшего ввода */
            }
        }

        /* Любое ручное изменение переключает пресет в «custom». */
        state.preset = 'custom';
        syncPresetButtons();
        applyToPreview();
        setStatus('Изменения не сохранены', '');
    });

    /* ---- Клик по пресету ---- */
    presetBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            applyPreset(btn.dataset.preset);
        });
    });

    /* ---- Сохранение ---- */
    saveBtn.addEventListener('click', function () {
        setStatus('Сохранение…', '');

        var payload = {
            action: 'save',
            preset: state.preset,
            colors: state.colors,
        };

        fetch('save.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        })
        .then(function (res) { return res.json(); })
        .then(function (json) {
            if (json && json.ok) {
                setStatus('Сохранено. Обновите страницу референц-листа.', 'ok');
            } else {
                setStatus('Ошибка сохранения: ' + ((json && json.error) || 'неизвестно'), 'error');
            }
        })
        .catch(function (err) {
            setStatus('Ошибка запроса: ' + err.message, 'error');
        });
    });

    /* ---- Сброс ---- */
    resetBtn.addEventListener('click', function () {
        if (!confirm('Сбросить схему к значениям по умолчанию?')) return;

        setStatus('Сброс…', '');

        fetch('save.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'reset' }),
        })
        .then(function (res) { return res.json(); })
        .then(function (json) {
            if (json && json.ok) {
                state.preset = 'default';
                state.colors = Object.assign({}, json.colors);
                syncInputs();
                syncPresetButtons();
                applyToPreview();
                setStatus('Схема сброшена к «По умолчанию».', 'ok');
            } else {
                setStatus('Ошибка сброса', 'error');
            }
        })
        .catch(function (err) {
            setStatus('Ошибка запроса: ' + err.message, 'error');
        });
    });

    /* ---- Инициализация ---- */
    syncInputs();
    syncPresetButtons();
    applyToPreview();
    setStatus(state.preset === 'custom'
        ? 'Загружена кастомная схема'
        : 'Загружена схема «' + (presets[state.preset] ? presets[state.preset].label : state.preset) + '»');

})();