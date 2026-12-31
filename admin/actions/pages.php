<?php if ($action === 'pages'): ?>
<div class="card">
<h2>Страницы сайта</h2>
<p class="hint" style="margin-bottom:20px">
Управление PHP-файлами страниц. При создании генерируется файл на диске.
</p>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Название</th>
    <th>Путь</th>
    <th>Шаблон</th>
    <th style="text-align:right">Действия</th>
</tr>
</thead>
<tbody>
<?php if (empty($pages)): ?>
<tr><td colspan="5">Страниц нет</td></tr>
<?php else: foreach ($pages as $page): ?>
<tr>
    <td><code><?= htmlspecialchars($page['id']) ?></code></td>
    <td><?= htmlspecialchars($page['title']) ?></td>
    <td><code><?= htmlspecialchars($page['path']) ?></code></td>
    <td><code><?= htmlspecialchars($page['template_id']) ?></code></td>
    <td>
    <div class="actions-icons">
        <a class="icon-btn icon-btn--edit" title="Редактировать" href="?action=edit_page&id=<?= urlencode($page['id']) ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
        </a>
        <form method="POST" onsubmit="return confirm('Удалить страницу и её файл?')">
            <input type="hidden" name="action" value="delete_page">
            <input type="hidden" name="id" value="<?= htmlspecialchars($page['id']) ?>">
            <button type="submit" class="icon-btn icon-btn--del" title="Удалить">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
            </button>
        </form>
    </div>
    </td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>
</div>

<div class="card">
<h3>Добавить страницу</h3>
<form method="POST">
<input type="hidden" name="action" value="add_page">
<div style="display:grid;grid-template-columns:1fr 2fr;gap:16px">
    <div class="form-group">
        <label>ID (латиница, дефис)</label>
        <input type="text" name="id" required placeholder="vandjord-crv">
    </div>
    <div class="form-group">
        <label>Путь к файлу (относительный)</label>
        <input type="text" name="path" required placeholder="vandjord/crv/index.php">
        <div class="hint">Файл будет создан в корне проекта по этому пути</div>
    </div>
</div>
<div class="form-group">
    <label>Название (title)</label>
    <input type="text" name="title" required placeholder="Насосы Vandjord CRV">
</div>
<div class="form-group">
    <label>Описание (meta description)</label>
    <textarea name="description" rows="2" placeholder="Вертикальные многоступенчатые центробежные насосы"></textarea>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
    <div class="form-group">
        <label>Шаблон</label>
        <select name="template_id">
            <?php foreach ($templates as $t): ?>
            <option value="<?= htmlspecialchars($t['id']) ?>"><?= htmlspecialchars($t['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>current_page</label>
        <input type="text" name="current_page" placeholder="catalog">
        <div class="hint">Для подсветки меню</div>
    </div>
    <div class="form-group">
        <label>Бренд</label>
        <select name="brand_id">
            <option value="">—</option>
            <?php foreach ($brands as $b): ?>
            <option value="<?= htmlspecialchars($b['id']) ?>"><?= htmlspecialchars($b['label']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
<div class="form-group">
    <label>Ключ категории</label>
    <input type="text" name="category_key" placeholder="crv">
    <div class="hint">Опционально, для связи с категорией</div>
</div>
<button type="submit" class="btn btn-primary">Создать страницу</button>
</form>
</div>
<?php endif; ?>