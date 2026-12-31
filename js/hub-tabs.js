/* Hub tabs — переключение табов в обзоре категории */
(function() {
  var tabs = document.getElementById('hubTabs');
  if (!tabs) return;
  var buttons = tabs.querySelectorAll('.hub-tabs__btn');
  var panels = tabs.querySelectorAll('.hub-tabs__panel');
  buttons.forEach(function(btn) {
    btn.addEventListener('click', function() {
      var idx = btn.getAttribute('data-tab');
      buttons.forEach(function(b) { b.classList.remove('hub-tabs__btn--active'); });
      panels.forEach(function(p) { p.classList.remove('hub-tabs__panel--active'); });
      btn.classList.add('hub-tabs__btn--active');
      var panel = tabs.querySelector('[data-panel="' + idx + '"]');
      if (panel) panel.classList.add('hub-tabs__panel--active');
    });
  });
})();