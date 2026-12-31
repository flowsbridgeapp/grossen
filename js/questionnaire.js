/* ============================================================
   questionnaire.js — логика оверлея «Опросный лист»
   Префикс классов: vjq-
   ============================================================ */
(function () {
    'use strict';

    var overlay = document.getElementById('vjqOverlay');
    if (!overlay) return;

    var form        = document.getElementById('vjqForm');
    var formView    = document.getElementById('vjqFormView');
    var successView = document.getElementById('vjqSuccess');
    var submitBtn   = document.getElementById('vjqSubmit');
    var downloadBtn = document.getElementById('vjqDownloadJson');
    var resetBtn    = document.getElementById('vjqReset');

    var apiUrl = overlay.getAttribute('data-api-url') || 'api/submit_questionnaire.php';
    var lastData = null;

    /* ---------- OPEN / CLOSE ---------- */
    function openOverlay(e) {
        if (e) e.preventDefault();
        overlay.classList.add('vjq-overlay--open');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('vjq-no-scroll');
        showForm();
        setTimeout(function () {
            var first = form.querySelector('input:not([type=hidden]), textarea');
            if (first) first.focus();
        }, 120);
    }

    function closeOverlay() {
        overlay.classList.remove('vjq-overlay--open');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('vjq-no-scroll');
    }

    /* Open triggers: любые элементы с data-vjq-open */
    Array.prototype.forEach.call(
        document.querySelectorAll('[data-vjq-open]'),
        function (el) { el.addEventListener('click', openOverlay); }
    );

    /* Close triggers */
    overlay.addEventListener('click', function (e) {
        if (e.target.closest('[data-vjq-close]')) closeOverlay();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && overlay.classList.contains('vjq-overlay--open')) {
            closeOverlay();
        }
    });

    /* ---------- VIEWS ---------- */
    function showForm() {
        formView.hidden = false;
        successView.hidden = true;
    }
    function showSuccess() {
        formView.hidden = true;
        successView.hidden = false;
    }

    /* ---------- COLLECT ---------- */
    function collectData() {
        var fd = new FormData(form);
        var data = {};

        var textFields = [
            'organization', 'address', 'phone', 'email', 'contact_person',
            'object_name', 'material',
            'flow_min', 'flow_nom', 'flow_max',
            'pressure_outlet', 'pressure_inlet', 'pressure_system_max',
            'fluid_name', 'fluid_formula', 'fluid_concentration', 'fluid_temperature',
            'fluid_viscosity', 'fluid_density',
            'fluid_impurities_conc', 'fluid_impurities_size',
            'motor_name', 'motor_voltage',
            'additional_info', 'fill_date'
        ];

        textFields.forEach(function (name) {
            var v = fd.get(name);
            if (v !== null && String(v).trim() !== '') {
                data[name] = String(v).trim();
            }
        });

        ['pump_type', 'vfd', 'seal_type', 'installation'].forEach(function (name) {
            var v = fd.get(name);
            if (v) data[name] = v;
        });

        data.explosion_proof = fd.get('explosion_proof') === '1';
        return data;
    }

    /* ---------- SUBMIT ---------- */
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var data = collectData();

        // Минимальная валидация: нужен хотя бы один идентификатор
        if (!data.organization && !data.contact_person && !data.phone && !data.email) {
            alert('Пожалуйста, укажите организацию или контактные данные.');
            var org = form.querySelector('input[name="organization"]');
            if (org) org.focus();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Отправка…';

        fetch(apiUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(function (res) {
            return res.json().then(function (json) {
                return { ok: res.ok, status: res.status, json: json };
            });
        })
        .then(function (r) {
            if (r.ok && r.json.success) {
                lastData = r.json.data || data;
                showSuccess();
            } else {
                throw new Error(r.json.error || ('HTTP ' + r.status));
            }
        })
        .catch(function (err) {
            alert('Не удалось отправить заявку: ' + err.message +
                  '\n\nВы можете скачать бланк PDF и заполнить вручную.');
        })
        .finally(function () {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Отправить заявку';
        });
    });

    /* ---------- DOWNLOAD JSON ---------- */
    if (downloadBtn) {
        downloadBtn.addEventListener('click', function () {
            if (!lastData) return;
            var blob = new Blob(
                [JSON.stringify(lastData, null, 2)],
                { type: 'application/json;charset=utf-8' }
            );
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = 'questionnaire_' +
                new Date().toISOString().slice(0, 19).replace(/[:T]/g, '-') + '.json';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
        });
    }

    /* ---------- RESET ---------- */
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            form.reset();
            lastData = null;
            // вернуть дату заполнения
            var dateInput = form.querySelector('input[name="fill_date"]');
            if (dateInput) dateInput.value = new Date().toISOString().slice(0, 10);
            showForm();
            var first = form.querySelector('input:not([type=hidden]), textarea');
            if (first) first.focus();
        });
    }

})();