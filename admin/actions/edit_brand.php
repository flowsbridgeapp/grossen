<?php if ($action === 'edit_brand'): $brand = $dm->getBrand($_GET['id'] ?? ''); ?>
<div class="breadcrumb"><a href="?action=brands">← Бренды</a></div>
<?php if (!$brand): ?>
<div class="card"><p>Бренд не найден</p></div>
<?php else: ?>
<div class="card">
<h2>Редактировать бренд: <?= htmlspecialchars($brand['label']) ?></h2>
<form method="POST">
<input type="hidden" name="action" value="update_brand">
<input type="hidden" name="id" value="<?= htmlspecialchars($brand['id']) ?>">
<div class="form-group"><label>ID</label><input type="text" value="<?= htmlspecialchars($brand['id']) ?>" disabled></div>
<div class="form-group"><label>Название</label><input type="text" name="label" value="<?= htmlspecialchars($brand['label']) ?>" required></div>
<div class="form-group"><label><input type="checkbox" name="ready" <?= !empty($brand['ready'])?'checked':'' ?>> Раздел готов к публикации</label></div>
<button type="submit" class="btn btn-primary">Сохранить</button>
<a class="btn btn-secondary" href="?action=brands">Отмена</a>
</form>
</div>
<?php endif; ?>
<?php endif; ?>