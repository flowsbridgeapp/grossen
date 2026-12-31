/**
 * doc-hub.js — Скрипт поиска и фильтрации документов
 */
(function () {
    'use strict';

    var searchInput = document.getElementById('docSearch');
    var filterBtns = document.querySelectorAll('.doc-filter-btn');
    var categories = document.querySelectorAll('.doc-category');
    var emptyState = document.getElementById('docEmpty');
    
    if (!searchInput || !filterBtns.length) return;

    var currentFilter = 'all';

    function filterDocs() {
        var query = searchInput.value.toLowerCase().trim();
        var visibleCategoriesCount = 0;

        categories.forEach(function (cat) {
            var catId = cat.getAttribute('data-category');
            var items = cat.querySelectorAll('.doc-item');
            var hasVisibleItems = false;

            // Проверяем, подходит ли категория под фильтр
            var categoryMatchesFilter = (currentFilter === 'all' || currentFilter === catId);

            items.forEach(function (item) {
                var name = item.querySelector('.doc-item__name').textContent.toLowerCase();
                var matchesSearch = name.indexOf(query) !== -1;

                if (categoryMatchesFilter && matchesSearch) {
                    item.style.display = 'flex';
                    hasVisibleItems = true;
                } else {
                    item.style.display = 'none';
                }
            });

            // Показываем или скрываем всю категорию
            if (categoryMatchesFilter && hasVisibleItems) {
                cat.style.display = 'block';
                visibleCategoriesCount++;
            } else {
                cat.style.display = 'none';
            }
        });

        // Показываем заглушку, если ничего не найдено
        if (visibleCategoriesCount === 0) {
            if (emptyState) emptyState.style.display = 'block';
        } else {
            if (emptyState) emptyState.style.display = 'none';
        }
    }

    // Обработчик поиска
    searchInput.addEventListener('input', filterDocs);

    // Обработчики кнопок фильтра
    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            // Снимаем активный класс со всех
            filterBtns.forEach(function (b) { b.classList.remove('is-active'); });
            // Добавляем текущей
            this.classList.add('is-active');
            
            currentFilter = this.getAttribute('data-filter');
            filterDocs();
        });
    });
})();