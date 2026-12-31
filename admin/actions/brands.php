<?php if ($action === 'brands'): ?>
<div class="card">
<h2>Бренды</h2>
<table>
<thead><tr><th>ID</th><th>Название</th><th>Статус</th><th>Категорий</th><th style="text-align:right">Действия</th></tr></thead>
<tbody>
<?php foreach ($brands as $brand): ?>
<tr>
<td><code><?= htmlspecialchars($brand['id']) ?></code></td>
<td><?= htmlspecialchars($brand['label']) ?></td>
<td><?php if(!empty($brand['ready'])): ?><span class="badge badge-success">Активен</span><?php else: ?><span class="badge badge-warning">В разработке</span><?php endif; ?></td>
<td><?= count($brand['categories'] ?? []) ?></td>
<td>
<div class="actions-icons">
    <a class="icon-btn icon-btn--cat" title="Категории" href="?action=brand&id=<?= urlencode($brand['id']) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
    </a>
    <a class="icon-btn icon-btn--edit" title="Редактировать" href="?action=edit_brand&id=<?= urlencode($brand['id']) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
    </a>
    <form method="POST" onsubmit="return confirm('Удалить бренд \'<?= htmlspecialchars($brand['label'], ENT_QUOTES) ?>\' и его папку?')">
        <input type="hidden" name="action" value="delete_brand">
        <input type="hidden" name="id" value="<?= htmlspecialchars($brand['id']) ?>">
        <button type="submit" class="icon-btn icon-btn--del" title="Удалить">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
        </button>
    </form>
</div>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<div class="card">
<h3>Добавить бренд</h3>
<form method="POST">
<input type="hidden" name="action" value="add_brand">
<div class="form-group"><label>ID (латиница, без пробелов)</label><input type="text" name="id" required></div>
<div class="form-group"><label>Название</label><input type="text" name="label" required></div>
<div class="form-group"><label><input type="checkbox" name="ready"> Раздел готов к публикации</label></div>
<button type="submit" class="btn btn-primary">Добавить</button>
</form>
</div>
<?php endif; ?>