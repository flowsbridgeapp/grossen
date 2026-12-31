<?php if ($action === 'brand'):
    $brandId = $_GET['id'] ?? '';
    $brand = $dm->getBrand($brandId);
    $cats = $brand ? $dm->getCategories($brandId) : [];
?>
<div class="breadcrumb"><a href="?action=brands">← Бренды</a></div>
<?php if (!$brand): ?>
<div class="card"><p>Бренд не найден</p></div>
<?php else: ?>
<div class="card">
<h2>Категории: <?= htmlspecialchars($brand['label']) ?></h2>
<table>
<thead><tr><th>Ключ</th><th>Название</th><th>href</th><th>Папка</th><th style="text-align:right">Действия</th></tr></thead>
<tbody>
<?php if (empty($cats)): ?>
<tr><td colspan="5">Категорий нет</td></tr>
<?php else: foreach ($cats as $cat): $dirExists = $dm->categoryDirExists($brandId, $cat['key']); ?>
<tr>
<td><code><?= htmlspecialchars($cat['key']) ?></code></td>
<td><?= htmlspecialchars($cat['label']) ?></td>
<td><code><?= htmlspecialchars($cat['href'] ?: '—') ?></code></td>
<td><?php if($dirExists): ?><span class="badge badge-success">есть</span><?php else: ?><span class="badge badge-warning">нет</span><?php endif; ?></td>
<td>
<div class="actions-icons">
    <a class="icon-btn icon-btn--img" title="Изображения" href="?action=edit_category&brand=<?= urlencode($brandId) ?>&key=<?= urlencode($cat['key']) ?>#category-gallery">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
    </a>
    <a class="icon-btn icon-btn--edit" title="Редактировать" href="?action=edit_category&brand=<?= urlencode($brandId) ?>&key=<?= urlencode($cat['key']) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
    </a>
    <form method="POST" onsubmit="return confirm('Удалить категорию и её папку?')">
        <input type="hidden" name="action" value="delete_category">
        <input type="hidden" name="brand_id" value="<?= htmlspecialchars($brandId) ?>">
        <input type="hidden" name="key" value="<?= htmlspecialchars($cat['key']) ?>">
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
<h3>Добавить категорию</h3>
<form method="POST" id="addCatForm">
<input type="hidden" name="action" value="add_category">
<input type="hidden" name="brand_id" value="<?= htmlspecialchars($brandId) ?>">
<div class="form-group">
    <label>Ключ (латиница, дефис)</label>
    <input type="text" name="key" id="catKey" required placeholder="nasosy-crv" value="<?= $msgType === 'success' ? '' : htmlspecialchars($_POST['key'] ?? '') ?>">
    <div class="hint">Создаст папку <code><?= htmlspecialchars($brandId) ?>/[ключ]/</code> и index.php</div>
</div>
<div class="form-group">
    <label>Название</label>
    <input type="text" name="label" required value="<?= $msgType === 'success' ? '' : htmlspecialchars($_POST['label'] ?? '') ?>">
</div>
<div class="form-group">
    <label>Путь (href) — генерируется автоматически</label>
    <div id="hrefPreview" style="padding:10px;background:#f8f9fa;border:1px solid #e5e5e5;border-radius:4px;font-family:monospace;font-size:13px;color:#555;">
        <?= htmlspecialchars($brandId) ?>/[ключ]/index.php
    </div>
    <div class="hint">Формат: <code>brand_id/ключ/index.php</code>. Изменить нельзя — путь всегда соответствует структуре папок.</div>
    <input type="hidden" name="href" id="hrefValue" value="">
</div>
<button type="submit" class="btn btn-primary">Добавить категорию</button>
</form>
<script>
(function(){
    var keyInput = document.getElementById('catKey');
    var preview = document.getElementById('hrefPreview');
    var hidden = document.getElementById('hrefValue');
    var brandId = <?= json_encode($brandId) ?>;
    function update(){
        var key = keyInput.value.replace(/[^a-zA-Z0-9_\-]/g,'-').toLowerCase();
        var path = brandId + '/' + (key || '[ключ]') + '/index.php';
        if (preview) preview.textContent = path;
        if (hidden) hidden.value = path;
    }
    if (keyInput) { keyInput.addEventListener('input', update); keyInput.addEventListener('keyup', update); }
    update();
})();
</script>
</div>
<?php endif; ?>
<?php endif; ?>