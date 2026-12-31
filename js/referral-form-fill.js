/* ============================================================
   referral-form-fill.js
   Принимает контекст из референц-листа (URL-параметры + localStorage)
   и предзаполняет форму заявки на главной странице Grossen.
   Подключается глобально (index.php, footer.php).
   ============================================================ */

(function () {
    'use strict';

    function getParam(name) {
        try {
            var params = new URLSearchParams(window.location.search);
            return params.get(name);
        } catch (e) {
            return null;
        }
    }

    function readReferralContext() {
        var from = getParam('from');
        var client = getParam('client');
        var category = getParam('category');
        var caseId = getParam('case');

        // Fallback на localStorage, если URL-параметры не дошли
        if (!from && !client) {
            try {
                var storedMsg = localStorage.getItem('grossen_referral_message');
                var storedSrc = localStorage.getItem('grossen_referral_source');
                if (storedMsg && storedSrc === 'referral-list') {
                    return {
                        from: 'referral',
                        message: storedMsg,
                        client: '',
                        category: '',
                        caseId: ''
                    };
                }
            } catch (e) { /* noop */ }
        }

        if (from !== 'referral' || !client) return null;

        var message = 'Здравствуйте! Интересует решение, похожее на проект для '
            + client
            + (category ? ' (категория: ' + category + ')' : '')
            + '. Источник: референц-лист, кейс #' + (caseId || '');

        return {
            from: from,
            client: client,
            category: category,
            caseId: caseId,
            message: message
        };
    }

    // Гибкий поиск textarea для сообщения — по id, name или по placeholder
    function findMessageField() {
        return document.getElementById('ctaMessage')
            || document.getElementById('message')
            || document.querySelector('textarea[name="message"]')
            || document.querySelector('textarea[name="Message"]')
            || document.querySelector('textarea[placeholder*="Сообщение"]')
            || document.querySelector('textarea[placeholder*="сообщение"]')
            || document.querySelector('form textarea');
    }

    // Гибкий поиск поля "Компания"
    function findCompanyField() {
        return document.getElementById('ctaCompany')
            || document.getElementById('company')
            || document.querySelector('input[name="company"]')
            || document.querySelector('input[name="Company"]')
            || document.querySelector('input[placeholder*="Компания"]')
            || document.querySelector('input[placeholder*="компания"]');
    }

    // Гибкий поиск формы заявки
    function findForm() {
        return document.getElementById('ctaForm')
            || document.querySelector('form#requestForm')
            || document.querySelector('form[data-form="cta"]')
            || document.querySelector('form[id*="cta"]')
            || document.querySelector('form[id*="request"]');
    }

    function fillForm(ctx) {
        if (!ctx) return;

        var messageField = findMessageField();
        if (messageField && !messageField.value.trim()) {
            messageField.value = ctx.message;
            // Событие для тех, кто слушает input/change
            messageField.dispatchEvent(new Event('input', { bubbles: true }));
            messageField.dispatchEvent(new Event('change', { bubbles: true }));
        }

        var companyField = findCompanyField();
        if (companyField && !companyField.value.trim() && ctx.client) {
            companyField.value = ctx.client;
            companyField.dispatchEvent(new Event('input', { bubbles: true }));
        }

        // Мягкая подсветка формы — чтобы пользователь её заметил
        var form = findForm();
        if (form) {
            form.classList.add('ref-form-highlight');
            setTimeout(function () {
                form.classList.remove('ref-form-highlight');
            }, 2400);
        }

        // Очищаем localStorage после успешного заполнения
        try {
            localStorage.removeItem('grossen_referral_message');
            localStorage.removeItem('grossen_referral_source');
        } catch (e) { /* noop */ }
    }

    function init() {
        var ctx = readReferralContext();
        if (!ctx) return;
        // Небольшая задержка — некоторые формы рендерятся асинхронно (турбофреймы, реакт и т.п.)
        setTimeout(function () { fillForm(ctx); }, 200);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();