<?php if ($action === 'dashboard'): ?>
<div class="card">
<h2>Дашборд</h2>
<p>Всего брендов: <strong><?= count($brands) ?></strong> (активных: <?= $activeBrands ?>)</p>
<p>Всего категорий: <strong><?= $totalCats ?></strong></p>
<p>Всего шаблонов: <strong><?= count($templates) ?></strong></p>
<p>Всего страниц: <strong><?= count($pages) ?></strong></p>
</div>
<?php endif; ?>