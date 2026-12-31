<?php
$pageId = $_GET['id'] ?? '';
$page = $dm->getPage($pageId);
?>
<div class="breadcrumb">
    <a href="?action=pages">← Страницы</a>
</div>

<?php if (!$page): ?>
<div class="card"><p>Страница не найдена</p></div>
<?php else: ?>
<div class="card">
<h2>Редактировать: <?= htmlspecialchars($page['title']) ?></h2>
<form method="POST">
<input type="hidden" name="action" value="update_page">
<input type="hidden" name="id" value="<?= htmlspecialchars($page['id']) ?>">

<div style="display:grid;grid-template-columns:1fr 2fr;gap:16px">
    <div class="form-group">
        <label>ID</label>
        <input type="text" value="<?= htmlspecialchars($page['id']) ?>" disabled>
    </div>
    <div class="form-group">
        <label>Путь к файлу</label>
        <input type="text" name="path" value="<?= htmlspecialchars($page['path']) ?>" required>
    </div>
</div>

<div class="form-group">
    <label>Название (title)</label>
    <input type="text" name="title" value="<?= htmlspecialchars($page['title']) ?>" required>
</div>

<div class="form-group">
    <label>Описание (meta description)</label>
    <textarea name="description" rows="2"><?= htmlspecialchars($page['description']) ?></textarea>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
    <div class="form-group">
        <label>Шаблон</label>
        <select name="template_id">
            <?php foreach ($templates as $t): ?>
            <option value="<?= htmlspecialchars($t['id']) ?>" <?= $t['id'] === $page['template_id'] ? 'selected' : '' ?>><?= htmlspecialchars($t['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>current_page</label>
        <input type="text" name="current_page" value="<?= htmlspecialchars($page['current_page'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label>Бренд</label>
        <select name="brand_id">
            <option value="">—</option>
            <?php foreach ($brands as $b): ?>
            <option value="<?= htmlspecialchars($b['id']) ?>" <?= $b['id'] === $page['brand_id'] ? 'selected' : '' ?>><?= htmlspecialchars($b['label']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<div class="form-group">
    <label>Ключ категории</label>
    <input type="text" name="category_key" value="<?= htmlspecialchars($page['category_key'] ?? '') ?>">
</div>

<button type="submit" class="btn btn-primary">Сохранить</button>
<a class="btn btn-secondary" href="?action=pages">Отмена</a>
</form>
</div>
<?php endif; ?>